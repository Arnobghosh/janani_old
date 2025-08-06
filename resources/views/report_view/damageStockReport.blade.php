<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class=""> Damage Product Report From
                </h5>
            </div>
            {{-- <div class="col-md-2">
               {!! Form::open(['url' =>'printproductsalereport','method' => 'get','role' => 'form','class'=>'form-horizontal']) !!}
                    <input type="hidden" name="date_range" value="<?php echo $main_date_range; ?>">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
                    <input type="hidden" name="brand_id" value="<?php echo $brand_id; ?>">
                    <button type="submit" style="float:right;" class="btn btn-success" >Print</button>
                {!! Form::close() !!}
            </div> --}}
        </div>

        <div class="table-responsive">
            <table class="table table-hover" >
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Company</th>
                        <th>Product</th>
                        <th>Pur Price</th>
                        <th>Stock Qty</th>
                        <th>Stock Value</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $totalPrice = 0;
                    $totalQty = 0;
                    @endphp

                    @foreach($result as $item)
                        @php
                        $purPrice   = $item->purchase_price;
                        $qty        = $item->available_quantity ;

                        // Accumulating totals
                        $totalPrice   += $purPrice;
                        $totalQty      += $qty;
                        @endphp

                       <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="text-transform: capitalize;">
                              {{ $item['company']['company_name'] ?? '--' }}
                        </td>
                        <td style="text-transform: capitalize;">
                              {{ $item['product']['product_name'] ?? '--' }}
                        </td>
                        <td>{{ $item['purchase_price']  ?? "0" }}</td>
                        <td>{{ $item['available_quantity'] ?? "--" }}</td>
                        <td>{{ $item['available_quantity'] * $item['purchase_price'] ?? "0" }}</td>
                     </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4"><strong>Total:</strong></td>
                        <td><strong>{{ $totalQty }}</strong></td>
                        <td><strong>{{ $totalPrice }}</strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
