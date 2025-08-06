<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Local Sale Product Report From {{ $main_date_range }}
                </h5>
            </div>
            <div class="col-md-2">
               {!! Form::open(['url' =>'printproductsalereport','method' => 'get','role' => 'form','class'=>'form-horizontal']) !!}
                    <input type="hidden" name="date_range" value="<?php echo $main_date_range; ?>">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                    <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
                    <input type="hidden" name="brand_id" value="<?php echo $brand_id; ?>">
                    <button type="submit" style="float:right;" class="btn btn-success" >Print</button>
                {!! Form::close() !!}
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" >
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Invoice</th>
                        <th>Customer Name</th>
                        <th>Mobile</th>
                        <th>Address</th>
                        <th>Product</th>
                        <th>Sale Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Profit</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $totalAmount = 0;
                    $totalDiscount = 0;
                    $totalQuantity = 0;
                    $totalProfit = 0;
                    @endphp

                    @foreach($result as $item)
                        @php
                        // Calculating product price
                        $productPrice = $item->sale_price * $item->total_quantity;

                        // Calculating total discount for the item
                        $totalDiscountItem = $item->unit_discount * $item->quantity;

                        // Calculating total cost for the item
                        $totalCost = $item->purchase_price * $item->quantity;

                        // Calculating profit for the item
                        $profit = $productPrice - $totalCost;

                        // Accumulating totals
                        $totalAmount += $productPrice;
                        $totalDiscount += $totalDiscountItem;
                        $totalQuantity += $item['total_quantity'];
                        $totalProfit += $profit;
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item['localSale']['invoice'] ?? "0" }}</td>
                            <td>{{ $item['localSale']['customer']['full_name'] ?? "0" }}</td>
                            <td>{{ $item['localSale']['customer']['mobile'] ?? "0" }}</td>
                            <td>{{ $item['localSale']['customer']['address'] ?? "--" }}</td>
                            <td>{{ $item['product']['product_name'] ?? "0---" }}</td>
                            <td>{{ number_format($item['sale_price'], 2) }}</td>
                            <td>{{ number_format($item['total_quantity']) }}</td>
                            <td>{{ number_format($productPrice, 2) }}</td>
                            <td>{{ number_format($profit, 2) }}</td>
                        </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($totalDiscount, 2) }}</strong></td>
                        <td><strong>{{ $totalQuantity }}</strong></td>
                        <td><strong>{{ number_format($totalAmount, 2) }}</strong></td>
                        <td><strong>{{ number_format($totalProfit, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
