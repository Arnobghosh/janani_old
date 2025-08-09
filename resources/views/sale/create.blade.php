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
                                            <label>Invoice No <span style="color: red;">*</span></label>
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
                                            <label for="sale_date">Delivery Man Name<span
                                                    style="color: red;">*</span></label>
                                        </div>
                                        <select class="form-control select2_demo" id="delivery_id" name="delivery_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_delivery as $key => $delivery)
                                                <option value="{{ $delivery->id }}"
                                                    {{ $delivery->id == old('staff_id') ? 'selected' : '' }}>
                                                    {{ $delivery->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Area Name<span style="color: red;">*</span></label>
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
                                                <label>{{ $category->name }} Sale Value <span
                                                        style="color: red;">*</span></label>
                                            </div>
                                            <input type="number" step="any" class="form-control"
                                                name="sale_value_{{ $index + 1 }}" value="" required />
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label>{{ $category->name }} Sale Return Value </label>
                                            </div>
                                            <input type="number" step="any" class="form-control"
                                                name="sale_return_{{ $index + 1 }}" value="" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label>{{ $category->name }} Damage Value</label>
                                            </div>
                                            <input type="number" step="any" class="form-control"
                                                name="damage_{{ $index + 1 }}" value="" />
                                        </div>
                                    </div>
                                @endforeach
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Total Sale Value </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_amount" value=""
                                            readonly />
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Total Sale Return Value </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_sale_return_amount"
                                            value="" readonly />
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Total Damage Value </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_damage_amount"
                                            value="" readonly />
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Select Staff</label>
                                        </div>
                                        <select class="form-control select2_demo select_due_staff_id"
                                            name="select_due_staff_id" id="select_due_staff_id">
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
                                            <label>Select Expense</label>
                                        </div>
                                        <select class="form-control select2_demo select_expense_id"
                                            name="select_expense_id" id="select_expense_id">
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
                                            <label>Select Expense Refund</label>
                                        </div>
                                        <select class="form-control select2_demo select_expense_refund_id"
                                            name="select_expense_refund_id" id="select_expense_refund_id">
                                            <option value="">Select an Option</option>
                                            @foreach ($all_refund_expense as $key => $refund)
                                                <option value="{{ $refund->id }}">
                                                    {{ $refund->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4 m-0" id="staff_due_ids"></div>
                                <div class="col-12 col-md-4 col-lg-4 m-0" id="expense_ids"></div>
                                <div class="col-12 col-md-4 col-lg-4 m-0" id="refund_expense_ids"></div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Total Staff Due </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_staff_due" value=""
                                            readonly />
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Total Expense Amount </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_expense_amount"
                                            value="" readonly />
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Total Expense Refund </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_expense_refund_amount"
                                            value="" readonly />
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4" id="customer_list">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Select Customer's</label>
                                        </div>
                                        <select class="form-control select2_demo select_customer_id"
                                            name="select_customer_id" id="select_customer_id">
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
                                                <input class="form-control collection_amount" type="number"
                                                    step="any" name="collection_amount[]" required>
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
                                            <label>Total Customer Due </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_customer_due"
                                            value="" readonly />
                                    </div>
                                </div>
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Total Collection </label>
                                        </div>
                                        <input type="text" class="form-control" name="total_collection"
                                            value="" readonly />
                                    </div>
                                </div>
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Discount </label>
                                        </div>
                                        <input type="text" class="form-control" name="discount_amount"
                                            value="" />
                                    </div>
                                </div>
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label>Due Amount </label>
                                        </div>
                                        <input type="text" class="form-control" name="due_amount" value=""
                                            readonly />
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
                                            <input type="number" step="any" class="form-control staff_due_amounts" name="staff_due_amounts" value="" required />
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
                                            <input required type="number" step="any" class="form-control expense_amounts" name="expense_amounts" value="" />
                                            <button type="button" class="btn btn-danger btn-sm remove-expense">X</button>
                                            </div>
                                        </div>
                                    </div>`;



                    // Append the new row to the table
                    $('#expense_ids').append(newRow);
                }

            })

            $(".select_expense_refund_id").change(function(e) {
                e.preventDefault();
                var due_staff_id = $(".select_expense_refund_id :selected").val();
                var staff_name = $(".select_expense_refund_id :selected").text();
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
                    const newRow = `<div class="col-12 p-0 remove_refund_expense">
                                        <div class="form-group mb-4">
                                            <div class="w-100 d-flex justify-content-between pr-2">
                                                <label >${staff_name} Amount</label>
                                            </div>
                                            <input type="hidden" class="refund_expense_id" name="refund_expense_id"
                                            value="${due_staff_id}">
                                            <div class="d-flex gap-3">
                                            <input required type="number" step="any" class="form-control refund_expense_amounts" name="refund_expense_amounts" value="" />
                                            <button type="button" class="btn btn-danger btn-sm remove-refund-expense">X</button>
                                            </div>
                                        </div>
                                    </div>`;



                    // Append the new row to the table
                    $('#refund_expense_ids').append(newRow);
                }

            })

        });
        $(document).ready(function() {
            $("#select_customer_id").change(function(e) {
                e.preventDefault();

                var due_staff_id = $("#select_customer_id :selected").val();
                var staff_name = $("#select_customer_id :selected").text();
                var productExists = false;

                $('.customer_id').each(function() {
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
                                            <input type="hidden" class="customer_id" name="customer_id" value="${due_staff_id}">
                                            <div class="d-flex gap-3">
                                                <input required type="number" step="any" class="form-control customer_due_amounts" name="customer_due_amounts" value="" />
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
        $(document).on('click', '.remove-refund-expense', function() {
            $(this).closest('div.remove_refund_expense').remove();
        });
        // Discount Calculation
        // Discount Calculation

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
        function calculateTotals() {
            var sale_value = parseFloat($('[name="sale_value_1"]').val()) || 0;
            var sale_value_2 = parseFloat($('[name="sale_value_2"]').val()) || 0;
            var sale_return = parseFloat($('[name="sale_return_1"]').val()) || 0;
            var sale_return_2 = parseFloat($('[name="sale_return_2"]').val()) || 0;
            var damage_value = parseFloat($('[name="damage_1"]').val()) || 0;
            var damage_value_2 = parseFloat($('[name="damage_2"]').val()) || 0;
            var discount_amount = parseFloat($('[name="discount_amount"]').val()) || 0;

            var all_staff_collection = document.querySelectorAll('.staff_due_amounts');
            var total_staff_due_amount = 0;
            all_staff_collection.forEach(element => {
                total_staff_due_amount += parseFloat(element.value) || 0;
            });
            var all_expense = document.querySelectorAll('.expense_amounts');
            var total_expense = 0;
            all_expense.forEach(element => {
                total_expense += parseFloat(element.value) || 0;
            });
            var all_expense_refund = document.querySelectorAll('.refund_expense_amounts');
            var total_expense_refund = 0;
            all_expense_refund.forEach(element => {
                total_expense_refund += parseFloat(element.value) || 0;
            });
            var all_customer_due = document.querySelectorAll('.customer_due_amounts');
            var total_customer_due = 0;
            all_customer_due.forEach(element => {
                total_customer_due += parseFloat(element.value) || 0;
            });
            var all_collection = document.querySelectorAll('.collection_amount');
            var total_collection = 0;
            all_collection.forEach(element => {
                total_collection += parseFloat(element.value) || 0;
            });

            due_amount = (sale_value + sale_value_2) - (sale_return + sale_return_2 + damage_value + damage_value_2 +
                total_staff_due_amount + total_expense + total_expense_refund + total_customer_due + total_collection +
                discount_amount);

            $('[name="total_amount"]').val(sale_value + sale_value_2);
            $('[name="total_sale_return_amount"]').val(sale_return + sale_return_2);
            $('[name="total_damage_amount"]').val(damage_value + damage_value_2);
            $('[name="total_staff_due"]').val(total_staff_due_amount);
            $('[name="total_expense_amount"]').val(total_expense);
            $('[name="total_expense_refund_amount"]').val(total_expense_refund);
            $('[name="total_customer_due"]').val(total_customer_due);
            $('[name="total_collection"]').val(total_collection);
            $('[name="due_amount"]').val(due_amount);
        }

        // On row update
        // On row update
        $(document).on('keyup',
            '.collection_amount,.staff_due_amounts,.expense_amounts,.refund_expense_amounts,.customer_due_amounts, input[name="sale_value_1"],input[name="sale_value_2"],input[name="sale_return_1"],input[name="sale_return_2"],input[name="damage_1"],input[name="damage_2"],input[name="discount_amount"]',
            function() {
                calculateTotals();
            });
    </script>

    <script>
        $(".bill_create").click(function(e) {
            e.preventDefault();
            var branch_id = $("[name=branch_id] :selected").val();
            var area_id = $("[name=area_id] :selected").val();
            var dsr_id = $("[name=dsr_id] :selected").val();
            var delivery_id = $("[name=delivery_id] :selected").val();
            var remarks = $("[name=remarks]").val();
            var sale_date = $("[name=sale_date]").val();
            var invoice = $("[name=invoice]").val();
            var grand_total = $("[name=total_amount]").val();
            var sale_value_1 = $("[name=sale_value_1]").val();
            var sale_value_2 = $("[name=sale_value_2]").val();
            var sale_return_1 = $("[name=sale_return_1]").val();
            var sale_return_2 = $("[name=sale_return_2]").val();
            var damage_1 = $("[name=damage_1]").val();
            var damage_2 = $("[name=damage_2]").val();
            var due_amount = $("[name=due_amount]").val();
            var discount_amount = $("[name=discount_amount]").val();

            if (grand_total == undefined || grand_total == null || grand_total == NaN || grand_total == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Add Sale Value First.',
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
            if (dsr_id == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select DSR First.',
                    icon: "error"
                });
                return false;
            }
            if (delivery_id == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Delivery Man First.',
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
            if (due_amount != 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Due amount not 0.',
                    icon: "error"
                });
                return false;
            }

            var due = [];
            $('.remove_staff').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.due_staff_id').val();
                var staffDueAmount = $(this).find('.staff_due_amounts').val();

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    due.push(val_due);
                }
            });
            var staff_due_list = JSON.stringify(due);

            var expenses = [];
            $('.remove_expense').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.expense_id').val();
                var staffDueAmount = $(this).find('.expense_amounts').val();

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    expenses.push(val_due);
                }
            });
            var expense_list = JSON.stringify(expenses);

            var refund_expenses = [];
            $('.remove_refund_expense').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.refund_expense_id').val();
                var staffDueAmount = $(this).find('.refund_expense_amounts').val();

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    refund_expenses.push(val_due);
                }
            });
            var refund_expense_list = JSON.stringify(refund_expenses);

            var customer_due = [];
            $('.remove_customer').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.customer_id').val();
                var staffDueAmount = $(this).find('.customer_due_amounts').val();

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    customer_due.push(val_due);
                }
            });
            var customer_due_list = JSON.stringify(customer_due);

            var banks_datas = [];
            $('.bank-data-info').each(function(index) {
                var val_arr = [];
                var bankType = $(this).find('.bank_type :selected').val();
                var bankId = $(this).find('.bank_id :selected').val();
                var referanceNo = $(this).find('input[name="referance_no"]').val();
                var collectionAmount = parseFloat($(this).find('input[name="collection_amount[]"]')
                    .val()) || 0;

                if ((bankId == "" || bankId == undefined) && collectionAmount > 0) {
                    Swal.fire({
                        title: "Sorry!",
                        text: 'Please Input all Payment Information',
                        icon: "error"
                    });
                    $(".bill_create").prop("disabled", false);
                    return false;

                }

                val_arr.push(bankId, referanceNo, collectionAmount);
                banks_datas.push(val_arr);
            });
            var collection_list = JSON.stringify(banks_datas);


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
                    area_id: area_id,
                    dsr_id: dsr_id,
                    delivery_id: delivery_id,
                    remarks: remarks,
                    sale_date: sale_date,
                    invoice: invoice,
                    grand_total: grand_total,
                    sale_value_1: sale_value_1,
                    sale_value_2: sale_value_2,
                    sale_return_1: sale_return_1,
                    sale_return_2: sale_return_2,
                    damage_1: damage_1,
                    damage_2: damage_2,
                    due_amount: due_amount,
                    staff_due_list: staff_due_list,
                    expense_list: expense_list,
                    refund_expense_list: refund_expense_list,
                    customer_due_list: customer_due_list,
                    banks_datas: collection_list,
                    discount_amount: discount_amount,
                    branch_id: branch_id,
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
                            // var url = "{{ route('sale.show', ['sale' => ':id']) }}"
                            //     .replace(':id', data.sale_id);
                            // window.open(url, '_blank');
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
