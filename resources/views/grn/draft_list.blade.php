@extends('layouts.app')
@section('title', __('sale.products'))

@section('content')

<!-- Content Header (Page header) -->
{{-- <section class="content-header">
        <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">Draft GRN List
            <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold"></small>
        </h1>
         <input type="text" id="search" placeholder="Search by Invoice Number or Supplier Name"
            class="form-control tw-w-1/3 tw-mb-4" />

    </section> --}}


<!-- Main content -->
<section class="content">




    {{-- <div class="table-responsive">

            <table class="custom-table" id="grnTable">
                <thead>
                    <th>S.No.</th>
                    <th>Draft Date and Time</th>
                    <th>Invoice Number</th>
                    <th>Vehicle Number</th>
                    <th>Supplier Name</th>
                    <th>Ref.No.</th>

                    <th>Draft Status</th>

                    <th>Received QTY</th>


                    <th>Action</th>
                </thead>
                <tbody>
                    @foreach ($grns as $index => $grn)
                        <tr>
                            <td>{{ $index + 1 }}</td>
    <td>{{ $grn->created_at->format('d-m-Y h:i:s') }}</td>
    <td class="invoice-number">{{ $grn->invoice_number }}</td>
    <td>{{ $grn->vehicle_number }}</td>

    <td class="supplier-name">
        {{ optional($grn->contact)->supplier_business_name ?? (optional($grn->contact)->name ?? 'N/A') }}
    </td>

    <td>{{ $grn->ref_no }}</td>





    @php
    // Normalize draft_status (default waiting_for_approval)
    $draft_status = $grn->draft_status ?? 'waiting_for_approval';

    // Human readable version
    $status_label = ucfirst(str_replace('_', ' ', $draft_status));
    @endphp

    @if (auth()->user()->can('can_update_draft_grn_status'))
    <td>
        <select class="form-control form-control-sm draft-status-select draft-badge-select"
            data-id="{{ $grn->id }}">
            <option value="waiting_for_approval"
                {{ $draft_status === 'waiting_for_approval' ? 'selected' : '' }} disabled>
                Waiting for approval
            </option>

            <option value="approved" {{ $draft_status === 'approved' ? 'selected' : '' }}>
                Approved
            </option>

            <option value="rejected" {{ $draft_status === 'rejected' ? 'selected' : '' }}>
                Rejected
            </option>

            <option value="hold" {{ $draft_status === 'hold' ? 'selected' : '' }}>
                Hold
            </option>
        </select>
    </td>
    @else
    <td>{{ $status_label }}</td>
    @endif




    <td>{{ $grn->received_quantity }}</td>

    <td>

        <a href="javascript:void(0);" onclick="openModal({{ $grn->id }});" class="">
            <i class="fa fa-eye"></i>
        </a>

        <a href="javascript:void(0);" onclick="openEditModal({{ $grn->id }});"
            class="btn btn-sm btn-primary" style="margin-left: 5px;">
            <i class="fa fa-edit"></i>
        </a>

        @if (auth()->user()->can('delete_grn'))
        <button class="btn btn-sm delete-entry" style="color: red;"
            data-url="{{ route('delete.grn', $grn->id) }}">
            <i class="fa fa-trash"></i>
        </button>
        @endif
    </td>
    </tr>
    @endforeach

    </tbody>

    </table>



    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this entry?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>



    <div id="statusModal" class="custom_newmodal" style="display: none;">
        <div class="custom_newmodal-content">
            <span class="custom_newmodal_close" onclick="closeStatusModal();">&times;</span>
            <h3>Update Payment Status</h3>

            <!-- Hidden Input for GRN ID -->
            <input type="hidden" id="grnId">

            <!-- Payment Status Dropdown -->
            <div>
                <select id="statusDropdown" class="form-control">
                    <option value="cash">Cash</option>
                    <option value="cheque">Cheque</option>
                    <option value="not_selected">Not Selected</option>
                </select>
            </div>

            <!-- 🛠 Cheque Number Input Field (Initially Hidden) -->
            <div id="chequeField" style="display: none; margin-top: 10px;">
                <label for="chequeNumber">Cheque Number:</label>
                <input type="text" id="chequeNumber" class="form-control" placeholder="Enter Cheque Number">
            </div>

            <br>
            <button class="btn btn-primary" onclick="updateStatus();">Update</button>
        </div>
    </div>

    </div> --}}


    {{-- new table ui    --}}
    <div class="grn-card">
        <div class="grn-card-header">
            <div>
                <h4>Draft GRN List</h4>
                <p>Manage draft approvals, suppliers and received quantity</p>
            </div>
        </div>

        <div class="table-responsive grn-table-wrap">
            <table class="table grn-table" id="grnTable">
                <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Draft Date & Time</th>
                        <th>Invoice No.</th>
                        <th>Vehicle No.</th>
                        <th>Supplier</th>
                        <th>Ref. No.</th>
                        <th>Status</th>
                        <th>Received QTY</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($grns as $index => $grn)
                    @php
                    $draft_status = $grn->draft_status ?? 'waiting_for_approval';
                    $status_label = ucfirst(str_replace('_', ' ', $draft_status));

                    $statusClass = match ($draft_status) {
                    'approved' => 'status-approved',
                    'rejected' => 'status-rejected',
                    'hold' => 'status-hold',
                    default => 'status-waiting',
                    };
                    @endphp

                    <tr>
                        <td>
                            <span class="serial-badge">{{ $index + 1 }}</span>
                        </td>

                        <td>
                            <div class="date-text">
                                {{ $grn->created_at->format('d-m-Y') }}
                                <small>{{ $grn->created_at->format('h:i:s A') }}</small>
                            </div>
                        </td>

                        <td>
                            <span class="invoice-pill">{{ $grn->invoice_number }}</span>
                        </td>

                        <td>{{ $grn->vehicle_number ?? 'N/A' }}</td>

                        <td>
                            <div class="supplier-box">
                                {{ optional($grn->contact)->supplier_business_name ?? (optional($grn->contact)->name ?? 'N/A') }}
                            </div>
                        </td>

                        <td>{{ $grn->ref_no ?? 'N/A' }}</td>

                        <td>
                            @if (auth()->user()->can('can_update_draft_grn_status'))
                            <select class="form-control form-control-sm draft-status-select {{ $statusClass }}"
                                data-id="{{ $grn->id }}">
                                <option value="waiting_for_approval"
                                    {{ $draft_status === 'waiting_for_approval' ? 'selected' : '' }} disabled>
                                    Waiting For Approval
                                </option>
                                <option value="approved" {{ $draft_status === 'approved' ? 'selected' : '' }}>
                                    Approved
                                </option>
                                <option value="rejected" {{ $draft_status === 'rejected' ? 'selected' : '' }}>
                                    Rejected
                                </option>
                                <option value="hold" {{ $draft_status === 'hold' ? 'selected' : '' }}>
                                    Hold
                                </option>
                            </select>
                            @else
                            <span class="status-badge {{ $statusClass }}">
                                {{ $status_label }}
                            </span>
                            @endif
                        </td>

                        <td>
                            <strong>{{ $grn->received_quantity }}</strong>
                        </td>

                        <td>
                            <div class="action-group">
                                <button type="button" class="action-btn view-btn"
                                    onclick="openModal({{ $grn->id }});">
                                    <i class="fa fa-eye"></i>
                                </button>

                                <button type="button" class="action-btn edit-btn"
                                    onclick="openEditModal({{ $grn->id }});">
                                    <i class="fa fa-edit"></i>
                                </button>

                                @if (auth()->user()->can('delete_grn'))
                                <button type="button" class="action-btn delete-btn delete-entry"
                                    onclick="openDeleteModal('{{ route('delete.grn', $grn->id) }}');"
                                    data-url="{{ route('delete.grn', $grn->id) }}">
                                    <i class="fa fa-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .grn-card {
            background: #fff;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
            border: 1px solid #eef2f7;
        }

        .grn-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .grn-card-header h4 {
            margin: 0;
            font-weight: 700;
            color: #111827;
        }

        .grn-card-header p {
            margin: 4px 0 0;
            color: #6b7280;
            font-size: 13px;
        }

        .grn-table-wrap {
            border-radius: 14px;
            overflow-x: auto !important;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            width: 100%;
        }

        .grn-table-wrap .grn-table {
            width: 100%;
            min-width: 950px;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .grn-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            padding: 14px 12px;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }

        .grn-table tbody td {
            padding: 14px 12px;
            vertical-align: middle;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 14px;
        }

        .grn-table tbody tr:hover {
            background: #f8fbff;
        }

        .serial-badge {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #eef2ff;
            color: #4f46e5;
            font-weight: 700;
        }

        .date-text {
            font-weight: 600;
            color: #111827;
        }

        .date-text small {
            display: block;
            color: #64748b;
            font-weight: 500;
            margin-top: 2px;
        }

        .invoice-pill {
            background: #eff6ff;
            color: #2563eb;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 13px;
        }

        .supplier-box {
            max-width: 220px;
            font-weight: 600;
            color: #1f2937;
        }

        .status-badge,
        .draft-status-select {
            border-radius: 999px !important;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 12px;
            border: none;
            /* max-width : 150px; */
            text-align: center;
        }

        .status-approved {
            background: #dcfce7 !important;
            color: #15803d !important;
        }

        .status-rejected {
            background: #fee2e2 !important;
            color: #b91c1c !important;
        }

        .status-hold {
            background: #fef3c7 !important;
            color: #b45309 !important;
        }

        .status-waiting {
            background: #e0f2fe !important;
            color: #0369a1 !important;
        }

        .action-group {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s ease;
            cursor: pointer;
        }

        .view-btn {
            background: #eef2ff;
            color: #4f46e5;
        }

        .edit-btn {
            background: #ecfdf5;
            color: #059669;
        }

        .delete-btn {
            background: #fef2f2;
            color: #dc2626;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.12);
        }

        @media (max-width: 768px) {
            .grn-card {
                padding: 14px;
            }

            .grn-table thead th,
            .grn-table tbody td {
                font-size: 12px;
                padding: 10px;
            }
        }
    </style>



    <div id="grnModal" class="custom_newmodal" style="display: none;">
        <div class="custom_newmodal-content">
            <span class="custom_newmodal_close" onclick="closeModal();">&times;</span>
            <div>
                <div id="custommodalBody">
                    <!-- GRN details will be loaded here -->
                </div>
                <hr>
                <div>
                    {{-- <a href="{{ route('grn.export.pdf', $grn->id) }}"
                    class="tw-dw-btn tw-dw-btn-primary tw-text-white no-print" aria-label="Print"><i
                        class="fa fa-print"></i> @lang('messages.print')
                    </a> --}}
                    <a id="exportPdfBtn" href="#" class="tw-dw-btn tw-dw-btn-primary tw-text-white no-print">
                        <i class="fa fa-print"></i> @lang('messages.print')
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit GRN Modal -->
    <div id="editGrnModal" class="custom_newmodal" style="display: none; ">
        <div class="custom_newmodal-content"
            style=" margin-top: 4%; width: 95%; max-width: 1200px; max-height: 95vh; overflow-y: auto; border-radius: 12px; box-shadow: 0 20px 50px rgba(0,0,0,0.25);">
            <span class="custom_newmodal_close" onclick="closeEditModal();">&times;</span>
            <h3 style="margin-top: 0; font-weight: 700; font-size: 20px;">Edit Draft GRN</h3>

            <form id="editGrnForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="grn_id" id="edit_grn_id">
                <input type="hidden" name="is_draft" value="1">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Purchase Order</label>
                            <select class="form-control" name="purchase_id" id="edit_purchase_select"
                                onchange="getEditPurchaseDetail(this.value)">
                                <option value="">Select Purchase</option>
                                @foreach ($purchases ?? [] as $purchase)
                                <option value="{{ $purchase->id }}">{{ $purchase->ref_no }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ref. No.</label>
                            <input type="text" name="ref_no" id="edit_ref_no" class="form-control" readonly>
                        </div>
                    </div>
                </div>

                <div id="edit_purchase_details_container" class="m-3">
                    <!-- Purchase details will be loaded here -->
                </div>

                <div style="margin-top: 20px;">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Date & Time</label>
                                <div style="display: flex; align-items: stretch;">
                                    <input type="datetime-local" id="edit_custom_date" name="custom_date"
                                        class="form-control" step="1" readonly
                                        style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                    @if (auth()->user()->can('can_edit_draft_grn_date'))
                                    <button type="button" class="btn btn-outline-secondary" id="date_edit_btn"
                                        style="border-top-left-radius: 0; border-bottom-left-radius: 0; border-left: none;">
                                        <i class="fa fa-calendar"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Vehicle Number</label>
                                <input type="text" name="vehicle_number" id="edit_vehicle_number"
                                    class="form-control" placeholder="Enter Vehicle Number">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6" id="edit_bags_container">
                            <div class="form-group">
                                <label>Bags</label>
                                <input type="text" name="bags" id="edit_bags" class="form-control"
                                    placeholder="Enter Bags">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Invoice Number</label>
                                <input type="text" name="invoice_number" id="edit_invoice_number"
                                    class="form-control" placeholder="Enter Invoice Number">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Received Quantity</label>
                                <input type="text" id="edit_received_quantity" name="received_quantity"
                                    class="form-control" placeholder="Auto total from product quantities" readonly>
                            </div>
                        </div>
                        <!-- <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Freight Amount</label>
                                                            <input type="text" name="freight_amount" id="edit_freight_amount" class="form-control" placeholder="Enter Freight Amount">
                                                        </div>
                                                    </div> -->
                    </div>
                </div>

                <div class="row">
                    <!-- <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Freight Payment Method</label>
                                                            <select name="freight_payment_method" id="edit_freight_payment_method" class="form-control" onchange="toggleEditChequeField()">
                                                                <option value="">Select Payment Method</option>
                                                                <option value="cash">Cash</option>
                                                                <option value="cheque">Cheque</option>
                                                                <option value="not_selected">Not Selected</option>
                                                            </select>
                                                        </div>
                                                    </div> -->
                    <div class="col-md-6">
                        <div class="form-group" id="edit_cheque_field" style="display: none;">
                            <label>Cheque Number</label>
                            <input type="text" name="cheque_no" id="edit_cheque_no" class="form-control"
                                placeholder="Enter Cheque Number">
                        </div>
                    </div>
                </div>

                <div class="container mt-3"
                    style="background:#fafafa; border:1px solid #eee; border-radius: 10px; padding: 16px;">
                    <table class="table table-bordered" style="margin:0;">
                        <thead class="thead-light">
                            <!-- <tr>
                                                                <th colspan="2" class="text-center" style="font-weight:700;">Toll Parchi</th>
                                                            </tr> -->
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Gross Weight:</strong></td>
                                <td><input type="text" name="gross_weight" id="edit_gross_weight"
                                        class="form-control" placeholder="Enter Gross Weight"></td>
                            </tr>
                            <tr>
                                <td><strong>Tare Weight:</strong></td>
                                <td><input type="text" name="tare_weight" id="edit_tare_weight"
                                        class="form-control" placeholder="Enter Tare Weight"></td>
                            </tr>
                            <tr>
                                <td><strong>Net Weight:</strong></td>
                                <td><input type="text" name="net_weight" id="edit_net_weight"
                                        class="form-control" placeholder="Enter Net Weight"></td>
                            </tr>
                            <tr>
                                <td><strong>Net Weight (Without Bags Kgs):</strong></td>
                                <td><input type="text" name="net_weight_without_kgs_bag"
                                        id="edit_net_weight_without_kgs_bag" class="form-control"
                                        placeholder="Enter Net Weight Without Bags"></td>
                            </tr>
                            <tr>
                                <td><strong>Bill Weight:</strong></td>
                                <td><input type="text" name="bill_weight" id="edit_bill_weight"
                                        class="form-control" placeholder="Enter Bill Weight"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="form-group"
                            style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:10px; padding:12px;">
                            <label for="edit_remarks"
                                style="font-weight:600; color:#374151; margin-bottom:6px;">Remarks</label>
                            <textarea name="remarks" id="edit_remarks" rows="3" class="form-control" placeholder="Enter remarks here..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-button-container">
                    <button type="submit" class="btn btn-primary modal-btn">Update Draft GRN</button>
                    <button type="button" id="convertToGrnBtn" class="btn btn-success modal-btn">Convert to
                        GRN</button>
                    <button type="button" class="btn btn-cancel modal-btn"
                        onclick="closeEditModal();">Cancel</button>
                </div>



                <style>
                    .btn-cancel {
                        padding: 8px 16px;
                        border: none;
                        border-radius: 6px;
                        background: linear-gradient(45deg, #606c38, #f4a261);
                        color: white;
                        font-size: 12px;
                        font-weight: bold;
                        cursor: pointer;
                        transition: 0.3s;
                    }

                    .btn-cancel:hover {
                        background: linear-gradient(45deg, #f4a261, #606c38);
                        transform: translateY(-2px);
                    }
                </style>
            </form>
    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content modern-bootstrap-modal">
                <div class="modal-header">
                    <h5 class="modal-title tw-font-bold tw-text-slate-800">
                        Confirm Delete
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="tw-flex tw-gap-3 tw-items-start">
                        <div class="tw-h-10 tw-w-10 tw-rounded-full tw-bg-red-50 tw-text-red-600 tw-flex tw-items-center tw-justify-center">
                            <i class="fa fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <p class="tw-font-semibold tw-text-slate-800 tw-mb-1">
                                Are you sure?
                            </p>
                            <p class="tw-text-sm tw-text-slate-500 tw-mb-0">
                                This GRN draft entry will be deleted permanently.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light tw-rounded-lg" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger tw-rounded-lg" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>

</section>

<!-- /.content -->
{{-- <style>
        .custom_newmodal {
            display: none;
            position: fixed;
            /* Stay in place */
            z-index: 1;
            /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: rgb(0, 0, 0);
            /* Fallback color */
            background-color: rgba(0, 0, 0, 0.4);
            /* Black w/ opacity */
        }

        .custom_newmodal-content {
            background-color: #fefefe;
            margin: 15% auto;
            /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            /* Could be more or less, depending on screen size */
        }

        .custom_newmodal_close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .custom_newmodal_close:hover,
        .custom_newmodal_close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Arial', sans-serif;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .custom-table th,
        .custom-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .custom-table th {
            background-color: #1c99f3;
            color: rgb(255, 255, 255);
            font-weight: bold;
            font-family: Haettenschweiler, ;
        }

        .custom-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .custom-table tr:nth-child(odd) {
            background-color: #fff;
        }

        .custom-table tr:hover {
            background-color: #8cfef313;
            cursor: pointer;
        }

        .badge {
            /* padding: 5px 10px; */
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            color: white;
            display: inline-block;
            cursor: pointer;
        }

        .badge-cash {
            background-color: #13ed3e;
            /* Green */
        }

        .badge-cheque {
            background-color: #e414daa9;
            /* Blue */
        }

        .badge-not-selected {
            background-color: #4121e0b6;
            /* Grey */
        }

        .badge-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            color: #fff;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 999px;
            border: none;
            text-align: center;
        }

        .badge-approved {
            background-color: #16a34a;
        }

        .badge-rejected {
            background-color: #dc2626;
        }

        .badge-waiting {
            background-color: #6b7280;
        }

        .badge-select:disabled {
            opacity: .85;
        }

        /* Draft status badge dropdown tweaks */
        .draft-badge-select {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            border-radius: 9999px !important;
            padding: 6px 14px !important;
            background-color: #ffffff !important;
            color: #111827 !important;
            /* default text */
            border: 2px solid #e5e7eb !important;
            /* default border */
            outline: none !important;
            box-shadow: none !important;
            line-height: 1.25 !important;
        }

        .draft-badge-select:focus {
            box-shadow: 0 0 0 3px rgba(28, 153, 243, 0.25) !important;
        }

        /* State colors: text/border + soft background */
        .badge-approved {
            color: #16a34a !important;
            border-color: #16a34a !important;
            background-color: #ecfdf5 !important;
        }

        .badge-rejected {
            color: #dc2626 !important;
            border-color: #dc2626 !important;
            background-color: #fef2f2 !important;
        }

        .badge-waiting {
            color: #6b7280 !important;
            border-color: #6b7280 !important;
            background-color: #f3f4f6 !important;
        }

        .badge-hold {
            color: #d97706 !important;
            border-color: #d97706 !important;
            background-color: #fef3c7 !important;
        }

        .badge-select {
            background-color: #ffffff !important;
        }

        /* Responsive Modal Button Styles */
        .modal-button-container {
            display: flex;
            gap: 12px;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            position: sticky;
            bottom: 0;
            background: #fff;
            padding: 12px 0;
            flex-wrap: wrap;
        }

        .modal-btn {
            min-width: 140px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 6px;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .modal-button-container {
                flex-direction: column;
                gap: 8px;
                padding: 16px 0;
            }

            .modal-btn {
                width: 100%;
                min-width: auto;
                max-width: 280px;
                margin: 0 auto;
            }

            .custom_newmodal-content {
                width: 95%;
                margin: 5% auto;
                padding: 16px;
            }
        }

        @media (max-width: 480px) {
            .modal-button-container {
                padding: 12px 0;
            }

            .modal-btn {
                max-width: 100%;
                font-size: 14px;
                padding: 12px 16px;
            }
        }

        /* Validation Styles for Edit Modal */
        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }

        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 80%;
            color: #dc3545;
        }
    </style> --}}

<style>
    /* =========================
           MODAL STYLES
        ========================== */

    .custom_newmodal {
        display: none;
        position: fixed;
        z-index: 9999;
        inset: 0;
        width: 100%;
        height: 100%;
        overflow-y: auto;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
    }

    .custom_newmodal-content {
        background: #ffffff;
        width: 90%;
        max-width: 550px;
        margin: 6% auto;
        padding: 24px;
        border-radius: 18px;
        border: none;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
        position: relative;
        animation: modalFade .25s ease;
    }

    @keyframes modalFade {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .custom_newmodal_close {
        position: absolute;
        top: 14px;
        right: 18px;
        font-size: 24px;
        color: #94a3b8;
        cursor: pointer;
        transition: .2s;
    }

    .custom_newmodal_close:hover {
        color: #0f172a;
        transform: rotate(90deg);
    }

    /* =========================
           PREMIUM TABLE UI
        ========================== */

    .grn-card {
        background: #fff;
        border-radius: 20px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
    }

    .grn-table-wrap {
        border-radius: 16px;
        overflow: hidden;
    }

    .grn-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .grn-table thead th {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: #fff;
        padding: 16px 14px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        border: none;
        white-space: nowrap;
    }

    .grn-table tbody td {
        padding: 14px;
        font-size: 14px;
        color: #334155;
        border-bottom: 1px solid #eef2f7;
        vertical-align: middle;
        background: #fff;
    }

    .grn-table tbody tr {
        transition: .2s ease;
    }

    .grn-table tbody tr:hover td {
        background: #f8fbff;
    }

    /* =========================
           SMALL UI ELEMENTS
        ========================== */

    .serial-badge {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #eef2ff;
        color: #4f46e5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .invoice-pill {
        background: #eff6ff;
        color: #2563eb;
        padding: 6px 12px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 12px;
    }

    .supplier-box {
        font-weight: 600;
        color: #0f172a;
    }

    .date-text {
        font-weight: 600;
        color: #0f172a;
    }

    .date-text small {
        display: block;
        margin-top: 3px;
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
    }

    /* =========================
           STATUS DROPDOWN
        ========================== */

    .draft-status-select {
        border-radius: 999px !important;
        padding: 7px 14px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        border: none !important;
        outline: none !important;
        appearance: none;
        min-width: 140px;
    }

    .draft-status-select:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .2) !important;
    }

    .status-approved {
        background: #dcfce7 !important;
        color: #15803d !important;
    }

    .status-rejected {
        background: #fee2e2 !important;
        color: #b91c1c !important;
    }

    .status-hold {
        background: #fef3c7 !important;
        color: #b45309 !important;
    }

    .status-waiting {
        background: #e0f2fe !important;
        color: #0369a1 !important;
    }

    /* =========================
           ACTION BUTTONS
        ========================== */

    .action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: .2s ease;
        cursor: pointer;
    }

    .action-btn i {
        font-size: 14px;
    }

    .view-btn {
        background: #eef2ff;
        color: #4f46e5;
    }

    .edit-btn {
        background: #ecfdf5;
        color: #059669;
    }

    .delete-btn {
        background: #fef2f2;
        color: #dc2626;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
    }

    /* =========================
           MODAL BUTTONS
        ========================== */

    .modal-button-container {
        display: flex;
        gap: 12px;
        justify-content: center;
        align-items: center;
        margin-top: 24px;
        flex-wrap: wrap;
    }

    .modal-btn {
        min-width: 140px;
        border-radius: 10px;
        padding: 10px 18px;
        font-weight: 600;
        transition: .2s;
    }

    .modal-btn:hover {
        transform: translateY(-1px);
    }

    /* =========================
           VALIDATION
        ========================== */

    .is-invalid {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important;
    }

    .invalid-feedback {
        display: block;
        margin-top: 5px;
        font-size: 12px;
        color: #dc2626;
        font-weight: 500;
    }

    /* =========================
           RESPONSIVE
        ========================== */

    @media (max-width: 768px) {

        .custom_newmodal-content {
            width: 95%;
            margin: 10% auto;
            padding: 18px;
        }

        .grn-card {
            padding: 14px;
        }

        .grn-table thead th,
        .grn-table tbody td {
            padding: 10px;
            font-size: 12px;
        }

        .modal-button-container {
            flex-direction: column;
        }

        .modal-btn {
            width: 100%;
        }

        .draft-status-select {
            min-width: 120px;
        }
    }
</style>

@endsection

@section('javascript')
<script src="{{ asset('js/product.js?v=' . $asset_v) }}"></script>
<script src="{{ asset('js/opening_stock.js?v=' . $asset_v) }}"></script>

<script type="text/javascript">
    function openModal(grnId) {
        $.ajax({
            url: `/purchases/grn/grn_view/${grnId}`,
            method: 'GET',
            success: function(response) {
                $('#custommodalBody').html(response); // Load the GRN view into the modal
                $('#grnModal').show(); // Show the modal

                // ✅ Correct GRN ID ko PDF Export Link me set karo
                $('#grnModal #exportPdfBtn').attr('href', `/purchases/grn/export/${grnId}`);
            },
            error: function() {
                alert('Failed to fetch purchase details.');
            }
        });
    }

    function closeModal() {
        $('#custommodalBody').html(''); // Clear the content of the modal
        $('#grnModal').hide(); // Hide the modal
    }

    $(window).on('click', function(event) {
        if ($(event.target).is('#grnModal')) {
            closeModal(); // Close modal if clicked outside
        }
    });
</script>


<script>
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchQuery = this.value.toLowerCase();
            const rows = document.querySelectorAll('#grnTable tbody tr');

            rows.forEach(row => {
                const invEl = row.querySelector('.invoice-number');
                const supEl = row.querySelector('.supplier-name');
                const invoiceNumber = invEl ? invEl.textContent.toLowerCase() : '';
                const supplierName = supEl ? supEl.textContent.toLowerCase() : '';

                if (invoiceNumber.includes(searchQuery) || supplierName.includes(searchQuery)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
</script>

<script>
    const statusDropdown = document.getElementById("statusDropdown");
    if (statusDropdown) {
        statusDropdown.addEventListener("change", function() {
            let status = this.value;
            let badgeSelect = document.querySelector('.draft-badge-select');
            let approvedBadge = document.querySelector('.badge-approved');
            let rejectedBadge = document.querySelector('.badge-rejected');
            let waitingBadge = document.querySelector('.badge-waiting');

            if (badgeSelect) {
                if (status === "approved") {
                    badgeSelect.classList.remove('badge-waiting');
                    badgeSelect.classList.add('badge-approved');
                    if (approvedBadge) approvedBadge.style.display = 'inline-block';
                    if (rejectedBadge) rejectedBadge.style.display = 'none';
                    if (waitingBadge) waitingBadge.style.display = 'none';
                } else if (status === "rejected") {
                    badgeSelect.classList.remove('badge-waiting');
                    badgeSelect.classList.add('badge-rejected');
                    if (approvedBadge) approvedBadge.style.display = 'none';
                    if (rejectedBadge) rejectedBadge.style.display = 'inline-block';
                    if (waitingBadge) waitingBadge.style.display = 'none';
                } else { // waiting_for_approval
                    badgeSelect.classList.remove('badge-approved', 'badge-rejected');
                    badgeSelect.classList.add('badge-waiting');
                    if (approvedBadge) approvedBadge.style.display = 'none';
                    if (rejectedBadge) rejectedBadge.style.display = 'none';
                    if (waitingBadge) waitingBadge.style.display = 'inline-block';
                }
            }
        });
    }

    function openStatusModal(grnId, currentStatus) {
        let grnIdInput = document.getElementById("grnId");
        let statusDropdownInput = document.getElementById("statusDropdown");
        let statusModal = document.getElementById("statusModal");

        if (grnIdInput) grnIdInput.value = grnId || '';
        if (statusDropdownInput) statusDropdownInput.value = currentStatus || 'not_selected';

        let badgeSelect = document.querySelector('.draft-badge-select');
        let approvedBadge = document.querySelector('.badge-approved');
        let rejectedBadge = document.querySelector('.badge-rejected');
        let waitingBadge = document.querySelector('.badge-waiting');

        if (badgeSelect) {
            if (currentStatus === "approved") {
                badgeSelect.classList.remove('badge-waiting');
                badgeSelect.classList.add('badge-approved');
                if (approvedBadge) approvedBadge.style.display = 'inline-block';
                if (rejectedBadge) rejectedBadge.style.display = 'none';
                if (waitingBadge) waitingBadge.style.display = 'none';
            } else if (currentStatus === "rejected") {
                badgeSelect.classList.remove('badge-waiting');
                badgeSelect.classList.add('badge-rejected');
                if (approvedBadge) approvedBadge.style.display = 'none';
                if (rejectedBadge) rejectedBadge.style.display = 'inline-block';
                if (waitingBadge) waitingBadge.style.display = 'none';
            } else { // waiting_for_approval
                badgeSelect.classList.remove('badge-approved', 'badge-rejected');
                badgeSelect.classList.add('badge-waiting');
                if (approvedBadge) approvedBadge.style.display = 'none';
                if (rejectedBadge) rejectedBadge.style.display = 'none';
                if (waitingBadge) waitingBadge.style.display = 'inline-block';
            }
        }

        if (statusModal) statusModal.style.display = "block";
    }

    function closeStatusModal() {
        let statusModal = document.getElementById("statusModal");
        if (statusModal) statusModal.style.display = "none";
    }

    function updateStatus() {
        let grnIdInput = document.getElementById("grnId");
        let statusDropdownInput = document.getElementById("statusDropdown");
        let chequeNumberInput = document.getElementById("chequeNumber");

        let grnId = grnIdInput ? grnIdInput.value : '';
        let newStatus = statusDropdownInput ? statusDropdownInput.value : '';
        let chequeNumber = chequeNumberInput ? chequeNumberInput.value : '';

        if (!grnId) {
            alert("Invalid GRN ID!");
            return;
        }

        let data = {
            status: newStatus
        };

        if (newStatus === "cheque") {
            if (!chequeNumber) {
                alert("Please enter a cheque number.");
                return;
            }
            data.cheque_number = chequeNumber;
        }

        $.ajax({
            url: `/update-freight-status/${grnId}`,
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            data: data,
            success: function(response) {
                toastr.success("Status updated successfully!");
                setTimeout(() => {
                    location.reload();
                }, 1000);
            },
            error: function(xhr) {
                toastr.error("Failed to update status: " + xhr.responseText);
            }
        });

        closeStatusModal();
    }
</script>

<script>
    var globalDeleteUrl = '';

    function executeDelete(url) {
        console.log("[DEBUG Delete] Executing AJAX DELETE to:", url);
        $.ajax({
            url: url,
            type: "DELETE",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content")
            },
            success: function(response) {
                console.log("[DEBUG Delete] AJAX Success response:", response);
                if (window.jQuery && typeof $('#deleteModal').modal === 'function') {
                    $("#deleteModal").modal("hide");
                } else {
                    $("#deleteModal").css('display', 'none');
                }

                if (response.success) {
                    toastr.success(response.message || "Entry deleted successfully.", "Success");
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message || "Failed to delete entry!", "Error");
                }
            },
            error: function(xhr) {
                console.error("[DEBUG Delete] AJAX Error:", xhr.status, xhr.responseText);
                toastr.error("Something went wrong!", "Error");
            }
        });
    }

    function openDeleteModal(url) {
        console.log("[DEBUG Delete] openDeleteModal called with URL:", url);
        if (!url) {
            console.error("[DEBUG Delete] URL is empty!");
            return;
        }

        globalDeleteUrl = url;

        // 1. Check for global app swal (SweetAlert 1)
        if (typeof swal === 'function') {
            console.log("[DEBUG Delete] Using app swal confirmation");
            swal({
                title: "Are you sure?",
                text: "This GRN draft entry will be deleted permanently.",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    executeDelete(url);
                }
            });
            return;
        }

        // 2. Check for Swal (SweetAlert 2)
        if (typeof Swal === 'function') {
            console.log("[DEBUG Delete] Using Swal confirmation");
            Swal.fire({
                title: 'Are you sure?',
                text: "This GRN draft entry will be deleted permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmColor: '#d33',
                cancelColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    executeDelete(url);
                }
            });
            return;
        }

        // 3. Check for Bootstrap Modal #deleteModal
        if ($('#deleteModal').length > 0) {
            console.log("[DEBUG Delete] Showing #deleteModal element");
            if (window.jQuery && typeof $('#deleteModal').modal === 'function') {
                $('#deleteModal').modal('show');
            } else {
                $('#deleteModal').css('display', 'block').addClass('in show');
            }
            return;
        }

        // 4. Browser fallback confirm dialog
        console.log("[DEBUG Delete] Fallback to browser confirm dialog");
        if (confirm("Are you sure you want to delete this GRN draft entry?")) {
            executeDelete(url);
        }
    }

    $(document).ready(function() {
        console.log("[DEBUG Delete] Delete Script initialized successfully.");

        // Event listener for .delete-entry button
        $(document).on("click", ".delete-entry", function(e) {
            e.preventDefault();
            var targetUrl = $(this).attr("data-url") || $(this).data("url");
            console.log("[DEBUG Delete] .delete-entry clicked, targetUrl:", targetUrl);
            openDeleteModal(targetUrl);
        });

        // Event listener for #confirmDelete button in modal
        $(document).on("click", "#confirmDelete", function(e) {
            e.preventDefault();
            console.log("[DEBUG Delete] #confirmDelete clicked, globalDeleteUrl:", globalDeleteUrl);
            if (globalDeleteUrl) {
                executeDelete(globalDeleteUrl);
            } else {
                console.error("[DEBUG Delete] globalDeleteUrl is empty when #confirmDelete was clicked.");
            }
        });
    });
</script>

<!-- Edit GRN Modal JavaScript Functions -->
<script>
    // Edit GRN Modal Functions
    function openEditModal(grnId) {
        // Fetch GRN data and populate the form
        $.ajax({
            url: `{{ url('/purchases/grn/edit') }}/${grnId}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const grn = response.grn;

                    // Populate form fields
                    $('#edit_grn_id').val(grn.id);
                    $('#edit_purchase_select').val(grn.purchase_id);
                    $('#edit_ref_no').val(grn.ref_no);
                    // Get current date/time in Asia/Kolkata timezone
                    const now = new Date();
                    // Simple approach: just use current local time and format it
                    const year = now.getFullYear();
                    const month = String(now.getMonth() + 1).padStart(2, '0');
                    const day = String(now.getDate()).padStart(2, '0');
                    const hours = String(now.getHours()).padStart(2, '0');
                    const minutes = String(now.getMinutes()).padStart(2, '0');
                    const formattedDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;


                    $('#edit_custom_date').val(formattedDateTime);


                    console.log('Current local time', formattedDateTime);
                    $('#edit_vehicle_number').val(grn.vehicle_number);
                    $('#edit_bags').val(grn.bags);
                    if (grn.purchase && grn.purchase.bag_type === 'none') {
                        $('#edit_bags_container').hide();
                        $('#edit_bags').val('');
                    } else {
                        $('#edit_bags_container').show();
                    }
                    $('#edit_invoice_number').val(grn.invoice_number);
                    $('#edit_received_quantity').val(grn.received_quantity);
                    window.currentEditGrnLines = grn.lines || [];
                    $('#edit_freight_amount').val(grn.freight_amount);
                    $('#edit_freight_payment_method').val(grn.freight_payment_method);
                    $('#edit_cheque_no').val(grn.cheque_no);
                    $('#edit_gross_weight').val(grn.gross_weight);
                    $('#edit_tare_weight').val(grn.tare_weight);
                    $('#edit_net_weight').val(grn.net_weight);
                    $('#edit_net_weight_without_kgs_bag').val(grn.net_weight_without_kgs_bag);
                    $('#edit_bill_weight').val(grn.bill_weight);
                    $('#edit_remarks').val(grn.remarks || '');

                    // Toggle cheque field if needed
                    toggleEditChequeField();

                    // Load purchase details
                    if (grn.purchase_id) {
                        getEditPurchaseDetail(grn.purchase_id);
                    }

                    // Set form action & reset convert flag
                    $('#editGrnForm').find('input[name="convert_to_grn"]').remove();
                    $('#editGrnForm button[type="submit"], #convertToGrnBtn').prop('disabled', false);
                    $('#editGrnForm').attr('action', `{{ url('/purchases/grn/update') }}/${grnId}`);

                    // Show modal
                    $('#editGrnModal').show();
                } else {
                    toastr.error('Failed to fetch GRN details');
                }
            },
            error: function() {
                toastr.error('Failed to fetch GRN details');
            }
        });
    }

    function closeEditModal() {
        $('#editGrnModal').hide();
        // Reset form
        $('#editGrnForm')[0].reset();
    }

    function getEditPurchaseDetail(purchaseId) {
        if (purchaseId) {
            // Update ref_no field from selected option text
            let refNo = $('#edit_purchase_select option:selected').text();
            $('#edit_ref_no').val(refNo);

            $.ajax({
                url: `{{ url('/purchases/getPurchasedetails') }}/${purchaseId}`,
                method: 'GET',
                success: function(response) {
                    $('#edit_purchase_details_container').html(response);
                    let bagType = $('#selected_purchase_bag_type').val();
                    if (bagType === 'none') {
                        $('#edit_bags_container').hide();
                        $('#edit_bags').val('');
                    } else {
                        $('#edit_bags_container').show();
                    }
                    fillEditLineQuantities();
                    updateEditReceivedQuantityTotal();
                },
                error: function() {
                    toastr.error('Failed to fetch purchase details');
                }
            });
        } else {
            $('#edit_ref_no').val('');
            $('#edit_purchase_details_container').empty();
        }
    }

    function toggleEditChequeField() {
        let status = $('#edit_freight_payment_method').val();
        let chequeField = $('#edit_cheque_field');

        if (status === "cheque") {
            chequeField.show();
        } else {
            chequeField.hide();
        }
    }

    function fillEditLineQuantities() {
        const lines = window.currentEditGrnLines || [];

        lines.forEach(function(line) {
            const selector = '[name="line_received_quantity[' + line.purchase_line_id + ']"]';
            $(selector).val(parseFloat(line.received_weight || 0));
        });
    }

    function updateEditReceivedQuantityTotal() {
        let total = 0;

        $('#editGrnForm .grn-line-received').each(function() {
            total += parseFloat($(this).val()) || 0;
        });

        $('#edit_received_quantity').val(parseFloat(total.toFixed(4)) || 0);
    }

    // Handle edit form submission
    $(document).ready(function() {
        // Calendar button functionality
        $(document).on('click', '#date_edit_btn', function() {
            $('#edit_custom_date').prop('readonly', false);
            setTimeout(() => {
                // Try showPicker() first (modern browsers)
                if ($('#edit_custom_date')[0].showPicker) {
                    $('#edit_custom_date')[0].showPicker();
                } else {
                    // Fallback for older browsers
                    $('#edit_custom_date').focus().click();
                }
            }, 100);
            console.log('clicked');
        });

        // Make date readonly again when focus is lost
        $(document).on('blur', '#edit_custom_date', function() {
            setTimeout(() => {
                $('#edit_custom_date').prop('readonly', true);
            }, 200);
        });

        var isEditGrnSubmitting = false;

        $('#editGrnForm').on('submit', function(e) {
            e.preventDefault();
            if (isEditGrnSubmitting) return;

            updateEditReceivedQuantityTotal();
            isEditGrnSubmitting = true;
            $('#editGrnForm button[type="submit"], #convertToGrnBtn').prop('disabled', true);

            let formData = $(this).serialize();

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.msg || 'GRN updated successfully!');
                        closeEditModal();
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        isEditGrnSubmitting = false;
                        $('#editGrnForm button[type="submit"], #convertToGrnBtn').prop('disabled', false);
                        toastr.error(response.msg || 'Failed to update GRN');
                    }
                },
                error: function(xhr) {
                    isEditGrnSubmitting = false;
                    $('#editGrnForm button[type="submit"], #convertToGrnBtn').prop('disabled', false);
                    let errorMsg = 'An error occurred while updating the GRN';
                    if (xhr.responseJSON && xhr.responseJSON.msg) {
                        errorMsg = xhr.responseJSON.msg;
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let detailedErrors = [];
                        $.each(xhr.responseJSON.errors, function(key, msgs) {
                            detailedErrors.push(msgs.join(' '));
                        });
                        if (detailedErrors.length > 0) {
                            errorMsg = detailedErrors.join('<br>');
                        }
                    }
                    toastr.error(errorMsg, 'Error');
                }
            });
        });

        // Close modal when clicked outside
        $(window).on('click', function(event) {
            if ($(event.target).is('#editGrnModal')) {
                closeEditModal();
            }
        });
    });
    // Convert to GRN button handler
    $(document).on('click', '#convertToGrnBtn', function() {
        // Clear previous error styling
        $('#edit_received_quantity').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        updateEditReceivedQuantityTotal();

        // Validation for Convert to GRN
        let receivedQuantity = $('#edit_received_quantity').val().trim();

        if (!receivedQuantity) {
            $('#edit_received_quantity').addClass('is-invalid');
            $('#edit_received_quantity').after(
                '<div class="invalid-feedback">Received quantity is required for converting to GRN.</div>');
            toastr.error('Received quantity is required for converting to GRN.');
            return;
        }

        if (isNaN(receivedQuantity) || parseFloat(receivedQuantity) <= 0) {
            $('#edit_received_quantity').addClass('is-invalid');
            $('#edit_received_quantity').after(
                '<div class="invalid-feedback">Please enter a valid positive number greater than zero.</div>'
            );
            toastr.error('Please enter a valid positive number greater than zero for received quantity.');
            return;
        }

        // If validation passes, proceed with form submission
        const $form = $('#editGrnForm');
        if ($form.find('input[name="convert_to_grn"]').length === 0) {
            $('<input>').attr({
                type: 'hidden',
                name: 'convert_to_grn',
                value: '1'
            }).appendTo($form);
        } else {
            $form.find('input[name="convert_to_grn"]').val('1');
        }
        $form.trigger('submit');
    });
</script>
<script>
    function syncHoldEmailBody() {
        $('#hold_email_body_hidden').val($('#hold_email_body').html());
    }

    function escapeEmailHtml(value) {
        return $('<div>').text(value || '').html();
    }

    function getHoldEmailDynamicValues() {
        const supplierName = $('#hold_supplier_name').val() || 'N/A';
        const invoiceNo = $('#hold_invoice_no').val() || 'N/A';
        const date = $('#hold_date').val() || 'N/A';
        const rebateAmount = $('#hold_rebate_amount').val() || '0';
        const reason = $('#hold_reason').val() || '';
        const city = $('#holdEmailForm').data('supplier-city') || '';
        const productName = $('#holdEmailForm').data('product-name') || 'N/A';
        const weightText = $('#holdEmailForm').data('received-weight') || 'N/A';
        const vehicleNo = $('#hold_truck_no').val() || 'N/A';

        let formattedDate = 'N/A';
        if (date && date !== 'N/A') {
            const parts = date.split('-');
            formattedDate = parts.length === 3 ? `${parts[2]} / ${parts[1]} / ${parts[0]}` : date;
        }

        let qualityHtml = '';
        $('.quality-item').each(function() {
            const param = $(this).find('.quality-param').val();
            const desc = $(this).find('.quality-description').val();
            if (param || desc) {
                qualityHtml += `<li><strong>${escapeEmailHtml(param)}</strong>: ${escapeEmailHtml(desc)}</li>`;
            }
        });

        if (qualityHtml) {
            qualityHtml = `<strong>Quality Parameters:</strong> <ul style="margin-top: 5px; padding-left: 20px;">${qualityHtml}</ul><br>`;
        }

        const reasonHtml = reason.trim() ? `<strong>Reason for Hold:</strong> ${escapeEmailHtml(reason)}<br><br>` : '';

        return {
            supplierName,
            invoiceNo,
            rebateAmount,
            city,
            productName,
            weightText,
            vehicleNo,
            formattedDate,
            qualityHtml,
            reasonHtml,
        };
    }

    function buildHoldEmailBody(values) {
        return `<div style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;" data-hold-email-template="1">
                <div style="font-weight: bold; font-size: 14px; margin-bottom: 15px; width: 100%;">
                    <span style="float: left;" data-email-field="supplierName">${values.supplierName.toUpperCase()}</span>
                    <span style="margin-left:20px;">City: <span data-email-field="city">${values.city.toUpperCase()}</span></span>
                    <div style="clear: both;"></div>
                </div>
                Dear Sir,<br><br>
                Please Note That Your Below-Stated Consignment Of <strong data-email-field="productName">${values.productName.toUpperCase()}</strong> Has Been Observed Low Quality Of Material & Not As Per Quality Condition By Our Quality Control Dept. With Total Bag Sampling Of Material. in which <strong data-email-field="weightText">${values.weightText}</strong> material is been as per our contract condition and remaining material is of low quality and long paddy husk mix material ,So Rebate Of The Material Will Be Deducted From Your Bill Payment.<br><br>
                <u>We Will Unload The Same After Your Confirmation Regarding The Rebate Accepted By You. Please Reply by Return Mail as Early As Possible.</u><br><br>
                <strong>Invoice Number:</strong> <span data-email-field="invoiceNo">${values.invoiceNo}</span><br><br>
                <strong>Date:</strong> <span data-email-field="formattedDate">${values.formattedDate}</span><br><br>
                <strong>Vehicle Number:</strong> <span data-email-field="vehicleNo">${values.vehicleNo}</span><br><br>
                <span style="color: red; font-weight: bold; font-size: 15px;">REBATE AMOUNT- <span data-email-field="rebateAmount">${values.rebateAmount}</span>/-</span><br><br>
                <span data-email-section="quality">${values.qualityHtml}</span>
                <span data-email-section="reason">${values.reasonHtml}</span>
                <span style="color: #2563eb; font-weight: bold;">We Hereby Inform You That You Have To Send Good Quality Material To Avoid Rebate Deduction Or Rejection Of The Material.</span><br><br>
                For,<br>
                <strong>YAMUNA AGRO INDUSTRIES</strong>
            </div>`;
    }

    // Dynamically pre-fill and update email body in real time
    function updateEmailBody() {
        const values = getHoldEmailDynamicValues();
        const $emailBody = $('#hold_email_body');

        if (!$emailBody.find('[data-hold-email-template="1"]').length) {
            $emailBody.html(buildHoldEmailBody(values));
            syncHoldEmailBody();
            return;
        }

        $emailBody.find('[data-email-field="supplierName"]').text(values.supplierName.toUpperCase());
        $emailBody.find('[data-email-field="city"]').text(values.city.toUpperCase());
        $emailBody.find('[data-email-field="productName"]').text(values.productName.toUpperCase());
        $emailBody.find('[data-email-field="weightText"]').text(values.weightText);
        $emailBody.find('[data-email-field="invoiceNo"]').text(values.invoiceNo);
        $emailBody.find('[data-email-field="formattedDate"]').text(values.formattedDate);
        $emailBody.find('[data-email-field="vehicleNo"]').text(values.vehicleNo);
        $emailBody.find('[data-email-field="rebateAmount"]').text(values.rebateAmount);
        $emailBody.find('[data-email-section="quality"]').html(values.qualityHtml);
        $emailBody.find('[data-email-section="reason"]').html(values.reasonHtml);
        syncHoldEmailBody();
    }

    // Bind input and change events to update email body in real time
    $(document).on('input change',
        '#hold_rebate_amount, #hold_date, #hold_reason, #hold_truck_no, .quality-param, .quality-description',
        function() {
            updateEmailBody();
        });

    // Update hidden field when the contenteditable div is manually edited
    $(document).on('input', '#hold_email_body', function() {
        syncHoldEmailBody();
    });

    // Open Hold Email Modal
    function openHoldEmailModal(grnId) {
        console.log('openHoldEmailModal called with grnId:', grnId);

        // Get GRN data using existing edit route (now with eager loaded purchase.contact and purchase_lines)
        $.ajax({
            url: `/purchases/grn/edit/${grnId}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const grn = response.grn;

                    // Populate basic GRN fields
                    $('#hold_invoice_no').val(grn.invoice_number || '');
                    $('#hold_truck_no').val(grn.vehicle_number || '');

                    // Set current date as default hold date
                    const today = new Date().toISOString().split('T')[0];
                    $('#hold_date').val(today);

                    // Get supplier data from eager loaded purchase relationship
                    let supplierName = 'N/A';
                    let supplierEmail = '';
                    let city = '';
                    let productName = 'N/A';

                    if (grn.purchase && grn.purchase.contact) {
                        const contact = grn.purchase.contact;
                        supplierName = contact.supplier_business_name || contact.name || 'N/A';
                        supplierEmail = contact.email || '';
                        city = contact.city || '';
                    }

                    if (grn.purchase && grn.purchase.purchase_lines && grn.purchase.purchase_lines.length > 0) {
                        const line = grn.purchase.purchase_lines[0];
                        if (line.product) {
                            productName = line.product.name;
                        }
                    }

                    let rawWeight = grn.net_weight || grn.received_quantity || 0;
                    let weightStr = rawWeight;
                    if (rawWeight && !isNaN(rawWeight)) {
                        weightStr = parseFloat(rawWeight) + 'kg';
                    }

                    console.log(supplierName);
                    $('#hold_supplier_name').val(supplierName);
                    $('#hold_supplier_email').val(supplierEmail);
                    $('#hold_email_to').val(supplierEmail); // Pre-fill "To" field with supplier email

                    // Store extra details for the dynamic email body builder
                    $('#holdEmailForm').data('supplier-city', city);
                    $('#holdEmailForm').data('product-name', productName);
                    $('#holdEmailForm').data('received-weight', weightStr);

                    // Store GRN ID for later use
                    $('#holdEmailForm').data('grn-id', grnId);

                    // Prefill email body
                    updateEmailBody();

                    // Show modal
                    $('#holdEmailModal').modal('show');
                } else {
                    toastr.error('Failed to fetch GRN data');
                }
            },
            error: function() {
                toastr.error('Error fetching GRN data');
            }
        });
    }

    // Handle inline draft status change
    $(document).on('change', '.draft-status-select', function() {
        const grnId = $(this).data('id');
        const status = $(this).val();

        console.log('Status changed to:', status, 'for GRN:', grnId);

        // If status is 'hold', open email modal
        if (status === 'hold') {
            // Reset to previous value to prevent direct change
            const previousValue = $(this).data('previous-value') || 'waiting_for_approval';
            $(this).val(previousValue);

            // Open email modal with GRN data
            openHoldEmailModal(grnId);
            return;
        }

        // Store current value for next change
        $(this).data('previous-value', status);

        // For other statuses, update directly
        $.ajax({
            url: '/purchases/grn/draft-status/' + grnId,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            data: {
                draft_status: status
            },
            success: function(resp) {
                if (resp.success) {
                    toastr.success(resp.msg || 'Draft status updated successfully.');
                } else {
                    toastr.error(resp.msg || 'Failed to update draft status');
                }
            },
            error: function() {
                toastr.error('Error updating draft status');
            }
        });
    });

    // Store initial values for status selects
    $(document).ready(function() {
        $('.draft-status-select').each(function() {
            $(this).data('previous-value', $(this).val());
        });
    });


    // Add Quality Parameter
    function addQualityParameter() {
        const qualityHtml = `
                <div class="quality-item row mb-2">
                    <div class="col-md-4">
                        <input type="text" class="form-control quality-param" 
                               placeholder="Parameter name">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control quality-description" 
                               placeholder="Description">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm remove-quality" 
                                onclick="removeQualityParameter(this)">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        $('#quality_parameters').append(qualityHtml);
        updateEmailBody();
    }

    // Remove Quality Parameter
    function removeQualityParameter(button) {
        $(button).closest('.quality-item').remove();
        updateEmailBody();
    }

    // Get Quality Parameters Data
    function getQualityParametersData() {
        const qualityData = [];
        $('.quality-item').each(function() {
            const param = $(this).find('.quality-param').val();
            const description = $(this).find('.quality-description').val();

            if (param || description) {
                qualityData.push({
                    parameter: param,
                    description: description
                });
            }
        });
        return qualityData;
    }

    // Send Hold Email and Update Status
    $(document).on('click', '#sendHoldEmailBtn', function() {
        const grnId = $('#holdEmailForm').data('grn-id');
        const rebateAmount = $('#hold_rebate_amount').val();
        const holdDate = $('#hold_date').val();
        const reason = $('#hold_reason').val();
        const emailBody = $('#hold_email_body').html();
        const toEmails = $('#hold_email_to').val();
        const ccEmails = $('#hold_email_cc').val();

        $('#hold_email_body_hidden').val(emailBody);

        // Collect parameters and descriptions as separate arrays for compatibility
        const parameters = [];
        const descriptions = [];
        $('.quality-item').each(function() {
            const param = $(this).find('.quality-param').val();
            const desc = $(this).find('.quality-description').val();
            if (param || desc) {
                parameters.push(param || '');
                descriptions.push(desc || '');
            }
        });

        // Validation
        if (!reason) {
            toastr.error('Please enter hold reason');
            return;
        }

        if (!toEmails) {
            toastr.error('Please enter TO email addresses');
            return;
        }

        // Send data
        $.ajax({
            url: '/purchases/grn/draft-status/' + grnId,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            data: {
                draft_status: 'hold',
                grn_id: grnId,
                rebate_amount: rebateAmount,
                hold_date: holdDate,
                hold_reason: reason,
                email_body: emailBody,
                email_to: toEmails,
                email_cc: ccEmails,
                parameters: parameters,
                descriptions: descriptions
            },
            success: function(resp) {
                if (resp.success) {
                    toastr.success(resp.msg || 'Hold status updated and email sent successfully.');
                    $('#holdEmailModal').modal('hide');
                    $('#holdEmailForm')[0].reset();

                    // Update status dropdown
                    const statusSelect = $(`.draft-status-select[data-id="${grnId}"]`);
                    statusSelect.val('hold');
                    statusSelect.data('previous-value', 'hold');
                    applyBadgeStyle(statusSelect);

                    // Reload page after delay
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    toastr.error(resp.msg || 'Failed to update hold status');
                }
            },
            error: function() {
                toastr.error('Error updating hold status');
            }
        });
    });
</script>

<script>
    function applyBadgeStyle($el) {
        $el.removeClass('badge-select badge-approved badge-rejected badge-waiting badge-hold');
        $el.addClass('badge-select');
        const val = $el.val();
        if (val === 'approved') $el.addClass('badge-approved');
        else if (val === 'rejected') $el.addClass('badge-rejected');
        else if (val === 'hold') $el.addClass('badge-hold');
        else $el.addClass('badge-waiting');
    }

    $(document).ready(function() {
        $('.draft-badge-select').each(function() {
            applyBadgeStyle($(this));
        });
        $(document).on('change', '.draft-badge-select', function() {
            applyBadgeStyle($(this));
        });

        // Remove validation styling when user starts typing in edit modal
        $('#edit_received_quantity').on('input', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
        });

        $(document).on('input', '#editGrnForm .grn-line-received', function() {
            updateEditReceivedQuantityTotal();
            $('#edit_received_quantity').removeClass('is-invalid');
            $('#edit_received_quantity').next('.invalid-feedback').remove();
        });
    });
</script>

<script>
    $(document).on('input', '#edit_gross_weight, #edit_tare_weight', function() {
        let grossWeight = parseFloat($('#edit_gross_weight').val()) || 0;
        let tareWeight = parseFloat($('#edit_tare_weight').val()) || 0;
        let netWeight = grossWeight - tareWeight;
        $('#edit_net_weight').val(parseFloat(netWeight.toFixed(2)));
    });
</script>

<!-- Email Modal for Hold Status -->
<div id="holdEmailModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Send Hold Status Email</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="holdEmailForm">
                    <!-- Basic Information Row -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Invoice Number</label>
                                <input type="text" id="hold_invoice_no" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Truck Number</label>
                                <input type="text" id="hold_truck_no" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Rebate Amount</label>
                                <input type="number" id="hold_rebate_amount" class="form-control"
                                    placeholder="Enter rebate amount" step="0.01">
                            </div>
                        </div>
                    </div>

                    <!-- Supplier and Date Row -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Supplier Name</label>
                                <input type="text" id="hold_supplier_name" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Supplier Email</label>
                                <input type="email" id="hold_supplier_email" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Date</label>
                                <div class="input-group hold-date-input">
                                    <input type="date" id="hold_date" class="form-control"
                                     @if(!auth()->user()->can('can_edit_draft_grn_date') && !auth()->user()->hasRole('Admin#' . auth()->user()->business_id))
                                          readonly
                                     @endif>
                                    <span class="input-group-addon hold-date-picker-btn" role="button" tabindex="0">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hold Reason -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Hold Reason</label>
                                <textarea id="hold_reason" class="form-control" rows="2" placeholder="Enter hold reason..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Quality Parameters Section -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Quality Parameters</label>
                                <div id="quality_parameters">
                                    <div class="quality-item row mb-2">
                                        <div class="col-md-4">
                                            <input type="text" class="form-control quality-param"
                                                placeholder="Parameter name">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control quality-description"
                                                placeholder="Description">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger btn-sm remove-quality"
                                                onclick="removeQualityParameter(this)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-success btn-sm" style="margin-top: 10px;"
                                    onclick="addQualityParameter()">
                                    <i class="fa fa-plus"></i> Add Quality Parameter
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Email Section -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Email Body</label>
                                <div id="hold_email_body" contenteditable="true" class="form-control"
                                    style="min-height: 180px; max-height: 400px; overflow-y: auto; background: #fff; padding: 12px; line-height: 1.6; font-size: 14px;">
                                </div>
                                <input type="hidden" id="hold_email_body_hidden">
                            </div>
                        </div>
                    </div>

                    <!-- Email Recipients -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>To</label>
                                <input type="email" id="hold_email_to" class="form-control"
                                    placeholder="Enter email addresses (comma separated)" multiple>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>CC</label>
                                <input type="email" id="hold_email_cc" class="form-control"
                                    placeholder="Enter CC email addresses (comma separated)" multiple>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="sendHoldEmailBtn">Send Email & Update
                    Status</button>
            </div>
        </div>
    </div>
</div>

<style>
    .hold-date-input .form-control {
        border-right: 0;
    }

    .hold-date-picker-btn {
        background: #f8fafc;
        color: #2563eb;
        cursor: pointer;
        min-width: 42px;
        text-align: center;
    }

    .hold-date-input .form-control[readonly] + .hold-date-picker-btn {
        color: #94a3b8;
        cursor: not-allowed;
    }
</style>

<script>
    $(document).on('click keydown', '.hold-date-picker-btn', function(event) {
        if (event.type === 'keydown' && event.key !== 'Enter' && event.key !== ' ') {
            return;
        }

        event.preventDefault();

        const dateInput = document.getElementById('hold_date');

        if (!dateInput || dateInput.hasAttribute('readonly')) {
            return;
        }

        dateInput.focus();

        if (typeof dateInput.showPicker === 'function') {
            dateInput.showPicker();
        } else {
            dateInput.click();
        }
    });
</script>

@endsection
