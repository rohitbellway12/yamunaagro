<div class="hide" >
    <table id="hidden_allowance_table">@include('essentials::payroll.allowance_and_deduction_row', ['type' => 'allowance'])</table>
</div>
<div class="hide" >
    <table id="hidden_deduction_table">@include('essentials::payroll.allowance_and_deduction_row', ['type' => 'deduction'])</table>
</div>
<script type="text/javascript">
    var bonus_applied = true;
$(document).ready( function () {

    calculateTotal();
    $('#loan_repayment').on('input', function () {
        calculateTotal(); // Recalculate total when input changes
    });
    $('#add_allowance').click( function() {
        var html = $('table#hidden_allowance_table tbody').html();
        $('#allowance_table tbody').append(html);
    });

    $('#add_deduction').click( function() {
        var html = $('table#hidden_deduction_table tbody').html();
        $('#deductions_table tbody').append(html);
    });

    $(document).on('click', 'button.remove_tr', function(){
        $(this).closest('tr').remove();
        calculateTotal();
    });
    $(document).on('change', '#essentials_duration, #essentials_amount_per_unit_duration,#essentials_amount_per_unit_duration_overtime, #essentials_duration_overtime,input.allowance, input.deduction, input.percent', function() {
        calculateTotal();
    });
 
    $(document).on('change', '#total', function() {
        var total_duration = __read_number($('#essentials_duration'));

        var total = __read_number($(this));

        var amount_per_unit_duration = total / total_duration;
        __write_number($('#essentials_amount_per_unit_duration'), amount_per_unit_duration, false, 2);
    });
    $(document).on('change', '#overtime_total', function () {
        var total_duration_overtime = __read_number($('#essentials_duration_overtime'));
        var overtimetotal = __read_number($(this));

        if (total_duration_overtime > 0) {
            var amount_per_unit_duration_overtime = overtimetotal / total_duration_overtime;
            __write_number($('#essentials_amount_per_unit_duration_overtime'), amount_per_unit_duration_overtime, false, 2);
        }
    });
    
        // Add bonus to total on button click
        $('#add_bonus_to_total').click(function (event) {
            event.preventDefault(); // Prevent form submission
   
        if (!bonus_applied) {
            bonus_applied = true; // Set bonus as applied
            calculateTotal(); // Recalculate with the bonus
        };
    });
});

function calculateTotal() {
    var total_duration = __read_number($('#essentials_duration'));
    var total_duration_overtime = __read_number($('#essentials_duration_overtime'));
    var amount_per_unit_duration = __read_number($('#essentials_amount_per_unit_duration'));
    var amount_per_unit_duration_overtime = __read_number($('#essentials_amount_per_unit_duration_overtime'));
    var total = total_duration * amount_per_unit_duration;
    var total_bonus = __read_number($('#total_bonus_for_this'));
    var totalLoan = parseFloat($('#total_loans').text().replace(/[₹,]/g, '')) || 0;
    var totalRepayment = parseFloat($('#total_repayments').text().replace(/[₹,]/g, '')) || 0 ;
    var loanRepayment = __read_number($('#loan_repayment'));
    
    // Calculate remaining loan amount
    var totalRemaining = (totalLoan - totalRepayment) - loanRepayment; 
    console.log(totalRepayment)
    $('#remaining_repayment').text(__currency_trans_from_en(totalRemaining, true)); // Update logic to reflect repayment
    __write_number($('#total'), total, false, 2);
    var overtime_pay = total_duration_overtime * (amount_per_unit_duration_overtime * 2);
    __write_number($('#overtime_total'), overtime_pay, false, 2); // Update overtime total
    var total_allowance = 0;
    $('input.allowance').each( function(){
        var tr = $(this).closest('tr');
        var type = tr.find('.amount_type').val();
        if (type == 'percent') {
            var percent = __read_number(tr.find('.percent'));
            var row_total = __calculate_amount('percentage', percent, total);
            __write_number($(this), row_total);
        }

        total_allowance += __read_number($(this));
        
    });
    $('#total_allowances').text(__currency_trans_from_en(total_allowance, true));

    var total_deduction = 0;
    $('input.deduction').each( function(){
        var tr = $(this).closest('tr');
        var type = tr.find('.amount_type').val();
        if (type == 'percent') {
            var percent = __read_number(tr.find('.percent'));
            var row_total = __calculate_amount('percentage', percent, total);
            __write_number($(this), row_total);
        }

        total_deduction += __read_number($(this));
    });
    $('#total_deductions').text(__currency_trans_from_en(total_deduction, true));

    var gross_amount = total + total_allowance - total_deduction + overtime_pay - loanRepayment;
    if (bonus_applied) {
            var total_bonus = parseFloat($('#bonus_amount').text().replace(/[₹,]/g, '')) || 0;
            console.log(total_bonus);
            
            gross_amount += total_bonus;
        }
    $('#gross_amount').val(gross_amount);
    $('#gross_amount_text').text(__currency_trans_from_en(gross_amount, true));

    
}

$(document).on('change', '.amount_type', function(){
    var tr = $(this).closest('tr');
    if ($(this).val() == 'percent') {
        tr.find('.percent_field').removeClass('hide');
        tr.find('.value_field').attr('readonly', true);
    } else {
        tr.find('.percent_field').addClass('hide');
        tr.find('.value_field').removeAttr('readonly');
    }
});

</script>