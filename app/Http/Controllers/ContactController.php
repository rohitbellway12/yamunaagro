<?php

namespace App\Http\Controllers;

use App\Business;
use App\BusinessLocation;
use App\Contact;
use App\CustomerGroup;
use App\Notifications\CustomerNotification;
use App\PurchaseLine;
use App\Transaction;
use App\TransactionPayment;
use App\User;
use App\Utils\ContactUtil;
use App\Utils\ModuleUtil;
use App\Utils\NotificationUtil;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use DB;
use Excel;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\Facades\DataTables;
use App\Events\ContactCreatedOrModified;
use Illuminate\Support\Facades\Log;
use PDF;

class ContactController extends Controller
{
    protected $commonUtil;

    protected $contactUtil;

    protected $transactionUtil;

    protected $moduleUtil;

    protected $notificationUtil;

    /**
     * Constructor
     *
     * @param  Util  $commonUtil
     * @return void
     */
    public function __construct(
        Util $commonUtil,
        ModuleUtil $moduleUtil,
        TransactionUtil $transactionUtil,
        NotificationUtil $notificationUtil,
        ContactUtil $contactUtil
    ) {
        $this->commonUtil = $commonUtil;
        $this->contactUtil = $contactUtil;
        $this->moduleUtil = $moduleUtil;
        $this->transactionUtil = $transactionUtil;
        $this->notificationUtil = $notificationUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        \Log::info('Index method called');
        $business_id = request()->session()->get('user.business_id');
        $type = request()->get('type');
    
        \Log::info('Business ID: '.$business_id);
        \Log::info('Type: '.$type);
    
        $types = ['supplier', 'customer'];
        if (empty($type) || ! in_array($type, $types)) {
            \Log::warning('Invalid type parameter');
            return redirect()->back();
        }
    
        if (request()->ajax()) {
            if ($type == 'customer') {
                return $this->indexCustomer();
            } elseif ($type == 'supplier') {
                return $this->indexSupplier();
            } else {
                \Log::error('Unexpected type: '.$type);
                exit('Not Found');
            }
        }
    
        $reward_enabled = (request()->session()->get('business.enable_rp') == 1 && $type == 'customer') ? true : false;
    
        $users = User::forDropdown($business_id);
        $customer_groups = ($type == 'customer') ? CustomerGroup::forDropdown($business_id) : [];
    
        return view('contact.index')
            ->with(compact('type', 'reward_enabled', 'customer_groups', 'users'));



    //     // dd('in index');
    //     $business_id = request()->session()->get('user.business_id');

    //     $type = request()->get('type');
 
    //     // dd($business_id,$type);

    //     $types = ['supplier', 'customer'];

    //     if (empty($type) || ! in_array($type, $types)) {
    //         return redirect()->back();
    //     }
      
    //     if (request()->ajax()) {
    //         if ($type == 'customer') {
    //             return $this->indexCustomer();
    //         } elseif ($type == 'supplier') {
    //             return $this->indexSupplier();
    //         } else {
    //             exit('Not Found');
    //         }
    //     }
       
    
    // $reward_enabled = (request()->session()->get('business.enable_rp') == 1 && in_array($type, ['customer'])) ? true : false;

    //     $users = User::forDropdown($business_id);

    //     $customer_groups = [];
    //     if ($type == 'customer') {
    //         $customer_groups = CustomerGroup::forDropdown($business_id);
    //     }
        
    //     return view('contact.index')
    //         ->with(compact('type', 'reward_enabled', 'customer_groups', 'users'));
    }

    /**
     * Returns the database object for supplier
     *
     * @return \Illuminate\Http\Response
     */
    // private function indexSupplier()
    // {
    //     if (! auth()->user()->can('supplier.view') && ! auth()->user()->can('supplier.view_own')) {
    //         abort(403, 'Unauthorized action.');
    //     }

    //     $business_id = request()->session()->get('user.business_id');

    //     $contact = $this->contactUtil->getContactQuery($business_id, 'supplier');

    //     if (request()->has('has_purchase_due')) {
    //         $contact->havingRaw('(total_purchase - purchase_paid) > 0');
    //     }

    //     if (request()->has('has_purchase_return')) {
    //         $contact->havingRaw('total_purchase_return > 0');
    //     }

    //     if (request()->has('has_advance_balance')) {
    //         $contact->where('balance', '>', 0);
    //     }

    //     if (request()->has('has_opening_balance')) {
    //         $contact->havingRaw('opening_balance > 0');
    //     }

    //     if (! empty(request()->input('contact_status'))) {
    //         $contact->where('contacts.contact_status', request()->input('contact_status'));
    //     }

    //     if (! empty(request()->input('assigned_to'))) {
    //         $contact->join('user_contact_access AS uc', 'contacts.id', 'uc.contact_id')
    //             ->where('uc.user_id', request()->input('assigned_to'));
    //     }

    //     return Datatables::of($contact)
    //      ->addColumn('contact_id', function ($row) {
    //             return $row->contact_id;
    //         })
    //         ->addColumn('address', '{{implode(", ", array_filter([$address_line_1, $address_line_2, $city, $state, $country, $zip_code]))}}')
    //         ->addColumn(
    //             'due',
    //             '<span class="contact_due" data-orig-value="{{$total_purchase - $purchase_paid - $total_ledger_discount}}" data-highlight=false>@format_currency($total_purchase - $purchase_paid - $total_ledger_discount)</span>'
    //         )
    //         ->addColumn(
    //             'return_due',
    //             '<span class="return_due" data-orig-value="{{$total_purchase_return - $purchase_return_paid}}" data-highlight=false>@format_currency($total_purchase_return - $purchase_return_paid)'
    //         )
    //         ->addColumn(
    //             'action',
    //             function ($row) {
    //                 $html = '<div class="btn-group">
    //                 <button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-info tw-w-max  dropdown-toggle" 
    //                     data-toggle="dropdown" aria-expanded="false">'.
    //                     __('messages.actions').
    //                     '<span class="caret"></span><span class="sr-only">Toggle Dropdown
    //                     </span>
    //                 </button>
    //                 <ul class="dropdown-menu dropdown-menu-left" role="menu">';

    //                 $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'getPayContactDue'], [$row->id]).'?type=purchase" class="pay_purchase_due"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>'.__('lang_v1.pay').'</a></li>';

    //                 $return_due = $row->total_purchase_return - $row->purchase_return_paid;
    //                 if ($return_due > 0) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'getPayContactDue'], [$row->id]).'?type=purchase_return" class="pay_purchase_due"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>'.__('lang_v1.receive_purchase_return_due').'</a></li>';
    //                 }

    //                 if (auth()->user()->can('supplier.view') || auth()->user()->can('supplier.view_own')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'"><i class="fas fa-eye" aria-hidden="true"></i>'.__('messages.view').'</a></li>';
    //                 }
    //                 if (auth()->user()->can('supplier.update')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'edit'], [$row->id]).'" class="edit_contact_button"><i class="glyphicon glyphicon-edit"></i>'.__('messages.edit').'</a></li>';
    //                 }
    //                 if (auth()->user()->can('supplier.delete')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'destroy'], [$row->id]).'" class="delete_contact_button"><i class="glyphicon glyphicon-trash"></i>'.__('messages.delete').'</a></li>';
    //                 }

    //                 if (auth()->user()->can('customer.update')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'updateStatus'], [$row->id]).'"class="update_contact_status"><i class="fas fa-power-off"></i>';

    //                     if ($row->contact_status == 'active') {
    //                         $html .= __('messages.deactivate');
    //                     } else {
    //                         $html .= __('messages.activate');
    //                     }

    //                     $html .= '</a></li>';
    //                 }

    //                 $html .= '<li class="divider"></li>';
    //                 if (auth()->user()->can('supplier.view')) {
    //                     $html .= '
    //                             <li>
    //                                 <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=ledger">
    //                                     <i class="fas fa-scroll" aria-hidden="true"></i>
    //                                     '.__('lang_v1.ledger').'
    //                                 </a>
    //                             </li>';

    //                     if (in_array($row->type, ['both', 'supplier'])) {
    //                         $html .= '<li>
    //                             <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=purchase">
    //                                 <i class="fas fa-arrow-circle-down" aria-hidden="true"></i>
    //                                 '.__('purchase.purchases').'
    //                             </a>
    //                         </li>
    //                         <li>
    //                             <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=stock_report">
    //                                 <i class="fas fa-hourglass-half" aria-hidden="true"></i>
    //                                 '.__('report.stock_report').'
    //                             </a>
    //                         </li>';
    //                     }

    //                     if (in_array($row->type, ['both', 'customer'])) {
    //                         $html .= '<li>
    //                             <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=sales">
    //                                 <i class="fas fa-arrow-circle-up" aria-hidden="true"></i>
    //                                 '.__('sale.sells').'
    //                             </a>
    //                         </li>';
    //                     }

    //                     $html .= '<li>
    //                             <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=documents_and_notes">
    //                                 <i class="fas fa-paperclip" aria-hidden="true"></i>
    //                                  '.__('lang_v1.documents_and_notes').'
    //                             </a>
    //                         </li>';
    //                 }
    //                 $html .= '</ul></div>';

    //                 return $html;
    //             }
    //         )
    //         // ->editColumn('opening_balance', function ($row) {
    //         //     $html = '<span data-orig-value="'.$row->opening_balance.'">'.$this->transactionUtil->num_f($row->opening_balance, true).'</span>';

    //         //     return $html;
    //         // })
    //         ->editColumn('balance', function ($row) {
    //             $html = '<span data-orig-value="'.$row->balance.'">'.$this->transactionUtil->num_f($row->balance, true).'</span>';

    //             return $html;
    //         })
    //         ->editColumn('pay_term', '
    //             @if(!empty($pay_term_type) && !empty($pay_term_number))
    //                 {{$pay_term_number}}
    //                 @lang("lang_v1.".$pay_term_type)
    //             @endif
    //         ')
    //         ->editColumn('name', function ($row) {
    //             if ($row->contact_status == 'inactive') {
    //                 return $row->name.' <small class="label pull-right bg-red no-print">'.__('lang_v1.inactive').'</small>';
    //             } else {
    //                 return $row->name;
    //             }
    //         })
    //         ->editColumn('created_at', '{{@format_date($created_at)}}')
    //         ->removeColumn('opening_balance_paid')
    //         ->removeColumn('type')
    //         ->removeColumn('id')
    //         ->removeColumn('total_purchase')
    //         ->removeColumn('purchase_paid')
    //         ->removeColumn('total_purchase_return')
    //         ->removeColumn('purchase_return_paid')
    //         ->filterColumn('address', function ($query, $keyword) {
    //             $query->where(function ($q) use ($keyword) {
    //                 $q->where('address_line_1', 'like', "%{$keyword}%")
    //                 ->orWhere('address_line_2', 'like', "%{$keyword}%")
    //                 ->orWhere('city', 'like', "%{$keyword}%")
    //                 ->orWhere('state', 'like', "%{$keyword}%")
    //                 ->orWhere('country', 'like', "%{$keyword}%")
    //                 ->orWhere('zip_code', 'like', "%{$keyword}%")
    //                 ->orWhereRaw("CONCAT(COALESCE(address_line_1, ''), ', ', COALESCE(address_line_2, ''), ', ', COALESCE(city, ''), ', ', COALESCE(state, ''), ', ', COALESCE(country, '') ) like ?", ["%{$keyword}%"]);
    //             });
    //         })
    //         ->rawColumns(['contact_id','action',  'pay_term', 'due', 'return_due', 'name', 'balance'])
    //         ->make(true);
    // }
    
    // added permission on columns
     private function indexSupplier()
    {
        if (! auth()->user()->can('supplier.view') && ! auth()->user()->can('supplier.view_own')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        $contact = $this->contactUtil->getContactQuery($business_id, 'supplier');

        if (request()->has('has_purchase_due')) {
            $contact->havingRaw('(total_purchase - purchase_paid) > 0');
        }

        if (request()->has('has_purchase_return')) {
            $contact->havingRaw('total_purchase_return > 0');
        }

        if (request()->has('has_advance_balance')) {
            $contact->where('balance', '>', 0);
        }

        if (request()->has('has_opening_balance')) {
            $contact->havingRaw('opening_balance > 0');
        }

        if (! empty(request()->input('contact_status'))) {
            $contact->where('contacts.contact_status', request()->input('contact_status'));
        }

        if (! empty(request()->input('assigned_to'))) {
            $contact->join('user_contact_access AS uc', 'contacts.id', 'uc.contact_id')
                ->where('uc.user_id', request()->input('assigned_to'));
        }

        return Datatables::of($contact)
         ->addColumn('contact_id', function ($row) {
                return $row->contact_id;
            })
            ->addColumn('address', '{{implode(", ", array_filter([$address_line_1, $address_line_2, $city, $state, $country, $zip_code]))}}')
            ->addColumn('due', function($row) {
    if (!auth()->user()->can('supplier.view_total_purchase_due')) {
        return '<span class="text-muted">Not available</span>';
    }
    // $due = $row->total_purchase - $row->purchase_paid - $row->total_ledger_discount;
    // return '<span class="contact_due" data-orig-value="'.$due.'" data-highlight=false>'.
    //     $this->transactionUtil->num_f($due, true).'</span>';

//edit for per purchase due
    $business_id = request()->session()->get('user.business_id');

    // Overall due used for sorting
    $overall_due = $row->total_purchase - $row->purchase_paid - $row->total_ledger_discount;

    // Build per-purchase outstanding list by reference number
    $purchase_transactions = \App\Transaction::where('business_id', $business_id)
        ->where('contact_id', $row->id)
        ->where('type', 'purchase')
        ->select('id', 'ref_no', 'final_total')
        ->get();

    $lines = [];
    foreach ($purchase_transactions as $purchase) {
        $paid = \App\TransactionPayment::where('transaction_id', $purchase->id)->sum('amount');
        $remaining = ($purchase->final_total ?? 0) - ($paid ?? 0);
        if ($remaining > 0.0001) {
            $ref = $purchase->ref_no ?: ('PO-' . $purchase->id);
            $lines[] = $ref . ' - ' . $this->transactionUtil->num_f($remaining, true);
        }
    }

    $content = empty($lines) ? $this->transactionUtil->num_f(0, true) : implode('<br>', $lines);

    return '<span class="contact_due" data-orig-value="'.$overall_due.'" data-highlight=false>'.$content.'</span>';



})

            ->addColumn('return_due', function($row) {
    if (!auth()->user()->can('supplier.view_total_purchase_return_due')) {
        return '<span class="text-muted">Not available</span>';
    }
    $return_due = $row->total_purchase_return - $row->purchase_return_paid;
    return '<span class="return_due" data-orig-value="'.$return_due.'" data-highlight=false">'.
        $this->transactionUtil->num_f($return_due, true).'</span>';
})
            
            ->addColumn(
                'action',
                function ($row) {
                    $html = '<div class="btn-group">
                    <button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-info tw-w-max  dropdown-toggle" 
                        data-toggle="dropdown" aria-expanded="false">'.
                        __('messages.actions').
                        '<span class="caret"></span><span class="sr-only">Toggle Dropdown
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-left" role="menu">';

                    $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'getPayContactDue'], [$row->id]).'?type=purchase" class="pay_purchase_due"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>'.__('lang_v1.pay').'</a></li>';

                    $return_due = $row->total_purchase_return - $row->purchase_return_paid;
                    if ($return_due > 0) {
                        $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'getPayContactDue'], [$row->id]).'?type=purchase_return" class="pay_purchase_due"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>'.__('lang_v1.receive_purchase_return_due').'</a></li>';
                    }

                    if (auth()->user()->can('supplier.view') || auth()->user()->can('supplier.view_own')) {
                        $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'"><i class="fas fa-eye" aria-hidden="true"></i>'.__('messages.view').'</a></li>';
                    }
                    if (auth()->user()->can('supplier.update')) {
                        $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'edit'], [$row->id]).'" class="edit_contact_button"><i class="glyphicon glyphicon-edit"></i>'.__('messages.edit').'</a></li>';
                    }
                    if (auth()->user()->can('supplier.delete')) {
                        $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'destroy'], [$row->id]).'" class="delete_contact_button"><i class="glyphicon glyphicon-trash"></i>'.__('messages.delete').'</a></li>';
                    }

                    if (auth()->user()->can('customer.update')) {
                        $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'updateStatus'], [$row->id]).'"class="update_contact_status"><i class="fas fa-power-off"></i>';

                        if ($row->contact_status == 'active') {
                            $html .= __('messages.deactivate');
                        } else {
                            $html .= __('messages.activate');
                        }

                        $html .= '</a></li>';
                    }

                    $html .= '<li class="divider"></li>';
                    if (auth()->user()->can('supplier.view_supplier_ledger')) {
                        $html .= '
                                <li>
                                    <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=ledger">
                                        <i class="fas fa-scroll" aria-hidden="true"></i>
                                        '.__('lang_v1.ledger').'
                                    </a>
                                </li>';

                        if (in_array($row->type, ['both', 'supplier'])) {
                            $html .= '<li>
                                <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=purchase">
                                    <i class="fas fa-arrow-circle-down" aria-hidden="true"></i>
                                    '.__('purchase.purchases').'
                                </a>
                            </li>
                            <li>
                                <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=stock_report">
                                    <i class="fas fa-hourglass-half" aria-hidden="true"></i>
                                    '.__('report.stock_report').'
                                </a>
                            </li>';
                        }

                        if (in_array($row->type, ['both', 'customer'])) {
                            $html .= '<li>
                                <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=sales">
                                    <i class="fas fa-arrow-circle-up" aria-hidden="true"></i>
                                    '.__('sale.sells').'
                                </a>
                            </li>';
                        }

                        $html .= '<li>
                                <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=documents_and_notes">
                                    <i class="fas fa-paperclip" aria-hidden="true"></i>
                                     '.__('lang_v1.documents_and_notes').'
                                </a>
                            </li>';
                    }
                    $html .= '</ul></div>';

                    return $html;
                }
            )
            // ->editColumn('opening_balance', function ($row) {
            //     $html = '<span data-orig-value="'.$row->opening_balance.'">'.$this->transactionUtil->num_f($row->opening_balance, true).'</span>';

            //     return $html;
            // })
            ->editColumn('opening_balance', function ($row) {
    if (!auth()->user()->can('supplier.view_opening_balance')) {
        return '<span class="text-muted">Not available</span>';
    }

    return '<span data-orig-value="'.$row->opening_balance.'">'.
           $this->transactionUtil->num_f($row->opening_balance, true).
           '</span>';
})

           ->editColumn('balance', function ($row) {
    if (!auth()->user()->can('supplier.view_advance_balance')) {
        return '<span class="text-muted">Not available</span>';
    }

    return '<span data-orig-value="'.$row->balance.'">'.
           $this->transactionUtil->num_f($row->balance, true).
           '</span>';
})
            
            ->editColumn('pay_term', '
                @if(!empty($pay_term_type) && !empty($pay_term_number))
                    {{$pay_term_number}}
                    @lang("lang_v1.".$pay_term_type)
                @endif
            ')
            ->editColumn('name', function ($row) {
                if ($row->contact_status == 'inactive') {
                    return $row->name.' <small class="label pull-right bg-red no-print">'.__('lang_v1.inactive').'</small>';
                } else {
                    return $row->name;
                }
            })
            ->editColumn('created_at', '{{@format_date($created_at)}}')
            ->removeColumn('opening_balance_paid')
            ->removeColumn('type')
            ->removeColumn('id')
            ->removeColumn('total_purchase')
            ->removeColumn('purchase_paid')
            ->removeColumn('total_purchase_return')
            ->removeColumn('purchase_return_paid')
            ->filterColumn('address', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('address_line_1', 'like', "%{$keyword}%")
                    ->orWhere('address_line_2', 'like', "%{$keyword}%")
                    ->orWhere('city', 'like', "%{$keyword}%")
                    ->orWhere('state', 'like', "%{$keyword}%")
                    ->orWhere('country', 'like', "%{$keyword}%")
                    ->orWhere('zip_code', 'like', "%{$keyword}%")
                    ->orWhereRaw("CONCAT(COALESCE(address_line_1, ''), ', ', COALESCE(address_line_2, ''), ', ', COALESCE(city, ''), ', ', COALESCE(state, ''), ', ', COALESCE(country, '') ) like ?", ["%{$keyword}%"]);
                });
            })
            ->rawColumns(['contact_id','action','opening_balance',  'pay_term', 'due', 'return_due', 'name', 'balance'])
            ->make(true);
    }


    /**
     * Returns the database object for customer
     *
     * @return \Illuminate\Http\Response
     */
    //  Applied permissions on columns
    private function indexCustomer()
{
    if (! auth()->user()->can('customer.view') && ! auth()->user()->can('customer.view_own')) {
        abort(403, 'Unauthorized action.');
    }

    $business_id = request()->session()->get('user.business_id');
    $is_admin = $this->contactUtil->is_admin(auth()->user());

    $query = $this->contactUtil->getContactQuery($business_id, 'customer');

    if (request()->has('has_sell_due')) {
        $query->havingRaw('(total_invoice - invoice_received) > 0');
    }

    if (request()->has('has_sell_return')) {
        $query->havingRaw('total_sell_return > 0');
    }

    if (request()->has('has_advance_balance')) {
        $query->where('balance', '>', 0);
    }

    if (request()->has('has_opening_balance')) {
        $query->havingRaw('opening_balance > 0');
    }

    if (! empty(request()->input('assigned_to'))) {
        $query->join('user_contact_access AS uc', 'contacts.id', 'uc.contact_id')
            ->where('uc.user_id', request()->input('assigned_to'));
    }

    $has_no_sell_from = request()->input('has_no_sell_from', null);

    if ((! $is_admin && auth()->user()->can('customer_with_no_sell_one_month')) ||
        ($has_no_sell_from == 'one_month' && (auth()->user()->can('customer_with_no_sell_one_month') || auth()->user()->can('customer_irrespective_of_sell')))
    ) {
        $from_transaction_date = \Carbon::now()->subDays(30)->format('Y-m-d');
        $query->havingRaw("max_transaction_date < '{$from_transaction_date}'")
              ->orHavingRaw('transaction_date IS NULL');
    }

    if ((! $is_admin && auth()->user()->can('customer_with_no_sell_three_month')) ||
        ($has_no_sell_from == 'three_months' && (auth()->user()->can('customer_with_no_sell_three_month') || auth()->user()->can('customer_irrespective_of_sell')))
    ) {
        $from_transaction_date = \Carbon::now()->subMonths(3)->format('Y-m-d');
        $query->havingRaw("max_transaction_date < '{$from_transaction_date}'")
              ->orHavingRaw('transaction_date IS NULL');
    }

    if ((! $is_admin && auth()->user()->can('customer_with_no_sell_six_month')) ||
        ($has_no_sell_from == 'six_months' && (auth()->user()->can('customer_with_no_sell_six_month') || auth()->user()->can('customer_irrespective_of_sell')))
    ) {
        $from_transaction_date = \Carbon::now()->subMonths(6)->format('Y-m-d');
        $query->havingRaw("max_transaction_date < '{$from_transaction_date}'")
              ->orHavingRaw('transaction_date IS NULL');
    }

    if ((! $is_admin && auth()->user()->can('customer_with_no_sell_one_year')) ||
        ($has_no_sell_from == 'one_year' && (auth()->user()->can('customer_with_no_sell_one_year') || auth()->user()->can('customer_irrespective_of_sell')))
    ) {
        $from_transaction_date = \Carbon::now()->subYear()->format('Y-m-d');
        $query->havingRaw("max_transaction_date < '{$from_transaction_date}'")
              ->orHavingRaw('transaction_date IS NULL');
    }

    if (! empty(request()->input('customer_group_id'))) {
        $query->where('contacts.customer_group_id', request()->input('customer_group_id'));
    }

    if (! empty(request()->input('contact_status'))) {
        $query->where('contacts.contact_status', request()->input('contact_status'));
    }

    $contacts = Datatables::of($query)
        ->addColumn('address', '{{implode(", ", array_filter([$address_line_1, $address_line_2, $city, $state, $country, $zip_code]))}}')

        ->addColumn('due', function ($row) {
            if (!auth()->user()->can('customer.view_total_sell_due')) {
                return '<span class="text-muted">Not available</span>';
            }
            $due = $row->total_invoice - $row->invoice_received - $row->total_ledger_discount;
            return '<span class="contact_due" data-orig-value="'.$due.'" data-highlight=true>'.
                $this->transactionUtil->num_f($due, true).'</span>';
        })

        ->addColumn('return_due', function ($row) {
            if (!auth()->user()->can('customer.view_total_sell_return_due')) {
                return '<span class="text-muted">Not available</span>';
            }
            $return_due = $row->total_sell_return - $row->sell_return_paid;
            return '<span class="return_due" data-orig-value="'.$return_due.'" data-highlight=false>'.
                $this->transactionUtil->num_f($return_due, true).'</span>';
        })

        ->addColumn('action', function ($row) {
            $html = '<div class="btn-group">
                <button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline tw-dw-btn-info tw-w-max dropdown-toggle" 
                    data-toggle="dropdown" aria-expanded="false">'.
                __('messages.actions').
                '<span class="caret"></span><span class="sr-only">Toggle Dropdown</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-left" role="menu">';

            $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'getPayContactDue'], [$row->id]).'?type=sell" class="pay_sale_due"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>'.__('lang_v1.pay').'</a></li>';

            $return_due = $row->total_sell_return - $row->sell_return_paid;
            if ($return_due > 0) {
                $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'getPayContactDue'], [$row->id]).'?type=sell_return" class="pay_purchase_due"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>'.__('lang_v1.pay_sell_return_due').'</a></li>';
            }

            if (auth()->user()->can('customer.view') || auth()->user()->can('customer.view_own')) {
                $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'"><i class="fas fa-eye" aria-hidden="true"></i>'.__('messages.view').'</a></li>';
            }

            if (auth()->user()->can('customer.update')) {
                $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'edit'], [$row->id]).'" class="edit_contact_button"><i class="glyphicon glyphicon-edit"></i>'.__('messages.edit').'</a></li>';
            }

            if (! $row->is_default && auth()->user()->can('customer.delete')) {
                $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'destroy'], [$row->id]).'" class="delete_contact_button"><i class="glyphicon glyphicon-trash"></i>'.__('messages.delete').'</a></li>';
            }

            if (auth()->user()->can('customer.update') && ! $row->is_default) {
                $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'updateStatus'], [$row->id]).'" class="update_contact_status"><i class="fas fa-power-off"></i>';
                $html .= $row->contact_status == 'active' ? __('messages.deactivate') : __('messages.activate');
                $html .= '</a></li>';
            }

            $html .= '<li class="divider"></li>';
            if (auth()->user()->can('customer.view')) {
                $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=ledger"><i class="fas fa-scroll" aria-hidden="true"></i>'.__('lang_v1.ledger').'</a></li>';
                if (in_array($row->type, ['both', 'supplier'])) {
                    $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=purchase"><i class="fas fa-arrow-circle-down" aria-hidden="true"></i>'.__('purchase.purchases').'</a></li>';
                    $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=stock_report"><i class="fas fa-hourglass-half" aria-hidden="true"></i>'.__('report.stock_report').'</a></li>';
                }
                if (in_array($row->type, ['both', 'customer'])) {
                    $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=sales"><i class="fas fa-arrow-circle-up" aria-hidden="true"></i>'.__('sale.sells').'</a></li>';
                }
                $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=documents_and_notes"><i class="fas fa-paperclip" aria-hidden="true"></i>'.__('lang_v1.documents_and_notes').'</a></li>';
            }

            $html .= '</ul></div>';
            return $html;
        })

        ->editColumn('opening_balance', function ($row) {
            if (!auth()->user()->can('customer.view_opening_balance')) {
                return '<span class="text-muted">Not available</span>';
            }
            return '<span data-orig-value="'.$row->opening_balance.'">'.
                   $this->transactionUtil->num_f($row->opening_balance, true).'</span>';
        })

        ->editColumn('balance', function ($row) {
            if (!auth()->user()->can('customer.view_advance_balance')) {
                return '<span class="text-muted">Not available</span>';
            }
            return '<span data-orig-value="'.$row->balance.'">'.
                   $this->transactionUtil->num_f($row->balance, true).'</span>';
        })

        ->editColumn('credit_limit', function ($row) {
            if (!auth()->user()->can('customer.view_credit_limit')) {
                return '<span class="text-muted">Not available</span>';
            }
            return is_null($row->credit_limit)
                ? __('lang_v1.no_limit')
                : '<span data-orig-value="'.$row->credit_limit.'">'.$this->transactionUtil->num_f($row->credit_limit, true).'</span>';
        })

        ->editColumn('pay_term', '
            @if(!empty($pay_term_type) && !empty($pay_term_number))
                {{$pay_term_number}} @lang("lang_v1.".$pay_term_type)
            @endif
        ')

        ->editColumn('name', function ($row) {
            $name = $row->name;
            if ($row->contact_status == 'inactive') {
                $name .= ' <small class="label pull-right bg-red no-print">'.__('lang_v1.inactive').'</small>';
            }
            if (! empty($row->converted_by)) {
                $name .= '<span class="label bg-info label-round no-print" data-toggle="tooltip" title="Converted from leads"><i class="fas fa-sync-alt"></i></span>';
            }
            return $name;
        })

        ->editColumn('total_rp', '{{$total_rp ?? 0}}')
        ->editColumn('created_at', '{{@format_date($created_at)}}')

        ->removeColumn('total_invoice')
        ->removeColumn('opening_balance_paid')
        ->removeColumn('invoice_received')
        ->removeColumn('state')
        ->removeColumn('country')
        ->removeColumn('city')
        ->removeColumn('type')
        ->removeColumn('id')
        ->removeColumn('is_default')
        ->removeColumn('total_sell_return')
        ->removeColumn('sell_return_paid')

        ->filterColumn('address', function ($query, $keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('address_line_1', 'like', "%{$keyword}%")
                    ->orWhere('address_line_2', 'like', "%{$keyword}%")
                    ->orWhere('city', 'like', "%{$keyword}%")
                    ->orWhere('state', 'like', "%{$keyword}%")
                    ->orWhere('country', 'like', "%{$keyword}%")
                    ->orWhere('zip_code', 'like', "%{$keyword}%")
                    ->orWhereRaw("CONCAT(COALESCE(address_line_1, ''), ', ', COALESCE(address_line_2, ''), ', ', COALESCE(city, ''), ', ', COALESCE(state, ''), ', ', COALESCE(country, '') ) like ?", ["%{$keyword}%"]);
            });
        });

    $reward_enabled = (request()->session()->get('business.enable_rp') == 1);
    if (! $reward_enabled) {
        $contacts->removeColumn('total_rp');
    }

    return $contacts->rawColumns(['action', 'opening_balance', 'credit_limit', 'pay_term', 'due', 'return_due', 'name', 'balance'])
                    ->make(true);
}

    
    
    
    // private function indexCustomer()
    // {
        
      
    //     if (! auth()->user()->can('customer.view') && ! auth()->user()->can('customer.view_own')) {
    //         abort(403, 'Unauthorized action.');
    //     }

        
    //     $business_id = request()->session()->get('user.business_id');

    //     $is_admin = $this->contactUtil->is_admin(auth()->user());

    //     $query = $this->contactUtil->getContactQuery($business_id, 'customer');
        

    //     if (request()->has('has_sell_due')) {
    //         $query->havingRaw('(total_invoice - invoice_received) > 0');
    //     }

    //     if (request()->has('has_sell_return')) {
    //         $query->havingRaw('total_sell_return > 0');
    //     }

    //     if (request()->has('has_advance_balance')) {
    //         $query->where('balance', '>', 0);
    //     }

    //     if (request()->has('has_opening_balance')) {
    //         $query->havingRaw('opening_balance > 0');
    //     }

    //     if (! empty(request()->input('assigned_to'))) {
    //         $query->join('user_contact_access AS uc', 'contacts.id', 'uc.contact_id')
    //             ->where('uc.user_id', request()->input('assigned_to'));
    //     }

    //     $has_no_sell_from = request()->input('has_no_sell_from', null);

    //     if (
    //         (! $is_admin && auth()->user()->can('customer_with_no_sell_one_month')) ||
    //         ($has_no_sell_from == 'one_month' && (auth()->user()->can('customer_with_no_sell_one_month') || auth()->user()->can('customer_irrespective_of_sell')))
    //         ) {
    //         $from_transaction_date = \Carbon::now()->subDays(30)->format('Y-m-d');
    //         $query->havingRaw("max_transaction_date < '{$from_transaction_date}'")
    //                  ->orHavingRaw('transaction_date IS NULL');
    //     }

    //     if (
    //         (! $is_admin && auth()->user()->can('customer_with_no_sell_three_month')) ||
    //         ($has_no_sell_from == 'three_months' && (auth()->user()->can('customer_with_no_sell_three_month') || auth()->user()->can('customer_irrespective_of_sell')))
    //     ) {
    //         $from_transaction_date = \Carbon::now()->subMonths(3)->format('Y-m-d');
    //         $query->havingRaw("max_transaction_date < '{$from_transaction_date}'")
    //                  ->orHavingRaw('transaction_date IS NULL');
    //     }

    //     if (
    //         (! $is_admin && auth()->user()->can('customer_with_no_sell_six_month')) ||
    //         ($has_no_sell_from == 'six_months' && (auth()->user()->can('customer_with_no_sell_six_month') || auth()->user()->can('customer_irrespective_of_sell')))
    //     ) {
    //         $from_transaction_date = \Carbon::now()->subMonths(6)->format('Y-m-d');
    //         $query->havingRaw("max_transaction_date < '{$from_transaction_date}'")
    //                  ->orHavingRaw('transaction_date IS NULL');
    //     }

    //     if ((! $is_admin && auth()->user()->can('customer_with_no_sell_one_year')) ||
    //         ($has_no_sell_from == 'one_year' && (auth()->user()->can('customer_with_no_sell_one_year') || auth()->user()->can('customer_irrespective_of_sell')))
    //     ) {
    //         $from_transaction_date = \Carbon::now()->subYear()->format('Y-m-d');
    //         $query->havingRaw("max_transaction_date < '{$from_transaction_date}'")
    //                  ->orHavingRaw('transaction_date IS NULL');
    //     }

    //     if (! empty(request()->input('customer_group_id'))) {
    //         $query->where('contacts.customer_group_id', request()->input('customer_group_id'));
    //     }

    //     if (! empty(request()->input('contact_status'))) {
    //         $query->where('contacts.contact_status', request()->input('contact_status'));
    //     }

    //     $contacts = Datatables::of($query)
    //         ->addColumn('address', '{{implode(", ", array_filter([$address_line_1, $address_line_2, $city, $state, $country, $zip_code]))}}')
    //         ->addColumn(
    //             'due',
    //             '<span class="contact_due" data-orig-value="{{$total_invoice - $invoice_received - $total_ledger_discount}}" data-highlight=true>@format_currency($total_invoice - $invoice_received - $total_ledger_discount)</span>'
    //         )
    //         ->addColumn(
    //             'return_due',
    //             '<span class="return_due" data-orig-value="{{$total_sell_return - $sell_return_paid}}" data-highlight=false>@format_currency($total_sell_return - $sell_return_paid)</span>'
    //         )
    //         ->addColumn(
    //             'action',
    //             function ($row) {
    //                 $html = '<div class="btn-group">
    //                 <button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-info tw-w-max dropdown-toggle" 
    //                     data-toggle="dropdown" aria-expanded="false">'.
    //                     __('messages.actions').
    //                     '<span class="caret"></span><span class="sr-only">Toggle Dropdown
    //                     </span>
    //                 </button>
    //                 <ul class="dropdown-menu dropdown-menu-left" role="menu">';

    //                 $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'getPayContactDue'], [$row->id]).'?type=sell" class="pay_sale_due"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>'.__('lang_v1.pay').'</a></li>';
    //                 $return_due = $row->total_sell_return - $row->sell_return_paid;
    //                 if ($return_due > 0) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\TransactionPaymentController::class, 'getPayContactDue'], [$row->id]).'?type=sell_return" class="pay_purchase_due"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>'.__('lang_v1.pay_sell_return_due').'</a></li>';
    //                 }

    //                 if (auth()->user()->can('customer.view') || auth()->user()->can('customer.view_own')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'"><i class="fas fa-eye" aria-hidden="true"></i>'.__('messages.view').'</a></li>';
    //                 }
    //                 if (auth()->user()->can('customer.update')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'edit'], [$row->id]).'" class="edit_contact_button"><i class="glyphicon glyphicon-edit"></i>'.__('messages.edit').'</a></li>';
    //                 }
    //                 if (! $row->is_default && auth()->user()->can('customer.delete')) {
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'destroy'], [$row->id]).'" class="delete_contact_button"><i class="glyphicon glyphicon-trash"></i>'.__('messages.delete').'</a></li>';
    //                 }

    //                 if (auth()->user()->can('customer.update')) {
    //                 if(!$row->is_default){
    //                     $html .= '<li><a href="'.action([\App\Http\Controllers\ContactController::class, 'updateStatus'], [$row->id]).'"class="update_contact_status"><i class="fas fa-power-off"></i>';

    //                     if ($row->contact_status == 'active') {
    //                         $html .= __('messages.deactivate');
    //                     } else {
    //                         $html .= __('messages.activate');
    //                     }
    //                     $html .= '</a></li>';
    //                 }
                       
    //                 }

    //                 $html .= '<li class="divider"></li>';
    //                 if (auth()->user()->can('customer.view')) {
    //                     $html .= '
    //                             <li>
    //                                 <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=ledger">
    //                                     <i class="fas fa-scroll" aria-hidden="true"></i>
    //                                     '.__('lang_v1.ledger').'
    //                                 </a>
    //                             </li>';

    //                     if (in_array($row->type, ['both', 'supplier'])) {
    //                         $html .= '<li>
    //                             <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=purchase">
    //                                 <i class="fas fa-arrow-circle-down" aria-hidden="true"></i>
    //                                 '.__('purchase.purchases').'
    //                             </a>
    //                         </li>
    //                         <li>
    //                             <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=stock_report">
    //                                 <i class="fas fa-hourglass-half" aria-hidden="true"></i>
    //                                 '.__('report.stock_report').'
    //                             </a>
    //                         </li>';
    //                     }

    //                     if (in_array($row->type, ['both', 'customer'])) {
    //                         $html .= '<li>
    //                             <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=sales">
    //                                 <i class="fas fa-arrow-circle-up" aria-hidden="true"></i>
    //                                 '.__('sale.sells').'
    //                             </a>
    //                         </li>';
    //                     }

    //                     $html .= '<li>
    //                             <a href="'.action([\App\Http\Controllers\ContactController::class, 'show'], [$row->id]).'?view=documents_and_notes">
    //                                 <i class="fas fa-paperclip" aria-hidden="true"></i>
    //                                  '.__('lang_v1.documents_and_notes').'
    //                             </a>
    //                         </li>';
    //                 }
    //                 $html .= '</ul></div>';

    //                 return $html;
    //             }
    //         )
    //         ->editColumn('opening_balance', function ($row) {
    //             $html = '<span data-orig-value="'.$row->opening_balance.'">'.$this->transactionUtil->num_f($row->opening_balance, true).'</span>';

    //             return $html;
    //         })
    //         ->editColumn('balance', function ($row) {
    //             $html = '<span data-orig-value="'.$row->balance.'">'.$this->transactionUtil->num_f($row->balance, true).'</span>';

    //             return $html;
    //         })
    //         ->editColumn('credit_limit', function ($row) {
    //             $html = __('lang_v1.no_limit');
    //             if (! is_null($row->credit_limit)) {
    //                 $html = '<span data-orig-value="'.$row->credit_limit.'">'.$this->transactionUtil->num_f($row->credit_limit, true).'</span>';
    //             }

    //             return $html;
    //         })
    //         ->editColumn('pay_term', '
    //             @if(!empty($pay_term_type) && !empty($pay_term_number))
    //                 {{$pay_term_number}}
    //                 @lang("lang_v1.".$pay_term_type)
    //             @endif
    //         ')
    //         ->editColumn('name', function ($row) {
    //             $name = $row->name;
    //             if ($row->contact_status == 'inactive') {
    //                 $name = $row->name.' <small class="label pull-right bg-red no-print">'.__('lang_v1.inactive').'</small>';
    //             }

    //             if (! empty($row->converted_by)) {
    //                 $name .= '<span class="label bg-info label-round no-print" data-toggle="tooltip" title="Converted from leads"><i class="fas fa-sync-alt"></i></span>';
    //             }

    //             return $name;
    //         })
    //         ->editColumn('total_rp', '{{$total_rp ?? 0}}')
    //         ->editColumn('created_at', '{{@format_date($created_at)}}')
    //         ->removeColumn('total_invoice')
    //         ->removeColumn('opening_balance_paid')
    //         ->removeColumn('invoice_received')
    //         ->removeColumn('state')
    //         ->removeColumn('country')
    //         ->removeColumn('city')
    //         ->removeColumn('type')
    //         ->removeColumn('id')
    //         ->removeColumn('is_default')
    //         ->removeColumn('total_sell_return')
    //         ->removeColumn('sell_return_paid')
    //         ->filterColumn('address', function ($query, $keyword) {
    //             $query->where(function ($q) use ($keyword) {
    //                 $q->where('address_line_1', 'like', "%{$keyword}%")
    //                 ->orWhere('address_line_2', 'like', "%{$keyword}%")
    //                 ->orWhere('city', 'like', "%{$keyword}%")
    //                 ->orWhere('state', 'like', "%{$keyword}%")
    //                 ->orWhere('country', 'like', "%{$keyword}%")
    //                 ->orWhere('zip_code', 'like', "%{$keyword}%")
    //                 ->orWhereRaw("CONCAT(COALESCE(address_line_1, ''), ', ', COALESCE(address_line_2, ''), ', ', COALESCE(city, ''), ', ', COALESCE(state, ''), ', ', COALESCE(country, '') ) like ?", ["%{$keyword}%"]);
    //             });
    //         });
    //     $reward_enabled = (request()->session()->get('business.enable_rp') == 1) ? true : false;
    //     if (! $reward_enabled) {
    //         $contacts->removeColumn('total_rp');
    //     }

    //     return $contacts->rawColumns(['action', 'opening_balance', 'credit_limit', 'pay_term', 'due', 'return_due', 'name', 'balance'])
    //                     ->make(true);
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! auth()->user()->can('supplier.create') && ! auth()->user()->can('customer.create') && ! auth()->user()->can('customer.view_own') && ! auth()->user()->can('supplier.view_own')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        //Check if subscribed or not
        if (! $this->moduleUtil->isSubscribed($business_id)) {
            return $this->moduleUtil->expiredResponse();
        }

        $types = [];
        if (auth()->user()->can('supplier.create') || auth()->user()->can('supplier.view_own')) {
            $types['supplier'] = __('report.supplier');
        }
        if (auth()->user()->can('customer.create') || auth()->user()->can('customer.view_own')) {
            $types['customer'] = __('report.customer');
        }
        if (auth()->user()->can('supplier.create') && auth()->user()->can('customer.create') || auth()->user()->can('supplier.view_own') || auth()->user()->can('customer.view_own')) {
            $types['both'] = __('lang_v1.both_supplier_customer');
        }

        $customer_groups = CustomerGroup::forDropdown($business_id);
        $selected_type = request()->type;

        $module_form_parts = $this->moduleUtil->getModuleData('contact_form_part');

        //Added check because $users is of no use if enable_contact_assign if false
        $users = config('constants.enable_contact_assign') ? User::forDropdown($business_id, false, false, false, true) : [];

        return view('contact.create')
            ->with(compact('types', 'customer_groups', 'selected_type', 'module_form_parts', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (! auth()->user()->can('supplier.create') && ! auth()->user()->can('customer.create') && ! auth()->user()->can('customer.view_own') && ! auth()->user()->can('supplier.view_own')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = $request->session()->get('user.business_id');

            if (! $this->moduleUtil->isSubscribed($business_id)) {
                return $this->moduleUtil->expiredResponse();
            }
// added pan_number
            $input = $request->only(['type','pan_number', 'supplier_business_name',
                'prefix', 'first_name', 'middle_name', 'last_name', 'tax_number', 'pay_term_number',
                 'pay_term_type', 'mobile', 'landline', 'alternate_number', 'city', 'state', 'country', 'address_line_1', 'address_line_2', 'customer_group_id', 'zip_code', 'contact_id',
                  'custom_field1', 'custom_field2', 'custom_field3', 'custom_field4', 'custom_field5', 'custom_field6', 'custom_field7', 'custom_field8', 'custom_field9', 'custom_field10',
                   'email', 'shipping_address', 'position', 'dob', 'shipping_custom_field_details',
                    'assigned_to_users','bank_name' ,'bank_account','bank_branch','ifsc_code' ]);

            $name_array = [];

            if (! empty($input['prefix'])) {
                $name_array[] = $input['prefix'];
            }
            if (! empty($input['first_name'])) {
                $name_array[] = $input['first_name'];
            }
            if (! empty($input['middle_name'])) {
                $name_array[] = $input['middle_name'];
            }
            if (! empty($input['last_name'])) {
                $name_array[] = $input['last_name'];
            }

            $input['contact_type'] = $request->input('contact_type_radio');

            $input['name'] = trim(implode(' ', $name_array));

            if (! empty($request->input('is_export'))) {
                $input['is_export'] = true;
                $input['export_custom_field_1'] = $request->input('export_custom_field_1');
                $input['export_custom_field_2'] = $request->input('export_custom_field_2');
                $input['export_custom_field_3'] = $request->input('export_custom_field_3');
                $input['export_custom_field_4'] = $request->input('export_custom_field_4');
                $input['export_custom_field_5'] = $request->input('export_custom_field_5');
                $input['export_custom_field_6'] = $request->input('export_custom_field_6');
            }

            if (! empty($input['dob'])) {
                $input['dob'] = $this->commonUtil->uf_date($input['dob']);
            }

            $input['business_id'] = $business_id;
            $input['created_by'] = $request->session()->get('user.id');

            $input['credit_limit'] = $request->input('credit_limit') != '' ? $this->commonUtil->num_uf($request->input('credit_limit')) : null;
            $input['opening_balance'] = $this->commonUtil->num_uf($request->input('opening_balance'));

            // dd('input',$input);
            DB::beginTransaction();
            $output = $this->contactUtil->createNewContact($input);

            event(new ContactCreatedOrModified($input, 'added'));

            $this->moduleUtil->getModuleData('after_contact_saved', ['contact' => $output['data'], 'input' => $request->input()]);

            $this->contactUtil->activityLog($output['data'], 'added');

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => false,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (! auth()->user()->can('supplier.view') && ! auth()->user()->can('customer.view') && ! auth()->user()->can('customer.view_own') && ! auth()->user()->can('supplier.view_own')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $contact = $this->contactUtil->getContactInfo($business_id, $id);

        $is_selected_contacts = User::isSelectedContacts(auth()->user()->id);
        $user_contacts = [];
        if ($is_selected_contacts) {
            $user_contacts = auth()->user()->contactAccess->pluck('id')->toArray();
        }

        if (! auth()->user()->can('supplier.view') && auth()->user()->can('supplier.view_own')) {
            if ($contact->created_by != auth()->user()->id & ! in_array($contact->id, $user_contacts)) {
                abort(403, 'Unauthorized action.');
            }
        }
        if (! auth()->user()->can('customer.view') && auth()->user()->can('customer.view_own')) {
            if ($contact->created_by != auth()->user()->id & ! in_array($contact->id, $user_contacts)) {
                abort(403, 'Unauthorized action.');
            }
        }

        $reward_enabled = (request()->session()->get('business.enable_rp') == 1 && in_array($contact->type, ['customer', 'both'])) ? true : false;

        $contact_dropdown = Contact::contactDropdown($business_id, false, false);

        $business_locations = BusinessLocation::forDropdown($business_id, true);

        //get contact view type : ledger, notes etc.
        $view_type = request()->get('view');
        if (is_null($view_type)) {
            $view_type = 'ledger';
        }

        $contact_view_tabs = $this->moduleUtil->getModuleData('get_contact_view_tabs');

        $activities = Activity::forSubject($contact)
           ->with(['causer', 'subject'])
           ->latest()
           ->get();

        // Get invoice advice data for suppliers
        $invoice_advice_data = [];
        if (in_array($contact->type, ['both', 'supplier'])) {
            $invoice_advice_data = $this->getInvoiceAdviceData($business_id, $id);
        }
        // dd($invoice_advice_data);

        // Always load custom ledger data so it's available when the user clicks the tab
        $custom_ledger = $this->getCustomLedgerData($contact->id, $business_id);

        return view('contact.show')
             ->with(compact('contact', 'reward_enabled', 'contact_dropdown', 'business_locations', 'view_type', 'contact_view_tabs', 'activities', 'invoice_advice_data', 'custom_ledger'));
    }

    private function getCustomLedgerData($contact_id, $business_id)
    {
        $transactions = \App\Transaction::where('contact_id', $contact_id)
            ->whereIn('type', ['opening_balance', 'sell', 'purchase', 'sell_return', 'purchase_return'])
            ->where(function($query) {
                $query->where('type', '!=', 'sell')
                      ->orWhere('status', 'final');
            })
            ->get();

        // Payments linked to transactions of this contact, OR advance payments for this contact
        $payments = \App\TransactionPayment::where(function($query) use ($contact_id, $business_id) {
                $query->whereHas('transaction', function($q) use ($contact_id) {
                    $q->where('contact_id', $contact_id);
                })
                ->orWhere(function($q) use ($contact_id, $business_id) {
                    $q->whereNull('transaction_id')
                      ->where('payment_for', $contact_id)
                      ->where('business_id', $business_id);
                });
            })
            ->get();

        // Fetch actual received goods totals for purchase transactions having GRN
        $purchase_ids = $transactions->where('type', 'purchase')->pluck('id')->toArray();
        $grn_totals = [];
        $po_gross_totals = [];
        if (!empty($purchase_ids)) {
            $po_lines_calc = \DB::table('purchase_lines')
                ->whereIn('transaction_id', $purchase_ids)
                ->groupBy('transaction_id')
                ->select(
                    'transaction_id',
                    \DB::raw('SUM(quantity * (COALESCE(pp_without_discount, purchase_price) + COALESCE(item_tax, 0))) as ordered_gross'),
                    \DB::raw('SUM(quantity * COALESCE(pp_without_discount, purchase_price) * COALESCE(discount_percent, 0) / 100) as ordered_discount')
                )
                ->get()
                ->keyBy('transaction_id');

            foreach ($po_lines_calc as $pid => $plc) {
                if ($plc->ordered_discount > 0) {
                    $po_gross_totals[$pid] = (float) $plc->ordered_gross;
                }
            }

            // Method 1: from grn_lines (most accurate)
            $grn_data = \DB::table('grn_lines')
                ->join('purchase_lines', 'grn_lines.purchase_line_id', '=', 'purchase_lines.id')
                ->whereIn('grn_lines.purchase_id', $purchase_ids)
                ->groupBy('grn_lines.purchase_id')
                ->select(
                    'grn_lines.purchase_id',
                    \DB::raw('SUM(grn_lines.received_weight * (COALESCE(purchase_lines.pp_without_discount, purchase_lines.purchase_price) + COALESCE(purchase_lines.item_tax, 0))) as gross_total'),
                    \DB::raw('SUM(grn_lines.received_weight * purchase_lines.purchase_price_inc_tax) as net_total'),
                    \DB::raw('SUM(grn_lines.received_weight * COALESCE(purchase_lines.pp_without_discount, purchase_lines.purchase_price) * COALESCE(purchase_lines.discount_percent, 0) / 100) as discount_total')
                )
                ->get()
                ->keyBy('purchase_id');

            foreach ($grn_data as $pid => $gd) {
                if ($gd->discount_total > 0) {
                    $grn_totals[$pid] = (float) $gd->gross_total;
                } else {
                    $grn_totals[$pid] = (float) $gd->net_total;
                }
            }

            // Method 2: fallback for older GRNs without grn_lines
            $remaining_purchase_ids = array_diff($purchase_ids, array_keys($grn_totals));
            if (!empty($remaining_purchase_ids)) {
                $fallback_grns = \DB::table('g_r_n_s')
                    ->whereIn('purchase_id', $remaining_purchase_ids)
                    ->groupBy('purchase_id')
                    ->select('purchase_id', \DB::raw('SUM(received_quantity) as total_received_qty'))
                    ->pluck('total_received_qty', 'purchase_id')
                    ->toArray();

                if (!empty($fallback_grns)) {
                    $po_lines = \DB::table('purchase_lines')
                        ->whereIn('transaction_id', array_keys($fallback_grns))
                        ->groupBy('transaction_id')
                        ->select(
                            'transaction_id',
                            \DB::raw('SUM(quantity) as total_qty'),
                            \DB::raw('SUM(quantity * (COALESCE(pp_without_discount, purchase_price) + COALESCE(item_tax, 0))) as gross_total'),
                            \DB::raw('SUM(purchase_price_inc_tax * quantity) as net_total'),
                            \DB::raw('SUM(quantity * COALESCE(pp_without_discount, purchase_price) * COALESCE(discount_percent, 0) / 100) as discount_total')
                        )
                        ->get()
                        ->keyBy('transaction_id');

                    foreach ($fallback_grns as $pid => $rec_qty) {
                        if (isset($po_lines[$pid]) && $po_lines[$pid]->total_qty > 0 && !empty($rec_qty)) {
                            $ratio = $rec_qty / $po_lines[$pid]->total_qty;
                            if ($po_lines[$pid]->discount_total > 0) {
                                $grn_totals[$pid] = (float) ($po_lines[$pid]->gross_total * $ratio);
                            } else {
                                $grn_totals[$pid] = (float) ($po_lines[$pid]->net_total * $ratio);
                            }
                        }
                    }
                }
            }
        }

        $ledger_entries = [];

        foreach ($transactions as $transaction) {
            if (isset($po_gross_totals[$transaction->id])) {
                $ordered_total = (float) $po_gross_totals[$transaction->id];
            } elseif ($transaction->type == 'sell') {
                $ordered_total = $this->transactionUtil->getEffectiveSellTotal($transaction);
            } else {
                $ordered_total = (float) $transaction->final_total;
            }
            $actual_total = $ordered_total;

            if ($transaction->type == 'purchase' && isset($grn_totals[$transaction->id])) {
                $actual_total = (float) $grn_totals[$transaction->id];
                $trans_payments = $payments->where('transaction_id', $transaction->id);
                $total_paid_trans = 0;
                foreach ($trans_payments as $tp) {
                    $settled = $tp->amount 
                             + ($tp->tds_amount ?? 0) 
                             + ($tp->cash_discount_amount ?? 0) 
                             + ($tp->trade_discount_amount ?? 0) 
                             + ($tp->premium_amount ?? 0) 
                             + ($tp->gst_amount ?? 0);
                    $total_paid_trans += ($tp->is_return == 1 ? -$settled : $settled);
                }
                if (abs(round($actual_total) - $total_paid_trans) < 0.01) {
                    $actual_total = (float) round($actual_total);
                } else {
                    $actual_total = (float) round($actual_total, 2);
                }
            }

            $ledger_entries[] = [
                'date' => $transaction->transaction_date,
                'type' => 'transaction',
                'transaction_type' => $transaction->type,
                'ref_no' => in_array($transaction->type, ['sell', 'sell_return']) ? $transaction->invoice_no : $transaction->ref_no,
                'amount' => $actual_total,
                'ordered_amount' => $ordered_total,
                'timestamp' => strtotime($transaction->transaction_date)
            ];
        }

        foreach ($payments as $payment) {
            // Check if this payment is a change return (is_return = 1)
            $is_return = $payment->is_return;
            
            // Calculate total settled amount including deductions
            $total_settled = $payment->amount 
                           + ($payment->tds_amount ?? 0) 
                           + ($payment->cash_discount_amount ?? 0) 
                           + ($payment->trade_discount_amount ?? 0)
                           + ($payment->premium_amount ?? 0)
                           + ($payment->gst_amount ?? 0);
            
            $ledger_entries[] = [
                'date' => $payment->paid_on,
                'type' => 'payment',
                'transaction_type' => 'payment',
                'ref_no' => $payment->payment_ref_no,
                'amount' => $total_settled,
                'base_amount' => $payment->amount,
                'tds_amount' => $payment->tds_amount ?? 0,
                'cd_amount' => $payment->cash_discount_amount ?? 0,
                'td_amount' => $payment->trade_discount_amount ?? 0,
                'premium_amount' => $payment->premium_amount ?? 0,
                'gst_amount' => $payment->gst_amount ?? 0,
                'is_return' => $is_return,
                'timestamp' => strtotime($payment->paid_on)
            ];
        }
        $format2_entries = [];
        
        foreach ($transactions as $transaction) {
            if (in_array($transaction->type, ['sell', 'purchase', 'opening_balance'])) {
                $invoice_payments = $payments->where('transaction_id', $transaction->id);
                $total_paid = 0;
                $payment_details = [];
                
                foreach ($invoice_payments as $payment) {
                    $total_settled = $payment->amount 
                                   + ($payment->tds_amount ?? 0) 
                                   + ($payment->cash_discount_amount ?? 0) 
                                   + ($payment->trade_discount_amount ?? 0)
                                   + ($payment->premium_amount ?? 0)
                                   + ($payment->gst_amount ?? 0);
                    
                    if ($payment->is_return == 1) {
                        $total_paid -= $total_settled;
                    } else {
                        $total_paid += $total_settled;
                    }
                    
                    $payment_details[] = [
                        'date' => $payment->paid_on,
                        'amount' => $total_settled,
                        'base_amount' => $payment->amount,
                        'tds_amount' => $payment->tds_amount ?? 0,
                        'cd_amount' => $payment->cash_discount_amount ?? 0,
                        'td_amount' => $payment->trade_discount_amount ?? 0,
                        'premium_amount' => $payment->premium_amount ?? 0,
                        'gst_amount' => $payment->gst_amount ?? 0,
                    ];
                }

                if (isset($po_gross_totals[$transaction->id])) {
                    $ordered_total = (float) $po_gross_totals[$transaction->id];
                } elseif ($transaction->type == 'sell') {
                    $ordered_total = $this->transactionUtil->getEffectiveSellTotal($transaction);
                } else {
                    $ordered_total = (float) $transaction->final_total;
                }
                $actual_total = $ordered_total;

                if ($transaction->type == 'purchase' && isset($grn_totals[$transaction->id])) {
                    $actual_total = (float) $grn_totals[$transaction->id];
                    if (abs(round($actual_total) - $total_paid) < 0.01) {
                        $actual_total = (float) round($actual_total);
                    } else {
                        $actual_total = (float) round($actual_total, 2);
                    }
                }

                $due = max(0, $actual_total - $total_paid);
                if ($due < 0.01) {
                    $due = 0;
                }
                
                $format2_entries[] = [
                    'date' => $transaction->transaction_date,
                    'transaction_type' => $transaction->type,
                    'ref_no' => in_array($transaction->type, ['sell']) ? $transaction->invoice_no : $transaction->ref_no,
                    'ordered_amount' => $ordered_total,
                    'total_amount' => $actual_total,
                    'total_paid' => $total_paid,
                    'due' => $due,
                    'payment_details' => $payment_details,
                    'timestamp' => strtotime($transaction->transaction_date)
                ];
            }
        }
        
        // Sort by timestamp
        usort($ledger_entries, function($a, $b) {
            return $a['timestamp'] - $b['timestamp'];
        });

        usort($format2_entries, function($a, $b) {
            return $a['timestamp'] - $b['timestamp'];
        });

        return [
            'format1' => $ledger_entries,
            'format2' => $format2_entries
        ];
    }

    /**
     * Generate Payment Advice PDF
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function generatePaymentAdvicePdf($id)
    {
        if (!auth()->user()->can('supplier.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        
        $contact = Contact::where('business_id', $business_id)
            ->where('id', $id)
            ->first();

        if (!$contact) {
            abort(404);
        }

        // Get invoice advice data
        $invoice_advice_data = $this->getInvoiceAdviceData($business_id, $id);
        
        // Get selected invoice numbers from request
        $selected_invoices = request()->input('invoices', []);
        
        if (!empty($selected_invoices)) {
            // Normalize selected invoices - handle both array and single values
            if (!is_array($selected_invoices)) {
                $selected_invoices = [$selected_invoices];
            }
            
            // Filter invoices based on selection
            $filtered_data = [];
            foreach ($invoice_advice_data as $purchase_data) {
                $filtered_invoices = [];
                
                foreach ($purchase_data['invoices'] as $invoice) {
                    if (in_array(($invoice->invoice_key ?? $invoice->invoice_number), $selected_invoices)) {
                        $filtered_invoices[] = $invoice;
                    }
                }
                
                // Only add purchase group if it has invoices
                if (!empty($filtered_invoices)) {
                    $purchase_data['invoices'] = collect($filtered_invoices);
                    $filtered_data[] = $purchase_data;
                }
            }
            
            $invoice_advice_data = $filtered_data;
        }
        
        // Get business info
        $business = Business::find($business_id);
        
        // Prepare data for PDF
        $pdf_data = [
            'contact' => $contact,
            'business' => $business,
            'invoice_advice_data' => $invoice_advice_data,
            'date' => \Carbon\Carbon::now()->format('d/m/Y')
        ];

        $pdf = PDF::loadView('contact.payment_advice_pdf', $pdf_data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'isRemoteEnabled' => true
            ]);

        return $pdf->download('payment-advice-' . date('Ymd') . '.pdf');
    }

    /**
     * Get invoice advice data for a contact
     *
     * @param  int  $business_id
     * @param  int  $contact_id
     * @return array
     */
    private function groupInvoiceAdviceRows($grns)
    {
        return $grns->groupBy(function ($row) {
                return ($row->grn_id ?? '') . '|' . ($row->invoice_number ?? '') . '|' . ($row->truck_no ?? '');
            })
            ->map(function ($rows) {
                $first = $rows->first();
                $invoice = clone $first;
                $invoice->invoice_key = implode('|', [
                    $first->grn_id ?? '',
                    $first->invoice_number ?? '',
                    $first->truck_no ?? '',
                ]);
                $invoice->products = collect();
                $invoice->received_quantity = 0;
                $invoice->discount_amount = 0;
                $invoice->invoice_total = 0;
                $invoice->rebate_amount = (float) ($first->rebate_amount ?? 0);
                $invoice->paid_amount = (float) ($first->paid_amount ?? 0);

                foreach ($rows as $row) {
                    $qty = (float) ($row->received_quantity ?? 0);
                    $rate = (float) (($row->price_wo_discount ?? 0) + ($row->item_tax_on_price ?? 0));
                    $discount = (float) (($row->price_wo_discount ?? 0) * $qty * (($row->discount_percent ?? 0) / 100));
                    $lineAmount = max(0, ($qty * $rate) - $discount);

                    $invoice->received_quantity += $qty;
                    $invoice->discount_amount += $discount;
                    $invoice->invoice_total += $lineAmount;
                    $invoice->products->push((object) [
                        'name' => $row->product_name ?? 'N/A',
                        'received_quantity' => $qty,
                        'rate' => $rate,
                        'amount' => $lineAmount,
                    ]);
                }

                $invoice->invoice_total = max(0, $invoice->invoice_total - $invoice->rebate_amount);
                $invoice->product_name = $invoice->products->map(function ($product) {
                    return $product->name . ' (' . number_format($product->received_quantity, 2) . ')';
                })->implode(', ');

                return $invoice;
            })
            ->values();
    }
    private function getInvoiceAdviceData($business_id, $contact_id)
    {
        // Get all purchases for this supplier
        $purchases = Transaction::where('business_id', $business_id)
            ->where('contact_id', $contact_id)
            ->where('type', 'purchase')
            ->select('id', 'ref_no', 'transaction_date', 'final_total')
            ->orderBy('transaction_date', 'desc')
            ->get();

        $invoice_advice_data = [];

        foreach ($purchases as $purchase) {
            // Join GRNs with purchase_lines, taxes, and transaction_payments to fetch invoice calculation fields and payment status
            $grns = DB::table('g_r_n_s')
                ->leftJoin('grn_lines', 'g_r_n_s.id', '=', 'grn_lines.grn_id')
                ->leftJoin('purchase_lines', 'g_r_n_s.purchase_id', '=', 'purchase_lines.transaction_id')
                ->where(function ($query) {
                    $query->whereNull('grn_lines.purchase_line_id')
                        ->orWhereColumn('grn_lines.purchase_line_id', 'purchase_lines.id');
                })
                ->leftJoin('products', 'purchase_lines.product_id', '=', 'products.id')
                ->leftJoin('tax_rates', 'products.tax', '=', 'tax_rates.id')
                ->leftJoin('rebates', function ($join) {
                    $join->on('g_r_n_s.invoice_number', '=', 'rebates.invoice_number')
                        ->whereRaw('rebates.id = (SELECT MIN(r2.id) FROM rebates r2 WHERE r2.invoice_number = g_r_n_s.invoice_number AND (r2.purchase_line_id = purchase_lines.id OR (r2.purchase_line_id IS NULL AND r2.transaction_id = g_r_n_s.purchase_id)))');
                })
                ->leftJoin('transaction_payments', function ($join) use ($business_id) {
                    $join->on('g_r_n_s.invoice_number', '=', 'transaction_payments.grn_invoice_no')
                        ->on('g_r_n_s.purchase_id', '=', 'transaction_payments.transaction_id')
                        ->where('transaction_payments.business_id', $business_id);
                })
                ->where('g_r_n_s.purchase_id', $purchase->id)
                ->select(
                    'g_r_n_s.id as grn_id',
                    'g_r_n_s.invoice_number',
                    'g_r_n_s.net_weight',
                    'g_r_n_s.bill_weight',
                    DB::raw('COALESCE(grn_lines.received_weight, g_r_n_s.received_quantity) as received_quantity'),
                    'g_r_n_s.vehicle_number as truck_no',
                    'g_r_n_s.freight_amount',
                    'g_r_n_s.freight_payment_method',
                    'g_r_n_s.created_at',
                    'purchase_lines.id as purchase_line_id',
                    'purchase_lines.pp_without_discount as price_wo_discount',
                    'purchase_lines.item_tax as item_tax_on_price',
                    'purchase_lines.discount_percent as discount_percent',
                    'purchase_lines.purchase_price_inc_tax as price_inc_tax_and_discount',
                    'products.name as product_name',
                    'rebates.rebate_amount as rebate_amount',
                    'tax_rates.amount as tax_amount',
                    DB::raw('CASE WHEN transaction_payments.grn_invoice_no IS NOT NULL THEN "Paid" ELSE "Unpaid" END as payment_status'),
                    DB::raw('COALESCE(SUM(IF(transaction_payments.is_return = 1, -transaction_payments.amount, transaction_payments.amount + COALESCE(transaction_payments.tds_amount, 0) + COALESCE(transaction_payments.trade_discount_amount, 0) + COALESCE(transaction_payments.cash_discount_amount, 0) + COALESCE(transaction_payments.premium_amount, 0) + COALESCE(transaction_payments.gst_amount, 0))), 0) as paid_amount'),
                    DB::raw('MAX(transaction_payments.paid_on) as payment_date')
                )
                ->groupBy('g_r_n_s.invoice_number', 'g_r_n_s.net_weight', 'g_r_n_s.bill_weight', 'g_r_n_s.vehicle_number', 
                         'g_r_n_s.freight_amount', 'g_r_n_s.freight_payment_method', 'g_r_n_s.created_at',
                         'grn_lines.received_weight',
                         'purchase_lines.pp_without_discount', 'purchase_lines.item_tax', 'purchase_lines.discount_percent',
                         'purchase_lines.purchase_price_inc_tax', 'products.name', 'rebates.rebate_amount', 'tax_rates.amount')
                ->get();

            $grns = $this->groupInvoiceAdviceRows($grns);

            if ($grns->count() > 0) {
                $invoice_advice_data[] = [
                    'purchase_id' => $purchase->id,
                    'purchase_ref_no' => $purchase->ref_no,
                    'purchase_date' => $purchase->transaction_date,
                    'purchase_total' => $purchase->final_total,
                    'invoices' => $grns
                ];
            }
        }

        return $invoice_advice_data;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (! auth()->user()->can('supplier.update') && ! auth()->user()->can('customer.update') && ! auth()->user()->can('customer.view_own') && ! auth()->user()->can('supplier.view_own')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');
            $contact = Contact::where('business_id', $business_id)->find($id);

            if (! $this->moduleUtil->isSubscribed($business_id)) {
                return $this->moduleUtil->expiredResponse();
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

            $ob_transaction = Transaction::where('contact_id', $id)
                                            ->where('type', 'opening_balance')
                                            ->first();
            $opening_balance = ! empty($ob_transaction->final_total) ? $ob_transaction->final_total : 0;

            //Deduct paid amount from opening balance.
            if (! empty($opening_balance)) {
                $opening_balance_paid = $this->transactionUtil->getTotalAmountPaid($ob_transaction->id);
                if (! empty($opening_balance_paid)) {
                    $opening_balance = $opening_balance - $opening_balance_paid;
                }

                $opening_balance = $this->commonUtil->num_f($opening_balance);
            }

            //Added check because $users is of no use if enable_contact_assign if false
            $users = config('constants.enable_contact_assign') ? User::forDropdown($business_id, false, false, false, true) : [];

            return view('contact.edit')
                ->with(compact('contact', 'types', 'customer_groups', 'opening_balance', 'users'));
        }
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
        if (! auth()->user()->can('supplier.update') && ! auth()->user()->can('customer.update') && ! auth()->user()->can('customer.view_own') && ! auth()->user()->can('supplier.view_own')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $input = $request->only(['type', 'supplier_business_name', 'prefix', 'first_name', 'middle_name', 'last_name', 'tax_number', 'pay_term_number', 'pay_term_type', 'mobile', 'address_line_1', 'address_line_2', 'zip_code', 'dob', 'alternate_number', 'city', 'state', 'country', 'landline', 'customer_group_id', 'contact_id', 'custom_field1', 'custom_field2', 'custom_field3', 'custom_field4', 'custom_field5', 'custom_field6', 'custom_field7', 'custom_field8', 'custom_field9', 'custom_field10', 'email', 'shipping_address', 'position', 'shipping_custom_field_details', 'export_custom_field_1', 'export_custom_field_2', 'export_custom_field_3', 'export_custom_field_4', 'export_custom_field_5',
                    'export_custom_field_6', 'assigned_to_users','bank_name' ,'bank_account','bank_branch','ifsc_code' ]);

                $name_array = [];

                if (! empty($input['prefix'])) {
                    $name_array[] = $input['prefix'];
                }
                if (! empty($input['first_name'])) {
                    $name_array[] = $input['first_name'];
                }
                if (! empty($input['middle_name'])) {
                    $name_array[] = $input['middle_name'];
                }
                if (! empty($input['last_name'])) {
                    $name_array[] = $input['last_name'];
                }

                $input['contact_type'] = $request->input('contact_type_radio');



                $input['name'] = trim(implode(' ', $name_array));

                $input['is_export'] = ! empty($request->input('is_export')) ? 1 : 0;

                if (! $input['is_export']) {
                    unset($input['export_custom_field_1'], $input['export_custom_field_2'], $input['export_custom_field_3'], $input['export_custom_field_4'], $input['export_custom_field_5'], $input['export_custom_field_6']);
                }

                if (! empty($input['dob'])) {
                    $input['dob'] = $this->commonUtil->uf_date($input['dob']);
                }

                $input['credit_limit'] = $request->input('credit_limit') != '' ? $this->commonUtil->num_uf($request->input('credit_limit')) : null;

                $business_id = $request->session()->get('user.business_id');

                $input['opening_balance'] = $this->commonUtil->num_uf($request->input('opening_balance'));

                if (! $this->moduleUtil->isSubscribed($business_id)) {
                    return $this->moduleUtil->expiredResponse();
                }

                $output = $this->contactUtil->updateContact($input, $id, $business_id);

                event(new ContactCreatedOrModified($output['data'], 'updated'));

                $this->contactUtil->activityLog($output['data'], 'edited');
            } catch (\Exception $e) {
                \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

                $output = ['success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (! auth()->user()->can('supplier.delete') && ! auth()->user()->can('customer.delete') && ! auth()->user()->can('customer.view_own') && ! auth()->user()->can('supplier.view_own')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $business_id = request()->user()->business_id;

                //Check if any transaction related to this contact exists
                $count = Transaction::where('business_id', $business_id)
                                    ->where('contact_id', $id)
                                    ->count();
                if ($count == 0) {
                    $contact = Contact::where('business_id', $business_id)->findOrFail($id);
                    if (! $contact->is_default) {
                        $log_properities = [
                            'id' => $contact->id,
                            'name' => $contact->name,
                            'supplier_business_name' => $contact->supplier_business_name,
                        ];
                        $this->contactUtil->activityLog($contact, 'contact_deleted', $log_properities);

                        //Disable login for associated users
                        User::where('crm_contact_id', $contact->id)
                            ->update(['allow_login' => 0]);

                        $contact->delete();

                        event(new ContactCreatedOrModified($contact, 'deleted'));
                    }
                    $output = ['success' => true,
                        'msg' => __('contact.deleted_success'),
                    ];
                } else {
                    $output = ['success' => false,
                        'msg' => __('lang_v1.you_cannot_delete_this_contact'),
                    ];
                }
            } catch (\Exception $e) {
                \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

                $output = ['success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    /**
     * Retrieves list of customers, if filter is passed then filter it accordingly.
     *
     * @param  string  $q
     * @return JSON
     */
    public function getCustomers()
    {
        if (request()->ajax()) {
            $term = request()->input('q', '');

            $business_id = request()->session()->get('user.business_id');
            $user_id = request()->session()->get('user.id');

            $contacts = Contact::where('contacts.business_id', $business_id)
                            ->leftjoin('customer_groups as cg', 'cg.id', '=', 'contacts.customer_group_id')
                            ->active();

            if (! request()->has('all_contact')) {
                $contacts->onlyCustomers();
            }

            if (! empty($term)) {
                $contacts->where(function ($query) use ($term) {
                    $query->where('contacts.name', 'like', '%'.$term.'%')
                            ->orWhere('supplier_business_name', 'like', '%'.$term.'%')
                            ->orWhere('mobile', 'like', '%'.$term.'%')
                            ->orWhere('contacts.contact_id', 'like', '%'.$term.'%');
                });
            }

            $contacts->select(
                'contacts.id',
                DB::raw("IF(contacts.contact_id IS NULL OR contacts.contact_id='', contacts.name, CONCAT(contacts.name, ' (', contacts.contact_id, ')')) AS text"),
                'mobile',
                'address_line_1',
                'address_line_2',
                'city',
                'state',
                'country',
                'zip_code',
                'shipping_address',
                'pay_term_number',
                'pay_term_type',
                'balance',
                'supplier_business_name',
                'cg.amount as discount_percent',
                'cg.price_calculation_type',
                'cg.selling_price_group_id',
                'shipping_custom_field_details',
                'is_export',
                'export_custom_field_1',
                'export_custom_field_2',
                'export_custom_field_3',
                'export_custom_field_4',
                'export_custom_field_5',
                'export_custom_field_6'
            );

            if (request()->session()->get('business.enable_rp') == 1) {
                $contacts->addSelect('total_rp');
            }
            $contacts = $contacts->get();

            return json_encode($contacts);
        }
    }

    /**
     * Checks if the given contact id already exist for the current business.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function checkContactId(Request $request)
    {
        $contact_id = $request->input('contact_id');

        $valid = 'true';
        if (! empty($contact_id)) {
            $business_id = $request->session()->get('user.business_id');
            $hidden_id = $request->input('hidden_id');

            $query = Contact::where('business_id', $business_id)
                            ->where('contact_id', $contact_id);
            if (! empty($hidden_id)) {
                $query->where('id', '!=', $hidden_id);
            }
            $count = $query->count();
            if ($count > 0) {
                $valid = 'false';
            }
        }
        echo $valid;
        exit;
    }

    /**
     * Shows import option for contacts
     *
     * @param  \Illuminate\Http\Request
     * @return \Illuminate\Http\Response
     */
    public function getImportContacts()
    {
        if (! auth()->user()->can('supplier.create') && ! auth()->user()->can('customer.create')) {
            abort(403, 'Unauthorized action.');
        }

        $zip_loaded = extension_loaded('zip') ? true : false;

        //Check if zip extension it loaded or not.
        if ($zip_loaded === false) {
            $output = ['success' => 0,
                'msg' => 'Please install/enable PHP Zip archive for import',
            ];

            return view('contact.import')
                ->with('notification', $output);
        } else {
            return view('contact.import');
        }
    }

    /**
     * Imports contacts
     *
     * @param  \Illuminate\Http\Request
     * @return \Illuminate\Http\Response
     */
    public function postImportContacts(Request $request)
    {
        if (! auth()->user()->can('supplier.create') && ! auth()->user()->can('customer.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $notAllowed = $this->commonUtil->notAllowedInDemo();
            if (! empty($notAllowed)) {
                return $notAllowed;
            }

            //Set maximum php execution time
            ini_set('max_execution_time', 0);

            if ($request->hasFile('contacts_csv')) {
                $file = $request->file('contacts_csv');
                $parsed_array = Excel::toArray([], $file);
                //Remove header row
                $imported_data = array_splice($parsed_array[0], 1);

                $business_id = $request->session()->get('user.business_id');
                $user_id = $request->session()->get('user.id');

                $formated_data = [];

                $is_valid = true;
                $error_msg = '';

                DB::beginTransaction();
                foreach ($imported_data as $key => $value) {
                    //Check if 27 no. of columns exists
                    if (count($value) != 27) {
                        $is_valid = false;
                        $error_msg = 'Number of columns mismatch';
                        break;
                    }

                    $row_no = $key + 1;
                    $contact_array = [];

                    //Check contact type
                    $contact_type = '';
                    $contact_types = [
                        1 => 'customer',
                        2 => 'supplier',
                        3 => 'both',
                    ];
                    if (! empty($value[0])) {
                        $contact_type = strtolower(trim($value[0]));
                        if (in_array($contact_type, [1, 2, 3])) {
                            $contact_array['type'] = $contact_types[$contact_type];
                            $contact_type = $contact_types[$contact_type];
                        } else {
                            $is_valid = false;
                            $error_msg = "Invalid contact type $contact_type in row no. $row_no";
                            break;
                        }
                    } else {
                        $is_valid = false;
                        $error_msg = "Contact type is required in row no. $row_no";
                        break;
                    }

                    $contact_array['prefix'] = $value[1];
                    //Check contact name
                    // if (! empty($value[2])) {
                    //     $contact_array['first_name'] = $value[2];
                    // } else {
                    //     $is_valid = false;
                    //     $error_msg = "First name is required in row no. $row_no";
                    //     break;
                    // }
                    $contact_array['middle_name'] = $value[3];
                    $contact_array['last_name'] = $value[4];
                    $contact_array['name'] = implode(' ', [$contact_array['prefix'], $contact_array['first_name'], $contact_array['middle_name'], $contact_array['last_name']]);

                    //Check business name
                    if (! empty(trim($value[5]))) {
                        $contact_array['supplier_business_name'] = $value[5];
                    }

                    //Check supplier fields
                    if (in_array($contact_type, ['supplier', 'both'])) {
                        //Check pay term
                        if (trim($value[9]) != '') {
                            $contact_array['pay_term_number'] = trim($value[9]);
                        } else {
                            $is_valid = false;
                            $error_msg = "Pay term is required in row no. $row_no";
                            break;
                        }

                        //Check pay period
                        $pay_term_type = strtolower(trim($value[10]));
                        if (in_array($pay_term_type, ['days', 'months'])) {
                            $contact_array['pay_term_type'] = $pay_term_type;
                        } else {
                            $is_valid = false;
                            $error_msg = "Pay term period is required in row no. $row_no";
                            break;
                        }
                    }

                    //Check contact ID
                    if (! empty(trim($value[6]))) {
                        $count = Contact::where('business_id', $business_id)
                                    ->where('contact_id', $value[6])
                                    ->count();

                        if ($count == 0) {
                            $contact_array['contact_id'] = $value[6];
                        } else {
                            $is_valid = false;
                            $error_msg = "Contact ID already exists in row no. $row_no";
                            break;
                        }
                    }

                    //Tax number
                    if (! empty(trim($value[7]))) {
                        $contact_array['tax_number'] = $value[7];
                    }

                    //Check opening balance
                    if (! empty(trim($value[8])) && $value[8] != 0) {
                        $contact_array['opening_balance'] = trim($value[8]);
                    }

                    //Check credit limit
                    if (trim($value[11]) != '' && in_array($contact_type, ['customer', 'both'])) {
                        $contact_array['credit_limit'] = trim($value[11]);
                    }

                    //Check email
                    if (! empty(trim($value[12]))) {
                        if (filter_var(trim($value[12]), FILTER_VALIDATE_EMAIL)) {
                            $contact_array['email'] = $value[12];
                        } else {
                            $is_valid = false;
                            $error_msg = "Invalid email id in row no. $row_no";
                            break;
                        }
                    }

                    //Mobile number
                    if (! empty(trim($value[13]))) {
                        $contact_array['mobile'] = $value[13];
                    } else {
                        $is_valid = false;
                        $error_msg = "Mobile number is required in row no. $row_no";
                        break;
                    }

                    //Alt contact number
                    $contact_array['alternate_number'] = $value[14];

                    //Landline
                    $contact_array['landline'] = $value[15];

                    //City
                    $contact_array['city'] = $value[16];

                    //State
                    $contact_array['state'] = $value[17];

                    //Country
                    $contact_array['country'] = $value[18];

                    //address_line_1
                    $contact_array['address_line_1'] = $value[19];
                    //address_line_2
                    $contact_array['address_line_2'] = $value[20];
                    $contact_array['zip_code'] = $value[21];
                    $contact_array['dob'] = $value[22];

                    //Cust fields
                    $contact_array['custom_field1'] = $value[23];
                    $contact_array['custom_field2'] = $value[24];
                    $contact_array['custom_field3'] = $value[25];
                    $contact_array['custom_field4'] = $value[26];

                    $formated_data[] = $contact_array;
                }
                if (! $is_valid) {
                    throw new \Exception($error_msg);
                }

                if (! empty($formated_data)) {
                    foreach ($formated_data as $contact_data) {
                        $ref_count = $this->transactionUtil->setAndGetReferenceCount('contacts');
                        //Set contact id if empty
                        if (empty($contact_data['contact_id'])) {
                            $contact_data['contact_id'] = $this->commonUtil->generateReferenceNumber('contacts', $ref_count);
                        }

                        $opening_balance = 0;
                        if (isset($contact_data['opening_balance'])) {
                            $opening_balance = $contact_data['opening_balance'];
                            unset($contact_data['opening_balance']);
                        }

                        $contact_data['business_id'] = $business_id;
                        $contact_data['created_by'] = $user_id;

                        $contact = Contact::create($contact_data);

                        if (! empty($opening_balance)) {
                            $this->transactionUtil->createOpeningBalanceTransaction($business_id, $contact->id, $opening_balance, $user_id, false);
                        }

                        $this->transactionUtil->activityLog($contact, 'imported');
                    }
                }

                $output = ['success' => 1,
                    'msg' => __('product.file_imported_successfully'),
                ];

                DB::commit();
            }
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => 0,
                'msg' => $e->getMessage(),
            ];

            return redirect()->route('contacts.import')->with('notification', $output);
        }
        $type = ! empty($contact->type) && $contact->type != 'both' ? $contact->type : 'supplier';

        return redirect()->action([\App\Http\Controllers\ContactController::class, 'index'], ['type' => $type])->with('status', $output);
    }

    /**
     * Shows ledger for contacts
     *
     * @param  \Illuminate\Http\Request
     * @return \Illuminate\Http\Response
     */
    public function getLedger()
    {
        if (! auth()->user()->can('supplier.view') && ! auth()->user()->can('customer.view') && ! auth()->user()->can('supplier.view_own') && ! auth()->user()->can('customer.view_own')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $contact_id = request()->input('contact_id');

        $is_admin = $this->contactUtil->is_admin(auth()->user());

        $start_date = request()->start_date;
        $end_date = request()->end_date;
        $format = request()->format;
        $location_id = request()->location_id;

        $contact = Contact::find($contact_id);

        $is_selected_contacts = User::isSelectedContacts(auth()->user()->id);
        $user_contacts = [];
        if ($is_selected_contacts) {
            $user_contacts = auth()->user()->contactAccess->pluck('id')->toArray();
        }

        if (! auth()->user()->can('supplier.view') && auth()->user()->can('supplier.view_own')) {
            if ($contact->created_by != auth()->user()->id & ! in_array($contact->id, $user_contacts)) {
                abort(403, 'Unauthorized action.');
            }
        }
        if (! auth()->user()->can('customer.view') && auth()->user()->can('customer.view_own')) {
            if ($contact->created_by != auth()->user()->id & ! in_array($contact->id, $user_contacts)) {
                abort(403, 'Unauthorized action.');
            }
        }

        $line_details = $format == 'format_3' ? true : false;

        $ledger_details = $this->transactionUtil->getLedgerDetails($contact_id, $start_date, $end_date, $format, $location_id, $line_details);

        $location = null;
        if (! empty($location_id)) {
            $location = BusinessLocation::where('business_id', $business_id)->find($location_id);
        }
        if (request()->input('action') == 'pdf') {
            $output_file_name = 'Ledger-'.str_replace(' ', '-', $contact->name).'-'.$start_date.'-'.$end_date.'.pdf';
            $for_pdf = true;
            if ($format == 'format_2') {
                $html = view('contact.ledger_format_2')
                        ->with(compact('ledger_details', 'contact', 'for_pdf', 'location'))->render();
            } elseif ($format == 'format_3') {
                $html = view('contact.ledger_format_3')
                    ->with(compact('ledger_details', 'contact', 'location', 'is_admin', 'for_pdf'))->render();
            } else {
                $html = view('contact.ledger')
                    ->with(compact('ledger_details', 'contact', 'for_pdf', 'location'))->render();
            }

            $mpdf = $this->getMpdf();
            $mpdf->WriteHTML($html);
            $mpdf->Output($output_file_name, 'I');
        }

        if ($format == 'format_2') {
            return view('contact.ledger_format_2')
             ->with(compact('ledger_details', 'contact', 'location'));
        } elseif ($format == 'format_3') {
            return view('contact.ledger_format_3')
             ->with(compact('ledger_details', 'contact', 'location', 'is_admin'));
        } else {
            return view('contact.ledger')
             ->with(compact('ledger_details', 'contact', 'location', 'is_admin'));
        }
    }

    public function postCustomersApi(Request $request)
    {
        try {
            $api_token = $request->header('API-TOKEN');

            $api_settings = $this->moduleUtil->getApiSettings($api_token);

            $business = Business::find($api_settings->business_id);

            $data = $request->only(['name', 'email']);

            $customer = Contact::where('business_id', $api_settings->business_id)
                                ->where('email', $data['email'])
                                ->whereIn('type', ['customer', 'both'])
                                ->first();

            if (empty($customer)) {
                $data['type'] = 'customer';
                $data['business_id'] = $api_settings->business_id;
                $data['created_by'] = $business->owner_id;
                $data['mobile'] = 0;

                $ref_count = $this->commonUtil->setAndGetReferenceCount('contacts', $business->id);

                $data['contact_id'] = $this->commonUtil->generateReferenceNumber('contacts', $ref_count, $business->id);

                $customer = Contact::create($data);
            }
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            return $this->respondWentWrong($e);
        }

        return $this->respond($customer);
    }

    /**
     * Function to send ledger notification
     */
    public function sendLedger(Request $request)
    {
        $notAllowed = $this->notificationUtil->notAllowedInDemo();
        if (! empty($notAllowed)) {
            return $notAllowed;
        }

        try {
            $data = $request->only(['to_email', 'subject', 'email_body', 'cc', 'bcc', 'ledger_format']);
            $emails_array = array_map('trim', explode(',', $data['to_email']));

            $contact_id = $request->input('contact_id');
            $business_id = request()->session()->get('business.id');

            $start_date = request()->input('start_date');
            $end_date = request()->input('end_date');
            $location_id = request()->input('location_id');

            $contact = Contact::find($contact_id);

            $ledger_details = $this->transactionUtil->getLedgerDetails($contact_id, $start_date, $end_date, $data['ledger_format'], $location_id);

            $orig_data = [
                'email_body' => $data['email_body'],
                'subject' => $data['subject'],
            ];

            $tag_replaced_data = $this->notificationUtil->replaceTags($business_id, $orig_data, null, $contact);
            $data['email_body'] = $tag_replaced_data['email_body'];
            $data['subject'] = $tag_replaced_data['subject'];

            //replace balance_due
            $data['email_body'] = str_replace('{balance_due}', $this->notificationUtil->num_f($ledger_details['balance_due']), $data['email_body']);

            $data['email_settings'] = request()->session()->get('business.email_settings');

            $for_pdf = true;
            if ($data['ledger_format'] == 'format_2') {
                $html = view('contact.ledger_format_2')
                        ->with(compact('ledger_details', 'contact', 'for_pdf'))->render();
            } else {
                $html = view('contact.ledger')
                        ->with(compact('ledger_details', 'contact', 'for_pdf'))->render();
            }

            $mpdf = $this->getMpdf();
            $mpdf->WriteHTML($html);

            $path = config('constants.mpdf_temp_path');
            if (! file_exists($path)) {
                mkdir($path, 0777, true);
            }

            $file = $path.'/'.time().'_ledger.pdf';
            $mpdf->Output($file, 'F');

            $data['attachment'] = $file;
            $data['attachment_name'] = 'ledger.pdf';
            \Notification::route('mail', $emails_array)
                    ->notify(new CustomerNotification($data));

            if (file_exists($file)) {
                unlink($file);
            }

            $output = ['success' => 1, 'msg' => __('lang_v1.notification_sent_successfully')];
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => 0,
                'msg' => 'File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage(),
            ];
        }

        return $output;
    }

    /**
     * Function to get product stock details for a supplier
     */
    public function getSupplierStockReport($supplier_id)
    {
        //TODO: current stock not calculating stock transferred from other location
        $pl_query_string = $this->commonUtil->get_pl_quantity_sum_string();
        $query = PurchaseLine::join('transactions as t', 't.id', '=', 'purchase_lines.transaction_id')
                        ->join('products as p', 'p.id', '=', 'purchase_lines.product_id')
                        ->join('variations as v', 'v.id', '=', 'purchase_lines.variation_id')
                        ->join('product_variations as pv', 'v.product_variation_id', '=', 'pv.id')
                        ->join('units as u', 'p.unit_id', '=', 'u.id')
                        ->whereIn('t.type', ['purchase', 'purchase_return'])
                        ->where('t.contact_id', $supplier_id)
                        ->select(
                            'p.name as product_name',
                            'v.name as variation_name',
                            'pv.name as product_variation_name',
                            'p.type as product_type',
                            'u.short_name as product_unit',
                            'v.sub_sku',
                            DB::raw('SUM(quantity) as purchase_quantity'),
                            DB::raw('SUM(quantity_returned) as total_quantity_returned'),
                            DB::raw("SUM((SELECT SUM(TSL.quantity - TSL.quantity_returned) FROM transaction_sell_lines_purchase_lines as TSLPL 
                              JOIN transaction_sell_lines AS TSL ON TSLPL.sell_line_id=TSL.id
                              JOIN transactions AS sell ON sell.id=TSL.transaction_id
                              WHERE sell.status='final' AND sell.type='sell'
                              AND TSLPL.purchase_line_id=purchase_lines.id)) as total_quantity_sold"),
                            DB::raw("SUM((SELECT SUM(TSL.quantity - TSL.quantity_returned) FROM transaction_sell_lines_purchase_lines as TSLPL 
                              JOIN transaction_sell_lines AS TSL ON TSLPL.sell_line_id=TSL.id
                              JOIN transactions AS sell ON sell.id=TSL.transaction_id
                              WHERE sell.status='final' AND sell.type='sell_transfer'
                              AND TSLPL.purchase_line_id=purchase_lines.id)) as total_quantity_transfered"),
                            DB::raw("SUM( COALESCE(quantity - ($pl_query_string), 0) * purchase_price_inc_tax) as stock_price"),
                            DB::raw("SUM( COALESCE(quantity - ($pl_query_string), 0)) as current_stock")
                        )->groupBy('purchase_lines.variation_id');

        if (! empty(request()->location_id)) {
            $query->where('t.location_id', request()->location_id);
        }

        $product_stocks = Datatables::of($query)
                            ->editColumn('product_name', function ($row) {
                                $name = $row->product_name;
                                if ($row->product_type == 'variable') {
                                    $name .= ' - '.$row->product_variation_name.'-'.$row->variation_name;
                                }

                                return $name.' ('.$row->sub_sku.')';
                            })
                            ->editColumn('purchase_quantity', function ($row) {
                                $purchase_quantity = 0;
                                if ($row->purchase_quantity) {
                                    $purchase_quantity = (float) $row->purchase_quantity;
                                }

                                return '<span data-is_quantity="true" class="display_currency" data-currency_symbol=false  data-orig-value="'.$purchase_quantity.'" data-unit="'.$row->product_unit.'" >'.$purchase_quantity.'</span> '.$row->product_unit;
                            })
                            ->editColumn('total_quantity_sold', function ($row) {
                                $total_quantity_sold = 0;
                                if ($row->total_quantity_sold) {
                                    $total_quantity_sold = (float) $row->total_quantity_sold;
                                }

                                return '<span data-is_quantity="true" class="display_currency" data-currency_symbol=false  data-orig-value="'.$total_quantity_sold.'" data-unit="'.$row->product_unit.'" >'.$total_quantity_sold.'</span> '.$row->product_unit;
                            })
                            ->editColumn('total_quantity_transfered', function ($row) {
                                $total_quantity_transfered = 0;
                                if ($row->total_quantity_transfered) {
                                    $total_quantity_transfered = (float) $row->total_quantity_transfered;
                                }

                                return '<span data-is_quantity="true" class="display_currency" data-currency_symbol=false  data-orig-value="'.$total_quantity_transfered.'" data-unit="'.$row->product_unit.'" >'.$total_quantity_transfered.'</span> '.$row->product_unit;
                            })
                            ->editColumn('stock_price', function ($row) {
                                $stock_price = 0;
                                if ($row->stock_price) {
                                    $stock_price = (float) $row->stock_price;
                                }

                                return '<span class="display_currency" data-currency_symbol=true >'.$stock_price.'</span> ';
                            })
                            ->editColumn('current_stock', function ($row) {
                                $current_stock = 0;
                                if ($row->current_stock) {
                                    $current_stock = (float) $row->current_stock;
                                }

                                return '<span data-is_quantity="true" class="display_currency" data-currency_symbol=false  data-orig-value="'.$current_stock.'" data-unit="'.$row->product_unit.'" >'.$current_stock.'</span> '.$row->product_unit;
                            });

        return $product_stocks->rawColumns(['current_stock', 'stock_price', 'total_quantity_sold', 'purchase_quantity', 'total_quantity_transfered'])->make(true);
    }

    public function updateStatus($id)
    {
        if (! auth()->user()->can('supplier.update') && ! auth()->user()->can('customer.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');
            $contact = Contact::where('business_id', $business_id)->find($id);
            $contact->contact_status = $contact->contact_status == 'active' ? 'inactive' : 'active';
            $contact->save();

            $output = ['success' => true,
                'msg' => __('contact.updated_success'),
            ];

            return $output;
        }
    }

    /**
     * Display contact locations on map
     */
    public function contactMap()
    {
        if (! auth()->user()->can('supplier.view') && ! auth()->user()->can('customer.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        $query = Contact::where('business_id', $business_id)
                        ->active()
                        ->whereNotNull('position');

        if (! empty(request()->input('contacts'))) {
            $query->whereIn('id', request()->input('contacts'));
        }
        $contacts = $query->get();

        $all_contacts = Contact::where('business_id', $business_id)
                        ->active()
                        ->get();

        return view('contact.contact_map')
             ->with(compact('contacts', 'all_contacts'));
    }

    public function getContactPayments($contact_id)
    {
        $business_id = request()->session()->get('user.business_id');
        if (request()->ajax()) {
            $payments = TransactionPayment::leftjoin('transactions as t', 'transaction_payments.transaction_id', '=', 't.id')
            ->leftjoin('transaction_payments as parent_payment', 'transaction_payments.parent_id', '=', 'parent_payment.id')
            ->where('transaction_payments.business_id', $business_id)
            ->whereNull('transaction_payments.parent_id')
            ->with(['child_payments', 'child_payments.transaction'])
            ->where('transaction_payments.payment_for', $contact_id)
                ->select(
                    'transaction_payments.id',
                    'transaction_payments.amount',
                    'transaction_payments.is_return',
                    'transaction_payments.method',
                    'transaction_payments.paid_on',
                    'transaction_payments.payment_ref_no',
                    'transaction_payments.parent_id',
                    'transaction_payments.transaction_no',
                    't.invoice_no',
                    't.ref_no',
                    't.type as transaction_type',
                    't.return_parent_id',
                    't.id as transaction_id',
                    'transaction_payments.cheque_number',
                    'transaction_payments.card_transaction_number',
                    'transaction_payments.bank_account_number',
                    'transaction_payments.id as DT_RowId',
                    'transaction_payments.tds_amount',
                    'transaction_payments.trade_discount_amount',
                    'transaction_payments.cash_discount_amount',
                    'transaction_payments.premium_amount',
                    'transaction_payments.gst_amount',
                    'transaction_payments.grn_invoice_no',
                    'parent_payment.payment_ref_no as parent_payment_ref_no'
                )
                ->groupBy('transaction_payments.id')
                ->orderByDesc('transaction_payments.paid_on')
                ->paginate();
  
            $payment_types = $this->transactionUtil->payment_types(null, true, $business_id);
            // dd($payments);
            return view('contact.partials.contact_payments_tab')
                    ->with(compact('payments', 'payment_types'));
        }
    }

    public function getContactDue($contact_id)
    {
        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');
            $due = $this->transactionUtil->getContactDue($contact_id, $business_id);

            $output = $due != 0 ? $this->transactionUtil->num_f($due, true) : '';

            return $output;
        }
    }

    public function checkMobile(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');

        $mobile_number = $request->input('mobile_number');

        $query = Contact::where('business_id', $business_id)
                        ->where('mobile', 'like', "%{$mobile_number}");

        if (! empty($request->input('contact_id'))) {
            $query->where('id', '!=', $request->input('contact_id'));
        }

        $contacts = $query->pluck('name')->toArray();

        return [
            'is_mobile_exists' => ! empty($contacts),
            'msg' => __('lang_v1.mobile_already_registered', ['contacts' => implode(', ', $contacts), 'mobile' => $mobile_number]),
        ];
    }
    
     public function getContacts()
    {
        // if (!auth()->user()->can('contact.view') && !auth()->user()->can('contact.view_own')) {
        //     abort(403, 'Unauthorized action.');
        // }

        $business_id = request()->session()->get('user.business_id');
        $search = request()->get('q');
        $query = Contact::where('business_id', $business_id)
            ->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('supplier_business_name', 'like', "%{$search}%")
                    ->orWhere('contact_id', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });

        //Get contacts for dropdown
        $contacts = $query->select(
            'contacts.id',
            DB::raw("CASE 
                WHEN contacts.type = 'supplier' THEN 
                    CASE 
                        WHEN contacts.supplier_business_name IS NOT NULL AND contacts.supplier_business_name != '' 
                        THEN CONCAT(contacts.supplier_business_name, ' - ', contacts.name)
                        ELSE contacts.name
                    END
                ELSE contacts.name
            END as text"),
            'contacts.supplier_business_name as business_name',
            'contacts.contact_id',
            'contacts.mobile',
            'contacts.type',
            DB::raw("CASE 
                WHEN contacts.type = 'customer' THEN 'Customer'
                WHEN contacts.type = 'supplier' THEN 'Supplier'
                WHEN contacts.type = 'both' THEN 'Customer & Supplier'
                ELSE contacts.type 
            END as type")
        )
        ->whereIn('contacts.type', ['customer', 'supplier', 'both'])
        ->limit(10)
        ->get();

        return $contacts;
    }
}
