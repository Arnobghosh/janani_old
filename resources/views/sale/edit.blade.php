@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">

            <div class="col-12 col-lg-12 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Sale Edit</h5>
                        <a href="{{ route('sale.index') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <form id="form-submit">
                            <div class="row">

                                <input type="hidden" name="sale_id" id="sale_id" value="{{ $sale->id }}">
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Invoice No <span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control" name="invoice"
                                            value="{{ $sale->invoice ?? '' }}" />
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Sale Date<span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control datetimepicker_5" id="sale_date"
                                            name="sale_date" value="{{ $sale->sale_date }}" required>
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
                                <div class="col-12 col-md-12 col-lg-12 mt-3">
                                    <div class="form-group mb-4">
                                        <label>Select Product</label>
                                        <select class="form-control select2_demo" id="product_id" name="product_id"
                                            required>
                                            <option value="">Select Product</option>
                                            @foreach ($all_product as $item)
                                                <option value="{{ $item->id }}">{{ $item->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>





                            <div class="col-12 mt-2 p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="pur_item_table">
                                        <thead>
                                            <tr class="bg-primary text-white">
                                                {{-- <th>Sl</th> --}}
                                                <th style="min-width: 200px">Product</th>
                                                <th>Box Size</th>
                                                <th class="d-none">Stock</th>
                                                <th>Price</th>
                                                <th>Discount</th>
                                                <th>Box Qty</th>
                                                <th>Single Qty</th>
                                                <th>Free Qty</th>
                                                <th>Total Qty</th>
                                                <th>Subtotal</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($sale->sale_product as $item)
                                                <tr class="total-row">
                                                    <td class="d-grid g-2 align-items-center">
                                                        <input type='hidden' class='product_id'
                                                            value='{{ $item->product_id }}' />

                                                        <div>{{ $item->product->product_name }}</div>
                                                    </td>
                                                    <td class="d-grid g-2 align-items-center box_size">
                                                        {{ $item->product->box_size }}</td>
                                                    <td class="stock d-none">${available_qty}</td>
                                                    <td><input class='form-control text-right'
                                                            value='{{ $item->sale_price }}' name="sale_price" /></td>
                                                    <td><input class='form-control text-right'
                                                            value='{{ $item->campaign_discount ?? "0" }}' name="campaign_discount" /></td>
                                                    <td><input class='form-control text-right box_quantity'
                                                            value='{{ $item->box_quantity }}' name="box_quantity" /></td>
                                                    <td><input class='form-control text-right quantity'
                                                            value='{{ $item->single_quantity }}' name="quantity" /></td>
                                                    <td><input class='form-control text-right free_qty'
                                                            value='{{ $item->free_quantity }}' name="free_qty" /></td>
                                                    <td class="text-right">
                                                        {{ $item->total_quantity + $item->free_quantity }}</td>
                                                    <td class="text-right d-none">0</td>
                                                    <td class="text-right">{{ $item->sale_price * $item->total_quantity }}
                                                    </td>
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
                                                <th></th>
                                                <th style="text-align: right" id="total_cam_dis">
                                                    {{ $sale->campaign_discount }}</th>
                                                <th class="" style="text-align: right" id="total_box_quantity">
                                                    {{ $sale->total_box_quantity }}</th>
                                                <th style="text-align: right" id="total_quantity">
                                                    {{ $sale->total_quantity }}</th>
                                                <th style="text-align: right" id="total_free_quantity">
                                                    {{ $sale->total_free_quantity }}</th>

                                                <th style="text-align: right" id="grand_total_qty">
                                                    {{ $sale->total_sale_quantity }}</th>
                                                <th style="text-align: right" id="total_amount">{{ $sale->total_amount }}
                                                </th>
                                                <th style="text-align: right">&times;</th>
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>
                            </div>
                            <div class="col-12 mt-3 d-flex flex-column" style="gap: 12px">

                                {{-- <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <div class="d-flex align-items-center" style="gap: 4px">
                                        <span>Staff </span>:
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3">
                                        <select class="form-control select2_demo" id="staff_id" name="staff_id"
                                            style="max-width: 320px !important;text-align: right" required>
                                            <option value="">Select an option</option>
                                            <?php foreach ($all_staff as $key => $staff): ?>
                                            <option value="{{ $staff->id }}"
                                                {{ $staff->id == old('staff_id') ? 'selected' : '' }}>
                                                {{ $staff->name }}
                                            </option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <span>Grand Total :</span>
                                    <input type="number" class="form-control w-100 text-right" placeholder="0.00"
                                        name="grand_total" style="max-width: 320px" style="text-align: right" disabled>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">

                                    <div class="d-flex align-items-center" style="gap: 4px">
                                        <span>Adjustment </span>
                                        <input type="checkbox" class="adjustment_percentage" value="1"
                                            name="adjustment_percentage"> - :
                                    </div>
                                    <input type="number" class="form-control w-100 text-right adjustment_amount"
                                        placeholder="0.00" name="adjustment_amount" style="max-width: 320px"
                                        style="text-align: right">
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <span>Paid Amount :</span>
                                    <input type="number" class="form-control w-100 text-right" placeholder="0.00"
                                        name="paid_amount" style="max-width: 320px" style="text-align: right" readonly>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;display:none">
                                    <span>Due Amount :</span>
                                    <input type="number" class="form-control w-100 text-right" placeholder="0.00"
                                        name="due_amount" style="max-width: 320px" disabled>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Sale date :</span>
                                    <input class="form-control datetimepicker_5" value="{{ date('d-m-Y') }}"
                                        type="text" id="sale_date" name="sale_date" style="max-width: 320px"
                                        placeholder="Select date" required>
                                </div> --}}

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
        // Discount Calculation
             // Discount Calculation
        function calculateDiscount() {
            let totalQty = 0;
            let totalFreeQty = 0;
            let totalAmount = 0;

            $('#sale_item_table tbody tr').each(function() {
                const row           = $(this);
                const product_id    = row.find('.product_id').val();
                const boxQty        = parseFloat(row.find('input[name="box_qty[]"]').val()) || 0;
                const singleQty     = parseFloat(row.find('input[name="single_qty[]"]').val()) || 0;
                const boxSize       = parseFloat(row.find('td:eq(3)').text()) || 0;
                const salePrice     = parseFloat(row.find('input[name="sale_price[]"]').val()) || 0;
                const campaign_dis  = parseFloat(row.find('input[name="campaign_dis[]"]').val()) || 0;
                const free_quantity  = parseFloat(row.find('input[name="free_quantity[]"]').val()) || 0;
                const totalQuantity = (boxQty * boxSize) + singleQty;

                let rowTotal = totalQuantity * salePrice;
                    totalQty += totalQuantity;
                    totalAmount += rowTotal;
                    totalFreeQty += free_quantity;

            });

            $('#total_qty strong').text(totalQty);
            $('#total_fre_qty strong').text(totalFreeQty);
            $('#total_amount strong').text(totalAmount.toFixed(2));
        }

        function getRowData(row) {
            const $row = $(row);
            return {
                boxQty: parseFloat($row.find('input[name="box_qty[]"]').val()) || 0,
                singleQty: parseFloat($row.find('input[name="single_qty[]"]').val()) || 0,
                boxSize: parseFloat($row.find('td:eq(3)').text()) || 0,
                sale_price: parseFloat($row.find('input[name="sale_price[]"]').val()) || 0,
                freeQty: parseFloat($row.find('input[name="free_quantity[]"]').val()) || 0,
                campaign_dis: parseFloat($row.find('input[name="campaign_dis[]"]').val()) || 0,
            };
        }

        function updateRow(row, updatedData) {
            const $row = $(row);

            const totalQuantity  = (updatedData.boxQty * updatedData.boxSize) + updatedData.singleQty;
            var sale_price = updatedData.sale_price;
            var campaign_dis = parseFloat(updatedData.campaign_dis) ?? 0;
            var total_sale_price = totalQuantity * (sale_price - campaign_dis);

            $row.find('input[name="total_qty[]"]').val(totalQuantity);
            $row.find('input[name="total_amount[]"]').val(total_sale_price.toFixed(2));
        }

        function afterrequest(row)
        {
            const updatedData = getRowData(row);
            updateRow(row, updatedData);
            calculateTotals();
        }

        function handleDiscount(input) {
            const row = input.closest('tr');
            const product_id = row.find('.product_id').val();
            const boxQty = parseFloat(row.find('.box_quantity').val()) || 0;
            const singleQty = parseFloat(row.find('.quantity').val()) || 0;
            const boxSize = parseFloat(row.find('.box_size').text()) || 0;
            const salePrice = parseFloat(row.find('input[name="sale_price"]').val()) || 0;
            const totalQuantity = (boxQty * boxSize) + singleQty;

            // console.log(`box qty : ${boxQty}  single_qty : ${singleQty}  box_size : ${boxSize}  salePrice : ${salePrice}  totalQuantity : ${totalQuantity}`);
            $.ajax({
                url: "{{ url('get_product_discount') }}",
                type: 'get',
                async: false,
                data: {
                    product_id: product_id,
                    totalQuantity: totalQuantity,
                },
                success: function(response) {
                    let rowTotal = totalQuantity * salePrice;
                    let campaignDis = 0;
                    let freeQty = 0;

                    if (response.type === 'free') {
                        freeQty = parseFloat(response.free_qty) || 0;
                        row.find('input[name="free_qty"]').val(freeQty);
                        row.find('input[name="campaign_discount"]').val(0);
                    } else if (response.type === 'amount') {
                        campaignDis = parseFloat(response.discount_value) || 0;
                        row.find('input[name="campaign_discount"]').val(campaignDis);
                        row.find('input[name="free_qty"]').val(0);
                        rowTotal -= campaignDis;
                    } else {
                        row.find('input[name="campaign_discount"]').val(0);
                        row.find('input[name="free_qty"]').val(0);
                    }

                    console.log(totalQuantity, rowTotal);


                    row.find('input[name="total_qty[]"]').val(totalQuantity);
                    row.find('input[name="total_amount[]"]').val(rowTotal.toFixed(2));

                    calculateDiscount();
                }
            });
        }

        // Trigger on input change
        let debounceTimer;
         $(document).on('keyup', '.quantity,.box_quantity', function(e) {
            e.preventDefault();

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const row = $(this).closest('tr');
                handleDiscount(row);
            }, 500);

        });

    </script>
    


    <script>
        $(document).ready(function() {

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
                                $(this).find('td').eq(5).val(totalBoxQuantity.toFixed(2));
                                $(this).find('td').eq(9).text(totalAmount.toFixed(2));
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

                                <div>${product_name}</div>
                            </td>
                            <td class="d-grid g-2 align-items-center box_size">${box_size}
                            </td>
                            <td class="stock d-none">${available_qty}</td>
                            <td><input class='form-control text-right' value='${sale_price}' name="sale_price" /></td>
                            <td style="display:none;"><input class='form-control text-right' value='' name="discount" /></td>
                            <td><input class='form-control text-right box_quantity' value='${boxquantity}' name="box_quantity" /></td>
                            <td><input class='form-control text-right quantity' value='${quantity}' name="quantity" /></td>
                            <td><input class='form-control text-right free_qty' value='0' name="free_qty" /></td>
                            <td class="text-right">0</td>
                            <td class="text-right d-none">0</td>
                            <td class="text-right">${total_amount.toFixed(2)}</td>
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
            // $("#company_id").change(function() {
            //     var company_id = $(this).val();
            //     $.ajax({
            //         url: "{{ url('getproductcompanywise') }}",
            //         type: 'GET',
            //         dataType: 'json',
            //         data: {
            //             company_id: company_id,
            //         },
            //         success: function(response) {
            //             $('#product_id').empty();
            //             $('#product_id').append('<option value="">Select an option</option>');
            //             if (response.products && response.products.length > 0) {
            //                 response.products.forEach(function(product) {
            //                     $('#product_id').append(
            //                         `<option value="${product.id}">${product.product_name}</option>`
            //                     );
            //                 });
            //             } else {
            //                 $('#product_id').append(
            //                     '<option value="">No products found</option>');
            //             }
            //         },
            //         error: function(xhr, status, error) {
            //             Swal.fire({
            //                 title: "Sorry!",
            //                 text: 'An error occurred during the request.',
            //                 icon: "error"
            //             });
            //         }
            //     });
            // });
            $("#product_id").change(function() {
                var product_id = $(this).val();
                console.log(product_id);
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
            $("#searchbutton").click(function(e) {
                e.preventDefault(); // Prevent default form submission

                var company = $('#company_id').val(); // Get the company ID value
                if (!company) {
                    alert('Please select a company!');
                    return; // If no company is selected, exit the function early
                }

                $("#loading").show(); // Show loading indicator

                // Setup CSRF token for AJAX requests
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // AJAX Request
                $.ajax({
                    url: "{{ url('/getcompanywiseproduct') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        company_id: company
                    },
                    success: function(data) {
                        $('#pur_item_table tbody').empty();
                        if (data.color_stock_data) {
                            mulitcartupdate(data
                                .color_stock_data); // Make sure this function is defined
                        } else {
                            console.log('No color_stock_data found');
                        }
                    },
                    error: function(response) {
                        $(".text-danger").remove(); // Remove previous error messages

                        if (response.responseJSON && response.responseJSON.errors) {
                            // Display error messages if available
                            $.each(response.responseJSON.errors, function(field_name, error) {
                                $('[name=' + field_name + ']').after(
                                    '<span class="text-danger">' +
                                    error + '</span>');
                            });
                        } else {
                            // Handle other errors that may not contain validation errors
                            console.error('An unexpected error occurred:', response);
                        }
                    },
                    // Always hide the loading indicator, regardless of success or failure
                    complete: function() {
                        $("#loading").hide(); // Hide loading indicator
                    }
                });
            });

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
                sale_price: parseFloat($row.find('input[name="sale_price"]').val()) || 0,
                campaign_discount: parseFloat($row.find('input[name="campaign_discount"]').val()) || 0,
                discountAmount: parseFloat($row.find('td').eq(5).text()),
                total_amount: parseFloat($row.find('td').eq(9).text()) || 0,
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
            // $row.find('td').eq(5).val(updatedData.discountAmount * quantity.toFixed(2));
            $row.find('td').eq(9).text(total_sale_price.toFixed(2));

        }

        function calculateTotals() {
            let totalQuantity = 0;
            let totalBoxQuantity = 0;
            let totalDiscount = 0;
            let totalAmount = 0;
            let total_item = 0;
            let totalFree = 0;
            let totalsaleQty = 0;
            let final_cam_dis = 0;
            $('tr.total-row').each(function() {
                total_item += 1;
                const rowData = getRowData(this);
                totalQuantity += rowData.quantity || 0;
                totalBoxQuantity += rowData.box_quantity || 0;
                totalDiscount += rowData.discountAmount || 0;
                totalAmount += rowData.total_amount || 0;
                totalFree += rowData.free_qty || 0;
                sale_price = rowData.sale_price || 0;
                final_cam_dis += rowData.campaign_discount || 0;
                totalsaleQty += (rowData.box_quantity * rowData.box_size) + rowData.quantity +
                    rowData.free_qty || 0;
                $(this).find('td').eq(8).text(
                    ((rowData.box_quantity * rowData.box_size) + rowData.quantity + rowData.free_qty)
                    .toFixed(2));
                $(this).find('td').eq(10).text(
                    ((rowData.box_quantity * rowData.box_size + rowData.quantity) * sale_price)
                    .toFixed(2));
            });

            // Parse and handle discount-related values
            let discount = parseFloat($("[name=order_discount]").val()) || 0;
            let adjustmentAmount = parseFloat($("[name=adjustment_balance]").val()) || 0;
            let paidAmount = parseFloat($("[name=paid_amount]").val()) || 0;
            let order_tax = parseFloat($("[name=order_tax]").val()) || 0;
            let shipping_cost = parseFloat($("[name=shipping_cost]").val()) || 0;
            let payment_status = $("#payment_status :selected").val();



            var all_collection = document.querySelectorAll('.collection_amount');
            var total_collection_amount = 0;
            all_collection.forEach(element => {
                total_collection_amount += parseFloat(element.value) || 0;
            });


            if (payment_status == 'Due') {
                total_collection_amount = 0;
            }


            var tax_amount = 0;
            if (order_tax > 0) {
                var tax_amount = (totalAmount * order_tax) / 100
            }

            let grandTotalAmount = totalAmount;
            grandTotalAmount -= discount;
            grandTotalAmount += tax_amount + shipping_cost;


            $('[name=grand_total]').val(grandTotalAmount.toFixed(2));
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
            $('#total_quantity').text(totalQuantity);
            $('#total_box_quantity').text(totalBoxQuantity);
            $('#total_free_quantity').text(totalFree);
            $('#grand_total_qty').text(totalsaleQty);
            $('#total_discount').text(totalDiscount.toFixed(2));
            $('#total_amount').text(totalDiscount.toFixed(2));
            var items = `${total_item} ( ${totalQuantity} )`;
            var order_total_discount = discount;

            // Footer update
            $("#item").text(items);
            $('#total_amount').text(totalAmount.toFixed(2));
            $('#total_sub_amount').text(totalAmount.toFixed(2));
            $('#order_total_tax').text(tax_amount.toFixed(2));
            $('#order_total_discount').text(order_total_discount.toFixed(2));
            $('#shipping_total_cost').text(shipping_cost.toFixed(2));
            $('#grand_total').text(grandTotalAmount.toFixed(2));
            $('#net_total').val(grandTotalAmount.toFixed(2));
            $('#paid_amount').val(total_collection_amount.toFixed(2));
            $('#due_amount').val(dueAmount.toFixed(2));
            $('#total_cam_dis').text(final_cam_dis.toFixed(2));
        }

        // On row update
        // On row update
        $(document).on('keyup', '.quantity,.box_quantity,.free_qty, input[name="sale_price"]', function() {
            const row = $(this).closest('tr');
            const updatedData = getRowData(row);

            // Calculate the new total amount based on quantity, sale price, and discount
            updatedData.total_amount = ((updatedData.box_size * updatedData.box_quantity) + updatedData.quantity) *
                (updatedData.sale_price - updatedData
                    .discountAmount);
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
            updatedData.total_amount = updatedData.quantity * updatedData.sale_price - updatedData.discountAmount;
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
                        $(this).find('td').eq(3).val(totalDiscount.toFixed(2));
                        $(this).find('td').eq(5).text(totalAmount.toFixed(2));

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
                    <td>${total_amount.toFixed(2)}</td>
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
            var sale_id = $("[name=sale_id]").val();
            var staff_id = $("[name=staff_id] :selected").val();
            var area_id = $("[name=area_id] :selected").val();;
            var grand_total = parseFloat($("#total_amount").text());
            var remarks = $("[name=remarks]").val();
            var sale_date = $("[name=sale_date]").val();
            var invoice = $("[name=invoice]").val();

            if (grand_total == undefined || grand_total == null || grand_total == NaN) {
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

            var total_row = $('#pur_item_table tbody tr').length; // Update the selector to target tbody rows
            var arr = [];
            for (var i = 0; i < total_row; i++) {
                var row = $('#pur_item_table tbody tr:eq(' + i + ')'); // Update the selector to target tbody rows
                var val_arr = [];
                var productId = row.find('.product_id').eq(0).val();
                var productPrice = parseFloat(row.find('input[name="sale_price"]').val()) || 0;
                var boxquantity = parseFloat(row.find('td:eq(5) .box_quantity').val()) || 0;
                var quantity = parseFloat(row.find('td:eq(6) .quantity').val()) || 0;
                var freequantity = parseFloat(row.find('td:eq(7) .free_qty').val()) || 0;
                var totalPrice = parseFloat(row.find('td:eq(10)').text().trim()) || 0;

                val_arr.push(productId, productPrice, boxquantity, quantity, freequantity, totalPrice);
                arr.push(val_arr);
            }

            var json = JSON.stringify(arr);

            if (arr.length == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Product.',
                    type: "error"
                });
                return false;
            }
            let updateUrl = "{{ route('sale.update', ['sale' => ':id']) }}".replace(':id', sale_id);

            $(".bill_create").prop("disabled", true);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: updateUrl,
                type: 'POST', // Laravel will accept POST with _method override
                dataType: 'json',
                data: {
                    _method: 'PUT', // Laravel method spoofing
                    staff_id: staff_id,
                    area_id: area_id,
                    invoice: invoice,
                    grand_total: grand_total,
                    invoice_product: json,
                    remarks: remarks,
                    sale_date: sale_date,
                },
                success: function(data) {
                    $(".bill_create").prop("disabled", false);

                    if (data.status == "success") {
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Sale invoice create successfully`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(() => {
                            var url = "{{ route('sale.show', ['sale' => ':id']) }}".replace(
                                ':id', data.sale_id);
                            window.open(url, '_blank');
                            location
                                .reload(); // Forces a reload from the server, ignoring the cache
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


        function disableBtn() {
            const container = document.querySelector('#field_container');
            const fieldLength = Array.from(container.children).length;

            if (fieldLength === 0) {
                addField();
                return;
            };

            const firstChild = container.firstElementChild;

            if (fieldLength === 1) {
                firstChild.querySelector('button.remove').setAttribute('disabled', true)
                return;
            }

            firstChild.querySelector('button.remove').removeAttribute('disabled')
        }

        function removeField(btn) {
            const element = btn.parentNode;
            const fieldLength = Array.from(element.parentNode.children).length;

            if (1 < fieldLength) {
                element.parentNode.removeChild(element);
                if (fieldLength === 2) {
                    disableBtn()
                }
            }

            calculateTotals();
        }

        disableBtn()
    </script>
@endsection
