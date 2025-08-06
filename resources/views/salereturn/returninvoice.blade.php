@extends('admin.masterAdmin') @section('content')
<div class="page-content fade-in-up">
    <!-- BEGIN: Page heading-->
    <div class="page-heading">
        <div class="page-breadcrumb">
            <h1 class="page-title">Sale Return</h1>
        </div>
    </div>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-body">
                {!! Form::open(['id' => 'salereturnstore','method' => 'get','files' => true]) !!}
                <div class="row">

                    <input type="hidden" name="sale_id" value="{{ $sale->id }}" />

                    <div class="form-group col-md-3 required">
                        <label for="invoice_no">Invoice No.</label>
                        <input type="text" class="form-control" name="invoice_no" id="invoice_no" value="{{ $sale->invoice }}" readonly="" />
                    </div>
                    <div class="form-group col-md-3 required">
                        <label for="sale_date">Sold Date</label>
                        <input type="text" class="form-control" name="sale_date" id="sale_date" value="{{ $sale->sale_date }}" readonly="" />
                    </div>
                    <div class="form-group col-md-3 required">
                        <label for="return_date">Return Date</label>
                        <input type="text" class="form-control date" name="return_date" id="return_date" value="{{ date("Y-m-d") }}" readonly="" />
                    </div>
                    <div class="form-group col-md-3 required">
                        <label for="customer_name">Customer Name</label>
                        <input type="text" class="form-control" name="customer_name" value="{{ $sale->customer->full_name }}" readonly="" />
                    </div>

                    <div class="col-md-12">
                        <table class="table table-bordered" id="pur_item_table">
                            <thead>
                                <tr>
                                    <th style="min-width: 250px">Name</th>
                                    <th class="text-center">Sold Qty</th>
                                    <th class="text-center">Return Able Qty</th>
                                    <th class="text-center">Return Qty</th>
                                    <th class="text-right">Net Unit Price</th>
                                    <th class="text-right">Deduction (%)</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="all_data">
                                @foreach ($sale->sale_product as $products)
                                    @php
                                        $total_return_quantity  = DB::table('sale_return_products')->where('sale_id', $products->sale_id)->where('product_id', $products->product_id)->where('color_id', $products->color_id)->sum('quantity');
                                        $return_able_qty        = $products->quantity - $total_return_quantity;
                                    @endphp
                                    <tr>
                                        <td style="min-width: 250px">
                                            <input type="hidden" class="product_id" name="product_id" value="{{ $products->product_id }}">
                                            <input type="hidden" name="color_id" class="color_id" value="{{ $products->color_id }}">
                                            <input type="hidden" name="sale_product_id" class="sale_product_id" value="{{ $products->id }}">

                                            {{ $products->product->product_name }} - {{ $products->color ? $products->color->color_name : '' }}
                                            <?php
                                                $all_serial = DB::table('product_serials')->where('sale_id', $sale->id)->where('product_id', $products->product_id)->where('color_id', $products->color_id)->get();
                                            ?>

                                            @if(count($all_serial) > 0)
                                                @foreach ($all_serial as $serial)
                                                    <div class="form-contrl">
                                                        <label for="main_serial{{ $serial->id }}">
                                                            <input type="checkbox" name="serials[]" value="{{ $serial->serial }}" id="main_serial{{ $serial->id }}">
                                                            {{ $serial->serial }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            <input type="text" class="sold_qty form-control text-center" name="sold_qty" value="{{ number_format($products->quantity) }}" readonly="" />
                                        </td>
                                        <td>
                                            <input type="text" class="return_able_qty form-control text-center" name="return_able_qty" value="{{ number_format($return_able_qty) }}" readonly="" />
                                        </td>
                                        <td>
                                            <input
                                                type="text"
                                                class="form-control return_qty text-center"
                                                name="return_qty"
                                                placeholder="0"
                                            />
                                        </td>
                                        <td>
                                            <input type="text" class="net_unit_price form-control text-right" name="sale_price" value="{{ $products->sale_price - $products->unit_discount }}" />
                                        </td>
                                        <td>
                                            <input
                                                type="text"
                                                class="discount_percent form-control text-right"
                                                name="discount_percent[]"
                                                placeholder="0.00"
                                                value="0"
                                            />
                                        </td>
                                        <td class="sub-total sub-total text-right"></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" rowspan="3">
                                        <label for="reason">Reason</label>
                                        <textarea class="form-control" name="reason" id="reason"></textarea><br />
                                    </td>
                                    <td class="text-right" colspan="1"><b>Total Deduction</b></td>
                                    <td class="text-right">
                                        <input type="text" id="total_deduction_ammount" class="form-control text-right" placeholder="0.00" name="total_deduction" readonly="readonly" />
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="1" class="text-right"><b>Net Return</b></td>
                                    <td class="text-right">
                                        <input type="text" id="grandTotal" class="form-control text-right" name="grand_total_price" placeholder="0.00" readonly="readonly" />
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="1" class="text-right"><b>Return Type</b></td>
                                    <td class="text-right">
                                        <select class="form-control" name="return_type" required>
                                            <option value="1" selected>Cash Return</option>
                                            <option value="2">Due Adjust</option>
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
            var discountPercent = parseFloat(row.find('.discount_percent').val()) || 0;

            if(returnAbleQty < returnQty){

                row.find('.return_qty').val('');
                row.find('.discount_percent').val('');
                row.find('.sub-total').text('');

                return false
            }

            var subTotal = returnQty * netUnitPrice;
            row.find('.sub-total').text(subTotal.toFixed(2));
        }

        function calculateTotals() {
            var totalDiscount = 0;
            var grandTotal = 0;

            $('tr').each(function() {
                var subTotal        = parseFloat($(this).find('.sub-total').text()) || 0;
                var discountPercent = parseFloat($(this).find('.discount_percent').val()) || 0;

                var discountAmount  = subTotal * (discountPercent / 100);
                totalDiscount += discountAmount;
                grandTotal += subTotal;
            });

            var final_return_amount_amount = grandTotal - totalDiscount;

            $('#total_deduction_ammount').val(totalDiscount.toFixed(2)); // Update total discount sum
            $('#grandTotal').val(Math.round(final_return_amount_amount).toFixed(2)); // Update grand total sum
        }

        // Event listener for return_qty input change
        $(document).on('input', '.return_qty, .discount_percent', function() {
            var row = $(this).closest('tr');
            calculateSubTotal(row);
            calculateTotals();
        });
    });

    $("#save-btn").click(function(e){
        e.preventDefault();

        var reason  = $("[name=reason]").val();
        var sale_id = $("[name=sale_id]").val();
        var type    = $("[name=return_type]").val();

        var total_row = $('#pur_item_table tbody tr').length; // Update the selector to target tbody rows

        var arr                 = [];
        var total_return_qty    = 0;

        for (var i = 0; i < total_row; i++) {
            var row = $('#pur_item_table tbody tr:eq(' + i + ')'); // Update the selector to target tbody rows

            // Collect checked serials
            var checked_serials = [];
            row.find('td:eq(0) input[name="serials[]"]:checked').each(function() {
                checked_serials.push($(this).val());
            });
            var return_quanitty = row.find('.return_qty').val() || 0;

            if(return_quanitty > 0){
                var data = {
                    product_id: row.find('.product_id').val(),
                    color_id: row.find('.color_id').val(),
                    sale_product_id: row.find('.sale_product_id').val(),
                    return_qty: return_quanitty,
                    net_unit_price: row.find('.net_unit_price').val(),
                    discount_percent: row.find('.discount_percent').val(),
                    serials: checked_serials // Add the checked serials to the data array
                };

                total_return_qty += parseFloat(data.return_qty);
                arr.push(data);
            }

        }

        var json      = JSON.stringify(arr);
        var final_row = total_row - 1 ;


        if(total_return_qty == 0){
            Swal.fire({
                title: "Sorry!",
                text: 'Nothing to return.',
                type: "error"
            });
            return false ;
        }

        $("#save-btn").prop("disabled", true);

        $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"{{ route('salereturn.store') }}",
            'type':'post',
            'dataType':'json',
            data:{
                arr:json,
                sale_id:sale_id,
                reason:reason,
                type:type,
            },
            success:function(data)
            {
                $("#save-btn").prop("disabled", false);


                if(data.status == "success"){
                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: `Thanks! Sale Return create successfully`,
                        showConfirmButton: false,
                        timer: 2999
                    });

                    setTimeout(() => {
                        var url = "{{ route('salereturn.show', ['salereturn' => ':id']) }}".replace(':id', data.retun_id);
                        window.open(url, '_blank');
                        location.reload();
                    }, 3000);

                    return false
                }else{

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
            error:function (response){
                $.each(response.responseJSON.errors,function(field_name,error){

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
