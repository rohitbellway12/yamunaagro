<?php

namespace App\Http\Controllers;

use App\Events\PurchaseCreatedOrModified;
use App\Mail\PurchaseStatusMail;
use App\Mail\UserNotificationMail;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\AccountTransaction;
use App\Broker;
use App\Business;
use App\BusinessLocation;
use App\Contact;
use App\CustomerGroup;
use App\GRN;
use App\Product;
use App\PurchaseLine;
use App\Rebate;
use App\TaxRate;
use App\Transaction;
use App\User;
use App\Variation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\Facades\DataTables;
use Excel;
use PDF;

class PurchaseController extends Controller
{
    /**
     * All Utils instance.
     */
    protected $productUtil;

    protected $transactionUtil;

    protected $moduleUtil;

    /**
     * Constructor
     *
     * @param  ProductUtils  $product
     * @return void
     */
    public function __construct(ProductUtil $productUtil, TransactionUtil $transactionUtil, BusinessUtil $businessUtil, ModuleUtil $moduleUtil)
    {
        $this->productUtil = $productUtil;
        $this->transactionUtil = $transactionUtil;
        $this->businessUtil = $businessUtil;
        $this->moduleUtil = $moduleUtil;

        $this->dummyPaymentLine = [
            'method' => 'cash',
            'amount' => 0,
            'note' => '',
            'card_transaction_number' => '',
            'card_number' => '',
            'card_type' => '',
            'card_holder_name' => '',
            'card_month' => '',
            'card_year' => '',
            'card_security' => '',
            'cheque_number' => '',
            'bank_account_number' => '',
            'is_return' => 0,
            'transaction_no' => '',
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     if (! auth()->user()->can('purchase.view') && ! auth()->user()->can('purchase.create') && ! auth()->user()->can('view_own_purchase')) {
    //         abort(403, 'Unauthorized action.');
    //     }
    //     $business_id = request()->session()->get('user.business_id');
    //     if (request()->ajax()) {
    //         $purchases = $this->transactionUtil->getListPurchases($business_id);
    //         //  dd($purchases->get());
    //         $permitted_locations = auth()->user()->permitted_locations();
    //         if ($permitted_locations != 'all') {
    //             $purchases->whereIn('transactions.location_id', $permitted_locations);
    //         }
    //         if (! empty(request()->supplier_id)) {
    //             $purchases->where('contacts.id', request()->supplier_id);
    //         }
    //         if (! empty(request()->location_id)) {
    //             $purchases->where('transactions.location_id', request()->location_id);
    //         }
    //         if (! empty(request()->input('payment_status')) && request()->input('payment_status') != 'overdue') {
    //             $purchases->where('transactions.payment_status', request()->input('payment_status'));
    //         } elseif (request()->input('payment_status') == 'overdue') {
    //             $purchases->whereIn('transactions.payment_status', ['due', 'partial'])
    //                 ->whereNotNull('transactions.pay_term_number')
    //                 ->whereNotNull('transactions.pay_term_type')
    //                 ->whereRaw("IF(transactions.pay_term_type='days', DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number DAY) < CURDATE(), DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number MONTH) < CURDATE())");
    //         }
    //         if (! empty(request()->status)) {
    //             $purchases->where('transactions.status', request()->status);
    //         }
    //         if (! empty(request()->start_date) && ! empty(request()->end_date)) {
    //             $start = request()->start_date;
    //             $end = request()->end_date;
    //             $purchases->whereDate('transactions.transaction_date', '>=', $start)
    //                         ->whereDate('transactions.transaction_date', '<=', $end);
    //         }
    //         if (! auth()->user()->can('purchase.view') && auth()->user()->can('view_own_purchase')) {
    //             $purchases->where('transactions.created_by', request()->session()->get('user.id'));
    //         }
    //         return Datatables::of($purchases)
    //             ->addColumn('action', function ($row): string {
    //                 $html = '<div class="btn-group">
    //                         <button type="button" class="btn-modal tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-info tw-w-max dropdown-toggle"
    //                             data-toggle="dropdown" aria-expanded="false">'.
    //                             __('messages.actions').
    //                             '<span class="caret"></span><span class="sr-only">Toggle Dropdown
    //                             </span>
    //                         </button>
    //                         <ul class="dropdown-menu dropdown-menu-left" role="menu">';
    //                 if (auth()->user()->can('purchase.view')) {
    //                     $html .= '<li><a href="#" data-href="'.action([\App\Http\Controllers\PurchaseController::class, 'show'], [$row->id]).'" class="btn-modal" data-container=".view_modal"><i class="fas fa-eye" aria-hidden="true"></i>'.__('messages.view').'</a></li>';
    //                 }
    //                 if (auth()->user()->can('purchase.update') || auth()->user()->can('purchase.update_status')) {
    //                     $html .= '<li><a href="#" data-purchase_id="'.$row->id.
    //                     '" data-status="'.$row->status.'" class="update_status"><i class="fas fa-edit" aria-hidden="true" ></i>'.__('lang_v1.update_status').'</a></li>';
    //                 }
    //                 if (auth()->user()->can('purchase.view')) {
    //                     $html .= '<li><a href="#" class="print-invoice" data-href="'.action([\App\Http\Controllers\PurchaseController::class, 'printInvoice'], [$row->id]).'"><i class="fas fa-print" aria-hidden="true"></i>'.__('messages.print').'</a></li>';
    //                 }
    //                 if (auth()->user()->can('purchase.update')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\PurchaseController::class, 'edit'], [$row->id]).'"><i class="fas fa-edit"></i>'.__('messages.edit').'</a></li>';
    //                 }
    //                 if (auth()->user()->can('purchase.delete')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\PurchaseController::class, 'destroy'], [$row->id]).'" class="delete-purchase"><i class="fas fa-trash"></i>'.__('messages.delete').'</a></li>';
    //                 }
    //                 // $html .= '<li><a href="'.action([\App\Http\Controllers\LabelsController::class, 'show']).'?purchase_id='.$row->id.'" data-toggle="tooltip" title="'.__('lang_v1.label_help').'"><i class="fas fa-barcode"></i>'.__('barcode.labels').'</a></li>';
    //                 if (auth()->user()->can('purchase.view') && ! empty($row->document)) {
    //                     $document_name = ! empty(explode('_', $row->document, 2)[1]) ? explode('_', $row->document, 2)[1] : $row->document;
    //                     $html .= '<li><a href="'.url('uploads/documents/'.$row->document).'" download="'.$document_name.'"><i class="fas fa-download" aria-hidden="true"></i>'.__('purchase.download_document').'</a></li>';
    //                     if (isFileImage($document_name)) {
    //                         $html .= '<li><a href="#" data-href="'.url('uploads/documents/'.$row->document).'" class="view_uploaded_document"><i class="fas fa-image" aria-hidden="true"></i>'.__('lang_v1.view_document').'</a></li>';
    //                     }
    //                 }
    //                 if (auth()->user()->can('purchase.payments') ||
    //                     auth()->user()->can('edit_purchase_payment') ||
    //                     auth()->user()->can('delete_purchase_payment')) {
    //                     $html .= '<li class="divider"></li>';
    //                     if ($row->payment_status != 'paid') {
    //                         $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'addPayment'], [$row->id]).'" class="add_payment_modal"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>'.__('purchase.add_payment').'</a></li>';
    //                     }
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'show'], [$row->id]).
    //                     '" class="view_payment_modal"><i class="fas fa-money-bill-alt" aria-hidden="true" ></i>'.__('purchase.view_payments').'</a></li>';
    //                 }
    //                 if (auth()->user()->can('purchase.update')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\PurchaseReturnController::class, 'add'], [$row->id]).
    //                     '"><i class="fas fa-undo" aria-hidden="true" ></i>'.__('lang_v1.purchase_return').'</a></li>';
    //                 }
    //                 // if (auth()->user()->can('purchase.update') || auth()->user()->can('purchase.update_status')) {
    //                 //     $html .= '<li><a href="#" data-purchase_id="'.$row->id.
    //                 //     '" data-status="'.$row->status.'" class="update_status"><i class="fas fa-edit" aria-hidden="true" ></i>'.__('lang_v1.update_status').'</a></li>';
    //                 // }
    //                 // if ($row->status == 'ordered') {
    //                 //     $html .= '<li><a href="#" data-href="'.action([\App\Http\Controllers\NotificationController::class, 'getTemplate'], ['transaction_id' => $row->id, 'template_for' => 'new_order']).'" class="btn-modal" data-container=".view_modal"><i class="fas fa-envelope" aria-hidden="true"></i> '.__('lang_v1.new_order_notification').'</a></li>';
    //                 // } elseif ($row->status == 'received') {
    //                 //     $html .= '<li><a href="#" data-href="'.action([\App\Http\Controllers\NotificationController::class, 'getTemplate'], ['transaction_id' => $row->id, 'template_for' => 'items_received']).'" class="btn-modal" data-container=".view_modal"><i class="fas fa-envelope" aria-hidden="true"></i> '.__('lang_v1.item_received_notification').'</a></li>';
    //                 // } elseif ($row->status == 'pending') {
    //                 //     $html .= '<li><a href="#" data-href="'.action([\App\Http\Controllers\NotificationController::class, 'getTemplate'], ['transaction_id' => $row->id, 'template_for' => 'items_pending']).'" class="btn-modal" data-container=".view_modal"><i class="fas fa-envelope" aria-hidden="true"></i> '.__('lang_v1.item_pending_notification').'</a></li>';
    //                 // }
    //                 $html .= '</ul></div>';
    //                 return $html;
    //             })
    //             ->removeColumn('id')
    //             ->editColumn('ref_no', function ($row) {
    //                 return ! empty($row->return_exists) ? $row->ref_no.' <small class="label bg-red label-round no-print" title="'.__('lang_v1.some_qty_returned').'"><i class="fas fa-undo"></i></small>' : $row->ref_no;
    //             })
    //             ->editColumn(
    //                 'final_total',
    //                 '<span class="final_total" data-orig-value="{{$final_total}}">@format_currency($final_total)</span>'
    //             )
    //             ->editColumn('transaction_date', '{{@format_datetime($transaction_date)}}')
    //             // ->editColumn('name', '@if(!empty($supplier_business_name)) {{$supplier_business_name}}, <br> @endif {{$name}}')
    //             ->editColumn('city', function ($row){
    //                 return '<span style="text-transform: uppercase;">'.$row->city.'</span>';
    //             })
    //             // shiv modifications
    //             ->editColumn('received_quantity', function ($row){
    //                 return '<span style="text-transform: uppercase; text-align:center;">'.$row->received_quantity.'</span>';
    //             })
    //             ->editColumn('name', function ($row){
    //                 return $row->name;
    //             })
    //             ->editColumn('total_quantity', function ($row) {
    //                 return $row->total_quantity;
    //             })
    //             ->editColumn('due_quantity', function ($row) {
    //                 return $row->due_quantity;
    //             })
    //             ->editColumn('brokername', function ($row) {
    //                 return !empty($row->brokername) ? $row->brokername : '--'  ;
    //             })
    //             ->editColumn(
    //                 'status',
    //                 '<a href="#" @if(auth()->user()->can("purchase.update") || auth()->user()->can("purchase.update_status")) class="update_status no-print" data-purchase_id="{{$id}}" data-status="{{$status}}" @endif><span class="label @transaction_status($status) status-label" data-status-name="{{__(\'lang_v1.\' . $status)}}" data-orig-value="{{$status}}">{{__(\'lang_v1.\' . $status)}}
    //                     </span></a>'
    //             )
    //             ->editColumn(
    //                 'payment_status',
    //                 function ($row) {
    //                     $payment_status = Transaction::getPaymentStatus($row);
    //                     return (string) view('sell.partials.payment_status', ['payment_status' => $payment_status, 'id' => $row->id, 'for_purchase' => true]);
    //                 }
    //             )
    //             ->addColumn('payment_due', function ($row) {
    //                 $due = $row->final_total - $row->amount_paid;
    //                 $due_html = '<strong>'.__('lang_v1.purchase').':</strong> <span class="payment_due" data-orig-value="'.$due.'">'.$this->transactionUtil->num_f($due, true).'</span>';
    //                 if (! empty($row->return_exists)) {
    //                     $return_due = $row->amount_return - $row->return_paid;
    //                     $due_html .= '<br><strong>'.__('lang_v1.purchase_return').':</strong> <a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'show'], [$row->return_transaction_id]).'" class="view_purchase_return_payment_modal"><span class="purchase_return" data-orig-value="'.$return_due.'">'.$this->transactionUtil->num_f($return_due, true).'</span></a>';
    //                 }
    //                 return $due_html;
    //             })
    //             ->setRowAttr([
    //                 'data-href' => function ($row) {
    //                     if (auth()->user()->can('purchase.view')) {
    //                         return  action([\App\Http\Controllers\PurchaseController::class, 'show'], [$row->id]);
    //                     } else {
    //                         return '';
    //                     }
    //                 }, ])
    //             ->rawColumns(['brokername','final_total', 'action', 'payment_due', 'payment_status', 'status', 'ref_no', 'name','city','received_quantity'])
    //             ->make(true);
    //     }
    //     $business_locations = BusinessLocation::forDropdown($business_id);
    //     $suppliers = Contact::suppliersDropdown($business_id, false);
    //     $orderStatuses = $this->productUtil->orderStatuses();
    //     return view('purchase.index')
    //         ->with(compact('business_locations', 'suppliers', 'orderStatuses'));
    // }
    public function index()
    {
        // dd(auth()->user()->can('show_purchase_price'));
        if (!auth()->user()->can('purchase.view') && !auth()->user()->can('purchase.create') && !auth()->user()->can('view_own_purchase')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = request()->session()->get('user.business_id');
        $is_admin = $this->businessUtil->is_admin(auth()->user(), $business_id);

        if (request()->ajax()) {
            $purchases = $this->transactionUtil->getListPurchases($business_id);

            $permitted_locations = auth()->user()->permitted_locations();
            if ($permitted_locations != 'all') {
                $purchases->whereIn('transactions.location_id', $permitted_locations);
            }

            if (!empty(request()->supplier_id)) {
                $purchases->where('contacts.id', request()->supplier_id);
            }
            if (!empty(request()->location_id)) {
                $purchases->where('transactions.location_id', request()->location_id);
            }
            if (!empty(request()->input('payment_status')) && request()->input('payment_status') != 'overdue') {
                $purchases->where('transactions.payment_status', request()->input('payment_status'));
            } elseif (request()->input('payment_status') == 'overdue') {
                $purchases
                    ->whereIn('transactions.payment_status', ['due', 'partial'])
                    ->whereNotNull('transactions.pay_term_number')
                    ->whereNotNull('transactions.pay_term_type')
                    ->whereRaw("IF(transactions.pay_term_type='days', DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number DAY) < CURDATE(), DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number MONTH) < CURDATE())");
            }

            if (!empty(request()->status)) {
                $purchases->where('transactions.status', request()->status);
            }

            if (!empty(request()->start_date) && !empty(request()->end_date)) {
                $start = request()->start_date;
                $end = request()->end_date;
                $purchases->whereDate('transactions.transaction_date', '>=', $start)
                    ->whereDate('transactions.transaction_date', '<=', $end);
            }

            if (!$is_admin && auth()->user()->can('purchase.show_only_today_purchase')) {
                $purchases->whereDate('transactions.transaction_date', Carbon::today());
            }

            if (!auth()->user()->can('purchase.view') && auth()->user()->can('view_own_purchase')) {
                $purchases->where('transactions.created_by', request()->session()->get('user.id'));
            }

            return Datatables::of($purchases)
              ->filterColumn('company_name', function ($query, $keyword) {
                    $query->where('contacts.supplier_business_name', 'like', "%{$keyword}%");
                })
                ->filterColumn('brokername', function ($query, $keyword) {
                    $query->where('brokers.name', 'like', "%{$keyword}%");
                })
                ->addColumn('action', function ($row): string {
                    $html = '<div class="btn-group">
                            <button type="button" class="btn-modal tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-info tw-w-max dropdown-toggle" 
                                data-toggle="dropdown" aria-expanded="false">'
                        . __('messages.actions')
                        . '<span class="caret"></span><span class="sr-only">Toggle Dropdown
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-left" role="menu">';
                    if (auth()->user()->can('purchase.view')) {
                        $html .= '<li><a href="#" data-href="' . action([\App\Http\Controllers\PurchaseController::class, 'show'], [$row->id]) . '" class="btn-modal" data-container=".view_modal"><i class="fas fa-eye" aria-hidden="true"></i>' . __('messages.view') . '</a></li>';
                    }
                    if (auth()->user()->can('purchase.update') || auth()->user()->can('purchase.update_status')) {
                        $html .= '<li><a href="#" data-purchase_id="' . $row->id
                            . '" data-status="' . $row->status . '" class="update_status"><i class="fas fa-edit" aria-hidden="true" ></i>' . __('lang_v1.update_status') . '</a></li>';
                    }
                    if (auth()->user()->can('purchase.show_print_option')) {
                        $html .= '<li><a href="#" class="print-invoice" data-href="' . action([\App\Http\Controllers\PurchaseController::class, 'printInvoice'], [$row->id]) . '"><i class="fas fa-print" aria-hidden="true"></i>' . __('messages.print') . '</a></li>';
                    }
                    if (auth()->user()->can('purchase.update')) {
                        $html .= '<li><a href="' . action([\App\Http\Controllers\PurchaseController::class, 'edit'], [$row->id]) . '"><i class="fas fa-edit"></i>' . __('messages.edit') . '</a></li>';
                    }
                    if (auth()->user()->can('purchase.delete')) {
                        $html .= '<li><a href="' . action([\App\Http\Controllers\PurchaseController::class, 'destroy'], [$row->id]) . '" class="delete-purchase"><i class="fas fa-trash"></i>' . __('messages.delete') . '</a></li>';
                    }

                    // $html .= '<li><a href="'.action([\App\Http\Controllers\LabelsController::class, 'show']).'?purchase_id='.$row->id.'" data-toggle="tooltip" title="'.__('lang_v1.label_help').'"><i class="fas fa-barcode"></i>'.__('barcode.labels').'</a></li>';

                    if (auth()->user()->can('purchase.view') && !empty($row->document)) {
                        $document_name = !empty(explode('_', $row->document, 2)[1]) ? explode('_', $row->document, 2)[1] : $row->document;
                        $html .= '<li><a href="' . url('uploads/documents/' . $row->document) . '" download="' . $document_name . '"><i class="fas fa-download" aria-hidden="true"></i>' . __('purchase.download_document') . '</a></li>';
                        if (isFileImage($document_name)) {
                            $html .= '<li><a href="#" data-href="' . url('uploads/documents/' . $row->document) . '" class="view_uploaded_document"><i class="fas fa-image" aria-hidden="true"></i>' . __('lang_v1.view_document') . '</a></li>';
                        }
                    }

                    if (auth()->user()->can('purchase.payments') ||
                            auth()->user()->can('edit_purchase_payment') ||
                            auth()->user()->can('delete_purchase_payment')) {
                        $html .= '<li class="divider"></li>';
                        if ($row->payment_status != 'paid') {
                            $html .= '<li><a href="' . action([\App\Http\Controllers\TransactionPaymentController::class, 'addPayment'], [$row->id]) . '" class="add_payment_modal"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>' . __('purchase.add_payment') . '</a></li>';
                        }

                        $html .= '<li><a href="' . action([\App\Http\Controllers\TransactionPaymentController::class, 'show'], [$row->id])
                            . '" class="view_payment_modal"><i class="fas fa-money-bill-alt" aria-hidden="true" ></i>' . __('purchase.view_payments') . '</a></li>';
                    }

                    if (auth()->user()->can('purchase.update')) {
                        $html .= '<li><a href="' . action([\App\Http\Controllers\PurchaseReturnController::class, 'add'], [$row->id])
                            . '"><i class="fas fa-undo" aria-hidden="true" ></i>' . __('lang_v1.purchase_return') . '</a></li>';
                    }

                    // if (auth()->user()->can('purchase.update') || auth()->user()->can('purchase.update_status')) {
                    //     $html .= '<li><a href="#" data-purchase_id="'.$row->id.
                    //     '" data-status="'.$row->status.'" class="update_status"><i class="fas fa-edit" aria-hidden="true" ></i>'.__('lang_v1.update_status').'</a></li>';
                    // }

                    // if ($row->status == 'ordered') {
                    //     $html .= '<li><a href="#" data-href="'.action([\App\Http\Controllers\NotificationController::class, 'getTemplate'], ['transaction_id' => $row->id, 'template_for' => 'new_order']).'" class="btn-modal" data-container=".view_modal"><i class="fas fa-envelope" aria-hidden="true"></i> '.__('lang_v1.new_order_notification').'</a></li>';
                    // } elseif ($row->status == 'received') {
                    //     $html .= '<li><a href="#" data-href="'.action([\App\Http\Controllers\NotificationController::class, 'getTemplate'], ['transaction_id' => $row->id, 'template_for' => 'items_received']).'" class="btn-modal" data-container=".view_modal"><i class="fas fa-envelope" aria-hidden="true"></i> '.__('lang_v1.item_received_notification').'</a></li>';
                    // } elseif ($row->status == 'pending') {
                    //     $html .= '<li><a href="#" data-href="'.action([\App\Http\Controllers\NotificationController::class, 'getTemplate'], ['transaction_id' => $row->id, 'template_for' => 'items_pending']).'" class="btn-modal" data-container=".view_modal"><i class="fas fa-envelope" aria-hidden="true"></i> '.__('lang_v1.item_pending_notification').'</a></li>';
                    // }

                    $html .= '</ul></div>';

                    return $html;
                })
                ->addColumn('final_total', function ($row) {
                    if (auth()->user()->can('show_purchase_price')) {
                        $rounded_total = round((float) $row->final_total);
                        $formatted_total = $this->transactionUtil->num_round_f($rounded_total, false);
                        return '<span class="final_total" data-orig-value="' . $rounded_total . '">' . $formatted_total . '</span>';
                    }
                    return '<span class="badge badge-warning" style="font-weight: bold;">
                                        Not Available
                                    </span>';  // Return an empty string or a placeholder for non-admin users
                })
                ->removeColumn('id')
                ->editColumn('ref_no', function ($row) {
                    return !empty($row->return_exists) ? $row->ref_no . ' <small class="label bg-red label-round no-print" title="' . __('lang_v1.some_qty_returned') . '"><i class="fas fa-undo"></i></small>' : $row->ref_no;
                })
                // ->editColumn(
                //     'final_total',
                //     '<span class="final_total" data-orig-value="{{$final_total}}">@format_currency($final_total)</span>'
                // )
                ->editColumn('transaction_date', '{{@format_datetime($transaction_date)}}')
                // ->editColumn('name', '@if(!empty($supplier_business_name)) {{$supplier_business_name}}, <br> @endif {{$name}}')
                ->editColumn('city', function ($row) {
                    return '<span style="text-transform: uppercase;">' . $row->city . '</span>';
                })
                // shiv modifications
                ->editColumn('received_quantity', function ($row) {
                    return '<span style="text-transform: uppercase; text-align:center;">' . $row->received_quantity . '</span>';
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('total_quantity', function ($row) {
                    return $row->total_quantity;
                })
                ->editColumn('due_quantity', function ($row) {
                    return $row->due_quantity;
                })
                ->editColumn('brokername', function ($row) {
                    return !empty($row->brokername) ? $row->brokername : '--';
                })
                ->editColumn('company_name', function ($row) {
                    return !empty($row->company_name) ? $row->company_name : '--';
                })
                ->editColumn(
                    'status',
                    '<a href="#" @if(auth()->user()->can("purchase.update") || auth()->user()->can("purchase.update_status")) class="update_status no-print" data-purchase_id="{{$id}}" data-status="{{$status}}" @endif><span class="label @transaction_status($status) status-label" data-status-name="{{__(\'lang_v1.\' . $status)}}" data-orig-value="{{$status}}">{{__(\'lang_v1.\' . $status)}}
                        </span></a>'
                )
                ->editColumn(
                    'payment_status',
                    function ($row) {
                        $payment_status = Transaction::getPaymentStatus($row);

                        return (string) view('sell.partials.payment_status', ['payment_status' => $payment_status, 'id' => $row->id, 'for_purchase' => true]);
                    }
                )
                ->addColumn('payment_due', function ($row) {
                    if (auth()->user()->can('show_purchase_price')) {
                        $due = $row->final_total - $row->amount_paid;
                        $due_html = '<strong>' . __('lang_v1.purchase') . ':</strong> <span class="payment_due" data-orig-value="' . $due . '">' . $this->transactionUtil->num_f($due, true) . '</span>';

                        if (!empty($row->return_exists)) {
                            $return_due = $row->amount_return - $row->return_paid;
                            $due_html .= '<br><strong>' . __('lang_v1.purchase_return') . ':</strong> <a href="' . action([\App\Http\Controllers\TransactionPaymentController::class, 'show'], [$row->return_transaction_id]) . '" class="view_purchase_return_payment_modal"><span class="purchase_return" data-orig-value="' . $return_due . '">' . $this->transactionUtil->num_f($return_due, true) . '</span></a>';
                        }
                    } else {
                        $due_html = '<span class="badge badge-warning" style="font-weight: bold;">
                                       permission not<br> granted
                                    </span>';
                    }
                    return $due_html;
                })
                ->setRowAttr([
                    'data-href' => function ($row) {
                        if (auth()->user()->can('purchase.view')) {
                            return action([\App\Http\Controllers\PurchaseController::class, 'show'], [$row->id]);
                        } else {
                            return '';
                        }
                    },
                ])
                ->rawColumns(['company_name', 'brokername', 'final_total', 'action', 'payment_due', 'payment_status', 'status', 'ref_no', 'name', 'city', 'received_quantity'])
                ->make(true);
        }

        $business_locations = BusinessLocation::forDropdown($business_id);
        $suppliers = Contact::suppliersDropdown($business_id, false);
        $orderStatuses = $this->productUtil->orderStatuses();

        return view('purchase.index')
            ->with(compact('business_locations', 'suppliers', 'orderStatuses'));
    }

    public function purchase_pdf()
    {
        $business_id = request()->session()->get('user.business_id');
        $purchases = $this->transactionUtil->getListPurchases($business_id);

        $permitted_locations = auth()->user()->permitted_locations();
        if ($permitted_locations != 'all') {
            $purchases->whereIn('transactions.location_id', $permitted_locations);
        }

        if (!empty(request()->supplier_id)) {
            $purchases->where('contacts.id', request()->supplier_id);
        }
        if (!empty(request()->location_id)) {
            $purchases->where('transactions.location_id', request()->location_id);
        }
        if (!empty(request()->input('payment_status')) && request()->input('payment_status') != 'overdue') {
            $purchases->where('transactions.payment_status', request()->input('payment_status'));
        } elseif (request()->input('payment_status') == 'overdue') {
            $purchases
                ->whereIn('transactions.payment_status', ['due', 'partial'])
                ->whereNotNull('transactions.pay_term_number')
                ->whereNotNull('transactions.pay_term_type')
                ->whereRaw("IF(transactions.pay_term_type='days', DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number DAY) < CURDATE(), DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number MONTH) < CURDATE())");
        }

        if (!empty(request()->status)) {
            $purchases->where('transactions.status', request()->status);
        }

        if (!empty(request()->start_date) && !empty(request()->end_date)) {
            $start = request()->start_date;
            $end = request()->end_date;
            $purchases->whereDate('transactions.transaction_date', '>=', $start)
                ->whereDate('transactions.transaction_date', '<=', $end);
        }

        if (!auth()->user()->can('purchase.view') && auth()->user()->can('view_own_purchase')) {
            $purchases->where('transactions.created_by', request()->session()->get('user.id'));
        }
        $purchases = $purchases->get();  // ✅ Fetch results as a collection

        // Process each purchase for ref_no
        foreach ($purchases as $purchase) {
            $purchase->ref_no = !empty($purchase->return_exists)
                ? $purchase->ref_no . ' <small class="label bg-red label-round no-print" title="' . __('lang_v1.some_qty_returned') . '"><i class="fas fa-undo"></i></small>'
                : $purchase->ref_no;
            $payment_status = Transaction::getPaymentStatus($purchase);
            $purchase->payment_status = $payment_status;
            $due = $purchase->final_total - $purchase->amount_paid;
            $due_html = '<strong>' . __('lang_v1.purchase') . ':</strong> <span class="payment_due" data-orig-value="' . $due . '">' . $this->transactionUtil->num_f($due, true) . '</span>';

            if (!empty($row->return_exists)) {
                $return_due = $purchase->amount_return - $purchase->return_paid;
                $due_html .= '<br><strong>' . __('lang_v1.purchase_return') . ':</strong> <a href="' . action([\App\Http\Controllers\TransactionPaymentController::class, 'show'], [$purchase->return_transaction_id]) . '" class="view_purchase_return_payment_modal"><span class="purchase_return" data-orig-value="' . $return_due . '">' . $this->transactionUtil->num_f($return_due, true) . '</span></a>';
            }
            $purchase->payment_due = $due_html;
        }

        $pdf = PDF::loadView('purchase.purchase_pdf', compact('purchases'))
            ->setPaper('A4', 'portrait')  // Ensures the correct page size
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'isRemoteEnabled' => true  // Ensures images and CSS load properly
            ]);;

        // Download the PDF file
        return $pdf->stream('purchase_' . $purchase->id . '.pdf');
        // return view('purchase.purchase_pdf',compact('purchases'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function create()
    // {
    //     if (! auth()->user()->can('purchase.create')) {
    //         abort(403, 'Unauthorized action.');
    //     }
    //     $business_id = request()->session()->get('user.business_id');
    //     //Check if subscribed or not
    //     if (! $this->moduleUtil->isSubscribed($business_id)) {
    //         return $this->moduleUtil->expiredResponse();
    //     }
    //     $taxes = TaxRate::where('business_id', $business_id)
    //                     ->ExcludeForTaxGroup()
    //                     ->get();
    //     $orderStatuses = $this->productUtil->orderStatuses();
    //     $business_locations = BusinessLocation::forDropdown($business_id, false, true);
    //     $bl_attributes = $business_locations['attributes'];
    //     $business_locations = $business_locations['locations'];
    //     $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);
    //     $default_purchase_status = null;
    //     if (request()->session()->get('business.enable_purchase_status') != 1) {
    //         $default_purchase_status = 'received';
    //     }
    //     $types = [];
    //     if (auth()->user()->can('supplier.create')) {
    //         $types['supplier'] = __('report.supplier');
    //     }
    //     if (auth()->user()->can('customer.create')) {
    //         $types['customer'] = __('report.customer');
    //     }
    //     if (auth()->user()->can('supplier.create') && auth()->user()->can('customer.create')) {
    //         $types['both'] = __('lang_v1.both_supplier_customer');
    //     }
    //     $customer_groups = CustomerGroup::forDropdown($business_id);
    //     $business_details = $this->businessUtil->getDetails($business_id);
    //     $shortcuts = json_decode($business_details->keyboard_shortcuts, true);
    //     $payment_line = $this->dummyPaymentLine;
    //     $payment_types = $this->productUtil->payment_types(null, true, $business_id);
    //     //Accounts
    //     $accounts = $this->moduleUtil->accountsDropdown($business_id, true);
    //     $common_settings = ! empty(session('business.common_settings')) ? session('business.common_settings') : [];
    //     return view('purchase.create')
    //         ->with(compact('taxes', 'orderStatuses', 'business_locations', 'currency_details', 'default_purchase_status', 'customer_groups', 'types', 'shortcuts', 'payment_line', 'payment_types', 'accounts', 'bl_attributes', 'common_settings'));
    // }
    // /**
    //  * Store a newly created resource in storage.
    //  *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @return \Illuminate\Http\Response
    //  */
    // public function store(Request $request)
    // {
    //     // dd($request->all());
    //     if (! auth()->user()->can('purchase.create')) {
    //         abort(403, 'Unauthorized action.');
    //     }
    //     // dd('Purchase store data : ',$request->all());
    //     try {
    //         $business_id = $request->session()->get('user.business_id');
    //         //Check if subscribed or not
    //         if (! $this->moduleUtil->isSubscribed($business_id)) {
    //             return $this->moduleUtil->expiredResponse(action([\App\Http\Controllers\PurchaseController::class, 'index']));
    //         }
    //         $transaction_data = $request->only(['ref_no','status', 'contact_id', 'transaction_date', 'total_before_tax', 'location_id', 'discount_type', 'discount_amount',
    //          'tax_id', 'tax_amount', 'shipping_details', 'shipping_charges', 'final_total', 'additional_notes', 'exchange_rate', 'pay_term_number', 'pay_term_type',
    //          'purchase_order_ids','sub_type','broker_id','quality_checks','payment_conditions_checks','delivery_checks',
    //          'is_quality_check','is_delivery_check','is_payment_check','bag_type','company_name'
    //         ]);
    //         $exchange_rate = $transaction_data['exchange_rate'];
    //         //Reverse exchange rate and save it.
    //         //$transaction_data['exchange_rate'] = $transaction_data['exchange_rate'];
    //         //TODO: Check for "Undefined index: total_before_tax" issue
    //         //Adding temporary fix by validating
    //         $request->validate([
    //             'status' => 'required',
    //             'contact_id' => 'required',
    //             'transaction_date' => 'required',
    //             'total_before_tax' => 'required',
    //             'location_id' => 'required',
    //             'final_total' => 'required',
    //             'document' => 'file|max:'.(config('constants.document_size_limit') / 1000),
    //         ]);
    //         $user_id = $request->session()->get('user.id');
    //         $enable_product_editing = $request->session()->get('business.enable_editing_product_from_purchase');
    //         //Update business exchange rate.
    //         Business::update_business($business_id, ['p_exchange_rate' => ($transaction_data['exchange_rate'])]);
    //         $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);
    //         //unformat input values
    //         $transaction_data['total_before_tax'] = $this->productUtil->num_uf($transaction_data['total_before_tax'], $currency_details) * $exchange_rate;
    //         // If discount type is fixed them multiply by exchange rate, else don't
    //         if(isset($transaction_data['discount_type'])){
    //         if ($transaction_data['discount_type'] == 'fixed') {
    //             $transaction_data['discount_amount'] = $this->productUtil->num_uf($transaction_data['discount_amount'], $currency_details) * $exchange_rate;
    //         } elseif ($transaction_data['discount_type'] == 'percentage') {
    //             $transaction_data['discount_amount'] = $this->productUtil->num_uf($transaction_data['discount_amount'], $currency_details);
    //         } else {
    //             $transaction_data['discount_amount'] = 0;
    //         }
    //             }
    //             if(isset($transaction_data['tax_amount'])){
    //                 $transaction_data['tax_amount'] = $this->productUtil->num_uf($transaction_data['tax_amount'], $currency_details) * $exchange_rate;
    //             }
    //             if(isset($transaction_data['shipping_charges'])){
    //                 $transaction_data['shipping_charges'] = $this->productUtil->num_uf($transaction_data['shipping_charges'], $currency_details) * $exchange_rate;
    //             }
    //         // $transaction_data['shipping_charges'] = $this->productUtil->num_uf($transaction_data['shipping_charges'], $currency_details) * $exchange_rate;
    //         $transaction_data['final_total'] = $this->productUtil->num_uf($transaction_data['final_total'], $currency_details) * $exchange_rate;
    //         $transaction_data['business_id'] = $business_id;
    //         $transaction_data['created_by'] = $user_id;
    //         $transaction_data['type'] = 'purchase';
    //         $transaction_data['payment_status'] = 'due';
    //         $transaction_data['transaction_date'] = $this->productUtil->uf_date($transaction_data['transaction_date'], true);
    //         $transaction_data['sub_type'] = $request->input('sub_type',null);
    //         $transaction_data['broker_id'] = $request->input('broker_id',null);
    //         $transaction_data['bag_type'] = $request->input('bag_type',null);
    //           $transaction_data['company_name'] = $request->input('company_name',null);
    //     //   shiv modification  delivery_term
    //         $transaction_data['delivery_term'] = $request->input('delivery_term',null);
    //         // $transaction_data['status'] = 'ordered';
    //         //upload document
    //         $transaction_data['document'] = $this->transactionUtil->uploadFile($request, 'document', 'documents');
    //         $transaction_data['custom_field_1'] = $request->input('custom_field_1', null);
    //         $transaction_data['custom_field_2'] = $request->input('custom_field_2', null);
    //         $transaction_data['custom_field_3'] = $request->input('custom_field_3', null);
    //         $transaction_data['custom_field_4'] = $request->input('custom_field_4', null);
    //         $transaction_data['shipping_custom_field_1'] = $request->input('shipping_custom_field_1', null);
    //         $transaction_data['shipping_custom_field_2'] = $request->input('shipping_custom_field_2', null);
    //         $transaction_data['shipping_custom_field_3'] = $request->input('shipping_custom_field_3', null);
    //         $transaction_data['shipping_custom_field_4'] = $request->input('shipping_custom_field_4', null);
    //         $transaction_data['shipping_custom_field_5'] = $request->input('shipping_custom_field_5', null);
    //         if ($request->input('additional_expense_value_1') != '') {
    //             $transaction_data['additional_expense_key_1'] = $request->input('additional_expense_key_1');
    //             $transaction_data['additional_expense_value_1'] = $this->productUtil->num_uf($request->input('additional_expense_value_1'), $currency_details) * $exchange_rate;
    //         }
    //         if ($request->input('additional_expense_value_2') != '') {
    //             $transaction_data['additional_expense_key_2'] = $request->input('additional_expense_key_2');
    //             $transaction_data['additional_expense_value_2'] = $this->productUtil->num_uf($request->input('additional_expense_value_2'), $currency_details) * $exchange_rate;
    //         }
    //         if ($request->input('additional_expense_value_3') != '') {
    //             $transaction_data['additional_expense_key_3'] = $request->input('additional_expense_key_3');
    //             $transaction_data['additional_expense_value_3'] = $this->productUtil->num_uf($request->input('additional_expense_value_3'), $currency_details) * $exchange_rate;
    //         }
    //         if ($request->input('additional_expense_value_4') != '') {
    //             $transaction_data['additional_expense_key_4'] = $request->input('additional_expense_key_4');
    //             $transaction_data['additional_expense_value_4'] = $this->productUtil->num_uf($request->input('additional_expense_value_4'), $currency_details) * $exchange_rate;
    //         }
    //         DB::beginTransaction();
    //         //Update reference count
    //         $ref_count = $this->productUtil->setAndGetReferenceCount($transaction_data['type']);
    //         //Generate reference number
    //         if (empty($transaction_data['ref_no'])) {
    //             $transaction_data['ref_no'] = $this->productUtil->generateReferenceNumber($transaction_data['type'], $ref_count);
    //         }
    //         $transaction = Transaction::create($transaction_data);
    //         //shiv mod----------------
    //         // $purchase_lines = [];
    //         // $purchases = $request->input('purchases');
    //         $delivery_term = $request->input('delivery_term'); // Get delivery term from request
    //             //   $gst = $request->input('gst_percent');
    //             // $igst = $request->input('igst_percent');
    //             // $cgst = $request->input('cgst_percent');
    //              $tax_type = $request->input('tax_type');
    //             $purchases = $request->input('purchases', []);
    //             foreach ($purchases as &$purchase) {  // Loop through each purchase line
    //                 $purchase['delivery_term'] = $delivery_term; // Add delivery term to each purchase line
    //                 //   $purchase['gst'] = $gst;
    //                 // $purchase['cgst'] = $cgst;
    //                 // $purchase['igst'] = $igst;
    //                  $purchase['tax_type'] = $tax_type;
    //             }
    //             unset($purchase); // Unset reference to avoid accidental modifications
    //         $this->productUtil->createOrUpdatePurchaseLines($transaction, $purchases, $currency_details, $enable_product_editing);
    //         //Add Purchase payments
    //         $this->transactionUtil->createOrUpdatePaymentLines($transaction, $request->input('payment'));
    //         //update payment status
    //         $this->transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);
    //         if (! empty($transaction->purchase_order_ids)) {
    //             $this->transactionUtil->updatePurchaseOrderStatus($transaction->purchase_order_ids);
    //         }
    //         //Adjust stock over selling if found
    //         $this->productUtil->adjustStockOverSelling($transaction);
    //         $this->transactionUtil->activityLog($transaction, 'added');
    //         PurchaseCreatedOrModified::dispatch($transaction);
    //         DB::commit();
    //         $output = ['success' => 1,
    //             'msg' => __('purchase.purchase_add_success'),
    //         ];
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());
    //         $output = ['success' => 0,
    //             'msg' => __('messages.something_went_wrong'),
    //         ];
    //     }
    //     return redirect('purchases')->with('status', $output);
    // }
    public function create()
    {
        if (!auth()->user()->can('purchase.create')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        // Check if subscribed or not
        if (!$this->moduleUtil->isSubscribed($business_id)) {
            return $this->moduleUtil->expiredResponse();
        }

        $taxes = TaxRate::where('business_id', $business_id)
            ->ExcludeForTaxGroup()
            ->get();
        $orderStatuses = $this->productUtil->orderStatuses();
        $business_locations = BusinessLocation::forDropdown($business_id, false, true);
        $bl_attributes = $business_locations['attributes'];
        $business_locations = $business_locations['locations'];

        $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

        $types = [];
        if (auth()->user()->can('supplier.create')) {
            $types['supplier'] = __('report.supplier');
        }
        if (auth()->user()->can('customer.create')) {
            $types['customer'] = __('report.customer');
        }
        if (auth()->user()->can('supplier.create') && auth()->user()->can('customer.create')) {
            $types['both'] = __('lang_v1.both_supplier_customer');
        }
        $customer_groups = CustomerGroup::forDropdown($business_id);

        $business_details = $this->businessUtil->getDetails($business_id);
        $shortcuts = json_decode($business_details->keyboard_shortcuts, true);

        $payment_line = $this->dummyPaymentLine;
        $payment_types = $this->productUtil->payment_types(null, true, $business_id);

        // Accounts
        $accounts = $this->moduleUtil->accountsDropdown($business_id, true);

        $common_settings = !empty(session('business.common_settings')) ? session('business.common_settings') : [];

        return view('purchase.create')
            ->with(compact('taxes', 'orderStatuses', 'business_locations', 'currency_details', 'customer_groups', 'types', 'shortcuts', 'payment_line', 'payment_types', 'accounts', 'bl_attributes', 'common_settings'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        if (!auth()->user()->can('purchase.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = $request->session()->get('user.business_id');

            if (!$this->moduleUtil->isSubscribed($business_id)) {
                return $this->moduleUtil->expiredResponse(action([\App\Http\Controllers\PurchaseController::class, 'index']));
            }

            $transaction_data = $request->only([
                'ref_no', 'contact_id', 'transaction_date', 'total_before_tax',
                'location_id', 'discount_type', 'discount_amount', 'tax_id', 'tax_amount',
                'shipping_details', 'shipping_charges', 'final_total', 'additional_notes',
                'exchange_rate', 'pay_term_number', 'pay_term_type', 'purchase_order_ids',
                'sub_type', 'broker_id', 'quality_checks', 'payment_conditions_checks',
                'delivery_checks', 'is_quality_check', 'is_delivery_check', 'is_payment_check',
                'bag_type', 'company_name', 'delivery_term', 'status'
            ]);

            $request->validate([
                'contact_id' => 'required',
                'transaction_date' => 'required',
                'location_id' => 'required',
                'final_total' => 'required',
                'document' => 'file|max:' . (config('constants.document_size_limit') / 1000),
            ]);

            $user_id = $request->session()->get('user.id');
            $enable_product_editing = $request->session()->get('business.enable_editing_product_from_purchase');

            $exchange_rate = $transaction_data['exchange_rate'];
            Business::update_business($business_id, ['p_exchange_rate' => $exchange_rate]);
            $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

            // Format amounts (round whole-rupee totals at save time)
            $transaction_data['total_before_tax'] = round((float) ($this->productUtil->num_uf($transaction_data['total_before_tax'], $currency_details) * $exchange_rate));
            $transaction_data['final_total'] = round((float) ($this->productUtil->num_uf($transaction_data['final_total'], $currency_details) * $exchange_rate));

            // Set transaction data
            $transaction_data['business_id'] = $business_id;
            $transaction_data['created_by'] = $user_id;
            $transaction_data['type'] = 'purchase';
            // $transaction_data['status'] = 'received'; // Force status to received for immediate stock update
            $transaction_data['payment_status'] = 'due';
            $transaction_data['transaction_date'] = $this->productUtil->uf_date($transaction_data['transaction_date'], true);
            $transaction_data['document'] = $this->transactionUtil->uploadFile($request, 'document', 'documents');

            // Handle custom fields
            for ($i = 1; $i <= 4; $i++) {
                $transaction_data['custom_field_' . $i] = $request->input('custom_field_' . $i, null);
                $transaction_data['shipping_custom_field_' . $i] = $request->input('shipping_custom_field_' . $i, null);
            }
            $transaction_data['shipping_custom_field_5'] = $request->input('shipping_custom_field_5', null);

            // Handle additional expenses
            for ($i = 1; $i <= 4; $i++) {
                if ($request->input('additional_expense_value_' . $i) != '') {
                    $transaction_data['additional_expense_key_' . $i] = $request->input('additional_expense_key_' . $i);
                    $transaction_data['additional_expense_value_' . $i] = round((float) ($this->productUtil->num_uf(
                        $request->input('additional_expense_value_' . $i),
                        $currency_details
                    ) * $exchange_rate));
                }
            }

            DB::beginTransaction();

            // Prepare purchase lines
            $purchases = $request->input('purchases', []);

            // Calculate broker commission only when sub_type is 'broker'
            $transaction_data['broker_commission_amount'] = 0;
            if (($transaction_data['sub_type'] ?? null) !== 'broker') {
                $transaction_data['broker_id'] = null;
            } elseif (!empty($transaction_data['broker_id'])) {
                $broker = \App\Broker::where('business_id', $business_id)->find($transaction_data['broker_id']);
                if ($broker && $broker->brokerage_per_ton > 0) {
                    $total_received_qty = 0;
                    if (!empty($purchases)) {
                        foreach ($purchases as $purchase) {
                            $total_received_qty += $this->productUtil->num_uf($purchase['quantity']);
                        }
                    }
                    $transaction_data['broker_commission_amount'] = round(($total_received_qty / 1000) * $broker->brokerage_per_ton);
                }
            }

            // Server-side duplicate ref_no check for same supplier
            if (!empty($transaction_data['ref_no'])) {
                $dupRef = Transaction::where('business_id', $business_id)
                    ->where('contact_id', $transaction_data['contact_id'])
                    ->where('ref_no', trim((string) $transaction_data['ref_no']))
                    ->exists();
                if ($dupRef) {
                    DB::rollBack();
                    return redirect()->back()->withInput()->with('status', [
                        'success' => 0,
                        'msg' => __('lang_v1.ref_no_already_exists'),
                    ]);
                }
            }

            // Generate reference number
            $ref_count = $this->productUtil->setAndGetReferenceCount('purchase');
            if (empty($transaction_data['ref_no'])) {
                $transaction_data['ref_no'] = $this->productUtil->generateReferenceNumber('purchase', $ref_count);
            }

            // Create transaction
            $transaction = Transaction::create($transaction_data);

            // Prepare and create purchase lines
            foreach ($purchases as &$purchase) {
                $purchase['delivery_term'] = $request->input('delivery_term');
                $purchase['tax_type'] = $request->input('tax_type');
            }

            // This will automatically update stock since status is 'received'
            $this->productUtil->createOrUpdatePurchaseLines($transaction, $purchases, $currency_details, $enable_product_editing);

            // Handle payments
            $this->transactionUtil->createOrUpdatePaymentLines($transaction, $request->input('payment'));
            $this->transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);

            // Update purchase order status if needed
            if (!empty($transaction->purchase_order_ids)) {
                $this->transactionUtil->updatePurchaseOrderStatus($transaction->purchase_order_ids);
            }

            // Adjust stock for overselling
            $this->productUtil->adjustStockOverSelling($transaction);

            // Log activity
            $this->transactionUtil->activityLog($transaction, 'added');
            PurchaseCreatedOrModified::dispatch($transaction);

            DB::commit();

            $output = ['success' => 1, 'msg' => __('purchase.purchase_add_success')];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
            $output = ['success' => 0, 'msg' => __('messages.something_went_wrong')];
        }

        return redirect('purchases')->with('status', $output);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // if (!auth()->user()->can('purchase.view')) {
        //     abort(403, 'Unauthorized action.');
        // }

        $business_id = request()->session()->get('user.business_id');
        $taxes = TaxRate::where('business_id', $business_id)
            ->pluck('name', 'id');
        $purchase = Transaction::where('business_id', $business_id)
            ->where('id', $id)
            ->with(
                'contact',
                'purchase_lines',
                'purchase_lines.product',
                'purchase_lines.product.unit',
                'purchase_lines.product.second_unit',
                'purchase_lines.variations',
                'purchase_lines.variations.product_variation',
                'purchase_lines.sub_unit',
                'location',
                'payment_lines',
                'tax',
                'broker'
            )
            ->firstOrFail();

        foreach ($purchase->purchase_lines as $key => $value) {
            if (!empty($value->sub_unit_id)) {
                $formated_purchase_line = $this->productUtil->changePurchaseLineUnit($value, $business_id);
                $purchase->purchase_lines[$key] = $formated_purchase_line;
            }
        }

        $payment_methods = $this->productUtil->payment_types($purchase->location_id, true);

        $purchase_taxes = [];
        if (!empty($purchase->tax)) {
            if ($purchase->tax->is_tax_group) {
                $purchase_taxes = $this->transactionUtil->sumGroupTaxDetails($this->transactionUtil->groupTaxDetails($purchase->tax, $purchase->tax_amount));
            } else {
                $purchase_taxes[$purchase->tax->name] = $purchase->tax_amount;
            }
        }

        // Purchase orders
        $purchase_order_nos = '';
        $purchase_order_dates = '';
        if (!empty($purchase->purchase_order_ids)) {
            $purchase_orders = Transaction::find($purchase->purchase_order_ids);

            $purchase_order_nos = implode(', ', $purchase_orders->pluck('ref_no')->toArray());
            $order_dates = [];
            foreach ($purchase_orders as $purchase_order) {
                $order_dates[] = $this->transactionUtil->format_date($purchase_order->transaction_date, true);
            }
            $purchase_order_dates = implode(', ', $order_dates);
        }

        $activities = Activity::forSubject($purchase)
            ->with(['causer', 'subject'])
            ->latest()
            ->get();

        $statuses = $this->productUtil->orderStatuses();

        $total_ordered_qty = (float) $purchase->purchase_lines->sum('quantity');
        $total_final_grn_qty = (float) DB::table('g_r_n_s')
            ->where('purchase_id', $purchase->id)
            ->where('is_draft', 0)
            ->sum('received_quantity');
        $remaining_grn_qty = max(0, $total_ordered_qty - $total_final_grn_qty);

        return view('purchase.show')
            ->with(compact('taxes', 'purchase', 'payment_methods', 'purchase_taxes', 'activities', 'statuses', 'purchase_order_nos', 'purchase_order_dates', 'remaining_grn_qty'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('purchase.update')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        // Check if subscribed or not
        if (!$this->moduleUtil->isSubscribed($business_id)) {
            return $this->moduleUtil->expiredResponse(action([\App\Http\Controllers\PurchaseController::class, 'index']));
        }

        // //Check if the transaction can be edited or not.
        // $edit_days = request()->session()->get('business.transaction_edit_days');
        // if (! $this->transactionUtil->canBeEdited($id, $edit_days)) {
        //     return back()
        //         ->with('status', ['success' => 0,
        //             'msg' => __('messages.transaction_edit_not_allowed', ['days' => $edit_days]), ]);
        // }

        // Check if return exist then not allowed
        if ($this->transactionUtil->isReturnExist($id)) {
            return back()->with('status', [
                'success' => 0,
                'msg' => __('lang_v1.return_exist'),
            ]);
        }

        $business = Business::find($business_id);

        $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

        $taxes = TaxRate::where('business_id', $business_id)
            ->ExcludeForTaxGroup()
            ->get();
        $purchase = Transaction::where('business_id', $business_id)
            ->where('id', $id)
            ->with(
                'contact',
                'purchase_lines',
                'purchase_lines.product',
                'purchase_lines.product.unit',
                'purchase_lines.product.second_unit',
                // 'purchase_lines.product.unit.sub_units',
                'purchase_lines.variations',
                'purchase_lines.variations.product_variation',
                'location',
                'purchase_lines.sub_unit',
                'purchase_lines.purchase_order_line'
            )
            ->first();

        foreach ($purchase->purchase_lines as $key => $value) {
            if (!empty($value->sub_unit_id)) {
                $formated_purchase_line = $this->productUtil->changePurchaseLineUnit($value, $business_id);
                $purchase->purchase_lines[$key] = $formated_purchase_line;
            }
        }

        $orderStatuses = $this->productUtil->orderStatuses();

        $business_locations = BusinessLocation::forDropdown($business_id);

        $default_purchase_status = null;
        if (request()->session()->get('business.enable_purchase_status') != 1) {
            $default_purchase_status = 'received';
        }

        $types = [];
        if (auth()->user()->can('supplier.create')) {
            $types['supplier'] = __('report.supplier');
        }
        if (auth()->user()->can('customer.create')) {
            $types['customer'] = __('report.customer');
        }
        if (auth()->user()->can('supplier.create') && auth()->user()->can('customer.create')) {
            $types['both'] = __('lang_v1.both_supplier_customer');
        }
        $customer_groups = CustomerGroup::forDropdown($business_id);

        $business_details = $this->businessUtil->getDetails($business_id);
        $shortcuts = json_decode($business_details->keyboard_shortcuts, true);

        $common_settings = !empty(session('business.common_settings')) ? session('business.common_settings') : [];

        $purchase_orders = null;
        if (!empty($common_settings['enable_purchase_order'])) {
            $purchase_orders = Transaction::where('business_id', $business_id)
                ->where('type', 'purchase_order')
                ->where('contact_id', $purchase->contact_id)
                ->where(function ($q) use ($purchase) {
                    $q->where('status', '!=', 'completed');

                    if (!empty($purchase->purchase_order_ids)) {
                        $q->orWhereIn('id', $purchase->purchase_order_ids);
                    }
                })
                ->pluck('ref_no', 'id');
        }

        return view('purchase.edit')
            ->with(compact(
                'taxes',
                'purchase',
                'orderStatuses',
                'business_locations',
                'business',
                'currency_details',
                'default_purchase_status',
                'customer_groups',
                'types',
                'shortcuts',
                'purchase_orders',
                'common_settings'
            ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // dd($request);
        if (!auth()->user()->can('purchase.update')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $request->validate([
                'contact_id' => 'required',
                'transaction_date' => 'required',
                'final_total' => 'required',
            ]);

            $transaction = Transaction::findOrFail($id);

            // Validate document size
            $request->validate([
                'document' => 'file|max:' . (config('constants.document_size_limit') / 1000),
            ]);

            $request->validate([
                'contact_id' => 'required',
                'transaction_date' => 'required',
                'final_total' => 'required',
            ]);

            $transaction = Transaction::findOrFail($id);
            $before_status = $transaction->status;
            $business_id = request()->session()->get('user.business_id');
            $enable_product_editing = $request->session()->get('business.enable_editing_product_from_purchase');

            $transaction_before = $transaction->replicate();

            $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

            $update_data = $request->only(['ref_no', 'status', 'contact_id',
                'transaction_date', 'total_before_tax',
                'discount_type', 'discount_amount', 'tax_id',
                'tax_amount', 'shipping_details',
                'shipping_charges', 'final_total',
                'additional_notes', 'exchange_rate', 'pay_term_number', 'pay_term_type', 'purchase_order_ids',
                'sub_type', 'broker_id', 'quality_checks', 'payment_conditions_checks', 'delivery_checks',
                'is_quality_check', 'is_delivery_check', 'is_payment_check', 'bag_type', 'recieved_quantity_purchase']);

            $exchange_rate = $update_data['exchange_rate'];

            // Reverse exchage rate and save
            // $update_data['exchange_rate'] = number_format(1 / $update_data['exchange_rate'], 2);

            $update_data['transaction_date'] = $this->productUtil->uf_date($update_data['transaction_date'], true);

            // unformat input values
            $update_data['total_before_tax'] = $this->productUtil->num_uf($update_data['total_before_tax'], $currency_details) * $exchange_rate;
            $update_data['sub_type'] = $request->input('sub_type', null);
            $update_data['broker_id'] = $request->input('broker_id', null);
            // If discount type is fixed them multiply by exchange rate, else don't
            if (isset($update_data['discount_type'])) {
                if ($update_data['discount_type'] == 'fixed') {
                    $update_data['discount_amount'] = $this->productUtil->num_uf($update_data['discount_amount'], $currency_details) * $exchange_rate;
                } elseif ($update_data['discount_type'] == 'percentage') {
                    $update_data['discount_amount'] = $this->productUtil->num_uf($update_data['discount_amount'], $currency_details);
                } else {
                    $update_data['discount_amount'] = 0;
                }
            }
            if (isset($update_data['tax_amount'])) {
                $update_data['tax_amount'] = round((float) ($this->productUtil->num_uf($update_data['tax_amount'], $currency_details) * $exchange_rate));
            }
            if (isset($update_data['shipping_charges'])) {
                $update_data['shipping_charges'] = round((float) ($this->productUtil->num_uf($update_data['shipping_charges'], $currency_details) * $exchange_rate));
            }
            $update_data['final_total'] = round((float) ($this->productUtil->num_uf($update_data['final_total'], $currency_details) * $exchange_rate));
            // unformat input values ends

            $update_data['custom_field_1'] = $request->input('custom_field_1', null);
            $update_data['custom_field_2'] = $request->input('custom_field_2', null);
            $update_data['custom_field_3'] = $request->input('custom_field_3', null);
            $update_data['custom_field_4'] = $request->input('custom_field_4', null);

            $update_data['shipping_custom_field_1'] = $request->input('shipping_custom_field_1', null);
            $update_data['shipping_custom_field_2'] = $request->input('shipping_custom_field_2', null);
            $update_data['shipping_custom_field_3'] = $request->input('shipping_custom_field_3', null);
            $update_data['shipping_custom_field_4'] = $request->input('shipping_custom_field_4', null);
            $update_data['shipping_custom_field_5'] = $request->input('shipping_custom_field_5', null);

            // upload document
            $document_name = $this->transactionUtil->uploadFile($request, 'document', 'documents');
            if (!empty($document_name)) {
                $update_data['document'] = $document_name;
            }

            $purchase_order_ids = $transaction->purchase_order_ids ?? [];

            $update_data['additional_expense_key_1'] = $request->input('additional_expense_key_1');
            $update_data['additional_expense_key_2'] = $request->input('additional_expense_key_2');
            $update_data['additional_expense_key_3'] = $request->input('additional_expense_key_3');
            $update_data['additional_expense_key_4'] = $request->input('additional_expense_key_4');

            $update_data['additional_expense_value_1'] = $request->input('additional_expense_value_1') != '' ? round((float) ($this->productUtil->num_uf($request->input('additional_expense_value_1'), $currency_details) * $exchange_rate)) : 0;
            $update_data['additional_expense_value_2'] = $request->input('additional_expense_value_2') != '' ? round((float) ($this->productUtil->num_uf($request->input('additional_expense_value_2'), $currency_details) * $exchange_rate)) : 0;
            $update_data['additional_expense_value_3'] = $request->input('additional_expense_value_3') != '' ? round((float) ($this->productUtil->num_uf($request->input('additional_expense_value_3'), $currency_details) * $exchange_rate)) : 0;
            $update_data['additional_expense_value_4'] = $request->input('additional_expense_value_4') != '' ? round((float) ($this->productUtil->num_uf($request->input('additional_expense_value_4'), $currency_details) * $exchange_rate)) : 0;

            DB::beginTransaction();

            // update transaction
            // Calculate broker commission only when sub_type is 'broker'
            $update_data['broker_commission_amount'] = 0;
            if (($update_data['sub_type'] ?? null) !== 'broker') {
                $update_data['broker_id'] = null;
            } elseif (!empty($update_data['broker_id'])) {
                $broker = \App\Broker::where('business_id', $business_id)->find($update_data['broker_id']);
                if ($broker && $broker->brokerage_per_ton > 0) {
                    $total_received_qty = 0;
                    $purchases_input = $request->input('purchases');
                    if (!empty($purchases_input)) {
                        foreach ($purchases_input as $purchase) {
                            $total_received_qty += $this->productUtil->num_uf($purchase['quantity']);
                        }
                    }
                    $update_data['broker_commission_amount'] = round(($total_received_qty / 1000) * $broker->brokerage_per_ton);
                }
            }

            $transaction->update($update_data);

            // Update transaction payment status
            $payment_status = $this->transactionUtil->updatePaymentStatus($transaction->id);
            $transaction->payment_status = $payment_status;

            $purchases = $request->input('purchases');

            $delete_purchase_lines = $this->productUtil->createOrUpdatePurchaseLines($transaction, $purchases, $currency_details, $enable_product_editing, $before_status);

            // Update mapping of purchase & Sell.
            $this->transactionUtil->adjustMappingPurchaseSellAfterEditingPurchase($before_status, $transaction, $delete_purchase_lines);

            // Adjust stock over selling if found
            $this->productUtil->adjustStockOverSelling($transaction);

            $new_purchase_order_ids = $transaction->purchase_order_ids ?? [];
            $purchase_order_ids = array_merge($purchase_order_ids, $new_purchase_order_ids);
            if (!empty($purchase_order_ids)) {
                $this->transactionUtil->updatePurchaseOrderStatus($purchase_order_ids);
            }

            $this->transactionUtil->activityLog($transaction, 'edited', $transaction_before);

            PurchaseCreatedOrModified::dispatch($transaction);

            DB::commit();

            $output = [
                'success' => 1,
                'msg' => __('purchase.purchase_update_success'),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => 0,
                'msg' => $e->getMessage(),
            ];

            return back()->with('status', $output);
        }

        return redirect('purchases')->with('status', $output);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('purchase.delete')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            if (request()->ajax()) {
                $business_id = request()->session()->get('user.business_id');

                // Check if return exist then not allowed
                if ($this->transactionUtil->isReturnExist($id)) {
                    $output = [
                        'success' => false,
                        'msg' => __('lang_v1.return_exist'),
                    ];

                    return $output;
                }

                $transaction = Transaction::where('id', $id)
                    ->where('business_id', $business_id)
                    ->with(['purchase_lines'])
                    ->first();

                // Check if lot numbers from the purchase is selected in sale
                if (request()->session()->get('business.enable_lot_number') == 1 && $this->transactionUtil->isLotUsed($transaction)) {
                    $output = [
                        'success' => false,
                        'msg' => __('lang_v1.lot_numbers_are_used_in_sale'),
                    ];

                    return $output;
                }

                $delete_purchase_lines = $transaction->purchase_lines;
                DB::beginTransaction();

                // Revert stock added by Final GRNs for this purchase_id, and delete GRNs & lines
                $finalGrns = GRN::with('lines')
                    ->where('purchase_id', $transaction->id)
                    ->where('is_draft', 0)
                    ->get();

                if ($finalGrns->isNotEmpty()) {
                    foreach ($finalGrns as $finalGrn) {
                        $lineWeights = [];
                        foreach ($finalGrn->lines as $grnLine) {
                            if ((float) $grnLine->received_weight > 0) {
                                $lineWeights[(int) $grnLine->purchase_line_id] = (float) $grnLine->received_weight;
                            }
                        }
                        if (empty($lineWeights) && $delete_purchase_lines->count() === 1 && (float) $finalGrn->received_quantity > 0) {
                            $lineWeights[(int) $delete_purchase_lines->first()->id] = (float) $finalGrn->received_quantity;
                        }

                        foreach ($delete_purchase_lines as $purchase_line) {
                            $qtyToRevert = $lineWeights[$purchase_line->id] ?? 0;
                            if ($qtyToRevert > 0) {
                                \App\VariationLocationDetails::where('product_id', $purchase_line->product_id)
                                    ->decrement('qty_available', $qtyToRevert);
                            }
                        }
                    }
                }

                \App\GrnLine::where('purchase_id', $transaction->id)->delete();
                GRN::where('purchase_id', $transaction->id)->delete();

                // ✅ Purchase Lines se related Rebate table ka data delete karein
                foreach ($delete_purchase_lines as $purchase_line) {
                    Rebate::where('purchase_line_id', $purchase_line->id)->delete();
                }

                $log_properities = [
                    'id' => $transaction->id,
                    'ref_no' => $transaction->ref_no,
                ];
                $this->transactionUtil->activityLog($transaction, 'purchase_deleted', $log_properities);

                $transaction_status = $transaction->status;
                if ($transaction_status != 'received') {
                    $transaction->delete();
                } else {
                    // Delete purchase lines first
                    $delete_purchase_line_ids = [];
                    foreach ($delete_purchase_lines as $purchase_line) {
                        $delete_purchase_line_ids[] = $purchase_line->id;
                        // Only decrease purchase_line quantity if stock was not already managed via Final GRNs
                        if ($finalGrns->isEmpty()) {
                            $this->productUtil->decreaseProductQuantity(
                                $purchase_line->product_id,
                                $purchase_line->variation_id,
                                $transaction->location_id,
                                $purchase_line->quantity
                            );
                        }
                    }
                    PurchaseLine::where('transaction_id', $transaction->id)
                        ->whereIn('id', $delete_purchase_line_ids)
                        ->delete();

                    // Update mapping of purchase & Sell.
                    $this->transactionUtil->adjustMappingPurchaseSellAfterEditingPurchase($transaction_status, $transaction, $delete_purchase_lines);
                }

                // Delete Transaction
                $transaction->delete();

                // Delete account transactions
                AccountTransaction::where('transaction_id', $id)->delete();

                PurchaseCreatedOrModified::dispatch($transaction, true);

                DB::commit();

                $output = [
                    'success' => true,
                    'msg' => __('lang_v1.purchase_delete_success'),
                ];
            }
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => false,
                'msg' => $e->getMessage(),
            ];
        }

        return $output;
    }

    /**
     * Retrieves supliers list.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSuppliers()
    {
        if (request()->ajax()) {
            $term = request()->q;
            if (empty($term)) {
                return json_encode([]);
            }

            $business_id = request()->session()->get('user.business_id');
            $user_id = request()->session()->get('user.id');

            $query = Contact::where('business_id', $business_id)
                ->active();

            $suppliers = $query
                ->where(function ($query) use ($term) {
                    $query
                        ->where('name', 'like', '%' . $term . '%')
                        ->orWhere('supplier_business_name', 'like', '%' . $term . '%')
                        ->orWhere('contacts.contact_id', 'like', '%' . $term . '%');
                })
                ->select(
                    'contacts.id',
                    DB::raw('IF(name="", supplier_business_name, name) as text'),
                    'supplier_business_name as business_name',
                    'contacts.mobile',
                    'contacts.address_line_1',
                    'contacts.address_line_2',
                    'contacts.city',
                    'contacts.state',
                    'contacts.country',
                    'contacts.zip_code',
                    'contacts.contact_id',
                    'contacts.pay_term_type',
                    'contacts.pay_term_number',
                    'contacts.balance'
                )
                ->onlySuppliers()
                ->get();

            return json_encode($suppliers);
        }
    }

    public function getBrokers()
    {
        // Check if it's an AJAX request
        if (request()->ajax()) {
            // Get the search term from the query string
            $term = request()->q;

            // If no search term is provided, return an empty array
            if (empty($term)) {
                return response()->json([]);
            }

            $business_id = request()->session()->get('user.business_id');

            // Perform a query to search for brokers by name or broker_id within this business
            $brokers = Broker::where('business_id', $business_id)
                ->where(function ($query) use ($term) {
                    $query
                        ->where('name', 'like', '%' . $term . '%')
                        ->orWhere('broker_id', 'like', '%' . $term . '%');
                })
                ->select('id', 'name', 'mobile_number', 'city', 'email', 'broker_id')
                ->get();

            // Return the results as a JSON response
            return response()->json($brokers);
        }

        // In case it's not an AJAX request, return an empty response or 404 error
        return response()->json([], 404);
    }

    /**
     * Retrieves products list.
     *
     * @return \Illuminate\Http\Response
     */
    // public function getProducts()
    // {
    //     if (request()->ajax()) {
    //         $term = request()->term;
    //         $check_enable_stock = true;
    //         if (isset(request()->check_enable_stock)) {
    //             $check_enable_stock = filter_var(request()->check_enable_stock, FILTER_VALIDATE_BOOLEAN);
    //         }
    //         $only_variations = false;
    //         if (isset(request()->only_variations)) {
    //             $only_variations = filter_var(request()->only_variations, FILTER_VALIDATE_BOOLEAN);
    //         }
    //         if (empty($term)) {
    //             return json_encode([]);
    //         }
    //         $business_id = request()->session()->get('user.business_id');
    //         $q = Product::leftJoin(
    //             'variations',
    //             'products.id',
    //             '=',
    //             'variations.product_id'
    //         )
    //             ->where(function ($query) use ($term) {
    //                 $query->where('products.name', 'like', '%'.$term.'%');
    //                 $query->orWhere('sku', 'like', '%'.$term.'%');
    //                 $query->orWhere('sub_sku', 'like', '%'.$term.'%');
    //             })
    //             ->active()
    //             ->where('business_id', $business_id)
    //             ->where('product_type','raw_material')
    //             ->whereNull('variations.deleted_at')
    //             ->select(
    //                 'products.id as product_id',
    //                 'products.name',
    //                 'products.type',
    //                 // 'products.sku as sku',
    //                 'variations.id as variation_id',
    //                 'variations.name as variation',
    //                 'variations.sub_sku as sub_sku'
    //             )
    //             ->groupBy('variation_id');
    //         if ($check_enable_stock) {
    //             $q->where('enable_stock', 1);
    //         }
    //         if (! empty(request()->location_id)) {
    //             $q->ForLocation(request()->location_id);
    //         }
    //         $products = $q->get();
    //         $products_array = [];
    //         foreach ($products as $product) {
    //             $products_array[$product->product_id]['name'] = $product->name;
    //             $products_array[$product->product_id]['sku'] = $product->sub_sku;
    //             $products_array[$product->product_id]['type'] = $product->type;
    //             $products_array[$product->product_id]['variations'][]
    //             = [
    //                 'variation_id' => $product->variation_id,
    //                 'variation_name' => $product->variation,
    //                 'sub_sku' => $product->sub_sku,
    //             ];
    //         }
    //         $result = [];
    //         $i = 1;
    //         $no_of_records = $products->count();
    //         if (! empty($products_array)) {
    //             foreach ($products_array as $key => $value) {
    //                 if ($no_of_records > 1 && $value['type'] != 'single' && ! $only_variations) {
    //                     $result[] = ['id' => $i,
    //                         'text' => $value['name'].' - '.$value['sku'],
    //                         'variation_id' => 0,
    //                         'product_id' => $key,
    //                     ];
    //                 }
    //                 $name = $value['name'];
    //                 foreach ($value['variations'] as $variation) {
    //                     $text = $name;
    //                     if ($value['type'] == 'variable') {
    //                         $text = $text.' ('.$variation['variation_name'].')';
    //                     }
    //                     $i++;
    //                     $result[] = ['id' => $i,
    //                         'text' => $text.' - '.$variation['sub_sku'],
    //                         'product_id' => $key,
    //                         'variation_id' => $variation['variation_id'],
    //                     ];
    //                 }
    //                 $i++;
    //             }
    //         }
    //         return json_encode($result);
    //     }
    // }
    // shiv modification for search
    public function getProducts()
    {
        if (request()->ajax()) {
            $term = request()->term;

            $check_enable_stock = true;
            if (isset(request()->check_enable_stock)) {
                $check_enable_stock = filter_var(request()->check_enable_stock, FILTER_VALIDATE_BOOLEAN);
            }

            $only_variations = false;
            if (isset(request()->only_variations)) {
                $only_variations = filter_var(request()->only_variations, FILTER_VALIDATE_BOOLEAN);
            }

            if (empty($term)) {
                return json_encode([]);
            }

            $business_id = request()->session()->get('user.business_id');
            $q = Product::leftJoin(
                'variations',
                'products.id',
                '=',
                'variations.product_id'
            )
                ->where(function ($query) use ($term) {
                    $query->where('products.name', 'like', '%' . $term . '%');
                    $query->orWhere('products.sku', 'like', '%' . $term . '%');
                    $query->orWhere('variations.sub_sku', 'like', '%' . $term . '%');
                })
                ->active()
                ->where('products.business_id', $business_id)
                ->whereNull('variations.deleted_at')
                ->leftJoin('tax_rates', 'products.tax', '=', 'tax_rates.id')
                ->select(
                    'products.id as product_id',
                    'products.name',
                    'products.type',
                    'tax_rates.name as hsn_code',
                    'variations.id as variation_id',
                    'variations.name as variation',
                    'variations.sub_sku as sub_sku'
                )
                ->groupBy('variation_id');

            if ($check_enable_stock) {
                $q->where('products.enable_stock', 1);
            }
            if (!empty(request()->location_id)) {
                $q->ForLocation(request()->location_id);
            }
            $products = $q->get();

            $products_array = [];
            foreach ($products as $product) {
                $products_array[$product->product_id]['name'] = $product->name;
                $products_array[$product->product_id]['hsn_code'] = $product->hsn_code;
                $products_array[$product->product_id]['type'] = $product->type;
                $products_array[$product->product_id]['variations'][] =
                    [
                        'variation_id' => $product->variation_id,
                        'variation_name' => $product->variation,
                        'hsn_code' => $product->hsn_code,
                    ];
            }

            $result = [];
            $i = 1;
            $no_of_records = $products->count();
            if (!empty($products_array)) {
                foreach ($products_array as $key => $value) {
                    if ($no_of_records > 1 && $value['type'] != 'single' && !$only_variations) {
                        $hsnDisplay = !empty($value['hsn_code']) ? $value['hsn_code'] : '';
                        $result[] = [
                            'id' => $i,
                            'text' => $value['name'] . ($hsnDisplay ? ' - ' . $hsnDisplay : ''),
                            'variation_id' => 0,
                            'product_id' => $key,
                        ];
                    }
                    $name = $value['name'];
                    foreach ($value['variations'] as $variation) {
                        $text = $name;
                        if ($value['type'] == 'variable') {
                            $text = $text . ' (' . $variation['variation_name'] . ')';
                        }
                        $hsnDisplay = !empty($variation['hsn_code']) ? $variation['hsn_code'] : '';
                        $i++;
                        $result[] = [
                            'id' => $i,
                            'text' => $text . ($hsnDisplay ? ' - ' . $hsnDisplay : ''),
                            'product_id' => $key,
                            'variation_id' => $variation['variation_id'],
                        ];
                    }
                    $i++;
                }
            }

            return json_encode($result);
        }
    }

    /**
     * Retrieves products list.
     *
     * @return \Illuminate\Http\Response
     */
    public function getPurchaseEntryRow(Request $request)
    {
        if (request()->ajax()) {
            $product_id = $request->input('product_id');
            $variation_id = $request->input('variation_id');
            $business_id = request()->session()->get('user.business_id');
            $location_id = $request->input('location_id');
            $is_purchase_order = $request->has('is_purchase_order');
            $supplier_id = $request->input('supplier_id');

            $hide_tax = 'hide';
            if ($request->session()->get('business.enable_inline_tax') == 1) {
                $hide_tax = '';
            }

            $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

            if (!empty($product_id)) {
                $row_count = $request->input('row_count');
                $product = Product::where('id', $product_id)
                    ->with(['unit', 'second_unit', 'product_tax'])
                    ->first();

                $sub_units = $this->productUtil->getSubUnits($business_id, $product->unit->id, false, $product_id);

                $query = Variation::where('product_id', $product_id)
                    ->with([
                        'product_variation',
                        'variation_location_details' => function ($q) use ($location_id) {
                            $q->where('location_id', $location_id);
                        },
                    ]);
                if ($variation_id !== '0') {
                    $query->where('id', $variation_id);
                }

                $variations = $query->get();
                $taxes = TaxRate::where('business_id', $business_id)
                    ->ExcludeForTaxGroup()
                    ->get();

                $last_purchase_line = $this->getLastPurchaseLine($variation_id, $location_id, $supplier_id);

                return view('purchase.partials.purchase_entry_row')
                    ->with(compact(
                        'product',
                        'variations',
                        'row_count',
                        'variation_id',
                        'taxes',
                        'currency_details',
                        'hide_tax',
                        'sub_units',
                        'is_purchase_order',
                        'last_purchase_line'
                    ));
            }
        }
    }

    /**
     * Finds last purchase line of a variation for the supplier for a location
     */
    private function getLastPurchaseLine($variation_id, $location_id, $supplier_id = null)
    {
        $query = PurchaseLine::join('transactions as t', 'purchase_lines.transaction_id',
                '=', 't.id')
            ->where('t.location_id', $location_id)
            ->where('t.type', 'purchase')
            ->where('t.status', 'received')
            ->where('purchase_lines.variation_id', $variation_id);

        if (!empty($supplier_id)) {
            $query = $query->where('t.contact_id', '=', $supplier_id);
        }
        $purchase_line = $query
            ->orderBy('transaction_date', 'desc')
            ->select('purchase_lines.*')
            ->first();

        return $purchase_line;
    }

    public function importPurchaseProducts(Request $request)
    {
        try {
            $file = $request->file('file');

            $parsed_array = Excel::toArray([], $file);
            // Remove header row
            $imported_data = array_splice($parsed_array[0], 1);

            $business_id = $request->session()->get('user.business_id');
            $location_id = $request->input('location_id');
            $row_count = $request->input('row_count');

            $formatted_data = [];
            $row_index = 0;
            $error_msg = '';
            foreach ($imported_data as $key => $value) {
                $row_index = $key + 1;
                $temp_array = [];

                if (!empty($value[0])) {
                    $variation = Variation::where('sub_sku', trim($value[0]))
                        ->with([
                            'product_variation',
                            'variation_location_details' => function ($q) use ($location_id) {
                                $q->where('location_id', $location_id);
                            },
                        ])
                        ->first();

                    $temp_array['variation'] = $variation;

                    if (empty($variation)) {
                        $error_msg = __('lang_v1.product_not_found_exception', ['row' => $row_index, 'sku' => $value[0]]);
                        break;
                    }

                    $product = Product::where('id', $variation->product_id)
                        ->where('business_id', $business_id)
                        ->with(['unit'])
                        ->first();

                    if (empty($product)) {
                        $error_msg = __('lang_v1.product_not_found_exception', ['row' => $row_index, 'sku' => $value[0]]);
                        break;
                    }

                    $temp_array['product'] = $product;

                    $sub_units = $this->productUtil->getSubUnits($business_id, $product->unit->id, false, $product->id);

                    $temp_array['sub_units'] = $sub_units;
                } else {
                    $error_msg = __('lang_v1.product_not_found_exception', ['row' => $row_index, 'sku' => $value[0]]);
                    break;
                }

                if (!empty($value[0])) {
                    $temp_array['quantity'] = $value[1];
                } else {
                    $error_msg = __('lang_v1.quantity_required', ['row' => $row_index]);
                    break;
                }

                $temp_array['unit_cost_before_discount'] = !empty($value[2]) ? $value[2] : $variation->default_purchase_price;
                $temp_array['discount_percent'] = !empty($value[3]) ? $value[3] : 0;

                $tax_id = null;

                if (!empty($value[4])) {
                    $tax_name = trim($value[4]);
                    $tax = TaxRate::where('business_id', $business_id)
                        ->where('name', 'like', "%{$tax_name}%")
                        ->first();

                    $tax_id = $tax->id ?? $tax_id;
                }

                $temp_array['tax_id'] = $tax_id;
                $temp_array['lot_number'] = !empty($value[5]) ? $value[5] : null;
                $temp_array['mfg_date'] = !empty($value[6]) ? $this->productUtil->format_date($value[6]) : null;
                $temp_array['exp_date'] = !empty($value[7]) ? $this->productUtil->format_date($value[7]) : null;

                $formatted_data[] = $temp_array;
            }

            if (!empty($error_msg)) {
                return [
                    'success' => false,
                    'msg' => $error_msg,
                ];
            }

            $hide_tax = 'hide';
            if ($request->session()->get('business.enable_inline_tax') == 1) {
                $hide_tax = '';
            }

            $taxes = TaxRate::where('business_id', $business_id)
                ->ExcludeForTaxGroup()
                ->get();

            $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

            $html = view('purchase.partials.imported_purchase_product_rows')
                ->with(compact('formatted_data', 'taxes', 'currency_details', 'hide_tax', 'row_count'))
                ->render();

            return [
                'success' => true,
                'msg' => __('lang_v.imported'),
                'html' => $html,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'msg' => $e->getMessage(),
            ];
        }
    }

    public function getPurchaseOrderLines($purchase_order_id)
    {
        $business_id = request()->session()->get('user.business_id');

        $purchase_order = Transaction::where('business_id', $business_id)
            ->where('type', 'purchase_order')
            ->with([
                'purchase_lines',
                'purchase_lines.variations',
                'purchase_lines.product',
                'purchase_lines.product.unit',
                'purchase_lines.variations.product_variation',
            ])
            ->findOrFail($purchase_order_id);

        $taxes = TaxRate::where('business_id', $business_id)
            ->ExcludeForTaxGroup()
            ->get();

        $sub_units_array = [];
        foreach ($purchase_order->purchase_lines as $pl) {
            $sub_units_array[$pl->id] = $this->productUtil->getSubUnits($business_id, $pl->product->unit->id, false, $pl->product_id);
        }
        $hide_tax = request()->session()->get('business.enable_inline_tax') == 1 ? '' : 'hide';
        $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);
        $row_count = request()->input('row_count');

        $html = view('purchase.partials.purchase_order_lines')
            ->with(compact(
                'purchase_order',
                'taxes',
                'hide_tax',
                'currency_details',
                'row_count',
                'sub_units_array'
            ))
            ->render();

        return [
            'html' => $html,
            'po' => $purchase_order,
        ];
    }

    /**
     * Checks if ref_number and supplier combination already exists.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function checkRefNumber(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');
        $contact_id = $request->input('contact_id');
        $ref_no = $request->input('ref_no');
        $purchase_id = $request->input('purchase_id');

        $count = 0;
        if (!empty($contact_id) && !empty($ref_no)) {
            // check in transactions table
            $query = Transaction::where('business_id', $business_id)
                ->where('ref_no', $ref_no)
                ->where('contact_id', $contact_id);
            if (!empty($purchase_id)) {
                $query->where('id', '!=', $purchase_id);
            }
            $count = $query->count();
        }
        if ($count == 0) {
            echo 'true';
            exit;
        } else {
            echo 'false';
            exit;
        }
    }

    /**
     * Checks if ref_number and supplier combination already exists.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function printInvoice($id)
    {
        try {
            $business_id = request()->session()->get('user.business_id');
            $taxes = TaxRate::where('business_id', $business_id)
                ->pluck('name', 'id');
            $purchase = Transaction::where('business_id', $business_id)
                ->where('id', $id)
                ->with(
                    'contact',
                    'purchase_lines',
                    'purchase_lines.product',
                    'purchase_lines.product.product_tax',
                    'purchase_lines.variations',
                    'purchase_lines.variations.product_variation',
                    'location',
                    'payment_lines'
                )
                ->first();
            $payment_methods = $this->productUtil->payment_types(null, false, $business_id);

            // Purchase orders
            $purchase_order_nos = '';
            $purchase_order_dates = '';
            if (!empty($purchase->purchase_order_ids)) {
                $purchase_orders = Transaction::find($purchase->purchase_order_ids);

                $purchase_order_nos = implode(', ', $purchase_orders->pluck('ref_no')->toArray());
                $order_dates = [];
                foreach ($purchase_orders as $purchase_order) {
                    $order_dates[] = $this->transactionUtil->format_date($purchase_order->transaction_date, true);
                }
                $purchase_order_dates = implode(', ', $order_dates);
            }

            $output = ['success' => 1, 'receipt' => [], 'print_title' => $purchase->ref_no];
            $output['receipt']['html_content'] = view('purchase.partials.show_details', compact('taxes', 'purchase', 'payment_methods', 'purchase_order_nos', 'purchase_order_dates'))->render();
        } catch (\Exception $e) {
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => 0,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return $output;
    }

    /**
     * Update purchase status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // intial
    //     public function updateStatus(Request $request)
    // {
    //     if (! auth()->user()->can('purchase.update') && ! auth()->user()->can('purchase.update_status')) {
    //         abort(403, 'Unauthorized action.');
    //     }
    //     // Check if the transaction can be edited or not.
    //     $edit_days = $request->session()->get('business.transaction_edit_days');
    //     if (! $this->transactionUtil->canBeEdited($request->input('purchase_id'), $edit_days)) {
    //         return [
    //             'success' => 0,
    //             'msg' => __('messages.transaction_edit_not_allowed', ['days' => $edit_days]),
    //         ];
    //     }
    //     try {
    //         $business_id = $request->session()->get('user.business_id');
    //         $transaction = Transaction::where('business_id', $business_id)
    //                             ->where('type', 'purchase')
    //                             ->with(['purchase_lines'])
    //                             ->findOrFail($request->input('purchase_id'));
    //         $before_status = $transaction->status;
    //         $update_data['status'] = $request->input('status');
    //         DB::beginTransaction();
    //         // Update transaction status
    //         $transaction->update($update_data);
    //         if($request->input('status') == 'hold' || $request->input('status') == 'pending'){
    //         // Prepare data to store in the rebates table
    //         $rebate_data = [
    //             'invoice_number' => $request->input('invoice_number'),
    //             'rebate_amount' => $request->input('rebate_amount'),
    //             'hold_date' => $request->input('date'),
    //             'vehicle_number' => $request->input('vehicle_number'),
    //             'sender_email' => $request->input('sender_email'),
    //             'subject' => $request->input('subject'),
    //             'cc' => json_encode($request->input('cc', [])),
    //             'parameters' => json_encode($request->input('parameters', [])),
    //             'descriptions' => json_encode(array_column($request->input('parameters', []), 'description')), // Optional: Separate descriptions
    //             'bcc' => json_encode($request->input('bcc', [])),
    //             'rebate_status' => 'Pending',
    //         ];
    //         // Store rebate entries for each purchase line
    //         foreach ($transaction->purchase_lines as $purchase_line) {
    //             // Assign `purchase_line_id` for each entry
    //             $rebate_data['purchase_line_id'] = $purchase_line->id;
    //             // Create rebate record in the `rebates` table
    //             Rebate::create($rebate_data);
    //             // Update product stock as per business logic
    //             $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);
    //             $this->productUtil->updateProductStock(
    //                 $before_status,
    //                 $transaction,
    //                 $purchase_line->product_id,
    //                 $purchase_line->variation_id,
    //                 $purchase_line->quantity,
    //                 $purchase_line->quantity,
    //                 $currency_details
    //             );
    //         }
    //     }
    //         // Mail::to($request->input('sender_email'))->send(new holdmail($rebate_data));
    //         $this->transactionUtil->adjustMappingPurchaseSellAfterEditingPurchase($before_status, $transaction, null);
    //         // Adjust stock over selling if needed
    //         $this->productUtil->adjustStockOverSelling($transaction);
    //         DB::commit();
    //         return [
    //             'success' => 1,
    //             'msg' => __('purchase.purchase_update_success'),
    //         ];
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         \Log::emergency('File: '.$e->getFile().' Line: '.$e->getLine().' Message: '.$e->getMessage());
    //         return [
    //             'success' => 0,
    //             'msg' => __('messages.something_went_wrong'),
    //         ];
    //     }
    // }
    // up
    // rif
    // public function updateStatus(Request $request)
    // {
    //     // Log for debugging
    //     Log::debug('Request Data: ', ['request_data' => $request->all()]);
    //     // Validate the 'To' email
    //     $to_email = $request->input('to_email');
    //     if (empty($to_email)) {
    //         return response()->json(['success' => 0, 'msg' => 'The recipient email is required.']);
    //     }
    //     try {
    //         $business_id = $request->session()->get('user.business_id');
    //         $transaction = Transaction::where('business_id', $business_id)
    //                                   ->where('type', 'purchase')
    //                                   ->findOrFail($request->input('purchase_id'));
    //         $update_data['status'] = $request->input('status');
    //         DB::beginTransaction();
    //         // Update the purchase transaction status
    //         $transaction->update($update_data);
    //         // Prepare the email data
    //         $rebate_data = [
    //             'invoice_number' => $request->input('invoice_number'),
    //             'rebate_amount' => $request->input('rebate_amount'),
    //             'hold_date' => $request->input('date'),
    //             'vehicle_number' => $request->input('vehicle_number'),
    //             'sender_email' => 'mailto:rifaulbellway@gmail.com',
    //             'subject' => $request->input('subject'),
    //             'cc' => json_encode([]),
    //             // 'parameters' => json_encode($request->input('parameters', [])),
    //             // 'descriptions' => json_encode(array_column($request->input('parameters', []), 'description')),
    //             'parameters' => $request->input('parameters', []),  // Collecting parameters
    //             'descriptions' => $request->input('descriptions', []),
    //             'bcc' => json_encode([]),
    //             'to_email' => $to_email,
    //             'email_body' => $request->input('email_body'),
    //             'rebate_status' => 'Pending',
    //         ];
    //         // Send the email using the Mailable
    //         Mail::to($rebate_data['to_email'])->send(new PurchaseStatusMail($rebate_data));
    //         DB::commit();
    //         return response()->json([
    //             'success' => 1,
    //             'msg' => __('purchase.purchase_update_success'),
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Error in sending email: ' . $e->getMessage());
    //         return response()->json([
    //             'success' => 0,
    //             'msg' => 'An error occurred while sending the email: ' . $e->getMessage(),
    //         ]);
    //     }
    // }
    // public function updateStatus(Request $request)
    // {
    //     // Log for debugging
    //     Log::debug('Request Data: ', ['request_data' => $request->all()]);
    //     // Validate the 'To' email
    //     $to_email = $request->input('to_email');
    //     if($request->input('status') == 'hold' || $request->input('status') == 'pending')
    // {    if (empty($to_email)) {
    //         return response()->json(['success' => 0, 'msg' => 'The recipient email is required.']);
    //     }
    // }
    //     try {
    //         $business_id = $request->session()->get('user.business_id');
    //         $transaction = Transaction::where('business_id', $business_id)
    //                                   ->where('type', 'purchase')
    //                                   ->findOrFail($request->input('purchase_id'));
    //         $update_data['status'] = $request->input('status');
    //         DB::beginTransaction();
    //         // Update the purchase transaction status
    //         $transaction->update($update_data);
    //         // Prepare the email data
    //         if($request->input('status') == 'hold' || $request->input('status') == 'pending') {
    //         $rebate_data = [
    //             'invoice_number' => $request->input('invoice_number'),
    //             'rebate_amount' => $request->input('rebate_amount'),
    //             'hold_date' => $request->input('date'),
    //             'vehicle_number' => $request->input('vehicle_number'),
    //             'sender_email' => 'mailto:rifaulbellway@gmail.com',
    //             'subject' => $request->input('subject'),
    //             'cc' => json_encode([]),
    //             // 'parameters' => json_encode($request->input('parameters', [])),
    //             // 'descriptions' => json_encode(array_column($request->input('parameters', []), 'description')),
    //             'parameters' => $request->input('parameters', []),  // Collecting parameters
    //             'descriptions' => $request->input('descriptions', []),
    //             'bcc' => json_encode([]),
    //             'to_email' => $to_email,
    //             'email_body' => $request->input('email_body'),
    //             'rebate_status' => "Pending",
    //         ];
    //         // $rebate_data = Rebate::create($rebate_data);
    //         // Send the email using the Mailable
    //         // Mail::to($rebate_data['to_email'])->send(new PurchaseStatusMail($rebate_data));
    //     }
    //         DB::commit();
    //         return response()->json([
    //             'success' => 1,
    //             'msg' => __('purchase.purchase_update_success'),
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Error in sending email: ' . $e->getMessage());
    //         return response()->json([
    //             'success' => 0,
    //             'msg' => 'An error occurred while sending the email: ' . $e->getMessage(),
    //         ]);
    //     }
    // }
    // do not change this function
    public function updateStatus(Request $request)
    {
        // Log for debugging
        Log::debug('Request Data: ', ['request_data' => $request->all()]);
        // print_r($request->all());
        // die;
        try {
            $business_id = $request->session()->get('user.business_id');
            $transaction = Transaction::where('business_id', $business_id)
                ->where('type', 'purchase')
                ->findOrFail($request->input('purchase_id'));

            $update_data['status'] = $request->input('status');

            DB::beginTransaction();

            // Update the purchase transaction status
            $transaction->update($update_data);

            $business_id = $request->session()->get('user.business_id');
            $transaction = Transaction::where('business_id', $business_id)
                ->where('type', 'purchase')
                ->with(['purchase_lines'])
                ->findOrFail($request->input('purchase_id'));

            // If the status is 'pending', save rebate data and send email
            if ($request->input('status') == 'pending') {
                $rebate_data = [
                    // 'purchase_line_id' => $request->input('purchase_id'),  // Assuming purchase_line_id is sent in request
                    'transaction_id' => $transaction->id,
                    'invoice_number' => $request->input('invoice_number'),
                    'rebate_status' => 'Pending',
                    'rebate_amount' => $request->input('rebate_amount'),
                    'hold_date' => $request->input('date'),
                    'vehicle_number' => $request->input('vehicle_number'),
                ];
                foreach ($transaction->purchase_lines as $purchase_line) {
                    // Assign `purchase_line_id` for each entry
                    $rebate_data['purchase_line_id'] = $purchase_line->id;
                    // Save rebate data to the Rebate table
                    Rebate::create($rebate_data);
                    Log::debug('Rebate Table Data: ', ['rebate_data' => $rebate_data]);
                }
                // Prepare the email data
                $email_data = [
                    'invoice_number' => $request->input('invoice_number'),
                    'rebate_amount' => $request->input('rebate_amount'),
                    'hold_date' => $request->input('date'),
                    'vehicle_number' => $request->input('vehicle_number'),
                    // 'sender_email' => 'rifaulbellway@gmail.com',
                    'sender_email' => config('mail.from.address'),
                    'subject' => $request->input('subject'),
                    'to_email' => $request->input('to_email'),
                    'cc_email' => $request->input('cc_email', []),
                    'email_body' => $request->input('email_body'),
                    'parameters' => $request->input('parameters', []),
                    'descriptions' => $request->input('descriptions', []),
                ];

                $mail = Mail::to($email_data['to_email']);
                if (!empty($email_data['cc_email'])) {
                    $mail->cc($email_data['cc_email']);
                }
                $mail->send(new PurchaseStatusMail($email_data));
            }

            DB::commit();

            return response()->json([
                'success' => 1,
                'msg' => __('purchase.purchase_update_success'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error in updating status or sending email: ' . $e->getMessage());
            return response()->json([
                'success' => 0,
                'msg' => 'An error occurred: ' . $e->getMessage(),
            ]);
        }
    }

    //     public function updateRebateStatus(Request $request)
    //     {
    //         // Validate incoming data
    //     $validated = $request->validate([
    //         'invoice_number' => 'required|string',
    //         'rebate_status' => 'required|string|in:Pending,Accepted,Compromise',
    //     ]);
    //     // single invoice
    //     // // Find the rebate record by invoice number
    //     // $rebate = Rebate::where('invoice_number', $request->invoice_number)->first();

    //     // if ($rebate) {
    //     //     // Update the rebate status
    //     //     $rebate->rebate_status = $request->rebate_status;
    //     //     $rebate->save();  // Save the updated rebate record

    //     //multiple invoice
    //     $updatedRows = Rebate::where('invoice_number', $request->invoice_number)
    //     ->update(['rebate_status' => $request->rebate_status]);
    //     if ($updatedRows > 0) {
    //         return redirect()->route('rebateInvoiceList')->with('success', 'Rebate status updated successfully for all matching invoices!');
    //     } else {
    //         return redirect()->route('rebateInvoiceList')->with('error', 'No matching rebate records found!');
    //     }

    //     //     return redirect()->route('getPurchaseGrnList')->with('success', 'Rebate status updated successfully!');
    //     // } else {
    //     //     return redirect()->route('getPurchaseGrnList')->with('error', 'Rebate not found!');
    //     // }
    // }

    public function updateRebateStatus(Request $request)
    {
        // Validate incoming data
        $validated = $request->validate([
            'invoice_number' => 'required|string',
            'transaction_id' => 'nullable|integer',
            'rebate_status' => 'required|string|in:Pending,Accepted,Compromise,Rejected',
            'new_rebate_amount' => 'nullable|required_if:rebate_status,Accepted,Compromise|numeric|min:0',
        ]);

        // multiple invoice
        $updateData = [
            'rebate_status' => $request->rebate_status,
        ];

        if (in_array($request->rebate_status, ['Accepted', 'Compromise'], true)) {
            $updateData['rebate_amount'] = $request->new_rebate_amount;
        }

        $rebates = Rebate::where('invoice_number', $request->invoice_number);

        if ($request->filled('transaction_id')) {
            $transactionId = $request->input('transaction_id');
            $rebates->where(function ($query) use ($transactionId) {
                $query->where('transaction_id', $transactionId)
                    ->orWhereHas('purchaseLine', function ($purchaseLineQuery) use ($transactionId) {
                        $purchaseLineQuery->where('transaction_id', $transactionId);
                    });
            });
        }

        $updatedRows = $rebates->update($updateData);
        if ($updatedRows > 0) {
            return redirect()->route('rebateInvoiceList')->with('success', 'Rebate status updated successfully for all matching invoices!');
        } else {
            return redirect()->route('rebateInvoiceList')->with('error', 'No matching rebate records found!');
        }
    }
}
