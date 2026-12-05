@extends('layouts.app')
@section('title', 'View Sell GRN')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
    <section class="px-4 py-6 bg-gray-50">
        <div class="max-w-8xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">View Sell GRN #{{ $sell_grn->id }}</h1>
                <p class="text-sm text-gray-500 mt-1">Goods Receipt Note details</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Header Section -->
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 via-indigo-50 to-sky-50 border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-file-invoice text-blue-500"></i>
                                <span class="text-sm font-medium text-gray-600">Sell Invoice:</span>
                                <span class="text-sm font-semibold text-gray-800">{{ $sell_grn->transaction->invoice_no }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar text-blue-500"></i>
                                <span class="text-sm font-medium text-gray-600">Date:</span>
                                <span class="text-sm text-gray-800">{{ @format_datetime($sell_grn->created_at) }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-user text-blue-500"></i>
                                <span class="text-sm font-medium text-gray-600">Created By:</span>
                                <span class="text-sm text-gray-800">{{ $sell_grn->creator->user_full_name }}</span>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-blue-500"></i>
                                <span class="text-sm font-medium text-gray-600">Business Location:</span>
                                <span class="text-sm text-gray-800">{{ $sell_grn->transaction->business_location->name }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="p-6">
                    <!-- Information Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Customer Information Card -->
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-5 border border-blue-100">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                <i class="fas fa-user-circle text-blue-500"></i>
                                Customer Information
                            </h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Name:</span>
                                    <span class="text-sm text-gray-800">{{ $sell_grn->transaction->contact->supplier_business_name ?? $sell_grn->transaction->contact->name }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Email:</span>
                                    <span class="text-sm text-gray-800">{{ $sell_grn->transaction->contact->email ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Address:</span>
                                    <span class="text-sm text-gray-800">{{ $sell_grn->transaction->contact->city ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Status:</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if($sell_grn->transaction->payment_status == 'paid') bg-green-100 text-green-800 
                                        @elseif($sell_grn->transaction->payment_status == 'due') bg-red-100 text-red-800 
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $sell_grn->transaction->payment_status }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Quantity:</span>
                                    <span class="text-sm text-gray-800">{{ optional($sell_grn->transaction->sell_lines->first())->quantity ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Total Amount:</span>
                                    <span class="text-sm font-semibold text-blue-700 display_currency" data-currency_symbol="true">
                                        {{ $sell_grn->transaction->final_total }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Information Card -->
                        <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-5 border border-emerald-100">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                <i class="fas fa-truck text-emerald-500"></i>
                                Shipping Information
                            </h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Freight Rate:</span>
                                    <span class="text-sm text-gray-800">{{ $sell_grn->transaction->freight_rate ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Freight Amount:</span>
                                    <span class="text-sm text-gray-800">{{ $sell_grn->transaction->shipping_charges ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Shipping Address:</span>
                                    <span class="text-sm text-gray-800">{{ $sell_grn->transaction->shipping_address ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Delivered To:</span>
                                    <span class="text-sm text-gray-800">{{ $sell_grn->transaction->delivered_to ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Vehicle No:</span>
                                    <span class="text-sm text-gray-800">{{ $sell_grn->transaction->transporterVehicle->vehicle_number ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Transporter:</span>
                                    <span class="text-sm text-gray-800">{{ $sell_grn->transaction->transporter->company_name ?? ($sell_grn->transaction->shipping_details ?? 'N/A') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Weight Details Table -->
                    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-weight text-gray-500"></i>
                                Weight Details
                            </h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <div class="grid grid-cols-2 px-5 py-3 hover:bg-gray-50 transition">
                                <div class="text-sm font-medium text-gray-600">Received Weight</div>
                                <div class="text-sm text-gray-800 font-medium">{{ number_format($sell_grn->received_weight, 2) }}</div>
                            </div>
                            <div class="grid grid-cols-2 px-5 py-3 hover:bg-gray-50 transition">
                                <div class="text-sm font-medium text-gray-600">Gross Weight</div>
                                <div class="text-sm text-gray-800 font-medium">{{ number_format($sell_grn->gross_weight, 2) }}</div>
                            </div>
                            <div class="grid grid-cols-2 px-5 py-3 hover:bg-gray-50 transition">
                                <div class="text-sm font-medium text-gray-600">Tare Weight</div>
                                <div class="text-sm text-gray-800 font-medium">{{ number_format($sell_grn->tare_weight, 2) }}</div>
                            </div>
                            <div class="grid grid-cols-2 px-5 py-3 hover:bg-gray-50 transition">
                                <div class="text-sm font-medium text-gray-600">Net Weight</div>
                                <div class="text-sm text-gray-800 font-medium">{{ number_format($sell_grn->net_weight, 2) }}</div>
                            </div>
                            <div class="grid grid-cols-2 px-5 py-3 hover:bg-gray-50 transition">
                                <div class="text-sm font-medium text-gray-600">Net Weight (Without Bag)</div>
                                <div class="text-sm text-gray-800 font-medium">{{ number_format($sell_grn->net_weight_without_bag, 2) }}</div>
                            </div>
                            <div class="grid grid-cols-2 px-5 py-3 hover:bg-gray-50 transition">
                                <div class="text-sm font-medium text-gray-600">Notes</div>
                                <div class="text-sm text-gray-800">{{ $sell_grn->notes }}</div>
                            </div>
                            @if ($sell_grn->document)
                                <div class="grid grid-cols-2 px-5 py-3 hover:bg-gray-50 transition">
                                    <div class="text-sm font-medium text-gray-600">Document</div>
                                    <div>
                                        <a href="{{ asset('uploads/sell_grn_documents/' . $sell_grn->document) }}" 
                                           target="_blank" 
                                           class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-sm font-medium text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
                                            <i class="fas fa-file-alt mr-2"></i>
                                            View Document
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-6 flex justify-center">
                        <a href="{{ action([\App\Http\Controllers\SellGrnController::class, 'index']) }}" 
                           class="inline-flex items-center px-6 py-2.5 bg-gray-600 text-sm font-medium text-white rounded-lg hover:bg-gray-700 transition shadow-sm">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection