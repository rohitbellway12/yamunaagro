@extends('layouts.app')
@section('title', 'Edit Sell GRN')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
    <section class="px-4 py-6 bg-gray-50">
        <div class="max-w-8xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Edit Sell GRN</h1>
                <p class="text-sm text-gray-500 mt-1">Update goods receipt note details</p>
            </div>

            {!! Form::open([
                'url' => action([\App\Http\Controllers\SellGrnController::class, 'update'], [$sell_grn->id]),
                'method' => 'put',
                'id' => 'edit_sell_grn_form',
                'files' => true,
                'class' => 'bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden'
            ]) !!}

                <!-- Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-amber-50 via-orange-50 to-yellow-50 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-edit text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Edit Goods Receipt Note</h2>
                            <p class="text-sm text-gray-500">Invoice: {{ $sell_grn->transaction->invoice_no }}</p>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="p-6">
                    <!-- Invoice Information -->
                    <div class="mb-6">
                        <div class="bg-amber-50 rounded-lg p-4 border border-amber-200">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-file-invoice text-amber-600"></i>
                                <label class="text-sm font-semibold text-gray-700">Sell Invoice</label>
                            </div>
                            <p class="text-gray-800 font-medium">{{ $sell_grn->transaction->invoice_no }}</p>
                        </div>
                    </div>

                    <!-- Sell & Transporter Details Section -->
                    <div class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Customer Information Card -->
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-5 border border-blue-100">
                                <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                    <i class="fas fa-user-circle text-blue-500"></i>
                                    Customer Information
                                </h3>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Name:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->contact->supplier_business_name ?? $sell_grn->transaction->contact->name }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Email:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->contact->email ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Address:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->contact->city ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Status:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->payment_status }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Quantity:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ optional($sell_grn->transaction->sell_lines->first())->quantity ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Total Amount:</span>
                                        <span class="text-sm font-semibold text-blue-700 display_currency" 
                                              data-currency_symbol="true">
                                            {{ $sell_grn->transaction->final_total }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Shipping Information Card -->
                            <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-5 border border-emerald-100">
                                <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                    <i class="fas fa-truck text-emerald-500"></i>
                                    Shipping Information
                                </h3>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Freight Rate:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->freight_rate ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Freight Amount:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->shipping_charges ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Shipping Address:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->shipping_address ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Delivered To:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->delivered_to ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Vehicle No:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->transporterVehicle->vehicle_number ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-medium text-gray-600">Transporter:</span>
                                        <span class="text-sm text-gray-800">
                                            {{ $sell_grn->transaction->transporter->company_name ?? ($sell_grn->transaction->shipping_details ?? 'N/A') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Weight Details Section -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-weight text-gray-500"></i>
                            Weight Details
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Received Weight
                                </label>
                                <input type="text" 
                                       name="received_weight" 
                                       value="{{ $sell_grn->received_weight }}"
                                       class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                       placeholder="Enter received weight">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Gross Weight
                                </label>
                                <input type="text" 
                                       name="gross_weight" 
                                       id="gross_weight"
                                       value="{{ $sell_grn->gross_weight }}"
                                       class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                       placeholder="Enter gross weight">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Tare Weight
                                </label>
                                <input type="text" 
                                       name="tare_weight" 
                                       id="tare_weight"
                                       value="{{ $sell_grn->tare_weight }}"
                                       class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                       placeholder="Enter tare weight">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Net Weight
                                </label>
                                <input type="text" 
                                       name="net_weight" 
                                       id="net_weight"
                                       value="{{ $sell_grn->net_weight }}"
                                       class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                       placeholder="Enter net weight">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Net Weight (Without Bag Kgs)
                                </label>
                                <input type="text" 
                                       name="net_weight_without_bag" 
                                       value="{{ $sell_grn->net_weight_without_bag }}"
                                       class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                       placeholder="Enter net weight without bag">
                            </div>
                        </div>
                    </div>

                    <!-- Document & Notes Section -->
                    <div class="mb-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Document
                                </label>
                                <div class="relative">
                                    <input type="file" 
                                           name="document" 
                                           id="document"
                                           accept="{{ implode(',', array_keys(config('constants.document_upload_mimes_types'))) }}"
                                           class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                </div>
                                <p class="mt-1.5 text-xs text-gray-500">
                                    Maximum file size: {{ config('constants.document_size_limit') / 1000000 }}MB
                                    @includeIf('components.document_help_text')
                                </p>
                                @if ($sell_grn->document)
                                    <div class="mt-2">
                                        <a href="{{ asset('uploads/sell_grn_documents/' . $sell_grn->document) }}"
                                           target="_blank"
                                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                                            <i class="fas fa-file-alt mr-1.5"></i>
                                            View Current Document
                                        </a>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Notes
                                </label>
                                <textarea name="notes" 
                                          rows="3" 
                                          class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm resize-none"
                                          placeholder="Enter any additional notes...">{{ $sell_grn->notes }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end pt-4 border-t border-gray-200">
                        <a href="{{ action([\App\Http\Controllers\SellGrnController::class, 'index']) }}" 
                           class="inline-flex items-center px-5 py-2.5 mr-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-gray-500 transition">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-2.5 text-sm font-medium text-white bg-amber-600 rounded-lg hover:bg-amber-700 focus:ring-2 focus:ring-amber-500 transition shadow-sm">
                            <i class="fas fa-save mr-2"></i>
                            Update GRN
                        </button>
                    </div>
                </div>

            {!! Form::close() !!}
        </div>
    </section>

@endsection

@section('javascript')
    
    <script type="text/javascript">
        $(document).ready(function() {
            // Auto-calculation: Net Weight = Gross Weight - Tare Weight
            $('#gross_weight, #tare_weight').change(function() {
                var gross = __read_number($('#gross_weight'));
                var tare = __read_number($('#tare_weight'));
                if (gross && tare) {
                    var net = gross - tare;
                    __write_number($('#net_weight'), net);
                }
            });
        });
    </script>
@endsection