@extends('layouts.app')
@section('title', __('lang_v1.brokers'))

@section('content')
    <div class="tw-w-30 tw-mx-20 tw-px-4 tw-mt-4">
        <!-- Content Header (Page header) -->
        <section class="content-header tw-relative tw-overflow-hidden tw-bg-white tw-rounded-lg tw-shadow-sm tw-p-3 tw-mb-3 tw-border tw-border-gray-200  tw-h-14 tw-w-28">
            <div class="tw-absolute tw-inset-0 tw-bg-gradient-to-br tw-from-blue-50 tw-to-white tw-opacity-50"></div>
            <div class="tw-absolute tw-top-0 tw-right-0 tw-w-24 tw-h-24 tw-bg-blue-500 tw-rounded-full tw-filter tw-blur-xl tw-opacity-10 tw-transform tw-translate-x-1/2 tw--translate-y-1/2"></div>
            <div class="tw-relative tw-z-10 tw-w-full">
                <div class="tw-flex tw-items-center tw-justify-between">
                    <div>
                        <div class="tw-flex tw-items-center tw-gap-1">
                            <div class="tw-p-0.5 tw-bg-blue-100 tw-rounded">
                                <i class="fa fa-user-plus tw-text-blue-600 tw-text-xs"></i>
                            </div>
                            <div class="tw-flex tw-items-center tw-gap-2">
                                <h1 class="tw-text-base md:tw-text-xl tw-font-bold tw-text-gray-800">
                                    @lang('lang_v1.brokers')
                                </h1>
                                <p class="tw-text-gray-600 tw-text-xs tw-border-l tw-border-gray-300 tw-pl-2">
                                    @lang('Create New Broker')
                                </p>
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="tw-bg-white tw-rounded-lg tw-shadow-lg tw-p-6 md:tw-p-8">
                <form class="form" action="{{action([\App\Http\Controllers\BrokerController::class, 'store'])}}" id="broker_addform">
                    <div class="tw-flex tw-flex-wrap tw--mx-3">
                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-user tw-text-gray-400"></i>
                                    <label for="full_name" class="tw-text-sm tw-font-medium tw-text-gray-700">Full Name</label>
                                </div>
                                <input type="text" name="name" id="full_name" placeholder="Enter Name" 
                                    class="tw-w-full tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors">
                            </div>
                        </div>

                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-map-marker tw-text-gray-400"></i>
                                    <label for="city" class="tw-text-sm tw-font-medium tw-text-gray-700">City</label>
                                </div>
                                <input type="text" name="city" id="city" placeholder="Enter city" 
                                    class="tw-w-full tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors">
                            </div>
                        </div>

                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-envelope tw-text-gray-400"></i>
                                    <label for="email" class="tw-text-sm tw-font-medium tw-text-gray-700">Email</label>
                                </div>
                                <input type="email" name="email" id="email" placeholder="Enter email" 
                                    class="tw-w-full tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors">
                            </div>
                        </div>

                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-phone tw-text-gray-400"></i>
                                    <label for="mobile_number" class="tw-text-sm tw-font-medium tw-text-gray-700">Mobile Number</label>
                                </div>
                                <input type="number" name="mobile_number" id="mobile_number" placeholder="Enter mobile number" 
                                    class="tw-w-full tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors number_input">
                            </div>
                        </div>

                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-phone-square tw-text-gray-400"></i>
                                    <label for="alt_mobile_number" class="tw-text-sm tw-font-medium tw-text-gray-700">Alternate Mobile Number</label>
                                </div>
                                <input type="number" name="alt_mobile_number" id="alt_mobile_number" placeholder="Enter number" 
                                    class="tw-w-full tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors number_input">
                            </div>
                        </div>

                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-id-card tw-text-gray-400"></i>
                                    <label for="pan_number" class="tw-text-sm tw-font-medium tw-text-gray-700">PAN Number</label>
                                </div>
                                <input type="text" name="pan_number" id="pan_number" placeholder="Enter PAN-Number" 
                                    class="tw-w-full tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors">
                            </div>
                        </div>

                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-university tw-text-gray-400"></i>
                                    <label for="bank_name" class="tw-text-sm tw-font-medium tw-text-gray-700">Bank Name</label>
                                </div>
                                <input type="text" name="bank_name" id="bank_name" placeholder="Enter Bank Name" 
                                    class="tw-w-full tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors">
                            </div>
                        </div>

                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-credit-card tw-text-gray-400"></i>
                                    <label for="account_number" class="tw-text-sm tw-font-medium tw-text-gray-700">Account Number</label>
                                </div>
                                <input type="text" name="account_number" id="account_number" placeholder="Enter Account Number" 
                                    class="tw-w-full tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors">
                            </div>
                        </div>

                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-money tw-text-gray-400"></i>
                                    <label for="brokerage_per_ton" class="tw-text-sm tw-font-medium tw-text-gray-700">Brokerage Per Ton (₹)</label>
                                </div>
                                <input type="number" step="0.01" name="brokerage_per_ton" id="brokerage_per_ton" placeholder="0.00" 
                                    class="tw-w-full tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors">
                            </div>
                        </div>

                        <div class="tw-w-full md:tw-w-1/2 tw-px-3 tw-mb-6">
                            <div class="form-group">
                                <div class="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                    <i class="fa fa-id-badge tw-text-gray-400"></i>
                                    <label for="broker_id" class="tw-text-sm tw-font-medium tw-text-gray-700">Broker ID</label>
                                </div>
                                <div class="tw-flex tw-items-center">
                                    <input type="text" name="broker_id" id="broker_id" placeholder="Enter Broker ID" 
                                        class="tw-w-1/3 tw-px-4 tw-py-2 tw-border tw-border-gray-300 tw-rounded-md tw-focus:ring-2 tw-focus:ring-blue-500 tw-focus:border-blue-500 tw-transition-colors number_input tw-bg-white">
                                    <div class="tw-flex-1 tw-flex tw-justify-center">
                                        <button type="submit" 
                                            class="tw-bg-blue-600 hover:tw-bg-blue-700 tw-text-white tw-font-semibold tw-py-3 tw-px-10 tw-rounded-lg tw-transition-all tw-duration-300 tw-shadow-md hover:tw-shadow-lg tw-flex tw-items-center tw-gap-2 tw-justify-center hover:tw-scale-105 tw-transform tw-border tw-border-blue-500 tw-min-w-[120px]">
                                            <i class="fa fa-save tw-text-base"></i>
                                            <span class="tw-text-base">@lang('messages.save')</span>
                                        </button>
                                    </div>
                                    <div class="tw-w-1/3"></div>
                                </div>
                                <p class="tw-mt-2 tw-text-sm tw-text-gray-500">
                                    @lang('lang_v1.leave_empty_to_autogenerate')
                                </p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
@stop

@section('javascript')
<script>
    $('#broker_addform').on('submit', function(e) {
        e.preventDefault();

        var formData = $(this).serialize();
         
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success == true) {
                    toastr.success(response.data);
                } else {
                    toastr.error(response.data);
                }
            },
            error: function(xhr) {
                toastr.error(xhr);
                toastr.error('An error occurred while adding the broker.');
            }
        });
    });
</script>
@endsection
