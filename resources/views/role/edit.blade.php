@extends('layouts.app')
@section('title', __('role.edit_role'))

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>@lang('role.edit_role')</h1>
    </section>

    <!-- Main content -->
    <section class="content">
        @php
            $pos_settings = !empty(session('business.pos_settings'))
                ? json_decode(session('business.pos_settings'), true)
                : [];
        @endphp
        @component('components.widget', ['class' => 'box-primary'])
            {!! Form::open([
                'url' => action([\App\Http\Controllers\RoleController::class, 'update'], [$role->id]),
                'method' => 'PUT',
                'id' => 'role_form',
            ]) !!}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('name', __('user.role_name') . ':*') !!}
                        {!! Form::text('name', str_replace('#' . auth()->user()->business_id, '', $role->name), [
                            'class' => 'form-control',
                            'required',
                            'placeholder' => __('user.role_name'),
                        ]) !!}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <label>@lang('user.permissions'):</label>
                </div>
            </div>

            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('lang_v1.others')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    @if (in_array('service_staff', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('is_service_staff', 1, $role->is_service_staff, ['class' => 'input-icheck']) !!} {{ __('restaurant.service_staff') }}
                                </label>
                                @show_tooltip(__('restaurant.tooltip_service_staff'))
                            </div>
                        </div>
                    @endif

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_export_buttons', in_array('view_export_buttons', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.view_export_buttons') }}
                            </label>
                        </div>
                    </div>




                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'show_purchase_price', in_array('show_purchase_price', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('show_purchase_price') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'show_sell_amount', in_array('show_sell_amount', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('show_sell_amount') }}
                            </label>
                        </div>
                    </div>




                </div>
            </div>
            <hr>


            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('GRN')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_grn', in_array('view_grn', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('View All GRN') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_today_grn', in_array('view_today_grn', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('View Today\'s GRN') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'add_grn', in_array('add_grn', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('Add GRN') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'delete_grn', in_array('delete_grn', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('Delete GRN') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_rebate_list', in_array('view_rebate_list', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('View Rebate Invoice List') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'update_rebate_status',
                                    in_array('update_rebate_status', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!}
                                {{ __('Update Rebate Status') }}
                            </label>
                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_sell_report', in_array('view_sell_report', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('View Sell Report') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'view_purchase_grn_invoicing_report',
                                    in_array('view_purchase_grn_invoicing_report', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('View Purchase GRN Invoic Report') }}
                            </label>
                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'can_update_draft_grn_status',
                                    in_array('can_update_draft_grn_status', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('Can Update Draft GRN Status') }}
                            </label>
                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'can_edit_draft_grn_date',
                                    in_array('can_edit_draft_grn_date', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('Can Edit Draft GRN Date') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>

            <hr>

            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('Broker')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_broker', in_array('view_broker', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('View Broker') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'add_broker', in_array('add_broker', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('Add Broker') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_broker', in_array('edit_broker', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('Edit Broker') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'delete_broker', in_array('delete_broker', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('Delete Broker') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>






            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('role.user')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'user.view', in_array('user.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.user.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'user.create', in_array('user.create', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.user.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'user.update', in_array('user.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.user.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'user.delete', in_array('user.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.user.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('user.roles')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'roles.view', in_array('roles.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.view_role') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'roles.create', in_array('roles.create', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.add_role') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'roles.update', in_array('roles.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.edit_role') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'roles.delete', in_array('roles.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.delete_role') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('role.supplier')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[supplier_view]', 'supplier.view', in_array('supplier.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.view_all_supplier') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio(
                                    'radio_option[supplier_view]',
                                    'supplier.view_own',
                                    in_array('supplier.view_own', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.view_own_supplier') }}
                            </label>
                        </div>
                        <hr>
                    </div>
                    <p class="text-muted" style="margin-left: 30px; font-weight: bold;">{{ __('View Details permissions') }}
                    </p>
                    <div class="col-md-12" style="margin-left: 30px;">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'supplier.view_opening_balance',
                                    in_array('supplier.view_opening_balance', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} View Opening Balance
                            </label>
                        </div>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'supplier.view_total_purchase_due',
                                    in_array('supplier.view_total_purchase_due', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} View Total Purchase Due
                            </label>
                        </div>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'supplier.view_total_purchase_return_due',
                                    in_array('supplier.view_total_purchase_return_due', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} View Total Purchase Return Due
                            </label>
                        </div>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'supplier.view_advance_balance',
                                    in_array('supplier.view_advance_balance', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} View Advance Balance
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'supplier.create', in_array('supplier.create', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.supplier.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'supplier.update', in_array('supplier.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.supplier.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'supplier.delete', in_array('supplier.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.supplier.delete') }}
                            </label>
                        </div>
                    </div>

                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="permissions[]" value="supplier.view_supplier_ledger"
                                @if (in_array('supplier.view_supplier_ledger', $role_permissions)) checked @endif>
                            {{ __('View Ledger/Purchase/StockReport') }}
                        </label>
                    </div>

                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('role.customer') @show_tooltip(__('lang_v1.customer_permissions_tooltip'))</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[customer_view]', 'customer.view', in_array('customer.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.view_all_customer') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio(
                                    'radio_option[customer_view]',
                                    'customer.view_own',
                                    in_array('customer.view_own', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.view_own_customer') }}
                            </label>
                        </div>
                        <hr>
                    </div>


                    <p class="text-muted" style="margin-left: 30px; font-weight: bold;">{{ __('View Details permissions') }}
                    </p>

                    <div style="margin-left: 30px;">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'customer.view_credit_limit',
                                    in_array('customer.view_credit_limit', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} View Credit Limit
                            </label>
                        </div>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'customer.view_opening_balance',
                                    in_array('customer.view_opening_balance', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} View Opening Balance
                            </label>
                        </div>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'customer.view_advance_balance',
                                    in_array('customer.view_advance_balance', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} View Advance Balance
                            </label>
                        </div>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'customer.view_total_sell_due',
                                    in_array('customer.view_total_sell_due', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} View Total Sell Due
                            </label>
                        </div>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'customer.view_total_sell_return_due',
                                    in_array('customer.view_total_sell_return_due', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} View Total Sell Return Due
                            </label>
                        </div>
                    </div>
                    <hr>
                </div>



                <div class="col-md-12">
                    <div class="checkbox">
                        <label>
                            {!! Form::radio(
                                'radio_option[customer_view_by_sell]',
                                'customer_with_no_sell_one_month',
                                in_array('customer_with_no_sell_one_month', $role_permissions),
                                ['class' => 'input-icheck'],
                            ) !!} {{ __('lang_v1.customer_with_no_sell_one_month') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="checkbox">
                        <label>
                            {!! Form::radio(
                                'radio_option[customer_view_by_sell]',
                                'customer_with_no_sell_three_month',
                                in_array('customer_with_no_sell_three_month', $role_permissions),
                                ['class' => 'input-icheck'],
                            ) !!} {{ __('lang_v1.customer_with_no_sell_three_month') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="checkbox">
                        <label>
                            {!! Form::radio(
                                'radio_option[customer_view_by_sell]',
                                'customer_with_no_sell_six_month',
                                in_array('customer_with_no_sell_six_month', $role_permissions),
                                ['class' => 'input-icheck'],
                            ) !!} {{ __('lang_v1.customer_with_no_sell_six_month') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="checkbox">
                        <label>
                            {!! Form::radio(
                                'radio_option[customer_view_by_sell]',
                                'customer_with_no_sell_one_year',
                                in_array('customer_with_no_sell_one_year', $role_permissions),
                                ['class' => 'input-icheck'],
                            ) !!} {{ __('lang_v1.customer_with_no_sell_one_year') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="checkbox">
                        <label>
                            {!! Form::radio(
                                'radio_option[customer_view_by_sell]',
                                'customer_irrespective_of_sell',
                                in_array('customer_irrespective_of_sell', $role_permissions),
                                ['class' => 'input-icheck'],
                            ) !!} {{ __('lang_v1.customer_irrespective_of_sell') }}
                        </label>
                    </div>
                    <hr>
                </div>
                <div class="col-md-12">
                    <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'customer.create', in_array('customer.create', $role_permissions), [
                                'class' => 'input-icheck',
                            ]) !!} {{ __('role.customer.create') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'customer.update', in_array('customer.update', $role_permissions), [
                                'class' => 'input-icheck',
                            ]) !!} {{ __('role.customer.update') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="checkbox">
                        <label>
                            {!! Form::checkbox('permissions[]', 'customer.delete', in_array('customer.delete', $role_permissions), [
                                'class' => 'input-icheck',
                            ]) !!} {{ __('role.customer.delete') }}
                        </label>
                    </div>
                </div>

            </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('business.product')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.view', in_array('product.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.product.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.create', in_array('product.create', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.product.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.update', in_array('product.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.product.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.delete', in_array('product.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.product.delete') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'product.opening_stock',
                                    in_array('product.opening_stock', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.add_opening_stock') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_purchase_price', in_array('view_purchase_price', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('lang_v1.view_purchase_price') }}
                            </label>
                            @show_tooltip(__('lang_v1.view_purchase_price_tooltip'))
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            @if (in_array('purchases', $enabled_modules) || in_array('stock_adjustment', $enabled_modules))
                <div class="row check_group">
                    <div class="col-md-1">
                        <h4>@lang('role.purchase')</h4>
                    </div>
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[purchase_view]', 'purchase.view', in_array('purchase.view', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.view_all_purchase_n_stock_adjustment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[purchase_view]',
                                        'purchase.view_own',
                                        in_array('purchase.view_own', $role_permissions) || in_array('view_own_purchase', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('lang_v1.view_own_purchase_n_stock_adjustment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase.create', in_array('purchase.create', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('role.purchase.create') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase.update', in_array('purchase.update', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('role.purchase.update') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase.delete', in_array('purchase.delete', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('role.purchase.delete') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase.payments', in_array('purchase.payments', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!}
                                    {{ __('lang_v1.add_purchase_payment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'edit_purchase_payment',
                                        in_array('edit_purchase_payment', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('lang_v1.edit_purchase_payment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'delete_purchase_payment',
                                        in_array('delete_purchase_payment', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('lang_v1.delete_purchase_payment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase.update_status',
                                        in_array('purchase.update_status', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('lang_v1.update_status') }}
                                </label>
                            </div>
                        </div>



                        {{-- purchase list columns permission --}}
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase.show_payment_status_column',
                                        in_array('purchase.show_payment_status_column', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('Show Payment status Column in Payment List') }}
                                </label>
                            </div>
                        </div>




                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase.show_grand_total_column',
                                        in_array('purchase.show_grand_total_column', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('Show Grand Total Column in Payment List') }}
                                </label>
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase.show_payment_due_column',
                                        in_array('purchase.show_payment_due_column', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('Show Grand Payment Due in Payment List') }}
                                </label>
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase.show_print_option',
                                        in_array('purchase.show_print_option', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('Show Print Option') }}
                                </label>
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase.show_only_today_purchase',
                                        in_array('purchase.show_only_today_purchase', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('Show Only Current Date Purchase') }}
                                </label>
                            </div>
                        </div>












                    </div>
                </div>
                <hr>
            @endif
            @if (!empty($common_settings['enable_purchase_requisition']))
                <div class="row check_group">
                    <div class="col-md-1">
                        <h4>@lang('lang_v1.purchase_requisition')</h4>
                    </div>
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[purchase_requisition_view]',
                                        'purchase_requisition.view_all',
                                        in_array('purchase_requisition.view_all', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.view_all_purchase_requisition') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[purchase_requisition_view]',
                                        'purchase_requisition.view_own',
                                        in_array('purchase_requisition.view_own', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.view_own_purchase_requisition') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase_requisition.create',
                                        in_array('purchase_requisition.create', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.create_purchase_requisition') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase_requisition.delete',
                                        in_array('purchase_requisition.delete', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.delete_purchase_requisition') }}
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
                <hr>
            @endif
            @if (!empty($common_settings['enable_purchase_order']))
                <div class="row check_group">
                    <div class="col-md-1">
                        <h4>@lang('lang_v1.purchase_order')</h4>
                    </div>
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[purchase_order_view]',
                                        'purchase_order.view_all',
                                        in_array('purchase_order.view_all', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.view_all_purchase_order') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[purchase_order_view]',
                                        'purchase_order.view_own',
                                        in_array('purchase_order.view_own', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.view_own_purchase_order') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase_order.create',
                                        in_array('purchase_order.create', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.create_purchase_order') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase_order.update',
                                        in_array('purchase_order.update', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.edit_purchase_order') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase_order.delete',
                                        in_array('purchase_order.delete', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.delete_purchase_order') }}
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
            @endif

            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('sale.sale') @show_tooltip(__('lang_v1.sell_permissions_tooltip'))</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    @if (in_array('add_sale', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[sell_view]', 'direct_sell.view', in_array('direct_sell.view', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.view_all_sale') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[sell_view]',
                                        'view_own_sell_only',
                                        in_array('view_own_sell_only', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.view_own_sell_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'view_paid_sells_only',
                                        in_array('view_paid_sells_only', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.view_paid_sells_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'view_due_sells_only', in_array('view_due_sells_only', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.view_due_sells_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'view_partial_sells_only',
                                        in_array('view_partial_sells_only', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.view_partially_paid_sells_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'view_overdue_sells_only',
                                        in_array('view_overdue_sells_only', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.view_overdue_sells_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'direct_sell.access', in_array('direct_sell.access', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.add_sell') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'direct_sell.update', in_array('direct_sell.update', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.update_sale') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'direct_sell.delete', in_array('direct_sell.delete', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.delete_sell') }}
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'view_commission_agent_sell',
                                    in_array('view_commission_agent_sell', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.view_commission_agent_sell') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'sell.payments', in_array('sell.payments', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('lang_v1.add_sell_payment') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_sell_payment', in_array('edit_sell_payment', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('lang_v1.edit_sell_payment') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'delete_sell_payment', in_array('delete_sell_payment', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('lang_v1.delete_sell_payment') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'edit_product_price_from_sale_screen',
                                    in_array('edit_product_price_from_sale_screen', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!}
                                {{ __('lang_v1.edit_product_price_from_sale_screen') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'edit_product_discount_from_sale_screen',
                                    in_array('edit_product_discount_from_sale_screen', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!}
                                {{ __('lang_v1.edit_product_discount_from_sale_screen') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'discount.access', in_array('discount.access', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('lang_v1.discount.access') }}
                            </label>
                        </div>
                    </div>
                    @if (in_array('types_of_service', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'access_types_of_service',
                                        in_array('access_types_of_service', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.access_types_of_service') }}
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'access_sell_return', in_array('access_sell_return', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.access_all_sell_return') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'access_own_sell_return',
                                    in_array('access_own_sell_return', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.access_own_sell_return') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_invoice_number', in_array('edit_invoice_number', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.add_edit_invoice_number') }}
                            </label>
                        </div>
                    </div>



                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_today_sells', in_array('view_today_sells', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('View Today Sells Only') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>
            <hr>
            @if (!empty($pos_settings['enable_sales_order']))
                <div class="row check_group">
                    <div class="col-md-1">
                        <h4>@lang('lang_v1.sales_order')</h4>
                    </div>
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[so_view]', 'so.view_all', in_array('so.view_all', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.view_all_so') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[so_view]', 'so.view_own', in_array('so.view_own', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.view_own_so') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'so.create', in_array('so.create', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.create_so') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'so.update', in_array('so.update', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.edit_so') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'so.delete', in_array('so.delete', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.delete_so') }}
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
                <hr>
            @endif
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('sale.draft')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[draft_view]', 'draft.view_all', in_array('draft.view_all', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.view_all_drafts') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[draft_view]', 'draft.view_own', in_array('draft.view_own', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.view_own_drafts') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'draft.update', in_array('draft.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.edit_draft') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'draft.delete', in_array('draft.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.delete_draft') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('lang_v1.quotation')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio(
                                    'radio_option[quotation_view]',
                                    'quotation.view_all',
                                    in_array('quotation.view_all', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.view_all_quotations') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio(
                                    'radio_option[quotation_view]',
                                    'quotation.view_own',
                                    in_array('quotation.view_own', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.view_own_quotations') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'quotation.update', in_array('quotation.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.edit_quotation') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'quotation.delete', in_array('quotation.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.delete_quotation') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('lang_v1.shipments')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio(
                                    'radio_option[shipping_view]',
                                    'access_shipping',
                                    in_array('access_shipping', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!}
                                {{ __('lang_v1.access_all_shipments') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio(
                                    'radio_option[shipping_view]',
                                    'access_own_shipping',
                                    in_array('access_own_shipping', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!}
                                {{ __('lang_v1.access_own_shipping') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'access_pending_shipments_only',
                                    in_array('access_pending_shipments_only', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!}
                                {{ __('lang_v1.access_pending_shipments_only') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'access_commission_agent_shipping',
                                    in_array('access_commission_agent_shipping', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!}
                                {{ __('lang_v1.access_commission_agent_shipping') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('cash_register.cash_register')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_cash_register', in_array('view_cash_register', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.view_cash_register') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'close_cash_register', in_array('close_cash_register', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.close_cash_register') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('role.brand')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'brand.view', in_array('brand.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.brand.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'brand.create', in_array('brand.create', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.brand.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'brand.update', in_array('brand.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.brand.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'brand.delete', in_array('brand.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.brand.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('role.tax_rate')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_rate.view', in_array('tax_rate.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.tax_rate.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_rate.create', in_array('tax_rate.create', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.tax_rate.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_rate.update', in_array('tax_rate.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.tax_rate.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_rate.delete', in_array('tax_rate.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.tax_rate.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('role.unit')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'unit.view', in_array('unit.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.unit.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'unit.create', in_array('unit.create', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.unit.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'unit.update', in_array('unit.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.unit.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'unit.delete', in_array('unit.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.unit.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('category.category')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'category.view', in_array('category.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.category.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'category.create', in_array('category.create', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.category.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'category.update', in_array('category.update', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.category.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'category.delete', in_array('category.delete', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.category.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('role.report')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>





                <div class="col-md-9">
                    @if (in_array('purchases', $enabled_modules) ||
                            in_array('add_sale', $enabled_modules) ||
                            in_array('pos_sale', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox(
                                        'permissions[]',
                                        'purchase_n_sell_report.view',
                                        in_array('purchase_n_sell_report.view', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('role.purchase_n_sell_report.view') }}
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_report.view', in_array('tax_report.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.tax_report.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'contacts_report.view',
                                    in_array('contacts_report.view', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('role.contacts_report.view') }}
                            </label>
                        </div>
                    </div>
                    @if (in_array('expenses', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'expense_report.view', in_array('expense_report.view', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('role.expense_report.view') }}
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'profit_loss_report.view',
                                    in_array('profit_loss_report.view', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('role.profit_loss_report.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'stock_report.view', in_array('stock_report.view', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.stock_report.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'trending_product_report.view',
                                    in_array('trending_product_report.view', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('role.trending_product_report.view') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'register_report.view',
                                    in_array('register_report.view', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('role.register_report.view') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'sales_representative.view',
                                    in_array('sales_representative.view', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('role.sales_representative.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'view_product_stock_value',
                                    in_array('view_product_stock_value', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.view_product_stock_value') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <h4>@lang('role.settings')</h4>
                </div>
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'business_settings.access',
                                    in_array('business_settings.access', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('role.business_settings.access') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'barcode_settings.access',
                                    in_array('barcode_settings.access', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('role.barcode_settings.access') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'invoice_settings.access',
                                    in_array('invoice_settings.access', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('role.invoice_settings.access') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'access_printers', in_array('access_printers', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('lang_v1.access_printers') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            @if (in_array('expenses', $enabled_modules))
                <hr>
                <div class="row check_group">
                    <div class="col-md-1">
                        <h4>@lang('lang_v1.expense')</h4>
                    </div>
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[expense_view]',
                                        'all_expense.access',
                                        in_array('all_expense.access', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('lang_v1.access_all_expense') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[expense_view]',
                                        'view_own_expense',
                                        in_array('view_own_expense', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!}
                                    {{ __('lang_v1.view_own_expense') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'expense.add', in_array('expense.add', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('expense.add_expense') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'expense.edit', in_array('expense.edit', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('expense.edit_expense') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'expense.delete', in_array('expense.delete', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.delete_expense') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <hr>
            <div class="row">
                <div class="col-md-3">
                    <h4>@lang('role.dashboard')</h4>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'dashboard.data', in_array('dashboard.data', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('role.dashboard.data') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-3">
                    <h4>@lang('account.account')</h4>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'account.access', in_array('account.access', $role_permissions), [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.access_accounts') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'edit_account_transaction',
                                    in_array('edit_account_transaction', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.edit_account_transaction') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'delete_account_transaction',
                                    in_array('delete_account_transaction', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.delete_account_transaction') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>
            <hr>
            @if (in_array('booking', $enabled_modules))
                <div class="row check_group">
                    <div class="col-md-1">
                        <h4>@lang('restaurant.bookings')</h4>
                    </div>
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[bookings_view]',
                                        'crud_all_bookings',
                                        in_array('crud_all_bookings', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('restaurant.add_edit_view_all_booking') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio(
                                        'radio_option[bookings_view]',
                                        'crud_own_bookings',
                                        in_array('crud_own_bookings', $role_permissions),
                                        ['class' => 'input-icheck'],
                                    ) !!} {{ __('restaurant.add_edit_view_own_booking') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
            @endif
            <div class="row">
                <div class="col-md-3">
                    <h4>@lang('lang_v1.access_selling_price_groups')</h4>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox(
                                    'permissions[]',
                                    'access_default_selling_price',
                                    in_array('access_default_selling_price', $role_permissions),
                                    ['class' => 'input-icheck'],
                                ) !!} {{ __('lang_v1.default_selling_price') }}
                            </label>
                        </div>
                    </div>
                    @if (count($selling_price_groups) > 0)
                        @foreach ($selling_price_groups as $selling_price_group)
                            <div class="col-md-12">
                                <div class="checkbox">
                                    <label>
                                        {!! Form::checkbox(
                                            'spg_permissions[]',
                                            'selling_price_group.' . $selling_price_group->id,
                                            in_array('selling_price_group.' . $selling_price_group->id, $role_permissions),
                                            ['class' => 'input-icheck'],
                                        ) !!} {{ $selling_price_group->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            @if (in_array('tables', $enabled_modules))
                <div class="row">
                    <div class="col-md-3">
                        <h4>@lang('restaurant.restaurant')</h4>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'access_tables', in_array('access_tables', $role_permissions), [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.access_tables') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @include('role.partials.module_permissions')

            <!-- Debug: Show module permissions count -->
            <!--<div class="row" style="background: #f0f0f0; padding: 10px; margin: 10px 0;">-->
            <!--    <div class="col-md-12">-->
            <!--        <strong>Debug Info:</strong><br>-->
            <!--        Module Permissions Count: {{ count($module_permissions) }}<br>-->
            <!--        Role Permissions Count: {{ count($role_permissions) }}<br>-->
            <!--        @if (count($module_permissions) > 0)
        -->
            <!--            @foreach ($module_permissions as $key => $value)
        -->
            <!--                Module {{ $key }}: {{ count($value) }} permissions<br>-->
            <!--
        @endforeach-->
            <!--
        @endif-->
            <!--    </div>-->
            <!--</div>-->

            <div class="row">
                <div class="col-md-12 text-center">
                    <button type="submit"
                        class="tw-dw-btn tw-dw-btn-primary tw-dw-btn-lg tw-text-white">@lang('messages.update')</button>
                </div>
            </div>

            {!! Form::close() !!}
        @endcomponent
    </section>
    <!-- /.content -->
@endsection

@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            // Ensure radios submit native state (no iCheck on radios)
            $('input[name^="radio_option"]').each(function() {
                if ($(this).data('iCheck')) {
                    $(this).iCheck('destroy');
                }
            });

            // Ensure radio permissions submit native value
            $('input[name^="radio_option"]').each(function() {
                if ($(this).data('iCheck')) {
                    $(this).iCheck('destroy');
                }
            });
            // If any radios are still iCheck-managed, sync native state on change
            $(document).on('ifChecked', 'input[name^="radio_option"]', function() {
                this.checked = true;
            });

            // Re-initialize iCheck for module permissions that might be loaded after page load
            setTimeout(function() {
                // First, destroy any existing iCheck instances
                $('input[type="checkbox"].input-icheck, input[type="radio"].input-icheck').iCheck(
                'destroy');

                // Re-initialize iCheck for all checkboxes
                $('input[type="checkbox"].input-icheck').iCheck({
                    checkboxClass: 'icheckbox_square-blue',
                    radioClass: 'iradio_square-blue',
                });

                // Also re-initialize the check_all functionality
                $('.check_all').each(function() {
                    var length = 0;
                    var checked_length = 0;
                    $(this)
                        .closest('.check_group')
                        .find('.input-icheck')
                        .each(function() {
                            length += 1;
                            if ($(this).iCheck('update')[0].checked) {
                                checked_length += 1;
                            }
                        });
                    if (length == checked_length) {
                        $(this).iCheck('check');
                    }
                });

                // Force update all checkboxes to ensure they're properly handled
                $('input[type="checkbox"].input-icheck').iCheck('update');

                // Additional fix: Ensure all checkboxes are properly initialized
                $('input[name="permissions[]"]').each(function() {
                    if (!$(this).hasClass('input-icheck')) {
                        $(this).addClass('input-icheck');
                        $(this).iCheck({
                            checkboxClass: 'icheckbox_square-blue',
                            radioClass: 'iradio_square-blue',
                        });
                    }
                });

                // Debug: Log how many checkboxes we have
                var totalCheckboxes = $('input[name="permissions[]"]').length;
                var checkedCheckboxes = $('input[name="permissions[]"]:checked').length;
                console.log('Total permission checkboxes:', totalCheckboxes);
                console.log('Checked permission checkboxes:', checkedCheckboxes);

                // Debug: Log module permissions specifically
                var moduleCheckboxes = $('.check_group input[name="permissions[]"]').length;
                var checkedModuleCheckboxes = $('.check_group input[name="permissions[]"]:checked').length;
                console.log('Module permission checkboxes:', moduleCheckboxes);
                console.log('Checked module permission checkboxes:', checkedModuleCheckboxes);

                // Debug: List all module permission values
                var modulePermissionValues = [];
                $('.check_group input[name="permissions[]"]').each(function() {
                    modulePermissionValues.push($(this).val());
                });
                console.log('Module permission values:', modulePermissionValues);

                // Debug: Show all checkboxes in the form
                var allCheckboxes = [];
                $('#role_form input[name="permissions[]"]').each(function() {
                    allCheckboxes.push({
                        value: $(this).val(),
                        checked: $(this).is(':checked'),
                        class: $(this).attr('class'),
                        parent: $(this).closest('.check_group').length > 0 ? 'module' :
                            'hardcoded'
                    });
                });
                console.log('All checkboxes in form:', allCheckboxes);

                // Fix: Ensure module permissions are properly handled by iCheck
                $('.check_group input[name="permissions[]"]').each(function() {
                    var $this = $(this);
                    if ($this.is(':checked')) {
                        $this.iCheck('check');
                    } else {
                        $this.iCheck('uncheck');
                    }
                });

                // Add event handler for module permission checkboxes
                $('.check_group input[name="permissions[]"]').on('ifChanged', function() {
                    console.log('Module permission changed:', $(this).val(), $(this).is(
                    ':checked'));

                    // Force the checkbox to be properly checked
                    if ($(this).is(':checked')) {
                        $(this).prop('checked', true);
                        $(this).attr('checked', 'checked');
                    } else {
                        $(this).prop('checked', false);
                        $(this).removeAttr('checked');
                    }
                });
            }, 100);

            // Add event handler for all permission checkboxes to ensure they're properly handled
            $(document).on('ifChanged', 'input[name="permissions[]"]', function() {
                console.log('Permission changed:', $(this).val(), $(this).is(':checked'));

                // Force the checkbox to be properly checked
                if ($(this).is(':checked')) {
                    $(this).prop('checked', true);
                    $(this).attr('checked', 'checked');
                } else {
                    $(this).prop('checked', false);
                    $(this).removeAttr('checked');
                }
            });

            // Add click event handler for module permissions as backup
            $(document).on('click', '.check_group input[name="permissions[]"]', function() {
                console.log('Module permission clicked:', $(this).val(), $(this).is(':checked'));

                // Force the checkbox to be properly checked
                if ($(this).is(':checked')) {
                    $(this).prop('checked', true);
                    $(this).attr('checked', 'checked');
                } else {
                    $(this).prop('checked', false);
                    $(this).removeAttr('checked');
                }
            });

            // Debug: Show form data before submission
            $('#role_form').on('submit', function(e) {
                // Get all checked permissions using multiple methods to ensure we catch everything
                var permissions1 = $(this).find('input[name="permissions[]"]:checked');
                var permissions2 = $(this).find('input[name="permissions[]"]').filter(':checked');
                var permissions3 = $('input[name="permissions[]"]:checked');

                var permissionValues1 = permissions1.map(function() {
                    return this.value;
                }).get();
                var permissionValues2 = permissions2.map(function() {
                    return this.value;
                }).get();
                var permissionValues3 = permissions3.map(function() {
                    return this.value;
                }).get();

                console.log('Form submission - Method 1 (form find):', permissionValues1.length);
                console.log('Form submission - Method 2 (form filter):', permissionValues2.length);
                console.log('Form submission - Method 3 (global find):', permissionValues3.length);
                console.log('Permission values (Method 3):', permissionValues3);

                // Force include all module permissions in form submission
                var modulePermissions = [];
                $('.check_group').each(function() {
                    $(this).find('input[name="permissions[]"]:checked').each(function() {
                        modulePermissions.push($(this).val());
                    });
                });

                console.log('Module permissions found:', modulePermissions.length);
                console.log('Module permission values:', modulePermissions);

                // Show debug info on the page
                var debugInfo = 'Submitting ' + permissionValues3.length + ' permissions:<br>' +
                    permissionValues3.join('<br>');
                $('#debug-submission').html(debugInfo);

                // If we're missing permissions, try to force them into the form
                if (permissionValues3.length < 50) { // Expected around 70+ permissions
                    console.log('WARNING: Missing permissions detected!');
                    console.log('Expected around 70+ permissions, but only found:', permissionValues3
                        .length);

                    // Try to force update all checkboxes and re-collect
                    $('input[name="permissions[]"]').each(function() {
                        if ($(this).is(':checked')) {
                            $(this).prop('checked', true);
                        }
                    });

                    // Re-collect permissions after forcing
                    var finalPermissions = $('input[name="permissions[]"]:checked');
                    var finalValues = finalPermissions.map(function() {
                        return this.value;
                    }).get();
                    console.log('After forcing - Final permissions:', finalValues.length);
                    console.log('Final permission values:', finalValues);

                    // If still missing, try to manually add module permissions
                    if (finalValues.length < 50) {
                        console.log('Still missing permissions, trying manual fix...');

                        // Force all module permissions to be checked if they appear checked visually
                        $('.check_group input[name="permissions[]"]').each(function() {
                            var $this = $(this);
                            var isChecked = $this.is(':checked') || $this.closest(
                                '.icheckbox_square-blue').hasClass('checked');
                            if (isChecked) {
                                $this.prop('checked', true);
                                $this.attr('checked', 'checked');

                                // Also add hidden input as backup
                                if (!$('input[type="hidden"][value="' + $this.val() + '"]')
                                    .length) {
                                    $(this).closest('form').append(
                                        '<input type="hidden" name="permissions[]" value="' +
                                        $this.val() + '">');
                                }
                            }
                        });

                        // Final collection
                        var finalFinalPermissions = $('input[name="permissions[]"]:checked');
                        var finalFinalValues = finalFinalPermissions.map(function() {
                            return this.value;
                        }).get();
                        console.log('After manual fix - Final permissions:', finalFinalValues.length);
                        console.log('Final permission values:', finalFinalValues);
                    }
                }

                // Additional fix: Force all checked permissions to be properly submitted
                var allCheckedPermissions = [];
                $('input[name="permissions[]"]:checked').each(function() {
                    allCheckedPermissions.push($(this).val());
                });

                // Remove any duplicate hidden inputs first
                $('input[type="hidden"][name="permissions[]"]').remove();

                // Add hidden inputs for all checked permissions as backup
                allCheckedPermissions.forEach(function(permission) {
                    if (!$('input[value="' + permission + '"][name="permissions[]"]').length) {
                        $('#role_form').append('<input type="hidden" name="permissions[]" value="' +
                            permission + '">');
                    }
                });

                console.log('Final submission - All checked permissions:', allCheckedPermissions.length);
                console.log('Final submission - Permission values:', allCheckedPermissions);

                // If we still have less than expected permissions, try a different approach
                if (allCheckedPermissions.length < 50) {
                    console.log('Still missing permissions, trying alternative approach...');

                    // Try to get all permissions using a different method
                    var alternativePermissions = [];
                    $('input[name="permissions[]"]').each(function() {
                        if ($(this).is(':checked') || $(this).prop('checked')) {
                            alternativePermissions.push($(this).val());
                        }
                    });

                    console.log('Alternative method - Permissions found:', alternativePermissions.length);
                    console.log('Alternative method - Permission values:', alternativePermissions);

                    // If alternative method found more permissions, use those
                    if (alternativePermissions.length > allCheckedPermissions.length) {
                        console.log('Using alternative method results...');
                        // Clear existing hidden inputs
                        $('input[type="hidden"][name="permissions[]"]').remove();
                        // Add new hidden inputs
                        alternativePermissions.forEach(function(permission) {
                            $('#role_form').append(
                                '<input type="hidden" name="permissions[]" value="' +
                                permission + '">');
                        });
                    }
                }

                // Final check: If we still have issues, try to force all visually checked permissions
                var visuallyCheckedPermissions = [];
                $('.check_group input[name="permissions[]"]').each(function() {
                    var $this = $(this);
                    var isVisuallyChecked = $this.closest('.icheckbox_square-blue').hasClass(
                            'checked') ||
                        $this.closest('.icheckbox_square-blue').hasClass('checked') ||
                        $this.is(':checked');

                    if (isVisuallyChecked) {
                        visuallyCheckedPermissions.push($this.val());
                        // Force the checkbox to be checked
                        $this.prop('checked', true);
                        $this.attr('checked', 'checked');
                    }
                });

                console.log('Visually checked permissions:', visuallyCheckedPermissions.length);
                console.log('Visually checked permission values:', visuallyCheckedPermissions);

                // If we found more visually checked permissions, add them as hidden inputs
                if (visuallyCheckedPermissions.length > 0) {
                    visuallyCheckedPermissions.forEach(function(permission) {
                        if (!$('input[value="' + permission + '"][name="permissions[]"]').length) {
                            $('#role_form').append(
                                '<input type="hidden" name="permissions[]" value="' +
                                permission + '">');
                        }
                    });
                }

                // Additional fix: Force all module permissions to be properly submitted
                var modulePermissions = [];
                $('.check_group input[name="permissions[]"]').each(function() {
                    var $this = $(this);
                    var isChecked = $this.is(':checked') ||
                        $this.prop('checked') ||
                        $this.closest('.icheckbox_square-blue').hasClass('checked');

                    if (isChecked) {
                        modulePermissions.push($this.val());
                        // Force the checkbox to be checked
                        $this.prop('checked', true);
                        $this.attr('checked', 'checked');
                    }
                });

                console.log('Module permissions found:', modulePermissions.length);
                console.log('Module permission values:', modulePermissions);

                // Add module permissions as hidden inputs if they're not already included
                modulePermissions.forEach(function(permission) {
                    if (!$('input[value="' + permission + '"][name="permissions[]"]').length) {
                        $('#role_form').append('<input type="hidden" name="permissions[]" value="' +
                            permission + '">');
                    }
                });

                // Final collection of all permissions
                var finalAllPermissions = [];
                $('input[name="permissions[]"]:checked').each(function() {
                    finalAllPermissions.push($(this).val());
                });

                console.log('Final all permissions count:', finalAllPermissions.length);
                console.log('Final all permission values:', finalAllPermissions);

                // If we still have less than expected permissions, try a more aggressive approach
                if (finalAllPermissions.length < 50) {
                    console.log('Still missing permissions, trying aggressive approach...');

                    // Get all module permissions that should be checked
                    var allModulePermissions = [];
                    $('.check_group input[name="permissions[]"]').each(function() {
                        var $this = $(this);
                        var isChecked = $this.is(':checked') ||
                            $this.prop('checked') ||
                            $this.closest('.icheckbox_square-blue').hasClass('checked') ||
                            $this.closest('.icheckbox_square-blue').hasClass('checked');

                        if (isChecked) {
                            allModulePermissions.push($this.val());
                        }
                    });

                    console.log('Aggressive approach - Module permissions found:', allModulePermissions
                        .length);
                    console.log('Aggressive approach - Module permission values:', allModulePermissions);

                    // Add all module permissions as hidden inputs
                    allModulePermissions.forEach(function(permission) {
                        if (!$('input[value="' + permission + '"][name="permissions[]"]').length) {
                            $('#role_form').append(
                                '<input type="hidden" name="permissions[]" value="' +
                                permission + '">');
                        }
                    });

                    // Final collection after aggressive approach
                    var finalAggressivePermissions = [];
                    $('input[name="permissions[]"]:checked').each(function() {
                        finalAggressivePermissions.push($(this).val());
                    });

                    console.log('After aggressive approach - Final permissions count:',
                        finalAggressivePermissions.length);
                    console.log('After aggressive approach - Final permission values:',
                        finalAggressivePermissions);
                }

                // Final attempt: Force all module permissions to be submitted
                console.log('Final attempt: Forcing all module permissions...');

                // Clear all existing hidden inputs first
                $('input[type="hidden"][name="permissions[]"]').remove();

                // Get all checked permissions (both hardcoded and module) and remove duplicates
                var allCheckedPermissionsFinal = [];
                var seenPermissions = new Set();

                $('#role_form input[name="permissions[]"]:checked').each(function() {
                    var permission = $(this).val();
                    if (!seenPermissions.has(permission)) {
                        allCheckedPermissionsFinal.push(permission);
                        seenPermissions.add(permission);
                    }
                });

                // Also check for module permissions that might be visually checked but not properly detected
                $('.check_group input[name="permissions[]"]').each(function() {
                    var $this = $(this);
                    var permission = $this.val();
                    var isChecked = $this.is(':checked') ||
                        $this.prop('checked') ||
                        $this.closest('.icheckbox_square-blue').hasClass('checked');

                    if (isChecked && !seenPermissions.has(permission)) {
                        allCheckedPermissionsFinal.push(permission);
                        seenPermissions.add(permission);
                    }
                });

                // Additional check: Look for all module permissions that should be included
                console.log('Checking all module permissions...');
                $('.check_group input[name="permissions[]"]').each(function() {
                    var $this = $(this);
                    var permission = $this.val();
                    var isChecked = $this.is(':checked') ||
                        $this.prop('checked') ||
                        $this.closest('.icheckbox_square-blue').hasClass('checked') ||
                        $this.closest('.icheckbox_square-blue').hasClass('checked');

                    console.log('Module permission:', permission, 'Checked:', isChecked);

                    if (isChecked && !seenPermissions.has(permission)) {
                        allCheckedPermissionsFinal.push(permission);
                        seenPermissions.add(permission);
                        console.log('Added module permission:', permission);
                    }
                });

                // Add all checked permissions as hidden inputs
                allCheckedPermissionsFinal.forEach(function(permission) {
                    $('#role_form').append('<input type="hidden" name="permissions[]" value="' +
                        permission + '">');
                });

                console.log('Final attempt - All checked permissions (deduplicated):',
                    allCheckedPermissionsFinal.length);
                console.log('Final attempt - Permission values:', allCheckedPermissionsFinal);

                // Guarantee radio_option values are posted
                var $form = $('#role_form');
                $form.find('input[type="hidden"][name^="radio_option["]').remove();
                $('input[name^="radio_option"]:checked').each(function() {
                    var m = this.name.match(/^radio_option\[(.+)\]$/);
                    if (m && m[1]) {
                        $form.append('<input type="hidden" name="radio_option[' + m[1] +
                            ']" value="' + this.value + '">');
                    }
                });
            });
        });
    </script>

    <!-- Debug submission info -->
    <div id="debug-submission"
        style="background: #fff3cd; padding: 10px; margin: 10px 0; border: 1px solid #ffeaa7; display: none;">
    </div>
@endsection
