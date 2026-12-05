@extends('layouts.app')
@section('title', __('sale.products'))

@section('content')
<style>
    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
        background: #ffffff;
        font-family: inherit;
    }

    .custom-table thead th {
        background: #0f172a;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 13px 14px;
        text-align: center;
        border: none;
        white-space: nowrap;
    }

    .custom-table tbody td {
        padding: 13px 14px;
        text-align: center;
        font-size: 13px;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
        white-space: nowrap;
    }

    .custom-table tbody tr {
        transition: all 0.18s ease;
    }

    .custom-table tbody tr:hover {
        background: #f8fafc;
    }

    .custom-table tbody tr:last-child td {
        border-bottom: none;
    }

    .grn-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        min-width: 105px;
        transition: all 0.2s ease;
    }

    .grn-badge:hover {
        transform: translateY(-1px);
    }

    .badge-cash {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .badge-cheque {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .badge-not-selected {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .action-btn {
        height: 34px;
        width: 34px;
        border-radius: 10px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        font-size: 13px;
    }

    .action-btn:hover {
        transform: translateY(-1px);
    }

    .action-view {
        background: #eff6ff;
        color: #2563eb;
    }

    .action-view:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .action-delete {
        background: #fef2f2;
        color: #dc2626;
    }

    .action-delete:hover {
        background: #fee2e2;
        color: #b91c1c;
    }

    .custom_newmodal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        padding: 20px;
    }

    .custom_newmodal-content {
        background: #ffffff;
        margin: 5% auto;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.25);
        position: relative;
    }

    .status-modal-box {
        width: 100%;
        max-width: 420px;
    }

    .grn-view-modal {
        width: 92%;
        max-width: 1100px;
    }

    .custom_newmodal_close {
        position: absolute;
        right: 16px;
        top: 12px;
        color: #64748b;
        background: #f1f5f9;
        border: none;
        height: 32px;
        width: 32px;
        border-radius: 10px;
        font-size: 22px;
        line-height: 1;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .custom_newmodal_close:hover {
        color: #0f172a;
        background: #e2e8f0;
    }

    .modern-bootstrap-modal {
        border-radius: 18px;
        border: none;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.25);
    }

    .modern-bootstrap-modal .modal-header {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 20px;
    }

    .modern-bootstrap-modal .modal-body {
        padding: 20px;
    }

    .modern-bootstrap-modal .modal-footer {
        border-top: 1px solid #e2e8f0;
        padding: 14px 20px;
    }

    @media (max-width: 768px) {
        .custom_newmodal-content {
            margin: 10% auto;
            padding: 18px;
        }

        .custom-table thead th,
        .custom-table tbody td {
            padding: 11px 12px;
            font-size: 12px;
        }
    }
    .search-box {
    position: relative;
    width: 100%;
}

.search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    z-index: 5;
    pointer-events: none;
}

.search-box input {
    padding-left: 40px !important;
}
</style>
<section class="content-header tw-px-4 tw-pt-4">
    <div class="tw-bg-white tw-border tw-border-slate-200 tw-rounded-2xl tw-p-4 tw-shadow-sm">
        <div class="tw-flex tw-items-center tw-justify-between tw-gap-3">
            <div>
                <h1 class="tw-text-xl md:tw-text-2xl tw-font-bold tw-text-slate-800 tw-m-0">
                    GRN List
                </h1>
                <p class="tw-text-sm tw-text-slate-500 tw-mt-1 tw-mb-0">
                    Manage goods receipt notes, suppliers and freight payment status
                </p>
            </div>

            <div class="tw-hidden md:tw-flex tw-items-center tw-gap-2 tw-bg-blue-50 tw-text-blue-700 tw-px-4 tw-py-2 tw-rounded-xl">
                <i class="fa fa-file-text-o"></i>
                <span class="tw-text-sm tw-font-semibold">Total: {{ count($grns) }}</span>
            </div>
        </div>
    </div>
</section>

<section class="content tw-bg-slate-50 tw-min-h-screen tw-p-4">

    <div class="tw-bg-white tw-border tw-border-slate-200 tw-rounded-2xl tw-shadow-sm tw-overflow-hidden">

       <div class="tw-p-4 tw-border-b tw-border-slate-100">
    <div class="tw-flex tw-flex-col md:tw-flex-row md:tw-items-center md:tw-justify-between tw-gap-3">

       <div class="search-box">
    <i class="fa fa-search"></i>

    <input type="text"
        id="search"
        placeholder="Search by invoice or supplier..."
        class="form-control tw-h-11 tw-rounded-xl">
</div>

        <div class="tw-text-xs tw-text-slate-500">
            Click on status badge to update payment status
        </div>

    </div>
</div>

        <div class="table-responsive tw-m-0">
            <table class="custom-table" id="grnTable">
                <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Invoice Number</th>
                        <th>Supplier Name</th>
                        <th>Ref.No.</th>
                        <th>Received QTY</th>
                        <th>Freight Amount</th>
                        <th>Status</th>
                        <th>Vehicle Number</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($grns as $index => $grn)
                        <tr>
                            <td>
                                <span class="tw-font-semibold tw-text-slate-600">
                                    {{ $index + 1 }}
                                </span>
                            </td>

                            <td class="invoice-number">
                                <span class="tw-font-semibold tw-text-slate-800">
                                    {{ $grn->invoice_number }}
                                </span>
                            </td>

                            <td class="supplier-name">
                                <div class="tw-font-medium tw-text-slate-700">
                                    {{ optional($grn->contact)->supplier_business_name ?? optional($grn->contact)->name ?? 'N/A' }}
                                </div>
                            </td>

                            <td>
                                <span class="tw-text-slate-600">
                                    {{ $grn->ref_no }}
                                </span>
                            </td>

                            <td>
                                <span class="tw-inline-flex tw-items-center tw-justify-center tw-min-w-16 tw-px-3 tw-py-1 tw-rounded-lg tw-bg-slate-100 tw-text-slate-700 tw-font-semibold">
                                    {{ $grn->received_quantity }}
                                </span>
                            </td>

                            <td>
                                <span class="tw-font-semibold tw-text-slate-800">
                                    {{ $grn->freight_amount }}
                                </span>
                            </td>

                            <td class="status"
                                onclick="openStatusModal({{ $grn->id }}, '{{ $grn->freight_payment_method ?? 'not_selected' }}')">
                                @if ($grn->freight_payment_method == 'cash')
                                    <span class="grn-badge badge-cash">
                                        <i class="fa fa-money"></i> Cash
                                    </span>
                                @elseif($grn->freight_payment_method == 'cheque')
                                    <span class="grn-badge badge-cheque">
                                        <i class="fa fa-credit-card"></i> Cheque
                                    </span>
                                @else
                                    <span class="grn-badge badge-not-selected">
                                        <i class="fa fa-clock-o"></i> Not Selected
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="tw-text-slate-600">
                                    {{ $grn->vehicle_number }}
                                </span>
                            </td>

                            <td>
                                <div class="tw-flex tw-items-center tw-justify-center tw-gap-2">
                                    <button type="button"
                                        onclick="openModal({{ $grn->id }});"
                                        class="action-btn action-view"
                                        title="View">
                                        <i class="fa fa-eye"></i>
                                    </button>

                                    @if(auth()->user()->can('delete_grn'))
                                        <button type="button"
                                            class="action-btn action-delete delete-entry"
                                            data-url="{{ route('delete.grn', $grn->id) }}"
                                            title="Delete">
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

    {{-- Delete Confirmation Modal --}}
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
                                This GRN entry will be deleted permanently.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light tw-rounded-lg" data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-danger tw-rounded-lg" id="confirmDelete">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Modal --}}
    <div id="statusModal" class="custom_newmodal" style="display: none;">
        <div class="custom_newmodal-content status-modal-box">
            <button type="button" class="custom_newmodal_close" onclick="closeStatusModal();">
                &times;
            </button>

            <div class="tw-mb-4">
                <h3 class="tw-text-lg tw-font-bold tw-text-slate-800 tw-m-0">
                    Update Payment Status
                </h3>
                <p class="tw-text-sm tw-text-slate-500 tw-mt-1 tw-mb-0">
                    Select freight payment method for this GRN
                </p>
            </div>

            <input type="hidden" id="grnId">

            <div class="tw-space-y-4">
                <div>
                    <label class="tw-text-sm tw-font-semibold tw-text-slate-700 tw-mb-1 tw-block">
                        Payment Status
                    </label>
                    <select id="statusDropdown" class="form-control tw-h-11 tw-rounded-xl tw-border-slate-200">
                        <option value="cash">Cash</option>
                        <option value="cheque">Cheque</option>
                        <option value="not_selected">Not Selected</option>
                    </select>
                </div>

                <div id="chequeField" style="display: none;">
                    <label for="chequeNumber" class="tw-text-sm tw-font-semibold tw-text-slate-700 tw-mb-1 tw-block">
                        Cheque Number
                    </label>
                    <input type="text"
                        id="chequeNumber"
                        class="form-control tw-h-11 tw-rounded-xl tw-border-slate-200"
                        placeholder="Enter cheque number">
                </div>

                <button class="btn btn-primary tw-w-full tw-rounded-xl tw-h-11 tw-mt-4 tw-font-semibold" onclick="updateStatus();">
                    Update Status
                </button>
            </div>
        </div>
    </div>

    {{-- GRN View Modal --}}
    <div id="grnModal" class="custom_newmodal" style="display: none;">
        <div class="custom_newmodal-content grn-view-modal">
            <button type="button" class="custom_newmodal_close" onclick="closeModal();">
                &times;
            </button>

            <div id="custommodalBody">
                {{-- GRN details will be loaded here --}}
            </div>

            <hr>

            <div class="tw-flex tw-justify-end">
                <a id="exportPdfBtn" href="#" class="tw-dw-btn tw-dw-btn-primary tw-text-white no-print">
                    <i class="fa fa-print"></i> @lang('messages.print')
                </a>
            </div>
        </div>
    </div>

</section>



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
                $('#custommodalBody').html(response);
                $('#grnModal').show();
                $('#grnModal #exportPdfBtn').attr('href', `/purchases/grn/export/${grnId}`);
            },
            error: function() {
                alert('Failed to fetch purchase details.');
            }
        });
    }

    function closeModal() {
        $('#custommodalBody').html('');
        $('#grnModal').hide();
    }

    $(window).on('click', function(event) {
        if ($(event.target).is('#grnModal')) {
            closeModal();
        }

        if ($(event.target).is('#statusModal')) {
            closeStatusModal();
        }
    });
</script>

<script>
    document.getElementById('search').addEventListener('input', function() {
        const searchQuery = this.value.toLowerCase();
        const rows = document.querySelectorAll('#grnTable tbody tr');

        rows.forEach(row => {
            const invoiceNumber = row.querySelector('.invoice-number').textContent.toLowerCase();
            const supplierName = row.querySelector('.supplier-name').textContent.toLowerCase();

            if (invoiceNumber.includes(searchQuery) || supplierName.includes(searchQuery)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<script>
    document.getElementById("statusDropdown").addEventListener("change", function() {
        toggleChequeField();
    });

    function toggleChequeField() {
        let status = document.getElementById("statusDropdown").value;
        let chequeField = document.getElementById("chequeField");

        if (status === "cheque") {
            chequeField.style.display = "block";
        } else {
            chequeField.style.display = "none";
        }
    }

    function openStatusModal(grnId, currentStatus) {
        document.getElementById("grnId").value = grnId || '';
        document.getElementById("statusDropdown").value = currentStatus || 'not_selected';

        toggleChequeField();

        document.getElementById("statusModal").style.display = "block";
    }

    function closeStatusModal() {
        document.getElementById("statusModal").style.display = "none";
    }

    function updateStatus() {
        let grnId = document.getElementById("grnId").value;
        let newStatus = document.getElementById("statusDropdown").value;
        let chequeNumber = document.getElementById("chequeNumber").value;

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
    $(document).ready(function () {
        var deleteUrl = '';

        $(document).on("click", ".delete-entry", function () {
            deleteUrl = $(this).data("url");
            $("#deleteModal").modal("show");
        });

        $("#confirmDelete").click(function () {
            if (deleteUrl) {
                $.ajax({
                    url: deleteUrl,
                    type: "DELETE",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr("content")
                    },
                    success: function (response) {
                        $("#deleteModal").modal("hide");

                        if (response.success) {
                            toastr.success(response.message, "Success");
                            setTimeout(function () {
                                location.reload();
                            }, 1000);
                        } else {
                            toastr.error("Failed to delete entry!", "Error");
                        }
                    },
                    error: function (xhr) {
                        console.error("Error:", xhr.responseText);
                        toastr.error("Something went wrong!", "Error");
                    }
                });
            }
        });
    });
</script>

@endsection