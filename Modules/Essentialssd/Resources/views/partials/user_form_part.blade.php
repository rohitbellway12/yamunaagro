<div class="row">
	<div class="col-md-12">
		@component('components.widget', ['title' => __('essentials::lang.hrm_details')])
			<div class="col-md-4">
				<div class="form-group">
		              {!! Form::label('essentials_department_id', __('essentials::lang.department') . ':') !!}
		              <div class="form-group">
		                  {!! Form::select('essentials_department_id', $departments, !empty($user->essentials_department_id) ? $user->essentials_department_id : null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('messages.please_select') ]); !!}
		              </div>
		          </div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
		            {!! Form::label('essentials_designation_id', __('essentials::lang.designation') . ':') !!}
		            <div class="form-group">
		                {!! Form::select('essentials_designation_id', $designations, !empty($user->essentials_designation_id) ? $user->essentials_designation_id : null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('messages.please_select') ]); !!}
		            </div>
		        </div>
			</div>
			<div class="col-md-12">
				<div class="esic_div_custom">
				  <label>
					{!! Form::checkbox('esic', 1, !empty($user->esic), ['class' => 'input-icheck', 'id' => 'esics_custom']); !!} ESIC & PF
				  </label>
				</div>
				<div id="esic_custom_details" class="hide">
				  <div>
					<label>Esic Number</label>
					<input type="text" name="esic_number" placeholder="Enter ESIC Number" class="form-control">
				  </div>
				  <div>
					<label>PF Number</label>
					<input type="text" name="pf_number" placeholder="Enter PF Number" class="form-control">
				  </div>
				</div>
			  </div>
			  </div>
			    <div class="row col-md-12">
				<div class="form-group col-md-6">
					<label for="">Joining Date</label>
					<input type="datetime-local" value="{{$user ? $user->joining_date : ''}}" class="form-control" name="joining_date">
				</div>
				<div class="form-group col-md-6">
					<label for="">Bonus Percentage</label>
					<input type="number" min="0" value="{{$user ? $user->bonus_percent : ''}}" placeholder="Enter percentage" class="form-control" name="bonus_percent">
				</div>
			    <div class="row col-md-12">
				<div class="form-group col-md-6">
					<label for="">Hourly Rate</label>
					<input type="number" min="0" value="{{$user ? $user->hourly_rate : ''}}" class="form-control" name="hourly_rate">
				</div>
				<div class="form-group col-md-6">
					<label for="">Per Day Rate</label>
					<input type="number" min="0"   value="{{$user ? $user->per_day_rate : ''}}" class="form-control" name="per_day_rate">
				</div>
				
		@endcomponent
	</div>
</div>