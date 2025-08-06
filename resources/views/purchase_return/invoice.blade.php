@extends('admin.masterAdmin') @section('content')
    <div class="page-content fade-in-up">
        <!-- BEGIN: Page heading-->
        <div class="page-heading">
            <div class="page-breadcrumb">
                <h1 class="page-title">Purchase Return</h1>
            </div>
        </div>
        <!-- BEGIN: Page content-->
        <div>
            <div class="card">
                <div class="card-body">
                    {!! Form::open(['id' => 'salereturnstore', 'method' => 'get', 'files' => true]) !!}
                    <div class="row">

                        <input type="hidden" name="purchase_id" value="{{ $invoices->id }}" />

                        <div class="form-group col-md-3 required">
                            <label for="invoice_no">Invoice No.</label>
                            <input type="text" class="form-control" name="invoice_no" id="invoice_no"
                                value="{{ $invoices->invoice }}" readonly="" />
                        </div>
                        <div class="form-group col-md-3 required">
                            <label for="purchase_date">Purchase Date</label>
                            <input type="text" class="form-control" name="purchase_date" id="purchase_date"
                                value="{{ $invoices->purchase_date }}" readonly="" />
                        </div>
                        <div class="form-group col-md-3 required">
                            <label for="return_date">Return Date</label>
                            <input type="text" class="form-control date" name="return_date" id="return_date"
                                value="{{ date('Y-m-d') }}" readonly="" />
                        </div>
                        <div class="form-group col-md-3 required">
                            <label for="supplier_id">Supplier Name</label>
                            <input type="text" class="form-control" name="supplier_id"
                                value="{{ $invoices->supplier->supplier_name }}" readonly="" />
                        </div>

                        <div class="col-md-12">
                            <table class="table table-bordered" id="pur_item_table">
                                <thead>
                                    <tr>
                                        <th style="min-width: 250px">Name</th>
                                        <th class="text-center">Available Stock</th>
                                        <th class="text-center">Purchase Qty</th>
                                        <th class="text-center">Return Able Qty</th>
                                        <th class="text-center">Return Qty</th>
                                        <th class="text-right">Net Unit Price</th>
                                        <th class="text-right">Unit Discount</th>
                                        <th class="text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="all_data">
                                    @foreach ($invoices->purchase_product as $products)
                                        @php
                                            $purchaseQty =
                                                ($products->box_quantity ?? 0) * ($products->product->box_size ?? 0) +
                                                ($products->quantity ?? 0);
                                            $total_return_quantity = \App\Models\PurchaseReturnProduct::where(
                                                'purchase_product_id',
                                                $products->id,
                                            )->sum('quantity');
                                            $return_able_qty = $purchaseQty - $total_return_quantity;
                                            $available_stock_info = DB::table('stocks')
                                                ->where('product_id', $products->product_id)
                                                ->first();
                                            if ($available_stock_info->available_stock > $return_able_qty) {
                                                $return_able_qty;
                                            } else {
                                                $return_able_qty = $available_stock_info->available_stock;
                                            }

                                            // $available_serial = DB::table('product_serials')
                                            //     ->where('purchase_id', $products->purchase_id)
                                            //     ->where('product_id', $products->product_id)
                                            //     ->where('color_id', $products->color_id)
                                            //     ->whereNotIn('status', [1, 3])
                                            //     ->get();

                                        @endphp
                                        <tr>
                                            <td style="min-width: 250px">
                                                <input type="hidden" class="product_id" name="product_id"
                                                    value="{{ $products->product_id }}">
                                                {{-- <input type="hidden" name="color_id" class="color_id"
                                                    value="{{ $products->color_id }}"> --}}
                                                <input type="hidden" name="sale_product_id" class="sale_product_id"
                                                    value="{{ $products->id }}">

                                                {{ $products->product->product_name }} -
                                                {{ $products->product->unit ? $products->product->unit->unit_name : '' }}

                                                {{-- @if (count($available_serial) > 0)
                                                    @foreach ($available_serial as $serial)
                                                        <div class="form-contrl">
                                                            <label for="serial{{ $serial->id }}">
                                                                <input type="checkbox" name="serials[]"
                                                                    value="{{ $serial->serial }}"
                                                                    id="serial{{ $serial->id }}">
                                                                {{ $serial->serial }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                @endif --}}
                                            </td>
                                            <td>
                                                <input type="text" class="available_stock form-control text-center"
                                                    name="available_stock"
                                                    value="{{ number_format($available_stock_info->available_stock) }}"
                                                    readonly="" />
                                            </td>
                                            <td>
                                                <input type="text" id="sold_qty"
                                                    class="sold_qty form-control text-center" name="sold_qty"
                                                    value="{{ number_format($purchaseQty, 2) }}" readonly />
                                            </td>
                                            <td>
                                                <input type="text" class="return_able_qty form-control text-center"
                                                    name="return_able_qty" value="{{ number_format($return_able_qty) }}"
                                                    readonly="" />
                                            </td>
                                            <td>
                                                <input type="text" class="form-control return_qty text-center"
                                                    name="return_qty" placeholder="0" />
                                            </td>
                                            <td>
                                                <input type="text" class="net_unit_price form-control text-right"
                                                    name="sale_price"
                                                    value="{{ $products->purchase_price - $products->unit_discount }}" />
                                            </td>
                                            <td>
                                                <input type="text" class="unit_discount form-control text-right"
                                                    name="unit_discount" value="{{ $products->unit_discount }}" readonly />
                                            </td>
                                            <td class="sub-total sub-total text-right"></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" rowspan="3">
                                            <label for="reason">Reason</label>
                                            <textarea class="form-control" name="reason" id="reason"></textarea><br />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="1" class="text-right"><b>Net Return</b></td>
                                        <td class="text-right">
                                            <input type="text" id="grandTotal" class="form-control text-right"
                                                name="grand_total_price" placeholder="0.00" readonly="readonly" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="1" class="text-right"><b>Return Type</b></td>
                                        <td class="text-right">
                                            <select class="form-control" name="return_type" required>
                                                <option value="0">Due Adjust</option>
                                                @foreach ($all_bank as $bank)
                                                    <option value="{{ $bank->id }}">{{ $bank->bank_name }}
                                                        => {{ $bank->account_number }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="form-grou col-md-12 text-right pt-5">
                            <button type="button" class="btn btn-primary btn-sm mr-3" id="save-btn">Return</button>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- END: Page content-->
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            function calculateSubTotal(row) {
                var soldQty = parseFloat(row.find('.sold_qty').val().replace(/,/g, '')) || 0;
                var returnQty = parseFloat(row.find('.return_qty').val()) || 0;
                var returnAbleQty = parseFloat(row.find('.return_able_qty').val()) || 0;
                var netUnitPrice = parseFloat(row.find('.net_unit_price').val()) || 0;
                var unit_discount = parseFloat(row.find('.unit_discount').val()) || 0;
                var discountPercent = 0;

                if (returnAbleQty < returnQty) {

                    row.find('.return_qty').val('');
                    row.find('.discount_percent').val('');
                    row.find('.sub-total').text('');

                    return false
                }
                var subTotal = returnQty * netUnitPrice;
                var unit_discount = returnQty * unit_discount;
                row.find('.sub-total').text(subTotal.toFixed(4));
            }

            function calculateTotals() {
                var totalDiscount = 0;
                var grandTotal = 0;

                $('tr').each(function() {
                    var subTotal = parseFloat($(this).find('.sub-total').text()) || 0;
                    var discountPercent = 0;

                    var discountAmount = subTotal * (discountPercent / 100);
                    totalDiscount += discountAmount;
                    grandTotal += subTotal;
                });

                var final_return_amount_amount = grandTotal - totalDiscount;
                $('#grandTotal').val(final_return_amount_amount.toFixed(4)); // Update grand total sum
            }

            // Event listener for return_qty input change
            $(document).on('input', '.return_qty, .discount_percent', function() {
                var row = $(this).closest('tr');
                calculateSubTotal(row);
                calculateTotals();
            });
        });

        $("#save-btn").click(function(e) {
            e.preventDefault();

            var reason = $("[name=reason]").val();
            var purchase_id = $("[name=purchase_id]").val();
            var type = $("[name=return_type]").val();

            var total_row = $('#pur_item_table tbody tr').length; // Update the selector to target tbody rows
            var arr = [];
            var total_return_qty = 0;
            for (var i = 0; i < total_row; i++) {
                var row = $('#pur_item_table tbody tr:eq(' + i + ')'); // Update the selector to target tbody rows

                var return_quanitty = row.find('.return_qty').val() || 0;


                if (return_quanitty > 0) {
                    var data = {
                        product_id: row.find('.product_id').val(),
                        color_id: row.find('.color_id').val(),
                        sale_product_id: row.find('.sale_product_id').val(),
                        return_qty: row.find('.return_qty').val(),
                        net_unit_price: row.find('.net_unit_price').val(),
                    };

                    total_return_qty += parseFloat(data.return_qty);
                    arr.push(data);
                }

            }

            var json = JSON.stringify(arr);
            var final_row = total_row - 1;


            if (total_return_qty == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Nothing to return.',
                    type: "error"
                });
                return false;
            }

            $("#save-btn").prop("disabled", true);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ route('purchasereturn.store') }}",
                'type': 'post',
                'dataType': 'json',
                data: {
                    arr: json,
                    purchase_id: purchase_id,
                    reason: reason,
                    type: type,
                },
                success: function(data) {
                    $("#save-btn").prop("disabled", false);


                    if (data.status == "success") {
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Purchase Return create successfully`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(() => {
                            var url =
                                "{{ route('purchasereturn.show', ['purchasereturn' => ':id']) }}"
                                .replace(':id', data.data.id);
                            window.open(url, '_blank');
                            location.reload();
                        }, 3000);

                        return false
                    } else {

                        Swal.fire({
                            position: "top-end",
                            icon: "error",
                            title: `Sorry ! ${data.message}`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        return false
                    }

                },
                error: function(response) {
                    $.each(response.responseJSON.errors, function(field_name, error) {

                        Swal.fire({
                            position: "top-end",
                            icon: "error",
                            title: `Sorry ! ${data.error}`,
                            showConfirmButton: false,
                            timer: 2999
                        });
                    })
                }
            });

        })
    </script>
@endsection
