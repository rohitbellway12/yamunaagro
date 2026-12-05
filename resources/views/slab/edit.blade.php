<div class="modal-dialog">
    <div class="modal-content">
    <form action="{{ action([\App\Http\Controllers\SlabController::class, 'update'], [$slab->id]) }}" method="post" id="slab_form">
    @csrf
    @method('PUT')
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">@lang('Edit Slab')</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    {!! Form::label('default_name', __('Default Name') . ':*') !!}
                    {!! Form::text('default_name', $slab->default_name, ['class' => 'form-control', 'required', 'placeholder' => __('Enter default name')]); !!}
                </div>

                <div class="form-group">
                    {!! Form::label('name', __('Name') . ':*') !!}
                    {!! Form::text('name', $slab->name, ['class' => 'form-control', 'required', 'placeholder' => __('Enter name')]); !!}
                </div>

                <div class="form-group">
                    {!! Form::label('rate', __('Rate') . ':*') !!}
                    <div class="input-group">
                        {!! Form::number('rate', $slab->rate, ['class' => 'form-control input_number', 'required', 'placeholder' => __('Enter rate'), 'step' => '0.01', 'min' => '0']); !!}
                        <span class="input-group-addon">%</span>
                    </div>
                </div>

                <input type="hidden" name="category" value="{{ $slab->category }}">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">@lang('Update')</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('Close')</button>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        $('form#slab_form').validate({
            submitHandler: function(form) {
                var formData = $(form).serialize();

                $.ajax({
                    method: "POST",
                    url: $(form).attr('action'),
                    data: formData,
                    dataType: "json",
                    success: function(result) {
                        if(result.success) {
                            $('.slab_modal').modal('hide');
                            toastr.success(result.msg);

                            // Reload all 3 tables
                            $('#commission_slabs_table').DataTable().ajax.reload();
                            $('#interest_slabs_table').DataTable().ajax.reload();
                            $('#contract_slabs_table').DataTable().ajax.reload();
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        toastr.error("Something went wrong. Check console.");
                    }
                });

                return false; // 🔒 Prevent default full-page submit
            }
        });
    });
</script>
