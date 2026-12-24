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

            $(document).on('input change', '#ge_party_name', function() {
                var val = ($(this).val() || '').trim();
                var $opt = $('#ge_party_list option').filter(function() {
                    return ($(this).attr('value') || '').trim().toLowerCase() === val.toLowerCase();
                }).first();
                if ($opt.length) {
                    if ($opt.attr('data-gst') && !$('#ge_party_gst_no').val()) {
                        $('#ge_party_gst_no').val($opt.attr('data-gst'));
                    }
                    if ($opt.attr('data-city') && !$('#ge_city').val()) {
                        $('#ge_city').val($opt.attr('data-city'));
                    }
                }
            });

            $(document).on('change', '#ge_payment_mode', function() {
                var mode = ($(this).val() || '').toUpperCase();
                var $method = $('.payment_types_dropdown').first();
                if ($method.length && mode) {
                    if (mode === 'CASH') $method.val('cash').trigger('change');
                    else if (mode === 'CHEQUE') $method.val('cheque').trigger('change');
                    else if (mode === 'BANK TRANSFER') $method.val('bank_transfer').trigger('change');
                    else $method.val('other').trigger('change');
                }
            });

            toggleGeneralExpenseSection();
        });
    })();
</script>
