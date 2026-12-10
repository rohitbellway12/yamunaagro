<div class="modal-dialog modal-lg" role="document">
  	<div class="modal-content">
  		<div class="modal-header no-print">
	      	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	      	<h4 class="modal-title no-print">{!! __('essentials::lang.payroll_of_employee', ['employee' => $payroll->transaction_for->user_full_name, 'date' => $month_name . ' ' . $year]) !!}</h4>
	    </div>
	    <div class="modal-body">
	      	@include('essentials::payroll.salary_slip_content')
	    </div>
	    <div class="modal-footer no-print">
	      	<button type="button" class="btn btn-primary" aria-label="Print"
      			onclick="$(this).closest('div.modal-content').find('.modal-body').printThis();">
      			<i class="fa fa-print"></i> Print Salary Slip
      		</button>
	      	<a href="{{ action('\Modules\Essentials\Http\Controllers\PayrollController@printSlip', [$payroll->id]) }}" target="_blank" class="btn btn-info">
	      		<i class="fa fa-external-link-alt"></i> Open Print Page
	      	</a>
	      	<button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
	    </div>
  	</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
