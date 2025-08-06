@extends('admin.masterAdmin')
@section('content')
    <div class="page-content fade-in-up">
        <!-- BEGIN: Page heading-->
        <div class="page-heading">
            <div class="page-breadcrumb">
                <h1 class="page-title">Sale Exchange</h1>
            </div>
        </div>
        <!-- BEGIN: Page content-->
        <div>
            <div class="card">
                <div class="card-body">

                    <div class="row">
                        <div class="col-12">
                            <div class="row">
                                <input type="hidden" name="sale_id" value="{{ $sale->id }}" />
                                <div class="form-group col-md-2 required">
                                    <label for="invoice_no">Invoice No.</label>
                                    <input type="text" class="form-control" name="invoice_no" id="invoice_no"
                                        value="{{ $sale->invoice }}" readonly="" />
                                </div>

                                <div class="form-group col-md-2 required">
                                    <label for="sale_date">Sold Date</label>
                                    <input type="text" class="form-control" name="sale_date" id="sale_date"
                                        value="{{ $sale->sale_date }}" readonly="" />
                                </div>

                                <div class="form-group col-md-3 required d-none">
                                    <label for="return_date">Exchange Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="Pending">Pending</option>
                                        <option value="Approve" selected>Approved</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-2 required">
                                    <label for="customer_name">Customer Name</label>
                                    <input type="text" class="form-control" name="customer_name"
                                        value="{{ $sale->customer->full_name }}" readonly="" />
                                </div>

                                <div class="form-group col-md-2 required d-none">
                                    <label for="tax_amount">Total Tax Amount</label>
                                    <input type="text" class="form-control" name="tax_amount" id="tax_amount"
                                        value="{{ $sale->tax_amount }}" readonly="" />
                                </div>

                                <div class="form-group col-md-2 required">
                                    <label for="customer_name"> Discount</label>
                                    <input type="text" class="form-control" name="total_discount"
                                        value="{{ $sale->total_discount }}" readonly="" />
                                </div>

                                <div class="form-group col-md-2 required d-none">
                                    <label for="point_discount">Point Discount</label>
                                    <input type="text" class="form-control" name="point_discount" id="point_discount"
                                        value="{{ $sale->point_discount }}" readonly="" />
                                </div>

                                <div class="form-group col-md-2 required">
                                    <label for="adjustment_amount">Adjustment Amount
                                        {{ $sale->adjustment_type == 1 ? '( - )' : '( + )' }}</label>
                                    <input type="text" class="form-control" name="adjustment_amount"
                                        id="adjustment_amount" value="{{ $sale->adjustment_amount }}" readonly="" />
                                </div>

                                <div class="form-group col-md-2 required">
                                    <label for="adjustment_amount">Paid Amount </label>
                                    <input type="text" class="form-control" name="collection_amount"
                                        id="collection_amount" value="{{ $sale->collection_amount }}" readonly="" />
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="discount_percentage" value="{{ $sale->discount_percentage }}">
                        <input type="hidden" name="tax_percentage" value="{{ $sale->tax_percentage }}">
                        <input type="hidden" name="adjustment_type" value="{{ $sale->adjustment_type }}">
                        <input type="hidden" name="total_amount" value="{{ $sale->total_amount }}">
                        <input type="hidden" name="adjustment_percentage" value="{{ $sale->adjustment_percentage }}">
                        <input type="hidden" name="sale_id" value="{{ $sale->id }}">

                        <div class="col-12 col-md-6 col-lg-6">
                            <table class="table table-bordered" id="pur_old_item_table">
                                <thead>
                                    <tr>
                                        <th style="min-width: 150px">Name</th>
                                        <th class="text-center">Return Qty</th>
                                        <th class="text-right">Net Unit Price</th>
                                    </tr>
                                </thead>
                                <tbody id="old_data">
                                    @foreach ($sale->sale_product as $products)
                                        @php

                                            $total_return_quantity = DB::table('exchange_products')
                                                ->where('sale_id', $products->sale_id)
                                                ->where('sale_product_id', $products->id)
                                                ->sum('exchange_qty');

                                            $total_sale_return_quantity = DB::table('sale_return_products')
                                                ->where('sale_id', $products->sale_id)
                                                ->where('product_id', $products->id)
                                                ->sum('quantity');

                                            $return_able_qty =
                                                $products->quantity -
                                                ($total_return_quantity + $total_sale_return_quantity);
                                        @endphp
                                        <tr class="old-total-row">
                                            <td style="min-width: 150px">
                                                <input type="hidden" class="old_product_id" name="old_product_id"
                                                    value="{{ $products->product_id }}">
                                                <input type="hidden" name="old_color_id" class="old_color_id"
                                                    value="{{ $products->color_id }}">
                                                <input type="hidden" name="sale_product_id" class="sale_product_id"
                                                    value="{{ $products->id }}">
                                                {{ $products->product->product_name }} -
                                                {{ $products->color ? $products->color->color_name : '' }}

                                                <strong>{{ $products->product->product_code }}</strong>
                                                <br>
                                                <strong>Sold Qty: {{ number_format($products->quantity) }}</strong>
                                                <br>
                                                <strong>Exchange Able Qty: {{ number_format($return_able_qty) }}</strong>

                                                <input type="hidden" name="exchange_able_qty" class="exchange_able_qty"
                                                    value="{{ $return_able_qty }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control return_qty text-center"
                                                    name="return_qty" placeholder="0" />
                                            </td>
                                            <td>
                                                <input type="text" class="net_unit_price form-control text-right"
                                                    name="net_unit_price"
                                                    value="{{ $products->sale_price - $products->unit_discount }}" />
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="col-12 col-md-6 col-lg-6">

                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white" id="basic-addon1">
                                        <i class="fa fa-barcode" aria-hidden="true"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control single_product_search"
                                    placeholder="Proudct Name" aria-label="Username" id="single_product_search"
                                    aria-describedby="basic-addon1">
                            </div>

                            <table class="table table-bordered" id="pur_item_table">
                                <thead>
                                    <tr>
                                        <th style="min-width: 150px">Name</th>
                                        <th class="text-center">Stock Qty</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Net Unit Price</th>
                                        <th class="text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="all_data">
                                </tbody>
                                <tfoot>

                                    <tr>
                                        <td colspan="4" class="text-right"><b>Total</b></td>
                                        <td class="text-right">
                                            <input type="text" id="total_new_amount" class="form-control text-right"
                                                name="total_new_amount" placeholder="0.00" readonly="readonly" />
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="4" class="text-right"><b>Exchange Product Amount</b></td>
                                        <td class="text-right">
                                            <input type="text" id="exchange_product_amount"
                                                class="form-control text-right" name="exchange_product_amount"
                                                placeholder="0.00" readonly="readonly" />
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="4" class="text-right"><b>Net Total</b></td>
                                        <td class="text-right">
                                            <input type="text" id="net_total" class="form-control text-right"
                                                name="net_total" placeholder="0.00" readonly="readonly" />
                                        </td>
                                    </tr>

                                    <tr class="d-none">
                                        <td colspan="4" class="text-right"><b>Delivery Charge</b></td>
                                        <td class="text-right">
                                            <input type="text" id="delivery_charge"
                                                class="form-control text-right delivery_charge" name="delivery_charge"
                                                placeholder="0.00" />
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="4" class="text-right"><b>Grand Total</b></td>
                                        <td class="text-right">
                                            <input type="text" id="grand_total" class="form-control text-right"
                                                name="grand_total" placeholder="0.00" readonly="readonly" />
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="4" class="text-right"><b>Paid Amount</b></td>
                                        <td class="text-right">
                                            <input type="text" id="paid_amount" class="form-control text-right"
                                                name="paid_amount" placeholder="0.00" readonly="readonly" />
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="4" class="text-right"><b>Due Amount</b></td>
                                        <td class="text-right">
                                            <input type="text" id="due_amount" class="form-control text-right"
                                                name="due_amount" placeholder="0.00" readonly="readonly" />
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="4" class="text-right"><b>Payment Status</b></td>
                                        <td class="text-right">
                                            <div class="form-group mb-4">
                                                <select class="form-control" id="payment_status" name="payment_status"
                                                    required>
                                                    <option value="Paid" selected>Paid</option>
                                                    <option value="Partial">Partial</option>
                                                    <option value="Due">Due</option>
                                                </select>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="col-12">

                            <div class="row mt-4">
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
                                                </select>
                                            </div>
                                            <div class="form-group referance_no d-none mb-md-4 w-100">
                                                <label>Account</label>
                                                <select class="form-control select2_demo bank_id" id="bank_id"
                                                    name="bank_id" required>
                                                    <option value="">Select an option</option>

                                                </select>
                                            </div>
                                            <div class="form-group referance_no d-none mb-md-4 w-100">
                                                <label>Reference No</label>
                                                <input class="form-control main_referance_no" type="text"
                                                    name="referance_no">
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


                            </div>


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
        <!-- END: Page content-->
    </div>
@endsection
@section('script')
    <script>
        function getOldRowData(row) {
            const $row = $(row);
            return {
                product_id: $row.find('.old_product_id').val(),
                color_id: $row.find('.old_color_id').val(),
                available_stock: $row.find('.exchange_able_qty').val(),
                quantity: parseFloat($row.find('.return_qty').val()),
                sale_price: parseFloat($row.find('input[name="net_unit_price"]').val()),
            };
        }

        function getRowData(row) {
            const $row = $(row);
            return {
                product_id: $row.find('.product_id').val(),
                color_id: $row.find('.color_id').val(),
                available_stock: $row.find('.available_qty').val(),
                quantity: parseFloat($row.find('.quantity').val()),
                sale_price: parseFloat($row.find('input[name="sale_price"]').val()),
                total_amount: parseFloat($row.find('td').eq(4).text())
            };
        }


        function updateOldRow(row, updatedData) {
            const $row = $(row);
            if (parseFloat(updatedData.quantity) > parseFloat(updatedData.available_stock)) {
                Swal.fire({
                    position: "top-end",
                    icon: "warning",
                    title: `Alert : Quantity exceeds Return able stock`,
                    showConfirmButton: false,
                    timer: 2999
                });

                var quantity = updatedData.available_stock;
                $row.find('.return_qty').val(quantity);
            }

        }


        function calculateTotals() {

            let adjustment_type = parseFloat($("[name=adjustment_type]").val()) || 0;
            let tax_percentage = parseFloat($("[name=tax_percentage]").val()) || 0;
            let tax_amount = parseFloat($("[name=tax_amount]").val()) || 0;
            let adjustment_amount = parseFloat($("[name=adjustment_amount]").val()) || 0;
            let point_discount = parseFloat($("[name=point_discount]").val()) || 0;
            let total_invoice_amount = parseFloat($("[name=total_amount]").val()) || 0;
            let total_discount = parseFloat($("[name=total_discount]").val()) || 0;
            let discount_percentage = parseFloat($("[name=discount_percentage]").val()) || 0;
            let adjustment_percentage = parseFloat($("[name=adjustment_percentage]").val()) || 0;

            let total_final_discount = total_discount + point_discount;
            let final_amount_wthout_discount = total_invoice_amount - total_discount;
            let final_amount_with_tax_amount = (final_amount_wthout_discount + tax_amount) - total_final_discount;
            let chekcing_discount_percentage = (total_discount / total_invoice_amount) * 100;
            let total_bill_amount = total_invoice_amount + tax_amount;


            let totalExchangeAmount = 0;
            $('tr.old-total-row').each(function() {

                const rowData = getOldRowData(this);
                let totalQuantity = rowData.quantity || 0;

                let old_sale_price = rowData.sale_price || 0;
                let totalAmount = old_sale_price * totalQuantity;
                let saleDiscountAmount = Math.round(totalAmount * discount_percentage / 100);
                let amountWithOutDiscount = totalAmount - saleDiscountAmount;

                let saleTaxAmount = 0;
                if (tax_percentage > 0) {
                    saleTaxAmount = totalAmount * tax_percentage / 100;
                }

                let finalSalePriceAmount = (totalAmount - saleDiscountAmount) + saleTaxAmount;

                let saleInvoiceAmount = 0;
                if (adjustment_percentage > 0) {
                    saleInvoiceAmount = (finalSalePriceAmount * adjustment_percentage) / 100;
                }

                let finalSaleAmountWithAdjustment = finalSalePriceAmount;
                if (adjustment_percentage > 0) {
                    if (adjustment_type == 1) {
                        finalSaleAmountWithAdjustment -= saleInvoiceAmount;
                    } else {
                        finalSaleAmountWithAdjustment += saleInvoiceAmount;
                    }
                }
                totalExchangeAmount += Math.round(finalSaleAmountWithAdjustment);
            });


            let newItemAmounts = 0;
            $('tr.total-row').each(function() {
                const newRowData = getRowData(this);
                let newTotalAmount = newRowData.total_amount || 0;
                let newDiscountAmount = Math.round(newTotalAmount * discount_percentage / 100);

                let newSaleTaxAmount = 0;
                if (tax_percentage > 0) {
                    newSaleTaxAmount = newTotalAmount * tax_percentage / 100;
                }

                let finalNewSalePriceAmount = (newTotalAmount - newDiscountAmount) + newSaleTaxAmount;

                let newSaleInvoiceAmount = 0;
                if (adjustment_percentage > 0) {
                    newSaleInvoiceAmount = finalNewSalePriceAmount * adjustment_percentage / 100;
                }

                let finalNewSaleAmountWithAdjustment = finalNewSalePriceAmount;
                if (adjustment_percentage > 0) {
                    if (adjustment_type == 1) {
                        finalNewSaleAmountWithAdjustment -= newSaleInvoiceAmount;
                    } else {
                        finalNewSaleAmountWithAdjustment += newSaleInvoiceAmount;
                    }
                }

                newItemAmounts += Math.round(finalNewSaleAmountWithAdjustment);
            });


            let deliveryCharge = parseFloat($("[name=delivery_charge]").val()) || 0;
            var all_collection = document.querySelectorAll('.collection_amount');
            var total_collection_amount = 0;
            all_collection.forEach(element => {
                total_collection_amount += parseFloat(element.value) || 0;
            });


            let grandTotalAmount = newItemAmounts - totalExchangeAmount;
            // Apply percentage discount if provided
            if (grandTotalAmount < 0) {
                $(".bill_create").prop('disabled', true);
            } else {
                $(".bill_create").prop('disabled', false);
            }

            var finalGrandtotalWithDeliveryCharge = grandTotalAmount + deliveryCharge;
            var due_amount = finalGrandtotalWithDeliveryCharge - total_collection_amount;

            $('[name=total_new_amount]').val(newItemAmounts.toFixed(2));
            $('[name=exchange_product_amount]').val(totalExchangeAmount.toFixed(2));
            $('[name=net_total]').val(grandTotalAmount.toFixed(2));
            $('[name=grand_total]').val(finalGrandtotalWithDeliveryCharge.toFixed(2));
            $('[name=paid_amount]').val(total_collection_amount.toFixed(2));
            $('[name=due_amount]').val(due_amount.toFixed(2));
        }

        // On row update
        $(document).on('keyup', '.return_qty, input[name="net_unit_price"]', function() {
            const row = $(this).closest('tr');
            const updatedData = getOldRowData(row);

            // Calculate the new total amount based on quantity, sale price, and discount
            updatedData.total_amount = updatedData.quantity * updatedData.sale_price - updatedData.discountAmount;
            // Update the row with the new data
            updateOldRow(row, updatedData);
            // Recalculate totals for all rows
            calculateTotals();
        });

        function updatedRow(row, updatedData) {
            const $row = $(row);
            if (parseFloat(updatedData.quantity) > parseFloat(updatedData.available_stock)) {
                Swal.fire({
                    position: "top-end",
                    icon: "error",
                    title: `Error: Quantity exceeds available stock`,
                    showConfirmButton: false,
                    timer: 2999
                });

                var quantity = updatedData.available_stock;
                var sale_price = updatedData.sale_price;
                var total_sale_price = sale_price * quantity;
            } else {
                var quantity = updatedData.quantity;
                var sale_price = updatedData.sale_price;
                var total_sale_price = quantity * sale_price;
            }

            $row.find('.quantity').val(quantity);
            $row.find('input[name="sale_price"]').val(sale_price);
            $row.find('td').eq(4).text(total_sale_price.toFixed(2));

        }

        // On row update
        $(document).on('keyup', '.quantity, input[name="sale_price"]', function() {
            const row = $(this).closest('tr');
            const updatedNData = getRowData(row);

            // Calculate the new total amount based on quantity, sale price, and discount
            updatedNData.total_amount = updatedNData.quantity * updatedNData.sale_price;
            // Update the row with the new data
            updatedRow(row, updatedNData);
            // Recalculate totals for all rows
            calculateTotals();
        });

        function singlecartdata(data) {
            var product_id = data.product_id;
            var product_name = data.product_name;
            var product_code = data.product_code;
            var color_id = data.color_id;
            var color_data = data.color_name;
            var sale_price = data.sale_price || 0;
            var discountAmount = data.discount_amount || 0;
            var available_qty = parseFloat(data.stock) || 0;
            var colorCode = data.color_code;

            if (available_qty === 0) {
                toastr.error('Sorry! Not Available Stock Any Product', {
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

                $(".single_product_search").val('');
                return false;
            }

            let inExchangeSection = false;
            // Check in the old section (old-total-row) first
            $('.old-total-row').each(function() {
                var old_product_id = $(this).find('.old_product_id').eq(0).val();
                var old_check_color = $(this).find('.old_color_id').eq(0).val();


                if (old_product_id == product_id && old_check_color == color_id) {
                    inExchangeSection = true;

                }
            });

            if (inExchangeSection) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Item Already In Exchange Section.',
                    icon: "error"
                });
                $(".single_product_search").val('').focus();
                return false;
            }

            var isAlreadyInCart = false;
            $('#pur_item_table tbody tr').each(function() {
                var tbl_product_id = $(this).find('.product_id').eq(0).val();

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

                            totalQuantity = 0;
                        }
                        let totalAmount = sale_price * totalQuantity;

                        $(this).find('.quantity').val(totalQuantity);
                        $(this).find('td').eq(4).text(totalAmount.toFixed(2));
                    }
                }
            });

            if (!isAlreadyInCart && available_qty > 0) {
                var quantity = 1;
                var total_amount = quantity * sale_price;

                var newRow = `
                <tr class="total-row">
                    <td class="d-grid g-2 align-items-center">
                        <input type='hidden' class='product_id' value='${product_id}' />
                        <div>${product_name} ${product_code}</div>
                    </td>
                    <td><input class='form-control available_qty text-center' value='${available_qty}' name="available_qty" readonly /></td>
                    <td><input class='form-control text-right quantity' value='${quantity}' name="quantity" /></td>
                    <td><input class='form-control text-right' value='${sale_price}' name="sale_price" /></td>
                    <td class="text-right">${total_amount.toFixed(2)}</td>
                    <td>
                        <a style="line-height:15px!important;background:#f00;"
                        onclick="pur_table_remove($(this).closest('tr').index());"
                        class="btn btn-danger btn-sm text-white">Remove</a>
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

            $(".single_product_search").val('');
            calculateTotals();
        }

        var availablesTags = [];
        $("#single_product_search").autocomplete({
            source: function(request, response) {
                // Filter availableTags based on user input
                var results = $.ui.autocomplete.filter(availablesTags, request.term);

                // Return the top 10 results to display
                response(results.slice(0, 10));
            },
            select: function(event, ui) {
                // Get the ID of the selected item
                var color_column_id = ui.item.id;

                $.ajax({
                    url: "{{ url('singleproductselect') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        color_column_id: color_column_id,
                    },
                    success: function(response) {

                        if (response.status == "success") {
                            singlecartdata(response.single_data);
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

            },
            focus: function(event, ui) {
                event.preventDefault(); // Prevent automatic value setting on focus
                $("#single_product_search").val(ui.item.label); // Display the label
            }
        });

        $(".single_product_search").on('input', function(e) {
            e.preventDefault();

            var barcode = $('.single_product_search').val();

            $.ajax({
                url: "{{ url('singleproductsearchs') }}",
                type: 'GET',
                dataType: 'json',
                data: {
                    barcode: barcode,
                },
                success: function(response) {

                    if (response.status === 'success') {
                        availablesTags = [];

                        response.products_data.forEach(function(item) {
                            availablesTags.push({
                                label: item.product_name + " (" + item.product_code +
                                    ")",
                                id: item.id
                            });
                        });

                        $("#single_product_search").autocomplete('search', barcode);

                    } else if (response.status === 'colo_datas') {

                        singlecartdata(response.single_data);

                        $('.single_product_search').val('');
                        $(".single_product_search").focus();
                    } else {
                        Swal.fire({
                            title: "Sorry!",
                            text: response.message || 'An error occurred.',
                            icon: "error"
                        });
                        return false;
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

        // On row remove
        function pur_table_remove(index) {
            $('tr.total-row').eq(index).remove();
            calculateTotals();
        }

        function calculatecollectionamount() {
            var all_collection = document.querySelectorAll('.collection_amount');
            var total_collection_amount = 0;
            all_collection.forEach(element => {
                total_collection_amount += parseFloat(element.value) || 0;
            });

            return total_collection_amount;
        }

        $(document).on('keyup', '.collection_amount', function(e) {
            e.preventDefault();

            var current_collection_amnount = $(this).val();
            var total_collection_amount = calculatecollectionamount();
            var grand_total = parseFloat($("[name=grand_total]").val()) || 0;

            if (grand_total < total_collection_amount) {
                $(this).val(' ');
            }

            calculateTotals();
        })
        $(document).on('keyup', '.delivery_charge', function(e) {
            e.preventDefault();

            calculateTotals();
        })

        $(document).on('change', '.bank_type', function(e) {
            e.preventDefault();

            var $currentRow = $(this).closest('.d-flex');
            var bank_type = $(this).val();
            var branch_id = $("#showroom :selected").val();

            if (bank_type == "Bank" || bank_type == "Mobile Bank") {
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
                    branch_id: branch_id,
                    bank_type: bank_type,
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


        $(document).on('change', '.bank_id', function() {
            const currentBankId = $(this).val();
            let duplicateFound = false;

            // Check all bank_id selects except the current one
            $('.bank_id').not(this).each(function() {

                if ($(this).val() === currentBankId) {
                    duplicateFound = true;
                    return false; // Break out of the loop if a duplicate is found
                }
            });

            if (duplicateFound) {

                Swal.fire({
                    title: "Sorry!",
                    text: 'This bank ID is already selected. Please choose a different one.',
                    icon: "error"
                });

                $(this).val('').trigger('change'); // Deselect the current bank_id
                const parentDiv = $(this).closest('.bank-data-info');
                // Clear other inputs in the same row
                parentDiv.find('input').val('');
            }
        });

        function locationreload(event) {
            event.preventDefault();
            window.location.reload(true);
        }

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

    <script>
        $(".bill_create").click(function(e) {
            e.preventDefault();

            var sale_id = $("[name=sale_id]").val();
            var total_new_amount = parseFloat($("[name=total_new_amount]").val()) || 0;
            var exchange_product_amount = parseFloat($("[name=exchange_product_amount]").val()) || 0;
            var delivery_charge = parseFloat($("[name=delivery_charge]").val()) || 0;
            var grand_total = parseFloat($("[name=grand_total]").val()) || 0;
            var paid_amount = parseFloat($("[name=paid_amount]").val());
            var status = $("[name=status] :selected").val();
            var payment_status = $("[name=payment_status] :selected").val();


            if (exchange_product_amount == undefined || exchange_product_amount == null ||
                exchange_product_amount == NaN || exchange_product_amount == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select exchange product quantity',
                    icon: "error"
                });
                return false;
            }

            if (exchange_product_amount > total_new_amount) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Invalid Exchange Amount',
                    icon: "error"
                });
                return false;
            }

            if (payment_status == "Paid" && paid_amount != grand_total) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Invalid Paid Amount.',
                    icon: "error"
                });
                return false;
            }

            var total_old_row = $('#pur_old_item_table tbody tr').length;
            var oldProducts = [];

            for (var i = 0; i < total_old_row; i++) {
                var row = $('#pur_old_item_table tbody tr:eq(' + i + ')'); // Select each row
                var returnQty = parseFloat(row.find('.return_qty').val()) || 0; // Get return quantity.

                if (returnQty > 0) {
                    var productId = row.find('.old_product_id').val(); // Get product ID
                    var colorId = row.find('.old_color_id').val(); // Get color ID
                    var saleProductId = row.find('.sale_product_id').val(); // Get sale product ID
                    var productPrice = row.find('.net_unit_price').val() || 0; // Get net unit price
                    // Create an object for each row
                    oldProducts.push({
                        productId: productId,
                        colorId: colorId,
                        saleProductId: saleProductId,
                        returnQty: returnQty,
                        productPrice: productPrice
                    });
                }

            }
            var old_product = JSON.stringify(oldProducts);

            var total_row = $('#pur_item_table tbody tr').length;
            var newProducts = [];
            for (var i = 0; i < total_row; i++) {
                var row = $('#pur_item_table tbody tr:eq(' + i + ')');

                var productId = row.find('.product_id').eq(0).val();
                var colorId = row.find('.color_id').eq(0).val();
                var productPrice = row.find('input[name="sale_price"]').val();
                var quantity = row.find('.quantity').val();
                var totalPrice = row.find('td:eq(4)').text().trim();

                // Create an object for each row
                newProducts.push({
                    productId: productId,
                    colorId: colorId,
                    productPrice: productPrice,
                    quantity: quantity,
                    totalPrice: totalPrice
                });
            }
            var new_exchange_products = JSON.stringify(newProducts);



            var banks_datas = [];
            $('.bank-data-info').each(function(index) {
                var val_arr = [];
                var bankType = $(this).find('.bank_type :selected').val();
                var bankId = $(this).find('.bank_id :selected').val();
                var referanceNo = $(this).find('input[name="referance_no"]').val();
                var collectionAmount = parseFloat($(this).find('input[name="collection_amount[]"]')
                    .val()) || 0;

                if (bankId != "") {
                    val_arr.push(bankType, bankId, referanceNo, collectionAmount);
                    banks_datas.push(val_arr);
                }
            });

            var jsonpaymentmethod = JSON.stringify(banks_datas);

            $(".bill_create").prop("disabled", true);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ route('exchange.store') }}",
                'type': 'post',
                'dataType': 'json',
                data: {
                    sale_id: sale_id,
                    total_new_amount: total_new_amount,
                    exchange_product_amount: exchange_product_amount,
                    delivery_charge: delivery_charge,
                    grand_total: grand_total,
                    paid_amount: paid_amount,
                    status: status,
                    payment_status: payment_status,
                    old_products: old_product,
                    new_exchange_products: new_exchange_products,
                    payment_method: jsonpaymentmethod,
                },
                success: function(data) {

                    $(".bill_create").prop("disabled", false);
                    if (data.status == "success") {
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `${data.message}`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(() => {
                            var url = "{{ route('exchange.index') }}";
                            location.href = url;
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


        $("#payment_status").change(function(e) {
            e.preventDefault();

            var paymentStatus = $(this).val();

            if (paymentStatus != "Due") {
                $(".payment_section").removeClass('d-none');
            } else {
                $(".payment_section").addClass('d-none');
            }

        })
    </script>
@endsection
