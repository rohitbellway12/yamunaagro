@php
    $ged = $general_expense_detail ?? null;
    $is_general_selected = !empty($expense->expense_category_id) && (int)$expense->expense_category_id === (int)($general_expense_category_id ?? 0);
    $gst_type_val = $ged->gst_type ?? 'cgst_sgst';
    $payment_date_val = ($ged && !empty($ged->payment_date)) ? $ged->payment_date->format('Y-m-d') : '';
    $default_particulars = [
        'FUEL',
        'MOBILE BILL',
        'INTERNET RECHARGE',
        'CAR SERVICING',
        'ACCOUNTING',
        'ELECTRICAL MAINTENANCE',
        'TDS ON INTEREST',
        'TDS ON BROKERAGE',
        'ADVANCE TAX',
        'OFFICE EXPENSE',
    ];
    $all_particulars = array_values(array_unique(array_merge($default_particulars, $particular_suggestions ?? [])));
@endphp

<div class="box box-primary" id="general_expense_section" style="{{ $is_general_selected ? '' : 'display: none;' }}">
    <div class="box-header with-border" style="background: #f8fafc;">
        <h3 class="box-title"><i class="fa fa-file-invoice text-primary"></i> General Expenses Details</h3>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="ge_bill_no">Bill No.:</label>
                    <input type="text" name="ge[bill_no]" id="ge_bill_no" class="form-control ge-input" value="{{ $ged->bill_no ?? '' }}" placeholder="e.g. 23527">
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="ge_party_name">Name of Party:*</label>
                    <div class="input-group">
                        <select name="ge[party_name]" id="ge_party_name" class="form-control select2 ge-input" style="width: 100%;">
                            <option value="">Please Select</option>
                            @php
                                $selected_party = trim((string) ($ged->party_name ?? ''));
                                $party_found = false;
                            @endphp
                            @foreach(($party_contacts ?? []) as $pc)
                                @php
                                    $is_match = ($selected_party !== '' && strtolower($pc['name']) === strtolower($selected_party));
                                    if ($is_match) { $party_found = true; }
                                @endphp
                                <option value="{{ $pc['name'] }}"
                                    data-gst="{{ $pc['tax_number'] }}"
                                    data-city="{{ $pc['city'] }}"
                                    {{ $is_match ? 'selected' : '' }}>{{ $pc['name'] }}</option>
                            @endforeach
                            @if($selected_party !== '' && ! $party_found)
                                <option value="{{ $selected_party }}" data-gst="{{ $ged->party_gst_no ?? '' }}" data-city="{{ $ged->city ?? '' }}" selected>{{ $selected_party }}</option>
                            @endif
                        </select>
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-default bg-white btn-flat" id="ge_add_party_btn" title="Add New Party">
                                <i class="fa fa-plus-circle text-primary fa-lg"></i>
                            </button>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="ge_party_gst_no">Party GST No.:</label>
                    <input type="text" name="ge[party_gst_no]" id="ge_party_gst_no" class="form-control ge-input" value="{{ $ged->party_gst_no ?? '' }}" placeholder="e.g. 23ACAPY5923L1Z...">
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="ge_city">City:</label>
                    <input type="text" name="ge[city]" id="ge_city" class="form-control ge-input" value="{{ $ged->city ?? '' }}" placeholder="e.g. INDORE">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="ge_particulars">Particulars:*</label>
                    <input type="text" name="ge[particulars]" id="ge_particulars" list="ge_particulars_list" class="form-control ge-input" value="{{ $ged->particulars ?? '' }}" placeholder="e.g. FUEL, MOBILE BILL, ACCOUNTING">
                    <datalist id="ge_particulars_list">
                        @foreach($all_particulars as $part)
                            <option value="{{ $part }}"></option>
                        @endforeach
                    </datalist>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="ge_hsn_code">HSN Code:</label>
                    <input type="text" name="ge[hsn_code]" id="ge_hsn_code" class="form-control ge-input" value="{{ $ged->hsn_code ?? '' }}" placeholder="Optional HSN/SAC">
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="ge_gst_type">GST Type:</label>
                    <select name="ge[gst_type]" id="ge_gst_type" class="form-control ge-input ge-calc-trigger">
                        <option value="cgst_sgst" {{ $gst_type_val === 'cgst_sgst' ? 'selected' : '' }}>CGST + SGST</option>
                        <option value="igst" {{ $gst_type_val === 'igst' ? 'selected' : '' }}>IGST</option>
                    </select>
                </div>
            </div>
        </div>

        <hr style="margin: 10px 0 15px;">

        <div class="row">
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_base_amount">Amount (Base):*</label>
                    <input type="number" step="0.01" min="0" name="ge[base_amount]" id="ge_base_amount" class="form-control ge-input ge-calc-trigger" value="{{ isset($ged->base_amount) ? (float)$ged->base_amount : '' }}" placeholder="0.00">
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_gst_rate">Rate of GST (%):</label>
                    <select name="ge[gst_rate]" id="ge_gst_rate" class="form-control ge-input ge-calc-trigger">
                        @foreach([0, 5, 12, 18, 28] as $rateOpt)
                            <option value="{{ $rateOpt }}" {{ (isset($ged->gst_rate) && (float)$ged->gst_rate == (float)$rateOpt) ? 'selected' : '' }}>{{ $rateOpt }}%</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_total_gst">Total GST:</label>
                    <input type="number" step="0.01" min="0" name="ge[total_gst]" id="ge_total_gst" class="form-control ge-input ge-total-trigger" value="{{ isset($ged->total_gst) ? (float)$ged->total_gst : 0 }}">
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_cgst_amount">CGST:</label>
                    <input type="number" step="0.01" min="0" name="ge[cgst_amount]" id="ge_cgst_amount" class="form-control ge-input ge-total-trigger" value="{{ isset($ged->cgst_amount) ? (float)$ged->cgst_amount : 0 }}">
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_sgst_amount">SGST:</label>
                    <input type="number" step="0.01" min="0" name="ge[sgst_amount]" id="ge_sgst_amount" class="form-control ge-input ge-total-trigger" value="{{ isset($ged->sgst_amount) ? (float)$ged->sgst_amount : 0 }}">
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_igst_amount">IGST:</label>
                    <input type="number" step="0.01" min="0" name="ge[igst_amount]" id="ge_igst_amount" class="form-control ge-input ge-total-trigger" value="{{ isset($ged->igst_amount) ? (float)$ged->igst_amount : 0 }}">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_cess_amount">Cess (+):</label>
                    <input type="number" step="0.01" min="0" name="ge[cess_amount]" id="ge_cess_amount" class="form-control ge-input ge-total-trigger" value="{{ isset($ged->cess_amount) ? (float)$ged->cess_amount : 0 }}">
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_interest_amount">Interest (+):</label>
                    <input type="number" step="0.01" min="0" name="ge[interest_amount]" id="ge_interest_amount" class="form-control ge-input ge-total-trigger" value="{{ isset($ged->interest_amount) ? (float)$ged->interest_amount : 0 }}">
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_vatav_amount">Vatav (-):</label>
                    <input type="number" step="0.01" min="0" name="ge[vatav_amount]" id="ge_vatav_amount" class="form-control ge-input ge-total-trigger" value="{{ isset($ged->vatav_amount) ? (float)$ged->vatav_amount : 0 }}">
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_discount_amount">Discount (-):</label>
                    <input type="number" step="0.01" min="0" name="ge[discount_amount]" id="ge_discount_amount" class="form-control ge-input ge-total-trigger" value="{{ isset($ged->discount_amount) ? (float)$ged->discount_amount : 0 }}">
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_tds_amount">TDS (-):</label>
                    <input type="number" step="0.01" min="0" name="ge[tds_amount]" id="ge_tds_amount" class="form-control ge-input ge-total-trigger" value="{{ isset($ged->tds_amount) ? (float)$ged->tds_amount : 0 }}">
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label for="ge_total_amount">Total (Final):</label>
                    <input type="number" step="0.01" min="0" name="ge[total_amount]" id="ge_total_amount" class="form-control ge-input" value="{{ isset($ged->total_amount) ? (float)$ged->total_amount : 0 }}" readonly style="background-color: #eef2ff; font-weight: 700; color: #1e3a8a;">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="alert alert-info" style="margin-bottom: 0; padding: 8px 12px; font-size: 12px;">
                    <strong>Formula:</strong> Amount + GST + Cess + Interest - Vatav - Discount - TDS = <strong>Total</strong> &nbsp;|&nbsp;
                    Final Total upar wale <em>Total amount</em> box me auto-fill hoga. Payment entry niche wale <strong>Add payment</strong> section me karein (bina duplicate confusion ke).
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Add Party Modal for General Expenses -->
<div class="modal fade" id="ge_add_party_modal" tabindex="-1" role="dialog" aria-labelledby="geAddPartyModalLabel">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="geAddPartyModalLabel">
                    <i class="fa fa-plus-circle text-primary"></i> Add New Party
                </h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="ge_modal_party_name">Party Name:*</label>
                    <input type="text" id="ge_modal_party_name" class="form-control" placeholder="e.g. AIRTEL, INCOME TAX">
                </div>
                <div class="form-group">
                    <label for="ge_modal_party_gst">Party GST No.:</label>
                    <input type="text" id="ge_modal_party_gst" class="form-control" placeholder="Optional GST No.">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="ge_modal_party_city">City:</label>
                    <input type="text" id="ge_modal_party_city" class="form-control" placeholder="e.g. INDORE">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="ge_save_party_btn">Add Party</button>
            </div>
        </div>
    </div>
</div>
