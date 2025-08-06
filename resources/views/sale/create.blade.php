@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">

            <div class="col-12 col-lg-12 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Create Sale</h5>
                        <a href="{{ route('sale.index') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('sale.store') }}" style="margin-top: -20px;">
                        @csrf
                            <div class="row">
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label >Invoice No <span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control" name="invoice"
                                            value="INV-{{ time() }}" />
                                    </div>
                                </div>

                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Sale Date<span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control datetimepicker_5" id="sale_date"
                                            name="sale_date" value="{{ date('d-m-Y') }}" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <label>Select Branch<span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="branch_id" name="branch_id" required>
                                            <option value="">Select an option</option>
                                            @foreach ($all_branch as $branch)
                                                <option value="{{ $branch->id }}"
                                                    {{ Auth::user()->branch_id == $branch->id ? 'selected' : '' }}>
                                                    {{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">DSR Name<span style="color: red;">*</span></label>
                                        </div>
                                        <select class="form-control select2_demo" id="dsr_id" name="dsr_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_dsr as $key => $staff)
                                                <option value="{{ $staff->id }}"
                                                    {{ $staff->id == old('staff_id') ? 'selected' : '' }}>
                                                    {{ $staff->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Delivery Man Name<span style="color: red;">*</span></label>
                                        </div>
                                        <select class="form-control select2_demo" id="delivery_id" name="delivery_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_delivery as $key => $delivery)
                                                <option value="{{ $delivery->id }}"
                                                    {{ $delivery->id == old('staff_id') ? 'selected' : '' }}>
                                                    {{ $staff->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Route Name<span style="color: red;">*</span></label>
                                        </div>
                                        <select class="form-control select2_demo" id="area_id" name="area_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_area as $key => $area)
                                                <option value="{{ $area->id }}"
                                                    {{ $area->id == old('area_id') ? 'selected' : '' }}>
                                                    {{ $area->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @foreach ($all_category as $index => $category)
                                    <div class="col-12 col-md-4 col-lg-4">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >{{$category->name}} Sale Value <span style="color: red;">*</span></label>
                                            </div>
                                            <input type="number" step="any" class="form-control" name="sale_value_{{$index+1}}" value="" required/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >{{$category->name}} Sale Return Value </label>
                                            </div>
                                            <input type="number" step="any" class="form-control" name="sale_return_{{$index+1}}" value="" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >{{$category->name}} Damage Value</label>
                                            </div>
                                            <input type="number" step="any" class="form-control" name="damage_{{$index+1}}" value="" />
                                        </div>
                                    </div>
                                    
                                @endforeach
                                <div class="col-12 col-md-4 col-lg-4">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >Total Sale Value </label>
                                            </div>
                                            <input type="text" class="form-control" name="total_amount" value="" readonly/>
                                        </div>
                                    </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >Total Sale Return Value </label>
                                            </div>
                                            <input type="text" class="form-control" name="total_sale_return_amount" value="" readonly/>
                                        </div>
                                    </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label >Total Damage Value </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_sale_return_amount" value="" readonly/>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label >Select Staff</label>
                                        </div>
                                        <select class="form-control select2_demo select_due_staff_id" name="select_due_staff_id"
                                        id="select_due_staff_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_staff as $key => $staff)
                                                <option value="{{ $staff->id }}">
                                                    {{ $staff->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label >Select Expense</label>
                                        </div>
                                        <select class="form-control select2_demo select_expense_id" name="select_expense_id"
                                        id="select_expense_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_expense as $key => $expense)
                                                <option value="{{ $expense->id }}">
                                                    {{ $expense->category_name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label >Select Expense Refund</label>
                                        </div>
                                        <select class="form-control select2_demo select_expense_refund_id" name="select_expense_refund_id"
                                        id="select_expense_refund_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_staff as $key => $staff)
                                                <option value="{{ $staff->id }}">
                                                    {{ $staff->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4 m-0" id="staff_due_ids" ></div>
                                <div class="col-12 col-md-4 col-lg-4 m-0" id="expense_ids" ></div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-4 col-lg-4">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >Total Staff Due </label>
                                            </div>
                                            <input type="text" class="form-control" name="total_staff_due" value="" readonly/>
                                        </div>
                                    </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >Total Expense Amount </label>
                                            </div>
                                            <input type="text" class="form-control" name="total_expense_amount" value="" readonly/>
                                        </div>
                                    </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label >Total Expense Refund </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_expense_refund_amount" value="" readonly/>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4" id="customer_list">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label >Select Customer's</label>
                                        </div>
                                        <select class="form-control select2_demo select_expense_refund_id" name="select_customer_id"
                                        id="select_customer_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($customers as $key => $customer)
                                                <option value="{{ $customer->id }}">
                                                    {{ $customer->full_name }} => {{ $customer->mobile }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12" id="field_container">
                                <div class="d-flex flex-column flex-md-row align-items-md-center" style=" gap: 12px;">
                                    <div class="d-flex align-items-md-center flex-column flex-md-row bank-data-info"
                                        style="flex-grow: 1; gap: 12px;">
                                        <div class="form-group mb-md-4 w-100">
                                            <label style="text-wrap: nowrap;">Payment Method</label>
                                            <select class="form-control bank_type" id="bank_type" name="bank_type"
                                                required>
                                                <option value="">Select an option</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Bank">Bank</option>
                                                <option value="Mobile Bank">Mobile Bank</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                        <div class="form-group referance_no d-none mb-md-4 w-100">
                                            <label>Account</label>
                                            <select class="form-control select2_demo bank_id" id="bank_id"
                                                name="bank_id[]" required>
                                                <option value="">Select an option</option>

                                            </select>
                                        </div>
                                        <div class="form-group referance_no d-none mb-md-4 w-100">
                                            <label>Reference No</label>
                                            <input class="form-control main_referance_no" type="text"
                                                name="referance_no[]">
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
                            
                            </div>
                            <div class="col-12 col-md-3 col-lg-3">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >Total Customer Due </label>
                                            </div>
                                            <input type="text" class="form-control" name="total_customer_due" value="" readonly/>
                                        </div>
                                    </div>
                                <div class="col-12 col-md-3 col-lg-3">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >Total Collection </label>
                                            </div>
                                            <input type="text" class="form-control" name="total_collection" value="" readonly/>
                                        </div>
                                    </div>
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label >Discount </label>
                                        </div>
                                        <input type="text" class="form-control" name="discount_amount" value="" readonly/>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label >Due Amount </label>
                                        </div>
                                        <input type="text" class="form-control" name="due_amount" value="" readonly/>
                                    </div>
                                </div>

                            

                            <div class="col-12">


                                <div class="form-group">
                                    <label>Notes</label>
                                    <textarea name="remarks" class="form-control"></textarea>
                                </div>

                            </div>
                        </div>

                    </div>
                    </form>

                    <div class="row m-4">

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
        $(function() {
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
                    const newRow = `<div class="col-12 p-0 remove_staff">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >${staff_name} Due</label>
                                            </div>
                                            <input type="hidden" class="due_staff_id" name="due_staff_id"
                                            value="${due_staff_id}">
                                            <div class="d-flex gap-3">
                                            <input type="number" step="any" class="form-control" name="staff_due_amounts" value="" required />
                                            <button type="button" class="btn btn-danger btn-sm remove-staff">X</button>
                                            </div>
                                        </div>
                                    </div>`;

                   

                    // Append the new row to the table
                    $('#staff_due_ids').append(newRow);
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
                    const newRow = `<div class="col-12 p-0 remove_expense">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >${staff_name} Amount</label>
                                            </div>
                                            <input type="hidden" class="expense_id" name="expense_id"
                                            value="${due_staff_id}">
                                            <div class="d-flex gap-3">
                                            <input required type="number" step="any" class="form-control" name="expense_amounts" value="" />
                                            <button type="button" class="btn btn-danger btn-sm remove-expense">X</button>
                                            </div>
                                        </div>
                                    </div>`;

                   

                    // Append the new row to the table
                    $('#expense_ids').append(newRow);
                }

            })
            
        });
        $(document).ready(function () {
            $("#select_customer_id").change(function (e) {
                e.preventDefault();

                var due_staff_id = $("#select_customer_id :selected").val();
                var staff_name = $("#select_customer_id :selected").text();
                var productExists = false;

                $('.customer_id').each(function () {
                    var existingProductId = $(this).val();
                    if (existingProductId == due_staff_id) {
                        productExists = true;
                        return false;
                    }
                });

                if (productExists) {
                    toastr.warning('Customer already exists in the list.', {
                        positionClass: 'toast-bottom-full-width'
                    });
                    return;
                }

                if (due_staff_id) {
                    const newRow = `<div class="col-12 col-md-4 col-lg-4 remove_customer">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label>${staff_name} Due</label>
                                            </div>
                                            <input type="hidden" class="customer_id" name="customer_id[]" value="${due_staff_id}">
                                            <div class="d-flex gap-3">
                                                <input required type="number" step="any" class="form-control" name="customer_due_amounts[]" value="" />
                                                <button type="button" class="btn btn-danger btn-sm remove-customer">X</button>
                                            </div>
                                        </div>
                                    </div>`;

                    $('#customer_list').after(newRow);
                }
            });
        });

        $(document).on('click', '.remove-expense', function() {
            $(this).closest('div.remove_expense').remove();
        });
        $(document).on('click', '.remove-staff', function() {
            $(this).closest('div.remove_staff').remove();
        });
        $(document).on('click', '.remove-customer', function() {
            $(this).closest('div.remove_customer').remove();
        });
        // Discount Calculation
        // Discount Calculation
        function calculateDiscount() {
            let totalQty = 0;
            let totalFreeQty = 0;
            let totalAmount = 0;

            $('#sale_item_table tbody tr').each(function() {
                const row = $(this);
                const product_id = row.find('.product_id').val();
                const boxQty = parseFloat(row.find('input[name="box_qty[]"]').val()) || 0;
                const singleQty = parseFloat(row.find('input[name="single_qty[]"]').val()) || 0;
                const boxSize = parseFloat(row.find('td:eq(3)').text()) || 0;
                const salePrice = parseFloat(row.find('input[name="sale_price[]"]').val()) || 0;
                const campaign_dis = parseFloat(row.find('input[name="campaign_dis[]"]').val()) || 0;
                const free_quantity = parseFloat(row.find('input[name="free_quantity[]"]').val()) || 0;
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

            const totalQuantity = (updatedData.boxQty * updatedData.boxSize) + updatedData.singleQty;
            var sale_price = updatedData.sale_price;
            var campaign_dis = parseFloat(updatedData.campaign_dis) ?? 0;
            var total_sale_price = totalQuantity * (sale_price - campaign_dis);

            $row.find('input[name="total_qty[]"]').val(totalQuantity);
            $row.find('input[name="total_amount[]"]').val(total_sale_price.toFixed(2));
        }

        function afterrequest(row) {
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
                        row.find('input[name="discount"]').val(0);
                    } else if (response.type === 'amount') {
                        campaignDis = parseFloat(response.discount_value) || 0;
                        row.find('input[name="discount"]').val(campaignDis);
                        row.find('input[name="free_qty"]').val(0);
                        rowTotal -= campaignDis;
                    } else {
                        row.find('input[name="discount"]').val(0);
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
        $(document).on('change', '.bank_type', function(e) {
            e.preventDefault();

            var $currentRow = $(this).closest('.d-flex');
            var bank_type = $(this).val();
            var branch_id = $('#branch_id').val();

            if (bank_type != "") {
                $currentRow.find(".referance_no").removeClass("d-none");
            } else {
                $currentRow.find(".referance_no").addClass("d-none");
            }

            // Perform the AJAX request to get accounts based on the selected bank type
            $.ajax({
                url: "{{ route('getbanktypewisebank') }}",
                type: 'GET',
                dataType: 'json',
                data: {
                    bank_type: bank_type,
                    branch_id: branch_id,
                },
                success: function(response) {
                    var $bankIdField = $currentRow.find('.bank_id');

                    $bankIdField.empty();
                    $bankIdField.append(`<option value="">Select ${bank_type}</option>`);
                    $.each(response, function(index, item) {
                        $bankIdField.append('<option value="' + item.id + '">' + item
                            .bank_name + ' (' + item.account_number + ')</option>');
                    });
                }
            });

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
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Account</label>
                                        <select class="form-control bank_id select2_demo" id="bank_id" name="bank_id[]" required>
                                            <option value="">Select an option</option>
                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Reference No</label>
                                        <input class="form-control main_referance_no" type="text" name="referance_no[]" >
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
                discountAmount: parseFloat($row.find('td').eq(5).text()),
                total_amount: parseFloat($row.find('td').eq(9).text()) || 0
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
            $row.find('td').eq(9).text(total_sale_price.toFixed(4));

        }

        function calculateTotals() {
            let totalQuantity = 0;
            let totalBoxQuantity = 0;
            let totalDiscount = 0;
            let totalAmount = 0;
            let total_item = 0;
            let totalFree = 0;
            let totalsaleQty = 0;
            $('tr.total-row').each(function() {
                total_item += 1;
                const rowData = getRowData(this);
                totalQuantity += rowData.quantity || 0;
                totalBoxQuantity += rowData.box_quantity || 0;
                totalDiscount += rowData.discountAmount || 0;
                totalAmount += rowData.total_amount || 0;
                totalFree += rowData.free_qty || 0;
                sale_price = rowData.sale_price || 0;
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
            $('#total_quantity').text(totalQuantity);
            $('#total_box_quantity').text(totalBoxQuantity);
            $('#total_free_quantity').text(totalFree);
            $('#grand_total_qty').text(totalsaleQty);
            $('#total_discount').text(totalDiscount.toFixed(4));
            $('#total_amount').text(totalDiscount.toFixed(2));
            var items = `${total_item} ( ${totalQuantity} )`;
            var order_total_discount = discount;

            // Footer update
            $("#item").text(items);
            $('#total_amount').text(totalAmount.toFixed(4));
            $('#total_sub_amount').text(totalAmount.toFixed(4));
            $('#order_total_tax').text(tax_amount.toFixed(4));
            $('#order_total_discount').text(order_total_discount.toFixed(4));
            $('#shipping_total_cost').text(shipping_cost.toFixed(4));
            $('#grand_total').text(grandTotalAmount.toFixed(4));
            $('#net_total').val(grandTotalAmount.toFixed(4));
            $('#paid_amount').val(total_collection_amount.toFixed(4));
            $('#due_amount').val(dueAmount.toFixed(4));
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
            var area_id = $("[name=area_id] :selected").val();;
            var grand_total = parseFloat($("#total_amount").text());
            var remarks = $("[name=remarks]").val();
            var sale_date = $("[name=sale_date]").val();
            var invoice = $("[name=invoice]").val();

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
                var campaign_dis = parseFloat(row.find('input[name="discount"]').val()) || 0;

                val_arr.push(productId, productPrice, boxquantity, quantity, freequantity, totalPrice,
                    campaign_dis);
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


            // $(".bill_create").prop("disabled", true);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ route('sale.store') }}",
                'type': 'post',
                'dataType': 'json',
                data: {
                    staff_id: staff_id,
                    area_id: area_id,
                    invoice: invoice,
                    grand_total: grand_total,
                    invoice_product: json,
                    remarks: remarks,
                    sale_date: sale_date,
                },
                success: function(data) {
                    // $(".bill_create").prop("disabled", false);

                    if (data.status == "success") {
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Sale invoice create successfully`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(() => {
                            var url = "{{ route('sale.show', ['sale' => ':id']) }}"
                                .replace(':id', data.sale_id);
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
    </script>
@endsection
