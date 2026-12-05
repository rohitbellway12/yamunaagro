<table class="table table-bordered table-striped ajax_view" id="purchase_table" style="width: 100%;">
    <thead>
        <tr>
            <th>@lang('messages.action')</th>
            {{-- <th>@lang('messages.date')</th> --}}
            <th>Order Date</th>
            <th>@lang('purchase.ref_no')</th>
            {{-- <th>@lang('purchase.location')</th> --}}
            <th>@lang('purchase.city')</th>
            {{-- shiv modifications --}}
            <th>Total Quantity</th>
            <th>@lang('purchase.recieved_quantity13')</th>
            <th>Due Quantity</th>
              <th>Company or Firm</th>
            <th>Broker Name</th>
            <th>@lang('purchase.supplier')</th>
            <th>@lang('purchase.purchase_status')</th>
            
            
             @can('purchase.show_payment_status_column')
            <th>@lang('purchase.payment_status')</th>
            @endcan
            
            @can('purchase.show_grand_total_column')
            <th>@lang('purchase.grand_total')</th>
            @endcan

            @can('purchase.show_payment_due_column')
            <th>@lang('purchase.payment_due') &nbsp;&nbsp;<i class="fa fa-info-circle text-info no-print" data-toggle="tooltip" data-placement="bottom" data-html="true" data-original-title="{{ __('messages.purchase_due_tooltip')}}" aria-hidden="true"></i></th>
           @endcan
           
           
           
            <th>@lang('lang_v1.added_by')</th>
        </tr>
    </thead>
    <tfoot>
       {{-- <tr class="bg-gray font-17 text-center footer-total">
            <td colspan="5"><strong>@lang('sale.total'):</strong></td>
            <td class="footer_status_count"></td>
            <td class="footer_payment_status_count"></td>
            <td class="footer_purchase_total"></td>
            <td class="text-left"><small>@lang('report.purchase_due') - <span class="footer_total_due"></span><br>
            @lang('lang_v1.purchase_return') - <span class="footer_total_purchase_return_due"></span>
            </small></td>
            <td></td>
        </tr> --}}
        
            <tr class="bg-gray font-17 text-center footer-total">
            <td><strong>@lang('sale.total'):</strong></td>        <!-- action -->
            <td></td>                                            <!-- order date -->
            <td></td>                                            <!-- ref no -->
            <td></td>                                            <!-- city -->
            <td></td>                                            <!-- total qty (no total requested) -->
            <td></td>                                            <!-- received qty (no total requested) -->
            <td class="footer_due_quantity"></td>               <!-- due qty total -->
            <td></td>                                            <!-- company/firm -->
            <td></td>                                            <!-- broker name -->
            <td></td>                                            <!-- supplier -->
            <td class="footer_status_count"></td>               <!-- purchase status count -->
            @can('purchase.show_payment_status_column')
            <td class="footer_payment_status_count"></td>       <!-- payment status count -->
            @endcan

            @can('purchase.show_grand_total_column')
            <td class="footer_purchase_total"></td>             <!-- grand total sum -->
            @endcan

            @can('purchase.show_payment_due_column')
            <td class="text-left">                              <!-- payment due totals -->
                <small>
                    @lang('report.purchase_due') - <span class="footer_total_due"></span><br>
                    @lang('lang_v1.purchase_return') - <span class="footer_total_purchase_return_due"></span>
                </small>
            </td>
            @endcan

            <td></td>                                            <!-- added by -->
        </tr>
    </tfoot>
</table>