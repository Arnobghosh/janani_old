@extends('admin.masterAdmin')

@section('content')
    <style>
        .custom_design tbody tr td {
            padding: 3px !important;
            min-width: 90px;

        }
    </style>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-12 col-lg-12 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-body">
                        <form id="form-submit">
                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Invoice No <span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control" name="invoice"
                                            value="{{ $sale->invoice }}" readonly />
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Sale Date<span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control datetimepicker_5" id="sale_date"
                                            name="sale_date" value="{{ $sale->sale_date }}" required readonly>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Staff Name<span style="color: red;">*</span></label>
                                        </div>
                                        <select class="form-control select2_demo" id="staff_id" name="staff_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_staff as $key => $staff)
                                                <option value="{{ $staff->id }}"
                                                    {{ $staff->id == old('staff_id', $sale->staff_id) ? 'selected' : '' }}>
                                                    {{ $staff->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Route Name<span style="color: red;">*</span></label>
                                        </div>
                                        <select class="form-control select2_demo" id="area_id" name="area_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_area as $key => $area)
                                                <option value="{{ $area->id }}"
                                                    {{ $area->id == old('area_id', $sale->area_id) ? 'selected' : '' }}>
                                                    {{ $area->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>



                            </div>


                            <div class="row">
                                {{-- <div class="col-12 col-md-5 col-lg-5 mt-3">
                                    <div class="form-group mb-4">
                                        <label>Select Company</label>
                                        <select class="form-control select2_demo" id="company_id" name="company_id"
                                            required>
                                            <option value="">Select an option</option>
                                            <?php foreach ($all_company as $key => $company): ?>
                                            <option value="{{ $company->id }}"
                                                {{ $company->id == old('company_id') ? 'selected' : '' }}>
                                                {{ $company->company_name }}
                                            </option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-1 col-lg-1 mt-5">
                                    <button class="form-control btn btn-success" id="searchbutton"><i
                                            class="fa fa-search"></i>
                                        &nbsp; Get
                                        All</button>
                                    <img src="{{ URL::to('images/6.gif') }}" alt="" style="display: none;"
                                        id="loading">
                                </div> --}}

                                {{-- <div class="col-12 col-md-6 col-lg-6 mt-5">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-primary text-white" id="basic-addon1">
                                                <i class="fa fa-barcode" aria-hidden="true"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control barcode_searchs"
                                            placeholder="Scan/Search by product Sku" aria-label="Username"
                                            id="barcode_search" aria-describedby="basic-addon1">
                                    </div>
                                </div> --}}
                                <div class="col-12 mt-3">
                                    <div class="form-group mb-4">
                                        <label>Select Product</label>
                                        <select class="form-control select2_demo" id="product_id" name="product_id"
                                            required>
                                            <option value="">Select Product</option>
                                            @foreach ($all_product as $product)
                                                <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>


                            @php
                                $total_box_quantity = 0;
                                $total_single_qty = 0;
                                $total_free_qty = 0;
                                $totalqty = 0;
                                $total_amount = 0;
                                $totalcampaign = 0;
                            @endphp


                            <div class="col-12 mt-2 p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered custom_design" id="pur_item_table">
                                        <thead>
                                            <tr class="bg-primary text-white">
                                                {{-- <th>Sl</th> --}}
                                                <th>Product</th>
                                                <th class="d-none">Box Size</th>
                                                <th class="d-none" style="min-width: 50px !important">Stock</th>
                                                <th>
                                                    Sale Info
                                                </th>
                                                <th class="d-none">Price</th>
                                                <th>Campaign Discount</th>
                                                {{-- <th>Box Qty</th>
                                                <th>Single Qty</th> --}}
                                                <th class="d-none">Total Qty</th>
                                                <th class="d-none">Free Qty</th>
                                                <th>Subtotal</th>
                                                <th>R. Box Qty</th>
                                                <th>R. Single Qty</th>
                                                <th>R. Total Qty</th>
                                                <th>R. Free Qty</th>
                                                <th>Damage Rate</th>
                                                <th>Damage Qty</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($sale->sale_product as $item)
                                                @php
                                                    $sumqty = $item->total_quantity;
                                                    $amount = $sumqty * $item->sale_price;
                                                    $total_amount += $amount;
                                                    // $sumqty += $item->free_quantity;
                                                    $total_box_quantity += $item->box_quantity;
                                                    $total_single_qty += $item->quantity;
                                                    $total_free_qty += $item->free_quantity;
                                                    $totalcampaign += $item->campaign_discount;
                                                    $totalqty += $sumqty;
                                                @endphp
                                                <tr class="total-row">
                                                    <td class="d-grid g-2 align-items-center">
                                                        <input type='hidden' class='product_id'
                                                            value='{{ $item->product_id }}' />
                                                        <div>
                                                            {{ $item->product->product_name }}
                                                            <br>
                                                            Box Size : <strong>{{ $item->product->box_size }}</strong>
                                                            <br>
                                                            Available :
                                                            <strong>{{ $item->product->stock->available_stock }}</strong>
                                                            {{ $item->product->unit->unit_name }}
                                                        </div>
                                                    </td>
                                                    <td class="d-grid g-2 align-items-center box_size d-none"
                                                        style="min-width: 50px !important">
                                                        {{ $item->product->box_size }}
                                                    </td>
                                                    <td class="stock d-none" style="min-width: 50px !important">
                                                        {{ $item->product->stock->available_stock }}</td>
                                                    <td>
                                                        <div>
                                                            Price : <strong>{{ $item->sale_price }}</strong>
                                                            <br>
                                                            Total Qty : <strong>{{ $sumqty }}</strong>
                                                            <br>
                                                            Free Qty : <strong>{{ $item->free_quantity }}</strong>
                                                            <br>
                                                            Subtotal : <strong>{{ round($amount, 2) }}</strong>
                                                            <br>
                                                        </div>
                                                    </td>
                                                    <td class="d-none"><input class='form-control text-right'
                                                            value='{{ $item->sale_price }}' name="sale_price"
                                                            style="min-width: 50px !important;" readonly />
                                                    </td>
                                                    <td><input class='form-control text-right campaign_discount'
                                                            value='{{ $item->campaign_discount ?? '0' }}'
                                                            name="campaign_discount" style="min-width: 50px !important;"
                                                            readonly />
                                                    </td>

                                                    <td class="d-none"><input class='form-control text-right'
                                                            value='{{ $sumqty }}' name="sale_qty" readonly></td>
                                                    <td class="d-none"><input class='form-control text-right free_qty'
                                                            value='{{ $item->free_quantity }}' name="free_qty" readonly />
                                                    </td>
                                                    <td class="text-right d-none">0</td>
                                                    <td class="text-right">{{ round($amount, 2) }}</td>
                                                    <td><input class='form-control text-right return_box_qty'
                                                            value='{{ $item->return_box_qty }}' name="return_box_qty" />
                                                    </td>
                                                    <td><input class='form-control text-right return_single_qty'
                                                            value='{{ $item->return_single_qty }}'
                                                            name="return_single_qty" /></td>
                                                    <td>0</td>
                                                    <td><input class='form-control text-right return_free_qty'
                                                            value='{{ $item->return_free_qty }}'
                                                            name="return_free_qty" />
                                                    </td>
                                                    <td><input class='form-control text-right damage_price'
                                                            value='{{ $item->sale_price }}' name="damage_price" /></td>
                                                    <td><input class='form-control text-right damage_qty' value=''
                                                            name="damage_qty" /></td>
                                                    <td>
                                                        <a style="line-height:15px!important;background:#f00;"
                                                            onclick="pur_table_remove($(this).closest('tr').index());"
                                                            class="btn btn-danger btn-sm text-white">X</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-primary text-white">
                                                <th>Total</th>
                                                <th></th>


                                                <th style="text-align: right" id="total_campaign_discount_text">
                                                    {{ $totalcampaign }}
                                                </th>

                                                <th style="text-align: right" id="total_amount">{{ $total_amount }}</th>
                                                <th style="text-align: right" id="total_return_box_quantity">0</th>
                                                <th style="text-align: right" id="total_return_single_quantity">0</th>
                                                <th style="text-align: right" id="total_return_quantity">0</th>
                                                <th style="text-align: right" id="total_return_free_quantity">0</th>
                                                <th></th>
                                                <th style="text-align: right" id="total_damage_quantity">0</th>
                                                <th style="text-align: right">&times;</th>
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>
                            </div>
                            <div class="col-12 mt-3 d-flex flex-column" style="gap: 12px">


                            </div>
                            <div class="col-12 mt-3 d-flex flex-column" style="gap: 12px">

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <div class="d-flex align-items-center" style="gap: 4px">
                                        <span>Final Sale Quantity </span>
                                        :
                                    </div>
                                    <input type="number" class="form-control w-100 text-right discount"
                                        placeholder="0.00" name="sale_quantity" id="sale_quantity"
                                        style="max-width: 320px" style="text-align: right" value="{{ $totalqty }}"
                                        readonly>
                                </div>
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <div class="d-flex align-items-center" style="gap: 4px">
                                        <span>Total Sale Amount </span>
                                        :
                                    </div>
                                    <input type="number" class="form-control w-100 text-right discount"
                                        placeholder="0.00" name="sale_amount" id="sale_amount" style="max-width: 320px"
                                        style="text-align: right" value="{{ $total_amount }}" readonly>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <span>Campaign Discount :</span>
                                    <input type="number" class="form-control w-100 text-right" placeholder="0.00"
                                        name="total_campaign_discount" value="{{ $totalcampaign }}"
                                        id="total_campaign_discount" style="max-width: 320px" style="text-align: right">
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">

                                    <div class="d-flex align-items-center" style="gap: 4px">
                                        <span>Return Amount </span>
                                        :
                                    </div>
                                    <input type="number" class="form-control w-100 text-right adjustment_amount"
                                        placeholder="0.00" name="return_amount" id="return_amount"
                                        style="max-width: 320px" style="text-align: right" readonly>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <span>Damage Amount :</span>
                                    <input type="number" class="form-control w-100 text-right" placeholder="0.00"
                                        name="damage_amount" id="damage_amount" style="max-width: 320px"
                                        style="text-align: right" readonly>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;display:none">
                                    <span>Final Amount :</span>
                                    <input type="number" class="form-control w-100 text-right" placeholder="0.00"
                                        name="final_amount" id="final_amount" style="max-width: 320px"
                                        value="{{ $total_amount - $totalcampaign }}" disabled>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Discount Amount :</span>
                                    <input class="form-control text-right" value="" type="text"
                                        id="discount_amount" name="discount_amount" style="max-width: 320px"
                                        placeholder="Discount Amount" required>
                                </div>
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Select Expense :</span>
                                    <select class="form-control select_expense_id" name="select_expense_id"
                                        id="select_expense_id" style="max-width: 320px">
                                        <option value="">Select an option </option>
                                        <?php foreach ($expenses as $expense) { ?>
                                        <option value="<?php echo $expense->id; ?>"><?php echo $expense->category_name; ?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <p id="expense_ids" class="m-0"></p>
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Grand Total Amount :</span>
                                    <input class="form-control text-right" value="" type="text"
                                        id="grand_total_amount" name="grand_total_amount" style="max-width: 320px"
                                        readonly>
                                </div>
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    {{-- <span>Collection Amount :</span> --}}
                                    <select class="form-control collection_method" name="collection_method"
                                        id="collection_method" style="max-width: 320px"> :
                                        <option value="">Select an Collection Method </option>
                                        <?php foreach ($all_bank as $bank) { ?>
                                        <option value="<?php echo $bank->id; ?>">{{ $bank->bank_name }}
                                            {{ $bank->account_name ? '=>' . $bank->account_name : '' }}
                                        </option>
                                        <?php } ?>
                                    </select>
                                    <input class="form-control text-right" value="" type="text"
                                        id="collection_amount" name="collection_amount" style="max-width: 320px" required
                                        placeholder="Collection Amount">
                                </div>
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Due Amount :</span>
                                    <input class="form-control text-right" type="text" id="due_amount"
                                        name="due_amount" style="max-width: 320px" value="{{ $total_amount }}" readonly>
                                </div>
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Select Staff :</span>
                                    <select class="form-control select_due_staff_id" name="select_due_staff_id"
                                        id="select_due_staff_id" style="max-width: 320px">
                                        <option value="">Select an option </option>
                                        <?php foreach ($all_staff as $staff) { ?>
                                        <option value="<?php echo $staff->id; ?>"><?php echo $staff->name; ?>
                                            <?php echo $staff->number; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>

                                @if ($sale->staff_id)
                                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end staff"
                                        style="gap: 12px;">
                                        <span>{{ $sale->staff->name }} {{ $sale->staff->number }}:</span>
                                        <input type="hidden" class="due_staff_id" name="due_staff_id"
                                            value="{{ $sale->staff_id }}">
                                        <input type="number" name="staff_due_amounts"
                                            class="form-control staff_due_amounts" step="any"
                                            style="max-width: 275px">
                                        <button type="button" class="btn btn-danger btn-sm remove-staff">X</button>
                                    </div>
                                @endif
                                <p id="staff_due_ids" class="m-0"></p>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Select Customer :</span>
                                    <select class="form-control select_due_customer_id" name="select_due_customer_id"
                                        id="select_due_customer_id" style="max-width: 320px">
                                        <option value="">Select an option </option>
                                        <?php foreach ($customers as $customer) { ?>
                                        <option value="<?php echo $customer->id; ?>"><?php echo $customer->full_name; ?>
                                            <?php echo $customer->mobile; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <p id="customer_due_ids" class="m-0"></p>



                                <div class="form-group">
                                    <label>Notes</label>
                                    <textarea name="remarks" class="form-control">{{ $sale->remarks ?? '' }}</textarea>
                                </div>
                            </div>

                    </div>
                    </form>
                    <div class="row m-4">
                        {{-- <div class="col-12" id="field_container">
                            <div class="d-flex flex-column flex-md-row align-items-md-center" style=" gap: 12px;">
                                <div class="d-flex align-items-md-center flex-column flex-md-row bank-data-info"
                                    style="flex-grow: 1; gap: 12px;">
                                    <div class="form-group mb-md-4 w-100">
                                        <label style="text-wrap: nowrap;">Payment Method</label>
                                        <select class="form-control bank_type" id="bank_type" name="bank_type" required>
                                            <option value="">Select an option</option>
                                            <option value="Cash" selected>Cash</option>
                                            <option value="Bank">Bank</option>
                                            <option value="Mobile Bank">Mobile Bank</option>
                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Account</label>
                                        <select class="form-control select2_demo bank_id" id="bank_id" name="bank_id"
                                            required>
                                            <option value="">Select an option</option>

                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Reference No</label>
                                        <input class="form-control main_referance_no" type="text" name="referance_no">
                                    </div>
                                    <div class="form-group mb-md-4 w-100">
                                        <label>Amount</label>
                                        <input class="form-control collection_amount" type="number" step="any"
                                            name="collection_amount[]" required>
                                    </div>
                                </div>
                                <button class="btn btn-danger mt-1 remove" onclick="removeField(this)">
                                    <i class="ft-trash"></i>
                                </button>
                                <button class="btn btn-success mt-1" onclick="addField()">
                                    <i class="ft-plus"></i>
                                </button>
                            </div>
                        </div> --}}

                        <div class="container">
                            <div class="row">
                                <div class="col-12">


                                    <div class="d-flex justify-content-center g-2">
                                        <button class="btn btn-danger btn-sm" onclick="locationreload(event)"><i
                                                class="fa fa-refresh" aria-hidden="true"></i> Reset</button>
                                        <button class="btn btn-success btn-sm bill_create"><i class="fa fa-floppy-o"
                                                aria-hidden="true"></i> Save</button>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>
    </div><!-- END: Page content-->

    <div class="modal fade" id="addCustomers" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add New Customer</h5><button class="close"
                        type="button" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                </div>

                {!! Form::open(['id' => 'addCustomer', 'method' => 'post', 'files' => true]) !!}
                <div class="modal-body">

                    <div class="row">

                        <div class="col-12">
                            <div class="form-group mb-4">
                                <label>Customer Name <span style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="full_name"
                                    value="{{ old('full_name') }}" required>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group mb-4">
                                <label>Mobile Number <span style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="mobile" value="{{ old('mobile') }}"
                                    required>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group mb-4">
                                <label>Address</label>
                                <textarea class="form-control" name="address">{{ old('address') }}</textarea>
                            </div>
                        </div>

                        <input type="hidden" name="branch_id" value="{{ Auth::user()->branch_id }}">
                        <input type="hidden" name="type" value="1">

                    </div>


                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit" id="customer_submit">Save</button>
                </div>
                {!! Form::close() !!}

            </div>
        </div>
    </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var select = document.getElementById('collection_method');
            var options = Array.from(select.options).filter(opt => opt.value !== '');

            if (options.length === 1) {
                select.value = options[0].value;
            }
        });
        $(document).ready(function() {
            $("#sidebar-toggler").trigger('click');
            // Check the number of options in the select
            function checkSelectOptions() {
                var optionCount = $('#salesman_id option').length;

                // Get the select2 container
                var select2Container = $('#salesman_id').next('.select2-container');
                select2Container.addClass('sale-staff-section');

            }

            // Initialize Select2
            $('#salesman_id').select2();

            // Once select2 is initialized, add the class
            checkSelectOptions();

        });
    </script>
    <script>
        $(function() {
            function mulitcartupdate(datas) {
                datas.forEach(function(data) {
                    var product_id = data.id;
                    var product_name = data.product_name;
                    var box_size = data.box_size;
                    var unit_name = data.unit.unit_name;
                    var sale_price = data.purchase_price || 0;
                    var available_qty = data.stock ? parseFloat(data.stock.available_stock) : 0;


                    var isAlreadyInCart = false;
                    $('#pur_item_table tbody tr').each(function() {
                        var tbl_product_id = $(this).find('.product_id').eq(0).val();


                        if (tbl_product_id == product_id) {
                            if (!isAlreadyInCart) {
                                isAlreadyInCart = true;
                                const rowData = getRowData(this);
                                let totalQuantity = rowData.quantity + 1 || 0;
                                let totalBoxQuantity = rowData.box_quantity;
                                let box_size = rowData.box_size;

                                let totalDiscount = 0;
                                let totalAmount = sale_price * ((totalBoxQuantity * box_size) +
                                    totalQuantity);

                                $(this).find('.quantity').val(totalQuantity);
                                $(this).find('td').eq(5).val(totalBoxQuantity.toFixed(4));
                                $(this).find('td').eq(9).text(totalAmount.toFixed(4));
                            }
                        }
                    });

                    if (!isAlreadyInCart) {
                        var quantity = 0;
                        var boxquantity = 0;
                        var total_amount = quantity * sale_price;

                        var newRow = `
                        <tr class="total-row">
                                                    <td class="d-grid g-2 align-items-center">
                                <input type='hidden' class='product_id' value='${product_id}' />

                                <div>
                                    ${product_name}
                                    <br>
                                        Box Size : <strong>${box_size}</strong>
                                    <br>
                                        Available : <strong>${available_qty}</strong>${unit_name}
                                </div>
                            </td>
                            <td></td>
                            <td class="d-grid g-2 align-items-center box_size d-none">${box_size}
                            </td>
                            <td class="stock d-none">${available_qty}</td>
                            <td class="d-none"><input class='form-control text-right ' value='${sale_price}' name="sale_price" readonly/></td>
                                                    <td><input class='form-control text-right campaign_discount'
                                                            value='0' name="campaign_discount" readonly
                                                            style="min-width: 50px !important;" />
                                                    </td>
                                                    
                                                    <td class="text-right d-none"><input class='form-control text-right' value='0'
                                                            name="sale_qty" readonly></td>
                                                    <td class="text-right d-none"><input class='form-control text-right free_qty'
                                                            value='0' name="free_qty" readonly />
                                                    </td>
                                                    <td class="text-right d-none">0</td>
                                                    <td class="text-right">0</td>
                                                    <td><input class='form-control text-right return_box_qty'
                                                            value='' name="return_box_qty" />
                                                    </td>
                                                    <td><input class='form-control text-right return_single_qty'
                                                            value=''
                                                            name="return_single_qty" /></td>
                                                    <td>0</td>
                                                    <td><input class='form-control text-right return_free_qty'
                                                            value='' name="return_free_qty" />
                                                    </td>

                                                    <td><input class='form-control text-right damage_price'
                                                            value='${sale_price}' name="damage_price" /></td>
                                                    <td><input class='form-control text-right damage_qty' value=''
                                                            name="damage_qty" /></td>
                                                    <td>
                                                        <a style="line-height:15px!important;background:#f00;"
                                                            onclick="pur_table_remove($(this).closest('tr').index());"
                                                            class="btn btn-danger btn-sm text-white">X</a>
                                                    </td>
                                                </tr>`;
                        $('#pur_item_table tbody').append(newRow);
                    }

                    toastr.success('Success, Product Successfuully Added', {
                        "closeButton": false,
                        "debug": false,
                        "newestOnTop": false,
                        "progressBar": true,
                        "positionClass": "toast-top-right",
                        "preventDuplicates": false,
                        "onclick": null,
                        "showDuration": "300",
                        "hideDuration": "1000",
                        "timeOut": "5000",
                        "extendedTimeOut": "1000",
                        "showEasing": "swing",
                        "hideEasing": "linear",
                        "showMethod": "fadeIn",
                        "hideMethod": "fadeOut"
                    });

                    $(".barcode_searchs").val('');
                    calculateTotals();
                });
            }

            $("#product_id").change(function() {
                var product_id = $(this).val();
                $.ajax({
                    url: "{{ url('getpurchaseselectedproduct') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        product_id: product_id,
                    },
                    success: function(response) {

                        if (response.status == "success") {
                            mulitcartupdate(response.color_stock_data);
                        } else {
                            Swal.fire({
                                title: "Sorry!",
                                text: `${response.message}`,
                                icon: "error"
                            });
                        }


                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: "Sorry!",
                            text: 'An error occurred during the request.',
                            icon: "error"
                        });
                    }
                });
            });

            $(".select_due_staff_id").change(function(e) {
                e.preventDefault();
                var due_staff_id = $(".select_due_staff_id :selected").val();
                var staff_name = $(".select_due_staff_id :selected").text();
                var productExists = false;

                $('.due_staff_id').each(function() {
                    var existingProductId = $(this).val();
                    if (existingProductId == due_staff_id) {
                        productExists = true;
                        return false; // Exit the loop
                    }
                });

                if (productExists) {
                    toastr.warning('Staff already exists in the table.', {
                        positionClass: 'toast-bottom-full-width'
                    });
                    return;
                }
                if (due_staff_id) {
                    const newRow = `<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end staff"
                                        style="gap: 12px;">
                                        <span>${staff_name}:</span>
                                        <input type="hidden" class="due_staff_id" name="due_staff_id"
                                            value="${due_staff_id}">
                                        <input autofocus type="number" name="staff_due_amounts"
                                            class="form-control staff_due_amounts" step="any"
                                            style="max-width: 275px">
                                        <button type="button" class="btn btn-danger btn-sm remove-staff">X</button>
                                    </div>`;

                    // Append the new row to the table
                    $('#staff_due_ids').after(newRow);
                }

            })

            $(".select_due_customer_id").change(function(e) {
                e.preventDefault();
                var due_staff_id = $(".select_due_customer_id :selected").val();
                var staff_name = $(".select_due_customer_id :selected").text();
                var productExists = false;

                $('.due_customer_id').each(function() {
                    var existingProductId = $(this).val();
                    if (existingProductId == due_staff_id) {
                        productExists = true;
                        return false; // Exit the loop
                    }
                });

                if (productExists) {
                    toastr.warning('Customer already exists in the table.', {
                        positionClass: 'toast-bottom-full-width'
                    });
                    return;
                }
                if (due_staff_id) {
                    const newRow = `<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end customer"
                                        style="gap: 12px;">
                                        <span>${staff_name}:</span>
                                        <input type="hidden" class="due_customer_id" name="due_customer_id"
                                            value="${due_staff_id}">
                                        <input autofocus type="number" name="customer_due_amounts"
                                            class="form-control customer_due_amounts" step="any"
                                            style="max-width: 275px">
                                        <button type="button" class="btn btn-danger btn-sm remove-customer">X</button>
                                    </div>`;

                    // Append the new row to the table
                    $('#customer_list').insertAfter(newRow);
                }

            })
            $(".select_expense_id").change(function(e) {
                e.preventDefault();
                var due_staff_id = $(".select_expense_id :selected").val();
                var staff_name = $(".select_expense_id :selected").text();
                var productExists = false;


                $('.expense_id').each(function() {
                    var existingProductId = $(this).val();
                    if (existingProductId == due_staff_id) {
                        productExists = true;
                        return false; // Exit the loop
                    }
                });

                if (productExists) {
                    toastr.warning('Expense already exists in the table.', {
                        positionClass: 'toast-bottom-full-width'
                    });
                    return;
                }

                if (due_staff_id) {
                    const newRow = `<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end expense"
                                        style="gap: 12px;">
                                        <span>${staff_name}:</span>
                                        <input type="hidden" class="expense_id" name="expense_id"
                                            value="${due_staff_id}">
                                        <input autofocus type="number" name="expense_amounts"
                                            class="form-control expense_amounts" step="any"
                                            style="max-width: 275px">
                                        <button type="button" class="btn btn-danger btn-sm remove-expense">X</button>
                                    </div>`;

                    // Append the new row to the table
                    $('#expense_ids').after(newRow);
                }

            })
        });
        $(document).on('click', '.remove-customer', function() {
            $(this).closest('div.d-flex').remove();
        });
        $(document).on('click', '.remove-staff', function() {
            $(this).closest('div.d-flex').remove();
        });
        $(document).on('click', '.remove-expense', function() {
            $(this).closest('div.d-flex').remove();
        });
    </script>
    <script>
        function getRowData(row) {
            const $row = $(row);
            return {
                product_id: $row.find('.product_id').val(),
                color_id: $row.find('.color_id').val(),
                product_name: $row.find('div').eq(0).text(),
                colorCode: $row.find('div').eq(1).text(),
                box_size: $row.find('.box_size').text(),
                box_quantity: parseFloat($row.find('.box_quantity').val()) || 0,
                quantity: parseFloat($row.find('.quantity').val()) || 0,
                free_qty: parseFloat($row.find('.free_qty').val()) || 0,
                return_box_qty: parseFloat($row.find('.return_box_qty').val()) || 0,
                return_single_qty: parseFloat($row.find('.return_single_qty').val()) || 0,
                return_free_qty: parseFloat($row.find('.return_free_qty').val()) || 0,
                sale_price: parseFloat($row.find('input[name="sale_price"]').val()) || 0,
                sale_qty: parseFloat($row.find('input[name="sale_qty"]').val()) || 0,
                damage_qty: parseFloat($row.find('input[name="damage_qty"]').val()) || 0,
                damage_price: parseFloat($row.find('input[name="damage_price"]').val()) || 0,
                discountAmount: parseFloat($row.find('td').eq(5).text()),
                total_amount: parseFloat($row.find('td').eq(9).text()) || 0,
                campaign_discount: parseFloat($row.find('input[name="campaign_discount"]').val()) || 0,
            };
        }


        function updateRow(row, updatedData) {
            const $row = $(row);


            var box_size = updatedData.box_size;
            var box_quantity = updatedData.box_quantity;
            var quantity = updatedData.quantity;
            var sale_price = updatedData.sale_price;
            var total_sale_price = ((box_size * box_quantity) + quantity) * sale_price;

            $row.find('input[name="sale_price"]').val(sale_price);
        }

        function calculateTotals() {


            let totalQuantity = 0;
            let totalBoxQuantity = 0;
            let totalDiscount = 0;
            let totalAmount = 0;
            let total_item = 0;
            let totalFree = 0;
            let totalsaleQty = 0;
            let totaloldsaleQty = 0;
            let totalsaleamount = 0;
            let totalreturnamount = 0;
            let totaldamageqty = 0;
            let totaldamagevalue = 0;
            let totalcampaigndiscount = 0;
            let totalexpense = 0;
            let total_dis_amount = 0;

            $('tr.total-row').each(function() {
                let saleqty = 0;
                total_item += 1;
                const rowData = getRowData(this);
                totalQuantity += rowData.return_single_qty || 0;
                totalBoxQuantity += rowData.return_box_qty || 0;
                totalcampaigndiscount += rowData.totalcampaigndiscount || 0;
                totalAmount += rowData.total_amount || 0;
                total_dis_amount += rowData.campaign_discount || 0;
                totalFree += rowData.return_free_qty || 0;
                sale_price = rowData.sale_price || 0;
                saleqty = (rowData.return_box_qty * rowData.box_size) + rowData.return_single_qty || 0;
                totalsaleQty += saleqty;
                totaldamageqty += rowData.damage_qty;
                totaloldsaleQty += rowData.sale_qty || 0;
                totalsaleamount += ((rowData.sale_qty - saleqty) * sale_price);
                totaldamagevalue += (rowData.damage_qty * rowData.damage_price);
                $(this).find('td').eq(12).text(
                    ((rowData.return_box_qty * rowData.box_size) + rowData.return_single_qty)
                    .toFixed(2));
                totalreturnamount += (((rowData.return_box_qty * rowData.box_size) + rowData.return_single_qty) *
                    sale_price);

            });
            $('.expense').each(function() {
                totalexpense += parseFloat($(this).find('.expense_amounts').val() || 0);
            });

            var all_collection = document.querySelectorAll('.collection_amount');
            var total_collection_amount = 0;
            all_collection.forEach(element => {
                total_collection_amount += parseFloat(element.value) || 0;
            });


            // if (payment_status == 'Due') {
            //     total_collection_amount = 0;
            // }

            var all_staff_collection = document.querySelectorAll('.staff_due_amounts');
            var total_staff_due_amount = 0;
            all_staff_collection.forEach(element => {
                total_staff_due_amount += parseFloat(element.value) || 0;
            });

            var all_customer_due = document.querySelectorAll('.customer_due_amounts');
            var total_customer_due_amount = 0;
            all_customer_due.forEach(element => {
                total_customer_due_amount += parseFloat(element.value) || 0;
            });

            let grandTotalAmount = totalAmount;



            $('[name=grand_total]').val(grandTotalAmount.toFixed(4));
            // Calculate due amount
            let dueAmount = grandTotalAmount;
            if (total_collection_amount > 0) {
                if (dueAmount < total_collection_amount) {
                    total_collection_amount = 0;
                    $('.collection_amount').val('');
                    Swal.fire({
                        position: "top-end",
                        icon: "error",
                        title: `Sorry! Invalid Collection Amount`,
                        showConfirmButton: false,
                        timer: 2999
                    });
                } else {
                    dueAmount = grandTotalAmount - total_collection_amount;
                }
            }

            // Display totals or update them in the DOM
            $('#total_return_single_quantity').text(totalQuantity);
            $('#total_return_box_quantity').text(totalBoxQuantity);
            $('#total_return_free_quantity').text(totalFree);
            $('#total_return_quantity').text(totalsaleQty);
            $('#total_discount').text(totalDiscount.toFixed(4));
            $('#total_amount').text(totalDiscount.toFixed(4));
            $('#total_damage_quantity').text(totaldamageqty.toFixed(2));
            $('#total_campaign_discount').val(total_dis_amount.toFixed(2));
            $('#total_campaign_discount_text').text(total_dis_amount.toFixed(2));
            console.log('total discount am ' + total_dis_amount);


            var items = `${total_item} ( ${totalQuantity} )`;
            var final_amount = Math.ceil(totalsaleamount - (totaldamagevalue + total_dis_amount));
            var discount = parseFloat($("#discount_amount").val() || 0);
            var collection = $("#collection_amount").val();
            dueAmount = final_amount - (discount + totalexpense);
            $('#grand_total_amount').val(dueAmount.toFixed(4));
            // Footer update chec k
            $("#item").text(items);
            $('#total_amount').text(totalAmount.toFixed(4));
            $('#sale_amount').val(parseFloat($('#total_amount').text()).toFixed(4));
            $('#total_sub_amount').text(totalAmount.toFixed(4));
            $('#return_amount').val(totalreturnamount.toFixed(4));
            $('#sale_quantity').val((totaloldsaleQty - totalsaleQty).toFixed(4));
            $('#damage_amount').val(totaldamagevalue.toFixed(4));
            $('#final_amount').val(final_amount.toFixed(4));

            // $('#paid_amount').val(total_collection_amount.toFixed(4));
            dueAmount -= collection;
            dueAmount -= total_customer_due_amount;
            dueAmount -= total_staff_due_amount;
            $('#due_amount').val(dueAmount.toFixed(4));
        }

        function calculateDiscount() {
            let totalQty = 0;
            let totalFreeQty = 0;
            let totalAmount = 0;

            $('#sale_item_table tbody tr').each(function() {
                const row = $(this);
                const boxQty = parseFloat(row.find('input[name="box_qty[]"]').val()) || 0;
                const singleQty = parseFloat(row.find('input[name="single_qty[]"]').val()) || 0;
                const boxSize = parseFloat(row.find('td:eq(3)').text()) || 0;
                const salePrice = parseFloat(row.find('input[name="sale_price[]"]').val()) || 0;
                const campaign_dis = parseFloat(row.find('input[name="campaign_dis[]"]').val()) || 0;
                const free_quantity = parseFloat(row.find('input[name="free_quantity[]"]').val()) || 0;
                const return_quantity = parseFloat(row.find('input[name="return_quantity[]"]').val()) ||
                    0;
                const product_id = parseFloat(row.find('input[name="sale_product_id[]"]').val()) || 0;
                const sale_quantitys = parseFloat(row.find('input[name="sale_quantitys[]"]').val()) ||
                    0;


                var total_main_qty = sale_quantitys - ((boxQty * boxSize) + singleQty);
                const totalQuantity = ((boxQty * boxSize) + singleQty) - return_quantity;
                row.find('input[name="total_qty[]"]').val(totalQuantity);


                let rowTotal = totalQuantity * salePrice;
                totalQty += totalQuantity;
                totalAmount += rowTotal;
                totalFreeQty += free_quantity;

            });

            $('#total_qty strong').text(totalQty);
            $('#total_fre_qty strong').text(totalFreeQty);
            $('#total_amount strong').text(totalAmount.toFixed(2));

            calculateTotals();

        }

        function handleDiscount(input) {
            const row = input.closest('tr');
            const product_id = parseFloat(row.find('.product_id').val()) || 0;
            const boxQty = parseFloat(row.find('.return_box_qty').val()) || 0;
            const singleQty = parseFloat(row.find('.return_single_qty').val()) || 0;
            const boxSize = parseFloat(row.find('td:eq(1)').text()) || 0;
            const salePrice = parseFloat(row.find('input[name="sale_price"]').val()) || 0;
            const sale_quantitys = parseFloat(row.find('input[name="sale_qty"]').val()) || 0;
            const totalQuantity = (boxQty * boxSize) + singleQty;
            const finalQty = sale_quantitys - totalQuantity;

            // console.log(boxQty, singleQty, boxSize); 
            // console.log(finalQty, product_id); 


            $.ajax({
                url: "{{ url('get_product_discount') }}",
                type: 'get',
                async: false,
                data: {
                    product_id: product_id,
                    totalQuantity: finalQty,
                },
                success: function(response) {

                    console.log(response);

                    let rowTotal = totalQuantity * salePrice;
                    let campaignDis = 0;
                    let freeQty = 0;

                    if (response.type == 'free') {
                        freeQty = parseFloat(response.free_qty) || 0;
                        console.log(freeQty);
                        row.find('input[name="free_qty"]').val(freeQty);
                        row.find('input[name="campaign_discount"]').val(0);
                    } else if (response.type == 'amount') {
                        campaignDis = parseFloat(response.discount_value) || 0;
                        row.find('input[name="campaign_discount"]').val(campaignDis);
                        row.find('input[name="free_qty"]').val(0);
                        rowTotal -= campaignDis;
                    } else {
                        row.find('input[name="campaign_discount"]').val(0);
                        row.find('input[name="free_qty"]').val(0);
                    }

                    row.find('#total_campaign_discount').val(rowTotal.toFixed(2));
                    calculateDiscount();
                }
            });
        }

        // Trigger on input change
        let debounceTimer;
        $(document).on('keyup', '.return_box_qty, .return_single_qty', function(e) {
            e.preventDefault();

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const row = $(this).closest('tr');
                handleDiscount(row);
            }, 500);

        });


        // On row update
        // On row update
        $(document).on('keyup',
            '.return_single_qty,.return_box_quantity,.return_free_qty,.damage_qty,.damage_price,.discount_amount,.expense_amounts,.customer_due_amounts,.staff_due_amounts,#collection_amount,#discount_amount,input[name="sale_price"]',
            function() {
                const row = $(this).closest('tr');
                const updatedData = getRowData(row);

                // Calculate the new total amount based on quantity, sale price, and discount
                // updatedData.total_amount = ((updatedData.box_size * updatedData.box_quantity) + updatedData.quantity) *
                //     (updatedData.sale_price - updatedData
                //         .discountAmount);
                // Update the row with the new data
                updateRow(row, updatedData);
                // Recalculate totals for all rows
                calculateTotals();
            });


        // On row remove
        function pur_table_remove(index) {
            $('tr.total-row').eq(index).remove();
            calculateTotals();
        }


        function locationreload(event) {
            event.preventDefault();
            window.location.reload(true);
        }
    </script>

    <script>
        // On row update
        $(document).on('keyup', '.quantity, input[name="sale_price"], input[name="discount_amount"]', function() {
            const row = $(this).closest('tr');
            const updatedData = getRowData(row);

            // Calculate the new total amount based on quantity, sale price, and discount
            // updatedData.total_amount = updatedData.quantity * updatedData.sale_price - updatedData.discountAmount;
            // Update the row with the new data
            updateRow(row, updatedData);
            // Recalculate totals for all rows
            calculateTotals();
        });


        // On row remove
        function pur_table_remove(index) {
            $('tr.total-row').eq(index).remove();
            calculateTotals();
        }

        function singlecartdata(response) {
            // Initialize variables for table rows and cart check
            var total_row = $('#pur_item_table tbody tr').length;
            var isAlreadyInCart = false;

            var product_id = response.product_id;
            var product_name = response.product_name;
            var sale_price = response.sale_price;
            var discountAmount = response.discountAmount || 0;
            var available_qty = response.stock;
            var final_sale_price = parseFloat(sale_price);

            if (available_qty == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Not Available Stock.',
                    icon: "error"
                });
                return false;
            }
            // Iterate through table rows to check for existing products
            $('#pur_item_table tbody tr').each(function() {

                var tbl_product_id = $(this).find('.product_id').eq(0).val();
                // var check_color = $(this).find('.color_id').eq(0).val();


                if (tbl_product_id == product_id) {
                    if (!isAlreadyInCart) {

                        isAlreadyInCart = true;
                        const rowData = getRowData(this);
                        let totalQuantity = rowData.quantity + 1 || 0;

                        if (available_qty < totalQuantity) {
                            Swal.fire({
                                title: "Sorry!",
                                text: 'Not Available Stock.',
                                icon: "error"
                            });
                            return false;
                        }

                        let totalDiscount = discountAmount * totalQuantity;
                        let totalAmount = final_sale_price * totalQuantity;

                        $(this).find('.quantity').val(totalQuantity);
                        $(this).find('td').eq(3).val(totalDiscount.toFixed(4));
                        $(this).find('td').eq(5).text(totalAmount.toFixed(4));

                    }

                }


            });


            // Add new row if product is not already in the cart
            if (!isAlreadyInCart) {
                var quantity = 1;

                var total_amount = quantity * sale_price;
                var newRow = `
                <tr class="total-row">
                    <td class="d-grid g-2 align-items-center">
                        <input type='hidden' class='product_id' value='${product_id}' />
                        <div>${product_name}</div>
                        <div><strong></strong></div>
                        <div><strong>In Stock</strong>: <span class='available_qty'>${available_qty}</span></div>
                    </td>
                    <td><input type="number" step="any" class='form-control quantity' value='${quantity}' name="quantity" /></td>
                    <td><input class='form-control' value='${final_sale_price}' name="sale_price" /></td>
                    <td><input class='form-control discount_amount' value=' ${discountAmount}' name="discount_amount" /></td>
                    <td class='d-none'>0</td>
                    <td>${total_amount.toFixed(4)}</td>
                    <td>
                        <a style="line-height:15px!important;background:#f00;"
                        onclick="pur_table_remove($(this).closest('tr').index());"
                        class="btn btn-danger btn-sm text-white">Remove</a>
                    </td>
                </tr>`;
                $('#pur_item_table tbody').append(newRow);
            }
            calculateTotals();
            $('.barcode_search').val('');
            $(".barcode_search").focus();

        }

        function locationreload(event) {
            event.preventDefault();
            window.location.reload(true);
        }
    </script>

    <script>
        $(".bill_create").click(function(e) {
            e.preventDefault();

            var staff_id = $("[name=staff_id] :selected").val();
            var area_id = $("[name=area_id] :selected").val();
            var sale_id = $("[name=sale_id]").val();
            var grand_total = parseFloat($("#total_amount").text());
            var remarks = $("[name=remarks]").val();
            var sale_date = $("[name=sale_date]").val();
            var invoice = $("[name=invoice]").val();
            var discount_amount = $("[name=discount_amount]").val();
            var collection_method = $("[name=collection_method] :selected").val();
            var collection_amount = $("[name=collection_amount]").val();
            var total_campaign_discount = $("[name=total_campaign_discount]").val();
            var due_amount = $("[name=due_amount]").val();

            if (grand_total == undefined || grand_total == null || grand_total == NaN || grand_total == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Add Proudct In Cart First.',
                    icon: "error"
                });
                return false;
            }

            if (invoice == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Input Invoice First.',
                    icon: "error"
                });
                return false;
            }
            if (sale_date == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Date First.',
                    icon: "error"
                });
                return false;
            }
            if (staff_id == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Staff First.',
                    icon: "error"
                });
                return false;
            }
            if (area_id == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Area First.',
                    icon: "error"
                });
                return false;
            }
            if (collection_amount > 0) {
                if (collection_method == "") {
                    Swal.fire({
                        title: "Sorry!",
                        text: 'Select Collection Method First.',
                        icon: "error"
                    });
                    return false;
                }
            }
            if (due_amount != 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Due amount not 0.',
                    icon: "error"
                });
                return false;
            }

            var total_row = $('#pur_item_table tbody tr').length; // Update the selector to target tbody rows
            var arr = [];
            for (var i = 0; i < total_row; i++) {
                var row = $('#pur_item_table tbody tr:eq(' + i + ')'); // Update the selector to target tbody rows
                var val_arr = [];
                var productId = row.find('.product_id').eq(0).val();
                var productPrice = parseFloat(row.find('input[name="sale_price"]').val()) || 0;
                var boxquantity = parseFloat(row.find('td:eq(10) .return_box_qty').val()) || 0;
                var quantity = parseFloat(row.find('td:eq(11) .return_single_qty').val()) || 0;
                var freequantity = parseFloat(row.find('td:eq(13) .return_free_qty').val()) || 0;
                var damagerate = parseFloat(row.find('td:eq(14) .damage_price').val()) || 0;
                var damageqty = parseFloat(row.find('td:eq(15) .damage_qty').val()) || 0;

                val_arr.push(productId, productPrice, boxquantity, quantity, freequantity, damagerate, damageqty);
                arr.push(val_arr);
            }

            var json = JSON.stringify(arr);

            var due = [];
            $('.staff').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.due_staff_id').val();
                var staffDueAmount = $(this).find('.staff_due_amounts').val();

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    due.push(val_due);
                }
            });
            var due_list = JSON.stringify(due);

            var customer_due = [];
            $('.customer').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.due_customer_id').val();
                var staffDueAmount = $(this).find('.customer_due_amounts').val();

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    customer_due.push(val_due);
                }
            });
            var customer_due_list = JSON.stringify(customer_due);

            var expenses = [];
            $('.expense').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.expense_id').val();
                var staffDueAmount = $(this).find('.expense_amounts').val();

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    expenses.push(val_due);
                }
            });
            var expense_list = JSON.stringify(expenses);

            if (arr.length == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Product.',
                    type: "error"
                });
                return false;
            }


            $(".bill_create").prop("disabled", true);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ route('sale.finalstore') }}",
                'type': 'post',
                'dataType': 'json',
                data: {
                    sale_id: sale_id,
                    staff_id: staff_id,
                    area_id: area_id,
                    invoice: invoice,
                    grand_total: grand_total,
                    invoice_product: json,
                    due_list: due_list,
                    expense_list: expense_list,
                    customer_due_list: customer_due_list,
                    remarks: remarks,
                    sale_date: sale_date,
                    collection_amount: collection_amount,
                    collection_method: collection_method,
                    discount_amount: discount_amount,
                    total_campaign_discount: total_campaign_discount,
                },
                success: function(data) {
                    $(".bill_create").prop("disabled", false);

                    console.log(data);


                    if (data.status == "success") {
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Sale Final Submit Successfully Completed`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(() => {
                            var url = "{{ route('sale.show', ['sale' => ':id']) }}"
                                .replace(':id', data.sale_id);
                            window.open(url, '_blank');
                            var redirect_link = "{{ URL::to('sale') }}";
                            location.href = redirect_link;
                        }, 3000);
                        return false
                    } else {
                        Swal.fire({
                            title: "Sorry !",
                            text: `${data.message}`,
                            type: "error"
                        });
                        return false
                    }

                },
                error: function(response) {
                    $.each(response.responseJSON.errors, function(field_name, error) {

                        $(document).find('[name=' + field_name + ']').after(
                            '<span class="text-strong textdanger">' + error + '</span>')
                    })
                }
            });

        })
    </script>

    <script>
        $('document').ready(function() {
            $(".select2_demo").select2({

            });
        })


        $("#addCustomer").submit(function(e) {
            e.preventDefault();

            let myForm = document.getElementById('addCustomer');
            let formData = new FormData(myForm);

            $("#customer_submit").prop('disabled', true);

            $.ajax({
                'url': "{{ route('customer.store') }}",
                'data': formData,
                'processData': false, // prevent jQuery from automatically transforming the data into a query string.
                'contentType': false,
                'type': 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    $("#customer_submit").prop('disabled', false);
                    if (data.success) {

                        $("#addCustomers").modal('hide');
                        $('#addCustomer')[0].reset(); // Resetting the form

                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Customer Successfully Added`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        // Add "Select an option" prompt
                        const selectOption = document.createElement('option');
                        selectOption.value = "";
                        selectOption.textContent = "Select an option";
                        document.getElementById('customer').appendChild(selectOption);
                        data.customers.forEach(customer => {
                            const option = document.createElement('option');
                            option.value = customer.id;
                            option.textContent = customer.full_name + ' - ' + customer.mobile;
                            document.getElementById('customer').appendChild(option);
                        });

                        $("[name=available_point]").val(data.total_point);
                        $("#customer").val(data.customer_id);
                        $("#customer").trigger("change");

                    } else {
                        Swal.fire({
                            title: "Sorry !",
                            text: `Somting Went Wrong`,
                            icon: "error"
                        });
                        return false
                    }
                },
                error: function(response) {
                    $("#customer_submit").prop('disabled', false);
                    $.each(response.responseJSON.errors, function(field_name, error) {

                        Swal.fire({
                            title: "Sorry !",
                            text: `${error}`,
                            icon: "error"
                        });

                    })
                }
            })

        })
    </script>

    <script>
        $("#showroom").select2({
            placeholder: "Select Showroom",
        });
        $("#customer").select2({
            placeholder: "Select Customer",
        });
        $("#brand").select2({
            placeholder: "Select Brand",
        });

        function addField() {

            const collectionAmounts = document.querySelectorAll('.collection_amount');

            // Check if any collection_amount fields are empty
            for (let i = 0; i < collectionAmounts.length; i++) {
                if (collectionAmounts[i].value === '') {
                    Swal.fire({
                        title: "Sorry !",
                        text: `Please fill in all the Amount fields before adding a new one.`,
                        icon: "error"
                    });
                    return false
                    return; // Stop execution if any field is empty
                }
            }


            const container = document.querySelector('#field_container');

            const field = document.createElement('div');
            field.setAttribute('class', 'd-flex flex-column flex-md-row align-items-md-center');
            field.style.gap = '12px';
            field.innerHTML = `<div class="d-flex align-items-md-center flex-column flex-md-row bank-data-info"
                                    style="flex-grow: 1; gap: 12px;">
                                    <div class="form-group mb-md-4 w-100">
                                        <label style="text-wrap: nowrap;">Payment Method</label>
                                        <select class="form-control bank_type" id="bank_type" name="bank_type" required>
                                            <option value="">Select an option</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                            <option value="Mobile Bank">Mobile Bank</option>
                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Account</label>
                                        <select class="form-control bank_id select2_demo" id="bank_id" name="bank_id" required>
                                            <option value="">Select an option</option>
                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Reference No</label>
                                        <input class="form-control main_referance_no" type="text" name="referance_no" >
                                    </div>
                                    <div class="form-group mb-md-4 w-100">
                                        <label>Amount</label>
                                        <input class="form-control collection_amount" type="number" step="any"
                                            name="collection_amount[]" required>
                                    </div>
                                </div>
                                <button class="btn btn-danger mt-1 remove" onclick="removeField(this)">
                                    <i class="ft-trash"></i>
                                </button>
                                <button class="btn btn-success mt-1" onclick="addField()">
                                    <i class="ft-plus"></i>
                                </button>
        `;
            container.appendChild(field);

            // Re-initialize select2 for the newly added select element
            $('.select2_demo').select2();

            disableBtn();
        }


        // function disableBtn() {
        //     const container = document.querySelector('#field_container');
        //     const fieldLength = Array.from(container.children).length;

        //     if (fieldLength === 0) {
        //         addField();
        //         return;
        //     };

        //     const firstChild = container.firstElementChild;

        //     if (fieldLength === 1) {
        //         firstChild.querySelector('button.remove').setAttribute('disabled', true)
        //         return;
        //     }

        //     firstChild.querySelector('button.remove').removeAttribute('disabled')
        // }

        // function removeField(btn) {
        //     const element = btn.parentNode;
        //     const fieldLength = Array.from(element.parentNode.children).length;

        //     if (1 < fieldLength) {
        //         element.parentNode.removeChild(element);
        //         if (fieldLength === 2) {
        //             disableBtn()
        //         }
        //     }

        //     calculateTotals();
        // }

        // disableBtn()
    </script>
@endsection
