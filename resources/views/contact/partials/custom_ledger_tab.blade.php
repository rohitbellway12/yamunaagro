<style>
    /* ================================
       CUSTOM LEDGER UI
    ================================= */

    .custom-ledger-wrapper {
        margin-top: 10px;
        margin-bottom: 30px;
        font-family: inherit;
    }

    .custom-ledger-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 20px;
        padding: 4px 4px 0;
    }

    .custom-ledger-title-area {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .custom-ledger-icon {
        width: 54px;
        height: 54px;
        min-width: 54px;
        border-radius: 15px;
        background: #eef0ff;
        color: #5656e8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        box-shadow: 0 5px 15px rgba(86, 86, 232, 0.08);
    }

    .custom-ledger-title {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #182952;
        line-height: 1.25;
    }

    .custom-ledger-title span {
        color: #7180a1;
        font-size: 16px;
        font-weight: 500;
    }

    .custom-ledger-subtitle {
        margin: 5px 0 0;
        color: #7d8baa;
        font-size: 14px;
    }

    /* Format buttons */
    .custom-ledger-format-switch {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .custom-ledger-format-btn {
        height: 42px;
        padding: 0 18px;
        border: 1px solid #d8deef;
        border-radius: 8px;
        background: #fff;
        color: #35456e;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s ease;
        outline: none !important;
        box-shadow: none !important;
    }

    .custom-ledger-format-btn:hover {
        border-color: #5656e8;
        color: #5656e8;
        background: #f8f8ff;
    }

    .custom-ledger-format-btn.active {
        background: #5656e8;
        border-color: #5656e8;
        color: #fff;
        box-shadow: 0 5px 14px rgba(86, 86, 232, .18) !important;
    }

    .custom-ledger-format-btn i {
        margin-right: 7px;
    }

    /* Main card */
    .custom-ledger-card {
        background: #fff;
        border: 1px solid #edf0f7;
        border-radius: 16px;
        box-shadow: 0 7px 28px rgba(38, 57, 89, .07);
        overflow: hidden;
    }

    .custom-ledger-table-wrap {
        overflow-x: auto;
        padding: 12px;
    }

    .custom-ledger-table {
        width: 100%;
        min-width: 850px;
        margin: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0;
        color: #25365d;
    }

    .custom-ledger-table thead th {
        background: #f2f5ff !important;
        color: #263b70 !important;
        border: 0 !important;
        border-bottom: 1px solid #e5e9f4 !important;
        padding: 15px 16px !important;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
        vertical-align: middle;
    }

    .custom-ledger-table thead th:first-child {
        border-radius: 10px 0 0 10px;
    }

    .custom-ledger-table thead th:last-child {
        border-radius: 0 10px 10px 0;
    }

    .custom-ledger-table tbody td {
        padding: 15px 16px !important;
        border: 0 !important;
        border-bottom: 1px solid #edf0f6 !important;
        background: #fff !important;
        color: #26365b;
        font-size: 14px;
        vertical-align: middle !important;
    }

    .custom-ledger-table tbody tr {
        transition: background .18s ease;
    }

    .custom-ledger-table tbody tr:hover td {
        background: #fafbff !important;
    }

    .custom-ledger-table tbody tr:last-child td {
        border-bottom: 0 !important;
    }

    /* Header icons */
    .ledger-th-icon {
        margin-right: 7px;
        color: #50669b;
        font-size: 14px;
    }

    /* Date */
    .ledger-date {
        display: flex;
        align-items: center;
        gap: 9px;
        white-space: nowrap;
        color: #35466f;
        font-weight: 500;
    }

    .ledger-date i {
        color: #8190b5;
    }

    /* Bill / invoice */
    .ledger-bill-number {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 9px;
        background: #eef1ff;
        color: #294a9c;
        font-weight: 700;
        font-size: 14px;
        line-height: 1;
    }

    .ledger-entry-type {
        display: block;
        margin-top: 5px;
        color: #7c89a7;
        font-size: 12px;
    }

    /* Amounts */
    .ledger-amount {
        font-weight: 600;
        color: #26365b;
        white-space: nowrap;
    }

    .ledger-paid {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 9px;
        background: #e9faf4;
        color: #08aa7a;
        font-weight: 700;
        white-space: nowrap;
    }

    .ledger-due {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 9px;
        background: #fff0f3;
        color: #f03d59;
        font-weight: 700;
        white-space: nowrap;
    }

    .ledger-due-zero {
        background: #e9faf4;
        color: #08aa7a;
    }

    /* Payment */
    .ledger-no-payment {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #8a96af;
        white-space: nowrap;
    }

    .ledger-no-payment i {
        color: #9ca7bd;
    }

    .ledger-payment-box {
        min-width: 250px;
        padding: 9px 13px;
        border: 1px solid #dce6fb;
        background: #f5f8ff;
        border-radius: 9px;
        color: #34466f;
    }

    .ledger-payment-date {
        display: block;
        color: #5f7097;
        font-size: 12px;
        margin-bottom: 2px;
    }

    .ledger-payment-date i {
        color: #4285f4;
        margin-right: 7px;
    }

    .ledger-payment-amount {
        color: #1f3971;
        font-weight: 700;
        font-size: 14px;
    }

    .ledger-payment-meta {
        color: #8290ad;
        font-size: 12px;
        margin-left: 5px;
    }

    /* Format 1 specific */
    .ledger-particular {
        color: #283a61;
    }

    .ledger-particular strong {
        font-size: 14px;
    }

    .ledger-ref {
        display: block;
        color: #7e8ba6;
        font-size: 12px;
        margin-top: 4px;
    }

    .ledger-deduction-info {
        display: block;
        margin-top: 5px;
        color: #8a96ad;
        font-size: 11px;
    }

    .ledger-debit {
        color: #ed4058;
        font-weight: 600;
    }

    .ledger-credit {
        color: #08aa7a;
        font-weight: 600;
    }

    .ledger-balance-dr {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        background: #fff0f3;
        color: #ed4058;
        font-weight: 700;
        white-space: nowrap;
    }

    .ledger-balance-cr {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        background: #e9faf4;
        color: #08aa7a;
        font-weight: 700;
        white-space: nowrap;
    }

    .ledger-balance-zero {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        background: #f1f4f9;
        color: #7583a0;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Bottom area */
    .custom-ledger-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 20px;
        border-top: 1px solid #edf0f6;
        color: #7e8cab;
        font-size: 13px;
    }

    .custom-ledger-footer strong {
        color: #41537c;
    }

    /* Mobile */
    @media (max-width: 767px) {
        .custom-ledger-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .custom-ledger-format-switch {
            width: 100%;
        }

        .custom-ledger-format-btn {
            flex: 1;
            padding: 0 10px;
        }

        .custom-ledger-title {
            font-size: 20px;
        }

        .custom-ledger-title span {
            display: block;
            margin-top: 2px;
            font-size: 14px;
        }

        .custom-ledger-footer {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
        }
    }
</style>


<div class="row">
    <div class="col-md-12">

        <div class="custom-ledger-wrapper">

            {{-- ================================
                 HEADER
            ================================= --}}
            <div class="custom-ledger-header">

                <div class="custom-ledger-title-area">

                    <div class="custom-ledger-icon">
                        <i class="fa fa-list-alt"></i>
                    </div>

                    <div>
                        <h3 class="custom-ledger-title">
                            Custom Ledger
                            <span>(Accurate Settled Balances)</span>
                        </h3>

                        <p class="custom-ledger-subtitle">
                            Includes TDS, Cash Discounts, and other deductions correctly.
                        </p>
                    </div>

                </div>


                {{-- Format Switch --}}
                <div class="custom-ledger-format-switch">

                    <button
                        type="button"
                        id="format1_btn"
                        class="custom-ledger-format-btn active"
                        onclick="
                            $('#format1_container').show();
                            $('#format2_container').hide();
                            $('#format1_btn').addClass('active');
                            $('#format2_btn').removeClass('active');
                        "
                    >
                        <i class="fa fa-file-text-o"></i>
                        Format 1 (Chronological)
                    </button>

                    <button
                        type="button"
                        id="format2_btn"
                        class="custom-ledger-format-btn"
                        onclick="
                            $('#format1_container').hide();
                            $('#format2_container').show();
                            $('#format1_btn').removeClass('active');
                            $('#format2_btn').addClass('active');
                        "
                    >
                        <i class="fa fa-file-text-o"></i>
                        Format 2 (Bill-wise)
                    </button>

                </div>

            </div>


            {{-- =====================================================
                 FORMAT 1 - CHRONOLOGICAL
            ====================================================== --}}
            <div id="format1_container" class="custom-ledger-card">

                <div class="custom-ledger-table-wrap">

                    <table
                        class="custom-ledger-table"
                        id="custom_ledger_table"
                    >

                        <thead>
                            <tr>

                                <th>
                                    <i class="fa fa-calendar-o ledger-th-icon"></i>
                                    Date
                                </th>

                                <th>
                                    <i class="fa fa-file-text-o ledger-th-icon"></i>
                                    Particulars
                                </th>

                                <th>
                                    <i class="fa fa-arrow-down ledger-th-icon"></i>
                                    Debit (Dr)
                                </th>

                                <th>
                                    <i class="fa fa-arrow-up ledger-th-icon"></i>
                                    Credit (Cr)
                                </th>

                                <th>
                                    <i class="fa fa-balance-scale ledger-th-icon"></i>
                                    Balance
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            @php
                                $balance = 0;
                            @endphp

                            @foreach($custom_ledger['format1'] as $entry)

                                @php
                                    $debit = '';
                                    $credit = '';
                                    $entry_amt = round((float) $entry['amount']);

                                    if ($contact->type == 'customer' || $contact->type == 'both') {

                                        if (in_array($entry['transaction_type'], ['sell', 'opening_balance'])) {

                                            $debit = $entry_amt;
                                            $balance += $debit;

                                        } elseif (in_array($entry['transaction_type'], ['payment', 'sell_return'])) {

                                            $credit = $entry_amt;

                                            if (
                                                $entry['transaction_type'] == 'payment'
                                                && isset($entry['is_return'])
                                                && $entry['is_return'] == 1
                                            ) {

                                                $debit = $entry_amt;
                                                $credit = '';
                                                $balance += $debit;

                                            } else {

                                                $balance -= $credit;

                                            }
                                        }

                                    } else {

                                        if (in_array($entry['transaction_type'], ['purchase', 'opening_balance'])) {

                                            $credit = $entry_amt;
                                            $balance += $credit;

                                        } elseif (in_array($entry['transaction_type'], ['payment', 'purchase_return'])) {

                                            $debit = $entry_amt;

                                            if (
                                                $entry['transaction_type'] == 'payment'
                                                && isset($entry['is_return'])
                                                && $entry['is_return'] == 1
                                            ) {

                                                $credit = $entry_amt;
                                                $debit = '';
                                                $balance += $credit;

                                            } else {

                                                $balance -= $debit;

                                            }
                                        }
                                    }

                                    $round_balance = (abs($balance) < 1) ? 0 : round($balance);
                                    $formatted_balance_suffix = '';

                                    if ($round_balance > 0) {
                                        $formatted_balance_suffix = ' Dr';
                                    } elseif ($round_balance < 0) {
                                        $formatted_balance_suffix = ' Cr';
                                    }
                                @endphp


                                <tr>

                                    {{-- Date --}}
                                    <td>
                                        <div class="ledger-date">
                                            <i class="fa fa-calendar-o"></i>
                                            {{ @format_datetime($entry['date']) }}
                                        </div>
                                    </td>


                                    {{-- Particulars --}}
                                    <td>

                                        <div class="ledger-particular">

                                            <strong>
                                                {{ ucfirst(str_replace('_', ' ', $entry['transaction_type'])) }}
                                            </strong>

                                            @if(!empty($entry['ref_no']))
                                                <span class="ledger-ref">
                                                    Ref: {{ $entry['ref_no'] }}
                                                </span>
                                            @endif


                                            @if($entry['transaction_type'] == 'payment')

                                                <small class="ledger-deduction-info">

                                                    Paid:
                                                    {{ round($entry['base_amount']) }}

                                                    | TDS:
                                                    {{ round($entry['tds_amount']) }}

                                                    | CD:
                                                    {{ round($entry['cd_amount']) }}

                                                    | TD:
                                                    {{ round($entry['td_amount']) }}

                                                    | Premium:
                                                    {{ round($entry['premium_amount']) }}

                                                    | GST:
                                                    {{ round($entry['gst_amount']) }}

                                                </small>

                                            @endif

                                        </div>

                                    </td>


                                    {{-- Debit --}}
                                    <td>

                                        @if($debit !== '')

                                            @if(!empty($entry['ordered_amount']) && round($entry['ordered_amount']) != round($entry['amount']) && in_array($entry['transaction_type'], ['sell']))
                                                <del style="text-decoration: line-through; color: #8e9bb5; font-size: 11px; display: block; font-weight: 500; margin-bottom: 2px;">
                                                    {{ round($entry['ordered_amount']) }}
                                                </del>
                                            @endif

                                            <span class="ledger-debit">
                                                {{ round($debit) }}
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Credit --}}
                                    <td>

                                        @if($credit !== '')

                                            @if(!empty($entry['ordered_amount']) && round($entry['ordered_amount']) != round($entry['amount']) && in_array($entry['transaction_type'], ['purchase']))
                                                <del style="text-decoration: line-through; color: #8e9bb5; font-size: 11px; display: block; font-weight: 500; margin-bottom: 2px;">
                                                    {{ round($entry['ordered_amount']) }}
                                                </del>
                                            @endif

                                            <span class="ledger-credit">
                                                {{ round($credit) }}
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Balance --}}
                                    <td>

                                        @if($round_balance > 0)

                                            <span class="ledger-balance-dr">
                                                {{ round(abs($round_balance)) }} Dr
                                            </span>

                                        @elseif($round_balance < 0)

                                            <span class="ledger-balance-cr">
                                                {{ round(abs($round_balance)) }} Cr
                                            </span>

                                        @else

                                            <span class="ledger-balance-zero">
                                                0
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>



            {{-- =====================================================
                 FORMAT 2 - BILL WISE
            ====================================================== --}}
            <div
                id="format2_container"
                class="custom-ledger-card"
                style="display:none;"
            >

                <div class="custom-ledger-table-wrap">

                    <table
                        class="custom-ledger-table"
                        id="custom_ledger_format2_table"
                    >

                        <thead>

                            <tr>

                                <th>
                                    <i class="fa fa-calendar-o ledger-th-icon"></i>
                                    Date
                                </th>

                                <th>
                                    <i class="fa fa-file-text-o ledger-th-icon"></i>
                                    Bill/Invoice No
                                </th>

                                <th>
                                    <i class="fa fa-inr ledger-th-icon"></i>
                                    Total Amount
                                </th>

                                <th>
                                    <i class="fa fa-check-circle ledger-th-icon"></i>
                                    Total Paid
                                </th>

                                <th>
                                    <i class="fa fa-exclamation-circle ledger-th-icon"></i>
                                    Due / Remaining
                                </th>

                                <th>
                                    <i class="fa fa-credit-card ledger-th-icon"></i>
                                    Payment Details
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($custom_ledger['format2'] as $entry)

                                <tr>

                                    {{-- Date --}}
                                    <td>

                                        <div class="ledger-date">
                                            <i class="fa fa-calendar-o"></i>
                                            {{ @format_datetime($entry['date']) }}
                                        </div>

                                    </td>


                                    {{-- Bill Number --}}
                                    <td>

                                        <span class="ledger-bill-number">
                                            {{ $entry['ref_no'] }}
                                        </span>

                                        <span class="ledger-entry-type">
                                            {{ ucfirst(str_replace('_', ' ', $entry['transaction_type'])) }}
                                        </span>

                                    </td>


                                    {{-- Total --}}
                                    <td>

                                        @if(!empty($entry['ordered_amount']) && round($entry['ordered_amount']) != round($entry['total_amount']))
                                            <del class="ledger-ordered-cutted" style="text-decoration: line-through; color: #8e9bb5; font-size: 12px; display: block; font-weight: 500; margin-bottom: 2px;">
                                                {{ round($entry['ordered_amount']) }}
                                            </del>
                                        @endif

                                        <span class="ledger-amount">
                                            {{ round($entry['total_amount']) }}
                                        </span>

                                    </td>


                                    {{-- Paid --}}
                                    <td>

                                        <span class="ledger-paid">
                                            {{ round($entry['total_paid']) }}
                                        </span>

                                    </td>


                                    {{-- Due --}}
                                    <td>

                                        @php
                                            $raw_due = (float)($entry['due'] ?? 0);
                                            $due_display = ($raw_due < 1) ? 0 : round($raw_due);
                                        @endphp

                                        @if($due_display > 0)

                                            <span class="ledger-due">
                                                {{ round($due_display) }}
                                            </span>

                                        @else

                                            <span class="ledger-due ledger-due-zero">
                                                0
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Payment Details --}}
                                    <td>

                                        @if(count($entry['payment_details']) > 0)

                                            @foreach($entry['payment_details'] as $pd)

                                                <div class="ledger-payment-box">

                                                    <span class="ledger-payment-date">

                                                        <i class="fa fa-calendar-o"></i>

                                                        {{ @format_date($pd['date']) }}

                                                    </span>

                                                    <span class="ledger-payment-amount">

                                                        {{ round($pd['amount']) }}

                                                    </span>

                                                    <span class="ledger-payment-meta">

                                                        (Base:
                                                        {{ round($pd['base_amount']) }}

                                                        | TDS:
                                                        {{ round($pd['tds_amount']) }}

                                                        | CD:
                                                        {{ round($pd['cd_amount']) }}

                                                        | TD:
                                                        {{ round($pd['td_amount']) }}

                                                        | Premium:
                                                        {{ round($pd['premium_amount']) }}

                                                        | GST:
                                                        {{ round($pd['gst_amount']) }}

                                                        )

                                                    </span>

                                                </div>

                                                @if(!$loop->last)
                                                    <div style="height:6px;"></div>
                                                @endif

                                            @endforeach

                                        @else

                                            <div class="ledger-no-payment">
                                                <i class="fa fa-ban"></i>
                                                No payments
                                            </div>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
</div>