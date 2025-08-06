<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class=""> Damage Return Report From {{ $main_date_range }}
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
                        <th>Invoice</th>
                        <th>Company</th>
                        <th>Supplier</th>
                        <th>Total Quantity</th>
                        <th>Total Price</th>
                        <th>Note</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $totalPrice = 0;
                    $totalQty = 0;
                    $totalSalePrice = 0;
                    @endphp

                    @foreach($result as $item)
                        @php
                        $purPrice   = $item->purchase_price;
                        $qty        = $item->total_quantity ;
                        $salePrice  = $item->total_price ;

                        // Accumulating totals
                        $totalPrice   += $purPrice;
                        $totalQty      += $qty;
                        $totalSalePrice  += $salePrice;
                        @endphp

                       <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['damageReturn']['invoice'] ?? "0" }}</td>
                        <td style="text-transform: capitalize;">
                              {{ $item['product']['company']['company_name'] ?? '--' }}
                        </td>
                        <td style="text-transform: capitalize;">
                              {{ $item['damageReturn']['supplier']['supplier_name'] ?? '--' }}
                        </td>
                        <td>{{ $item['qty']  ?? "0" }}</td>
                        <td>{{ $item['qty'] * $item['price'] ?? "0" }}</td>
                        <td>{{ $item['damageReturn']['note'] ?? "--" }}</td>
                        <td>{{ $item['damageReturn']['sale_date'] ?? "--" }}</td>
                     </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5"><strong>Total:</strong></td>
                        <td><strong>{{ $totalQty }}</strong></td>
                        <td><strong>{{ $totalPrice }}</strong></td>
                        <td><strong>{{ $totalSalePrice }}</strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
