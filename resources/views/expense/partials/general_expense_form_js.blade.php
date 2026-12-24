<script type="text/javascript">
    (function() {
        function numVal(sel) {
            var v = parseFloat($(sel).val());
            return isNaN(v) ? 0 : v;
        }

        function isGeneralExpenseCategory() {
            var catText = ($('#expense_category_id option:selected').text() || '').trim().toLowerCase();
            var subText = ($('#expense_sub_category_id option:selected').text() || '').trim().toLowerCase();
            return catText === 'general expenses' || subText === 'general expenses';
        }

        function toggleGeneralExpenseSection() {
            var isGen = isGeneralExpenseCategory();
            if (isGen) {
                $('#general_expense_section').show();
                $('#general_expense_section .ge-input').prop('disabled', false);
                $('#ge_party_name, #ge_particulars, #ge_base_amount').prop('required', true);
                $('#tax_id').closest('.col-md-4').hide();
                recalcGeneralExpenseTotal();
            } else {
                $('#general_expense_section').hide();
                $('#general_expense_section .ge-input').prop('disabled', true);
                $('#ge_party_name, #ge_particulars, #ge_base_amount').prop('required', false);
                $('#tax_id').closest('.col-md-4').show();
            }
        }

        function recalcGeneralExpenseGst() {
            var base = numVal('#ge_base_amount');
            var rate = numVal('#ge_gst_rate');
            var gstType = $('#ge_gst_type').val();
            var totalGst = parseFloat(((base * rate) / 100).toFixed(2));
            $('#ge_total_gst').val(totalGst);

            if (gstType === 'igst') {
                $('#ge_cgst_amount').val(0);
                $('#ge_sgst_amount').val(0);
                $('#ge_igst_amount').val(totalGst);
            } else {
                var half = parseFloat((totalGst / 2).toFixed(2));
                var otherHalf = parseFloat((totalGst - half).toFixed(2));
                $('#ge_cgst_amount').val(half);
                $('#ge_sgst_amount').val(otherHalf);
                $('#ge_igst_amount').val(0);
            }
            recalcGeneralExpenseTotal();
        }

        function recalcGeneralExpenseTotal() {
            var base = numVal('#ge_base_amount');
            var totalGst = numVal('#ge_total_gst');
            var cess = numVal('#ge_cess_amount');
            var interest = numVal('#ge_interest_amount');
            var vatav = numVal('#ge_vatav_amount');
            var discount = numVal('#ge_discount_amount');
            var tds = numVal('#ge_tds_amount');

            var finalTotal = base + totalGst + cess + interest - vatav - discount - tds;
            if (finalTotal < 0) finalTotal = 0;
            finalTotal = parseFloat(finalTotal.toFixed(2));

            $('#ge_total_amount').val(finalTotal);
            if ($('#final_total').length) {
                $('#final_total').val(Math.round(finalTotal));
                if (typeof calculateExpensePaymentDue === 'function') {
                    calculateExpensePaymentDue();
                }
            }
        }

        $(document).ready(function() {
            $(document).on('change', '#expense_category_id, #expense_sub_category_id', toggleGeneralExpenseSection);
            $(document).on('input change', '.ge-calc-trigger', recalcGeneralExpenseGst);
            $(document).on('input change', '.ge-total-trigger', recalcGeneralExpenseTotal);

            $(document).on('input change', '#ge_cgst_amount, #ge_sgst_amount, #ge_igst_amount', function() {
                var sumGst = numVal('#ge_cgst_amount') + numVal('#ge_sgst_amount') + numVal('#ge_igst_amount');
                $('#ge_total_gst').val(parseFloat(sumGst.toFixed(2)));
                recalcGeneralExpenseTotal();
            });

            $(document).on('change select2:select', '#ge_party_name', function() {
                var $opt = $(this).find('option:selected');
                var gst = $opt.attr('data-gst') || '';
                var city = $opt.attr('data-city') || '';
                if (gst) {
                    $('#ge_party_gst_no').val(gst);
                }
                if (city) {
                    $('#ge_city').val(city);
                }
            });

            $(document).on('click', '#ge_add_party_btn', function() {
                $('#ge_modal_party_name').val('');
                $('#ge_modal_party_gst').val('');
                $('#ge_modal_party_city').val('');
                $('#ge_add_party_modal').modal('show');
                setTimeout(function() {
                    $('#ge_modal_party_name').focus();
                }, 250);
            });

            $(document).on('click', '#ge_save_party_btn', function() {
                var name = ($('#ge_modal_party_name').val() || '').trim();
                var gst = ($('#ge_modal_party_gst').val() || '').trim();
                var city = ($('#ge_modal_party_city').val() || '').trim();
                if (!name) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Please enter Party Name');
                    } else {
                        alert('Please enter Party Name');
                    }
                    $('#ge_modal_party_name').focus();
                    return;
                }

                var $sel = $('#ge_party_name');
                var $existing = $sel.find('option').filter(function() {
                    return ($(this).val() || '').trim().toLowerCase() === name.toLowerCase();
                }).first();

                if ($existing.length) {
                    if (gst) $existing.attr('data-gst', gst);
                    if (city) $existing.attr('data-city', city);
                    $sel.val($existing.val()).trigger('change');
                } else {
                    var $newOpt = $('<option></option>')
                        .val(name)
                        .text(name)
                        .attr('data-gst', gst)
                        .attr('data-city', city)
                        .prop('selected', true);
                    $sel.append($newOpt).trigger('change');
                }
                if ($sel.hasClass('select2-hidden-accessible')) {
                    $sel.trigger('change.select2');
                }

                if (gst) $('#ge_party_gst_no').val(gst);
                if (city) $('#ge_city').val(city);

                $('#ge_add_party_modal').modal('hide');
            });

            if ($('#ge_party_name').length) {
                $('#ge_party_name').select2({
                    width: '100%',
                    placeholder: 'Please Select',
                    allowClear: true
                });
            }

            toggleGeneralExpenseSection();
        });
    })();
</script>
