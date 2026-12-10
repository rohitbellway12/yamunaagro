<?php

namespace App\Utils;

use App\Broker;
use App\BrokerPayment;
use App\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BrokerUtil
{
    public const TDS_THRESHOLD = 15000.0;
    public const TDS_RATE = 0.05;

    /**
     * Get the Indian Financial Year key (1 Apr - 31 Mar) for a date string.
     */
    public function getFinancialYearKey($date): string
    {
        $dt = $date instanceof Carbon ? $date : Carbon::parse($date);
        $startYear = $dt->month >= 4 ? $dt->year : $dt->year - 1;

        return $startYear . '-' . ($startYear + 1);
    }

    /**
     * Get Financial Year start and end datetime strings from a key like '2026-2027'.
     */
    public function getFinancialYearBounds(string $fyKey): ?array
    {
        if (!preg_match('/^(\d{4})-(\d{4})$/', $fyKey, $matches)) {
            return null;
        }

        $startYear = (int) $matches[1];
        $endYear = (int) $matches[2];
        if ($endYear !== $startYear + 1) {
            return null;
        }

        return [
            'start_year' => $startYear,
            'end_year' => $endYear,
            'start' => Carbon::create($startYear, 4, 1, 0, 0, 0)->toDateTimeString(),
            'end' => Carbon::create($endYear, 3, 31, 23, 59, 59)->toDateTimeString(),
            'label' => 'FY ' . $fyKey . ' (01 Apr ' . $startYear . ' - 31 Mar ' . $endYear . ')',
        ];
    }

    /**
     * Build available Financial Year dropdown options from broker GRNs, purchases, and payments.
     */
    public function getAvailableFinancialYears(int $businessId): array
    {
        $now = Carbon::now();
        $currentStartYear = $now->month >= 4 ? $now->year : $now->year - 1;
        $currentFy = $currentStartYear . '-' . ($currentStartYear + 1);

        $minYear = $currentStartYear;
        $maxYear = $currentStartYear;

        $grnBounds = DB::table('g_r_n_s')
            ->join('transactions', 'transactions.id', '=', 'g_r_n_s.purchase_id')
            ->where('transactions.business_id', $businessId)
            ->where('transactions.type', 'purchase')
            ->whereNotNull('transactions.broker_id')
            ->where('g_r_n_s.is_draft', 0)
            ->selectRaw('MIN(COALESCE(g_r_n_s.custom_grn_date, g_r_n_s.created_at)) as min_date, MAX(COALESCE(g_r_n_s.custom_grn_date, g_r_n_s.created_at)) as max_date')
            ->first();

        $purchaseBounds = Transaction::where('business_id', $businessId)
            ->where('type', 'purchase')
            ->whereNotNull('broker_id')
            ->selectRaw('MIN(transaction_date) as min_date, MAX(transaction_date) as max_date')
            ->first();

        $paymentBounds = BrokerPayment::where('business_id', $businessId)
            ->selectRaw('MIN(payment_date) as min_date, MAX(payment_date) as max_date')
            ->first();

        $candidateDates = [
            $grnBounds->min_date ?? null,
            $grnBounds->max_date ?? null,
            $purchaseBounds->min_date ?? null,
            $purchaseBounds->max_date ?? null,
            $paymentBounds->min_date ?? null,
            $paymentBounds->max_date ?? null,
        ];

        foreach ($candidateDates as $dateStr) {
            if (!empty($dateStr)) {
                $dt = Carbon::parse($dateStr);
                $fyYear = $dt->month >= 4 ? $dt->year : $dt->year - 1;
                $minYear = min($minYear, $fyYear);
                $maxYear = max($maxYear, $fyYear);
            }
        }

        $years = [];
        for ($yr = $maxYear; $yr >= $minYear; $yr--) {
            $key = $yr . '-' . ($yr + 1);
            $years[$key] = 'FY ' . $key . ' (01 Apr ' . $yr . ' - 31 Mar ' . ($yr + 1) . ')';
        }
        $years['all'] = 'All Financial Years';

        return [
            'years' => $years,
            'current_fy' => $currentFy,
        ];
    }

    /**
     * Compute complete ledger entries, Opening/Closing balances, and FY TDS (5% above ₹15,000/FY).
     */
    public function getLedgerData(int $businessId, Broker $broker, string $selectedFy = 'all'): array
    {
        $brokerageRate = (float) ($broker->brokerage_per_ton ?? 0);

        // Primary commission source: Final GRNs (is_draft = 0) linked to this broker's purchases
        $grnCommissions = DB::table('g_r_n_s')
            ->join('transactions', 'transactions.id', '=', 'g_r_n_s.purchase_id')
            ->where('transactions.business_id', $businessId)
            ->where('transactions.broker_id', $broker->id)
            ->where('transactions.type', 'purchase')
            ->where('g_r_n_s.is_draft', 0)
            ->select(
                'g_r_n_s.id as source_id',
                'transactions.id as transaction_id',
                'transactions.transaction_date as po_date',
                DB::raw('COALESCE(g_r_n_s.custom_grn_date, g_r_n_s.created_at) as date'),
                'transactions.ref_no',
                'g_r_n_s.invoice_number',
                'g_r_n_s.received_quantity as received_qty'
            )
            ->get()
            ->map(function ($row) use ($brokerageRate) {
                $qty = (float) ($row->received_qty ?? 0);
                $gross = round(($qty / 1000) * $brokerageRate, 2);
                $invLabel = !empty($row->invoice_number) ? ' (Inv: ' . $row->invoice_number . ')' : '';

                return (object) [
                    'source_id' => $row->source_id,
                    'transaction_id' => (int) $row->transaction_id,
                    'po_date' => $row->po_date,
                    'date' => $row->date,
                    'fy_key' => $this->getFinancialYearKey($row->date),
                    'ref_no' => $row->ref_no,
                    'received_qty' => $qty,
                    'amount' => $gross,
                    'tds_amount' => 0.0,
                    'is_tds_catchup' => false,
                    'type' => 'credit',
                    'sort_order' => 1,
                    'description' => 'Commission from GRN' . $invLabel,
                ];
            });

        // Fallback: Direct 'received' purchases without any Final GRN
        $directPurchaseCommissions = Transaction::where('transactions.business_id', $businessId)
            ->where('transactions.broker_id', $broker->id)
            ->where('transactions.type', 'purchase')
            ->where('transactions.status', 'received')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('g_r_n_s')
                    ->whereColumn('g_r_n_s.purchase_id', 'transactions.id')
                    ->where('g_r_n_s.is_draft', 0);
            })
            ->leftJoin('purchase_lines', 'transactions.id', '=', 'purchase_lines.transaction_id')
            ->groupBy('transactions.id', 'transactions.transaction_date', 'transactions.ref_no')
            ->select(
                'transactions.id as source_id',
                'transactions.id as transaction_id',
                'transactions.transaction_date as po_date',
                'transactions.transaction_date as date',
                'transactions.ref_no',
                DB::raw('SUM(purchase_lines.quantity) as received_qty')
            )
            ->get()
            ->map(function ($row) use ($brokerageRate) {
                $qty = (float) ($row->received_qty ?? 0);
                $gross = round(($qty / 1000) * $brokerageRate, 2);

                return (object) [
                    'source_id' => $row->source_id,
                    'transaction_id' => (int) $row->transaction_id,
                    'po_date' => $row->po_date,
                    'date' => $row->date,
                    'fy_key' => $this->getFinancialYearKey($row->date),
                    'ref_no' => $row->ref_no,
                    'received_qty' => $qty,
                    'amount' => $gross,
                    'tds_amount' => 0.0,
                    'is_tds_catchup' => false,
                    'type' => 'credit',
                    'sort_order' => 1,
                    'description' => 'Commission from Purchase',
                ];
            });

        $commissions = $grnCommissions
            ->concat($directPurchaseCommissions)
            ->sortBy(function ($item) {
                return sprintf('%s-%010d', Carbon::parse($item->date)->format('Y-m-d H:i:s'), $item->source_id);
            })
            ->values();

        // Apply per-FY ₹15,000 threshold & 5% TDS on full FY gross once threshold is crossed
        $fyTracking = [];
        foreach ($commissions as $entry) {
            $fy = $entry->fy_key;
            if (!isset($fyTracking[$fy])) {
                $fyTracking[$fy] = ['gross' => 0.0, 'tds' => 0.0];
            }

            $fyTracking[$fy]['gross'] = round($fyTracking[$fy]['gross'] + $entry->amount, 2);
            if ($fyTracking[$fy]['gross'] > self::TDS_THRESHOLD) {
                $targetTotalTds = round($fyTracking[$fy]['gross'] * self::TDS_RATE, 2);
                $deltaTds = round($targetTotalTds - $fyTracking[$fy]['tds'], 2);
                $entry->is_tds_catchup = ($fyTracking[$fy]['tds'] == 0.0 && $deltaTds > 0);
                $entry->tds_amount = $deltaTds;
                $fyTracking[$fy]['tds'] = $targetTotalTds;
            }
        }

        // Fetch Broker Payments (Debits)
        $payments = BrokerPayment::with(['transaction', 'transactions'])
            ->where('business_id', $businessId)
            ->where('broker_id', $broker->id)
            ->get()
            ->map(function ($payment) {
                $linkedRefs = $payment->transactions->pluck('ref_no')->filter()->values()->all();
                if (empty($linkedRefs) && $payment->transaction && !empty($payment->transaction->ref_no)) {
                    $linkedRefs = [$payment->transaction->ref_no];
                }

                $refParts = array_filter([
                    $payment->payment_ref_no,
                    !empty($linkedRefs) ? implode(', ', $linkedRefs) : null,
                ]);

                return (object) [
                    'source_id' => $payment->id,
                    'date' => $payment->payment_date,
                    'fy_key' => $this->getFinancialYearKey($payment->payment_date),
                    'ref_no' => implode(' | ', $refParts),
                    'received_qty' => null,
                    'amount' => round((float) $payment->amount, 2),
                    'tds_amount' => 0.0,
                    'is_tds_catchup' => false,
                    'type' => 'debit',
                    'sort_order' => 2,
                    'description' => 'Payment - ' . ucfirst(str_replace('_', ' ', (string) $payment->method)),
                ];
            });

        $allEntries = $commissions
            ->concat($payments)
            ->sortBy(function ($item) {
                return sprintf(
                    '%s-%d-%010d',
                    Carbon::parse($item->date)->format('Y-m-d H:i:s'),
                    $item->sort_order,
                    $item->source_id
                );
            })
            ->values();

        // Overall totals (across all FYs)
        $totalGross = round($commissions->sum('amount'), 2);
        $totalTds = round($commissions->sum('tds_amount'), 2);
        $totalNet = round($totalGross - $totalTds, 2);
        $totalPaid = round($payments->sum('amount'), 2);
        $remainingDue = round($totalNet - $totalPaid, 2);

        $currentFyKey = $this->getFinancialYearKey(Carbon::now());
        $currentFyGross = $fyTracking[$currentFyKey]['gross'] ?? 0.0;
        $currentFyTds = $fyTracking[$currentFyKey]['tds'] ?? 0.0;

        // Filter entries for the selected Financial Year & compute Opening/Running/Closing balance
        $bounds = $selectedFy !== 'all' ? $this->getFinancialYearBounds($selectedFy) : null;
        $openingBalance = 0.0;

        if ($bounds) {
            $startDt = $bounds['start'];
            $endDt = $bounds['end'];

            foreach ($allEntries as $entry) {
                $entryDt = Carbon::parse($entry->date)->toDateTimeString();
                if ($entryDt < $startDt) {
                    if ($entry->type === 'credit') {
                        $openingBalance = round($openingBalance + ($entry->amount - $entry->tds_amount), 2);
                    } else {
                        $openingBalance = round($openingBalance - $entry->amount, 2);
                    }
                }
            }

            $ledger = $allEntries->filter(function ($entry) use ($startDt, $endDt) {
                $entryDt = Carbon::parse($entry->date)->toDateTimeString();
                return $entryDt >= $startDt && $entryDt <= $endDt;
            })->values();
        } else {
            $ledger = $allEntries;
        }

        $runningBalance = $openingBalance;
        foreach ($ledger as $item) {
            if ($item->type === 'credit') {
                $runningBalance = round($runningBalance + ($item->amount - $item->tds_amount), 2);
            } else {
                $runningBalance = round($runningBalance - $item->amount, 2);
            }
            $item->balance = $runningBalance;
        }

        $periodReceivedQty = $ledger->where('type', 'credit')->sum('received_qty');
        $periodGross = round($ledger->where('type', 'credit')->sum('amount'), 2);
        $periodTds = round($ledger->where('type', 'credit')->sum('tds_amount'), 2);
        $periodNet = round($periodGross - $periodTds, 2);
        $periodPaid = round($ledger->where('type', 'debit')->sum('amount'), 2);

        return [
            'ledger' => $ledger,
            'commissions' => $commissions,
            'opening_balance' => $openingBalance,
            'closing_balance' => $runningBalance,
            'period_received_qty' => $periodReceivedQty,
            'period_gross_commission' => $periodGross,
            'period_tds' => $periodTds,
            'period_net_commission' => $periodNet,
            'period_paid' => $periodPaid,
            'bounds' => $bounds,
            'fy_tracking' => $fyTracking,
            'overall' => [
                'total_gross_commission' => $totalGross,
                'total_tds' => $totalTds,
                'total_net_commission' => $totalNet,
                'total_paid' => $totalPaid,
                'remaining_due' => $remainingDue,
                'current_fy' => $currentFyKey,
                'current_fy_gross' => $currentFyGross,
                'current_fy_tds' => $currentFyTds,
                'current_fy_threshold_remaining' => max(0.0, round(self::TDS_THRESHOLD - $currentFyGross, 2)),
            ],
        ];
    }

    /**
     * Get PO-level commission, TDS, already-allocated paid, and remaining due for multi-select payments.
     */
    public function getPayablePurchases(int $businessId, Broker $broker, ?array $ledgerData = null): Collection
    {
        $ledgerData = $ledgerData ?? $this->getLedgerData($businessId, $broker, 'all');
        $commissions = $ledgerData['commissions'] ?? collect();
        $fyTracking = $ledgerData['fy_tracking'] ?? [];

        $pivotAllocated = DB::table('broker_payment_transactions as bpt')
            ->join('broker_payments as bp', 'bp.id', '=', 'bpt.broker_payment_id')
            ->where('bp.business_id', $businessId)
            ->where('bp.broker_id', $broker->id)
            ->groupBy('bpt.transaction_id')
            ->select('bpt.transaction_id', DB::raw('SUM(bpt.allocated_amount) as paid_amount'))
            ->pluck('paid_amount', 'transaction_id');

        $legacyAllocated = DB::table('broker_payments as bp')
            ->where('bp.business_id', $businessId)
            ->where('bp.broker_id', $broker->id)
            ->whereNotNull('bp.transaction_id')
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('broker_payment_transactions as bpt')
                    ->whereColumn('bpt.broker_payment_id', 'bp.id');
            })
            ->groupBy('bp.transaction_id')
            ->select('bp.transaction_id', DB::raw('SUM(bp.amount) as paid_amount'))
            ->pluck('paid_amount', 'transaction_id');

        // Distribute each FY's exact TDS proportionally (5%) across all POs in that FY
        $poFyTds = [];
        foreach ($commissions->groupBy('fy_key') as $fyKey => $fyRows) {
            $fyTotalTds = round((float) ($fyTracking[$fyKey]['tds'] ?? 0.0), 2);
            if ($fyTotalTds <= 0) {
                continue;
            }

            $poGroups = $fyRows->groupBy('transaction_id');
            $poKeys = $poGroups->keys()->values();
            $lastIdx = $poKeys->count() - 1;
            $allocatedFyTds = 0.0;

            foreach ($poKeys as $idx => $txId) {
                if ($idx === $lastIdx) {
                    $tdsForPoFy = round($fyTotalTds - $allocatedFyTds, 2);
                } else {
                    $poFyGross = round((float) $poGroups[$txId]->sum('amount'), 2);
                    $tdsForPoFy = round($poFyGross * self::TDS_RATE, 2);
                    $allocatedFyTds = round($allocatedFyTds + $tdsForPoFy, 2);
                }
                $poFyTds[$txId] = round(($poFyTds[$txId] ?? 0.0) + $tdsForPoFy, 2);
            }
        }

        return $commissions
            ->groupBy('transaction_id')
            ->map(function ($rows, $transactionId) use ($pivotAllocated, $legacyAllocated, $poFyTds) {
                $first = $rows->first();
                $qty = round((float) $rows->sum('received_qty'), 2);
                $gross = round((float) $rows->sum('amount'), 2);
                $tds = round((float) ($poFyTds[$transactionId] ?? 0.0), 2);
                $net = round(max(0.0, $gross - $tds), 2);
                $paid = round((float) ($pivotAllocated[$transactionId] ?? 0) + (float) ($legacyAllocated[$transactionId] ?? 0), 2);
                $due = round(max(0.0, $net - $paid), 2);

                $poDateRaw = $first->po_date ?? $rows->max('date');
                $poDateObj = Carbon::parse($poDateRaw);

                return (object) [
                    'transaction_id' => (int) $transactionId,
                    'ref_no' => $first->ref_no ?: ('PO #' . $transactionId),
                    'fy_key' => $rows->last()->fy_key,
                    'po_date' => $poDateObj->format('Y-m-d'),
                    'po_date_label' => $poDateObj->format('d M Y'),
                    'latest_date' => $rows->max('date'),
                    'received_qty' => $qty,
                    'received_ton' => round($qty / 1000, 3),
                    'gross_commission' => $gross,
                    'tds_amount' => $tds,
                    'net_commission' => $net,
                    'paid_amount' => $paid,
                    'due_amount' => $due,
                ];
            })
            ->filter(function ($po) {
                return $po->due_amount > 0.0;
            })
            ->sortByDesc('po_date')
            ->values();
    }
}
