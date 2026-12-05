@extends('layouts.app')
@section('title', __('Rebate Invoice List'))

@section('css')
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        prefix: 'tw-',
        corePlugins: { preflight: false }
    }
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
@stop

@section('content')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", function () {
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: "{{ session('success') }}",
        timer: 2500,
        showConfirmButton: false
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener("DOMContentLoaded", function () {
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: "{{ session('error') }}",
        timer: 2500,
        showConfirmButton: false
    });
});
</script>
@endif

<section class="tw-min-h-screen tw-bg-[#f7f9fd] tw-p-4 md:tw-p-6">

    {{-- Header --}}
    <div class="tw-flex tw-flex-col lg:tw-flex-row lg:tw-items-start tw-justify-between tw-gap-4 tw-mb-6">
        <div>
            <h1 class="tw-text-[26px] tw-font-semibold tw-text-[#071b4d] tw-m-0">
                Rebate Invoice List
            </h1>
            <p class="tw-text-sm tw-text-[#243b6b] tw-mt-1 tw-mb-0">
                View and manage all rebate invoices
            </p>
        </div>

        <div class="tw-flex tw-flex-col sm:tw-flex-row tw-items-stretch sm:tw-items-center tw-gap-3">
            {{-- <button> --}}

            <div class="tw-relative tw-w-full sm:tw-w-[330px]">
                <i class="fa-solid fa-magnifying-glass tw-absolute tw-left-4 tw-top-1/2 -tw-translate-y-1/2 tw-text-[#8ba0c6]"></i>
                <input type="text"
                       id="searchInput"
                       onkeyup="filterTable()"
                       placeholder="Search invoice, vehicle, ref no..."
                       class="tw-w-full tw-pl-11 tw-pr-4 tw-py-2.5 tw-bg-white tw-border tw-border-[#dce5f3] tw-rounded-lg tw-text-sm tw-text-[#071b4d] tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-100 focus:tw-border-blue-400">
            </div>

            <button type="button"
                    class="tw-w-11 tw-h-11 tw-rounded-lg tw-bg-white tw-border tw-border-[#dce5f3] tw-text-[#0b3b91] hover:tw-bg-blue-50 tw-transition">
                <i class="fa-solid fa-filter"></i>
            </button>
        </div>
    </div>

    {{-- Stats --}}
    <div class="tw-bg-white tw-rounded-xl tw-border tw-border-[#e3eaf5] tw-shadow-sm tw-mb-6">
        <div class="tw-grid tw-grid-cols-1 sm:tw-grid-cols-2 xl:tw-grid-cols-4">
            <div class="tw-flex tw-items-center tw-gap-4 tw-p-6 tw-border-b sm:tw-border-r xl:tw-border-b-0 tw-border-[#e8eef7]">
                <div class="tw-w-14 tw-h-14 tw-rounded-full tw-bg-blue-100 tw-flex tw-items-center tw-justify-center tw-text-blue-600">
                    <i class="fa-regular fa-file-lines tw-text-xl"></i>
                </div>
                <div>
                    <p class="tw-text-xs tw-font-medium tw-text-[#071b4d] tw-mb-1">Total Invoices</p>
                    <h3 class="tw-text-2xl tw-font-semibold tw-text-[#071b4d] tw-m-0">{{ $rebates->count() }}</h3>
                    <p class="tw-text-xs tw-text-[#5d7198] tw-mt-1 tw-mb-0">All Time</p>
                </div>
            </div>

            <div class="tw-flex tw-items-center tw-gap-4 tw-p-6 tw-border-b xl:tw-border-b-0 xl:tw-border-r tw-border-[#e8eef7]">
                <div class="tw-w-14 tw-h-14 tw-rounded-full tw-bg-green-100 tw-flex tw-items-center tw-justify-center tw-text-green-600">
                    <i class="fa-solid fa-indian-rupee-sign tw-text-xl"></i>
                </div>
                <div>
                    <p class="tw-text-xs tw-font-medium tw-text-[#071b4d] tw-mb-1">Total Rebate Amount</p>
                    <h3 class="tw-text-2xl tw-font-semibold tw-text-[#071b4d] tw-m-0">
                        ₹ {{ number_format($rebates->sum('rebate_amount')) }}
                    </h3>
                    <p class="tw-text-xs tw-text-[#5d7198] tw-mt-1 tw-mb-0">All Time</p>
                </div>
            </div>

            <div class="tw-flex tw-items-center tw-gap-4 tw-p-6 tw-border-b sm:tw-border-r sm:tw-border-b-0 tw-border-[#e8eef7]">
                <div class="tw-w-14 tw-h-14 tw-rounded-full tw-bg-purple-100 tw-flex tw-items-center tw-justify-center tw-text-purple-600">
                    <i class="fa-solid fa-circle-check tw-text-xl"></i>
                </div>
                <div>
                    <p class="tw-text-xs tw-font-medium tw-text-[#071b4d] tw-mb-1">Approved Amount</p>
                    <h3 class="tw-text-2xl tw-font-semibold tw-text-[#071b4d] tw-m-0">
                        ₹ {{ number_format($rebates->where('rebate_status', 'Accepted')->sum('rebate_amount')) }}
                    </h3>
                    <p class="tw-text-xs tw-text-[#5d7198] tw-mt-1 tw-mb-0">All Time</p>
                </div>
            </div>

            <div class="tw-flex tw-items-center tw-gap-4 tw-p-6">
                <div class="tw-w-14 tw-h-14 tw-rounded-full tw-bg-orange-100 tw-flex tw-items-center tw-justify-center tw-text-orange-500">
                    <i class="fa-regular fa-clock tw-text-xl"></i>
                </div>
                <div>
                    <p class="tw-text-xs tw-font-medium tw-text-[#071b4d] tw-mb-1">Pending Amount</p>
                    <h3 class="tw-text-2xl tw-font-semibold tw-text-[#071b4d] tw-m-0">
                        ₹ {{ number_format($rebates->where('rebate_status', 'Pending')->sum('rebate_amount')) }}
                    </h3>
                    <p class="tw-text-xs tw-text-[#5d7198] tw-mt-1 tw-mb-0">All Time</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="tw-bg-white tw-rounded-xl tw-border tw-border-[#e3eaf5] tw-shadow-sm tw-overflow-hidden">
        <div class="tw-overflow-x-auto">
            <table id="rebateTable" class="tw-w-full tw-border-collapse">
                <thead>
                    <tr class="tw-bg-[#fbfcff] tw-border-b tw-border-[#e5edf8]">
                        <th class="tw-px-6 tw-py-5 tw-text-left tw-text-xs tw-font-semibold tw-text-[#071b4d] tw-whitespace-nowrap">
                            Ref Number <i class="fa-solid fa-sort tw-ml-1 tw-text-[#8ba0c6]"></i>
                        </th>
                        <th class="tw-px-6 tw-py-5 tw-text-left tw-text-xs tw-font-semibold tw-text-[#071b4d] tw-whitespace-nowrap">
                            Invoice No <i class="fa-solid fa-sort tw-ml-1 tw-text-[#8ba0c6]"></i>
                        </th>
                        <th class="tw-px-6 tw-py-5 tw-text-center tw-text-xs tw-font-semibold tw-text-[#071b4d] tw-whitespace-nowrap">
                            Rebate Status <i class="fa-solid fa-sort tw-ml-1 tw-text-[#8ba0c6]"></i>
                        </th>
                        <th class="tw-px-6 tw-py-5 tw-text-center tw-text-xs tw-font-semibold tw-text-[#071b4d] tw-whitespace-nowrap">
                            Hold Date <i class="fa-solid fa-sort tw-ml-1 tw-text-[#8ba0c6]"></i>
                        </th>
                        <th class="tw-px-6 tw-py-5 tw-text-center tw-text-xs tw-font-semibold tw-text-[#071b4d] tw-whitespace-nowrap">
                            Vehicle No <i class="fa-solid fa-sort tw-ml-1 tw-text-[#8ba0c6]"></i>
                        </th>
                        <th class="tw-px-6 tw-py-5 tw-text-center tw-text-xs tw-font-semibold tw-text-[#071b4d] tw-whitespace-nowrap">
                            Rebate Amount <i class="fa-solid fa-sort tw-ml-1 tw-text-[#8ba0c6]"></i>
                        </th>
                        @if(auth()->user()->can('update_rebate_status'))
                            <th class="tw-px-6 tw-py-5 tw-text-center tw-text-xs tw-font-semibold tw-text-[#071b4d] tw-whitespace-nowrap">
                                Action
                            </th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rebates as $rebate)
                        <tr class="tw-border-b tw-border-[#e8eef7] hover:tw-bg-[#f8fbff] tw-transition">
                            <td class="tw-px-6 tw-py-4 tw-text-sm tw-font-medium tw-text-[#17325f] tw-whitespace-nowrap">
                                {{ $rebate->ref_no }}
                            </td>

                            <td class="tw-px-6 tw-py-4 tw-text-sm tw-font-medium tw-text-[#17325f] tw-whitespace-nowrap">
                                {{ $rebate->invoice_number }}
                            </td>

                            <td class="tw-px-6 tw-py-4 tw-text-center tw-whitespace-nowrap">
                                @if($rebate->rebate_status == 'Accepted')
                                    <span class="tw-inline-flex tw-items-center tw-px-4 tw-py-1.5 tw-rounded-full tw-bg-green-100 tw-text-green-700 tw-text-xs tw-font-medium">
                                        Accepted
                                    </span>
                                @elseif($rebate->rebate_status == 'Pending')
                                    <span class="tw-inline-flex tw-items-center tw-px-4 tw-py-1.5 tw-rounded-full tw-bg-blue-100 tw-text-blue-700 tw-text-xs tw-font-medium">
                                        Pending
                                    </span>
                                @elseif($rebate->rebate_status == 'Rejected')
                                    <span class="tw-inline-flex tw-items-center tw-px-4 tw-py-1.5 tw-rounded-full tw-bg-red-100 tw-text-red-700 tw-text-xs tw-font-medium">
                                        Rejected
                                    </span>
                                @else
                                    <span class="tw-inline-flex tw-items-center tw-px-4 tw-py-1.5 tw-rounded-full tw-bg-orange-100 tw-text-orange-700 tw-text-xs tw-font-medium">
                                        Compromise
                                    </span>
                                @endif
                            </td>

                            <td class="tw-px-6 tw-py-4 tw-text-center tw-text-sm tw-font-medium tw-text-[#17325f] tw-whitespace-nowrap">
                                <i class="fa-regular fa-calendar tw-text-[#6680ad] tw-mr-2"></i>
                                {{ $rebate->hold_date ? \Carbon\Carbon::parse($rebate->hold_date)->format('d-m-Y') : '-' }}
                            </td>

                            <td class="tw-px-6 tw-py-4 tw-text-center tw-text-sm tw-font-medium tw-text-[#17325f] tw-whitespace-nowrap">
                                {{ $rebate->vehicle_number }}
                            </td>

                            <td class="tw-px-6 tw-py-4 tw-text-center tw-text-sm tw-font-medium tw-text-[#17325f] tw-whitespace-nowrap">
                                ₹ {{ number_format($rebate->rebate_amount) }}
                            </td>

                            @if(auth()->user()->can('update_rebate_status'))
                                <td class="tw-px-6 tw-py-4 tw-text-center tw-whitespace-nowrap">
                                    <button type="button"
                                            onclick="openUpdateModal('{{ $rebate->invoice_number }}', '{{ $rebate->rebate_status }}', '{{ $rebate->rebate_amount }}', '{{ $rebate->transaction_id }}')"
                                            class="tw-inline-flex tw-items-center tw-gap-2 tw-bg-white tw-border tw-border-[#d7e2f2] tw-text-[#0b3b91] tw-px-4 tw-py-2 tw-rounded-lg tw-text-xs tw-font-medium hover:tw-bg-blue-50 hover:tw-border-blue-300 tw-transition">
                                        Update Status
                                        <i class="fa-solid fa-chevron-down tw-text-[10px]"></i>
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->can('update_rebate_status') ? 7 : 6 }}" class="tw-px-6 tw-py-14 tw-text-center">
                                <i class="fa-regular fa-folder-open tw-text-4xl tw-text-[#9aaccc]"></i>
                                <h3 class="tw-text-base tw-font-medium tw-text-[#071b4d] tw-mt-3">No rebate invoices found</h3>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal --}}
    <div id="updateModal" class="tw-hidden tw-fixed tw-inset-0 tw-z-[9999] tw-bg-[#071b4d]/40 tw-backdrop-blur-sm tw-p-4">
        <div class="tw-bg-white tw-w-full tw-max-w-lg tw-mx-auto tw-mt-20 tw-rounded-xl tw-shadow-xl tw-border tw-border-[#e3eaf5] tw-p-6">
            <div class="tw-flex tw-items-start tw-justify-between tw-mb-5">
                <div>
                    <h2 class="tw-text-xl tw-font-semibold tw-text-[#071b4d] tw-m-0">Update Rebate Status</h2>
                    <p class="tw-text-sm tw-text-[#5d7198] tw-mt-1">Change status and rebate amount.</p>
                </div>
                <button type="button" onclick="closeUpdateModal()" class="tw-w-9 tw-h-9 tw-rounded-lg tw-bg-slate-100 hover:tw-bg-red-50 hover:tw-text-red-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('update.rebate.status') }}" method="POST">
                @csrf
                <input type="hidden" id="modal_invoice_number" name="invoice_number">
                <input type="hidden" id="modal_transaction_id" name="transaction_id">

                <label class="tw-block tw-text-sm tw-font-medium tw-text-[#071b4d] tw-mb-1">Rebate Status</label>
                <select id="modal_rebate_status" name="rebate_status" required class="tw-w-full bg-white tw-border tw-border-[#dce5f3] tw-rounded-lg tw-px-3 tw-py-2.5 tw-text-sm tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-100">
                    <option value="Pending">Pending</option>
                    <option value="Compromise">Compromise</option>
                    <option value="Accepted">Accepted</option>
                    <option value="Rejected">Rejected</option>
                </select>

                <div id="rebateAmountFields" class="tw-hidden tw-bg-[#f8fbff] tw-border tw-border-[#e3eaf5] tw-rounded-lg tw-p-4 tw-mt-4">
                    <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-2 tw-gap-3">
                        <div>
                            <label class="tw-block tw-text-sm tw-font-medium tw-text-[#071b4d] tw-mb-1">Old Amount</label>
                            <input type="text" id="modal_old_rebate_amount" name="old_rebate_amount" readonly class="tw-w-full tw-bg-slate-100 tw-border tw-border-[#dce5f3] tw-rounded-lg tw-px-3 tw-py-2.5 tw-text-sm">
                        </div>
                        <div>
                            <label class="tw-block tw-text-sm tw-font-medium tw-text-[#071b4d] tw-mb-1">New Amount</label>
                            <input type="number" step="0.01" id="modal_new_rebate_amount" name="new_rebate_amount" class="tw-w-full bg-white tw-border tw-border-[#dce5f3] tw-rounded-lg tw-px-3 tw-py-2.5 tw-text-sm">
                        </div>
                    </div>
                </div>

                <div class="tw-flex tw-justify-end tw-gap-2 tw-mt-6">
                    <button type="button" onclick="closeUpdateModal()" class="tw-bg-slate-100 tw-text-[#17325f] tw-px-4 tw-py-2 tw-rounded-lg tw-text-sm">
                        Cancel
                    </button>
                    <button type="submit" class="tw-bg-[#0b3b91] tw-text-white tw-px-4 tw-py-2 tw-rounded-lg tw-text-sm hover:tw-bg-[#082f75]">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

</section>

<script>
function filterTable() {
    let input = document.getElementById("searchInput");
    let filter = input.value.toLowerCase();
    let table = document.getElementById("rebateTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let rowVisible = false;
        for (let j = 0; j < 6; j++) {
            let td = tr[i].getElementsByTagName("td")[j];
            if (td) {
                let txtValue = td.textContent || td.innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    rowVisible = true;
                    break;
                }
            }
        }
        tr[i].style.display = rowVisible ? "table-row" : "none";
    }
}

function toggleRebateAmountFields(status) {
    const amountFields = document.getElementById("rebateAmountFields");
    const newAmountInput = document.getElementById("modal_new_rebate_amount");
    const shouldShow = status === 'Accepted' || status === 'Compromise';

    if (shouldShow) {
        amountFields.classList.remove('tw-hidden');
        newAmountInput.setAttribute('required', 'required');
    } else {
        amountFields.classList.add('tw-hidden');
        newAmountInput.removeAttribute('required');
        newAmountInput.value = '';
    }
}

function openUpdateModal(invoiceNumber, status, rebateAmount, transactionId) {
    document.getElementById("modal_invoice_number").value = invoiceNumber;
    document.getElementById("modal_transaction_id").value = transactionId || "";
    document.getElementById("modal_rebate_status").value = status;
    document.getElementById("modal_old_rebate_amount").value = rebateAmount;
    document.getElementById("modal_new_rebate_amount").value = "";
    toggleRebateAmountFields(status);
    document.getElementById("updateModal").classList.remove("tw-hidden");
    document.body.style.overflow = "hidden";
}

function closeUpdateModal() {
    document.getElementById("updateModal").classList.add("tw-hidden");
    document.body.style.overflow = "";
}

document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.getElementById('modal_rebate_status');
    if (statusSelect) {
        statusSelect.addEventListener('change', function (e) {
            toggleRebateAmountFields(e.target.value);
        });
    }

    const modal = document.getElementById("updateModal");
    modal.addEventListener("click", function (e) {
        if (e.target === modal) closeUpdateModal();
    });
});
</script>

@endsection