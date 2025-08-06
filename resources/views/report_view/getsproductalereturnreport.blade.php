<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class=""> Daily Sale Return Report From {{ $main_date_range }}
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
                        <th>Date</th>
                        <th>Invoice</th>
                        <th>Staff Name</th>
                        <th>Mobile</th>
                        <th>Product</th>
                        <th>Return Qty</th>
                        <th>Return Amount</th>
                        <th>Return Free Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $returnAmount = 0;
                    $returnQty = 0;
                    $returnFreeQty = 0;
                    @endphp

                    @foreach($result as $item)
                        @php
                        $productPrice   = $item->return_amount;
                        $returnQtys     = $item->return_quantity ;
                        $returnFreeQtys = $item->return_free_quantity ;

                        // Accumulating totals
                        $returnAmount   += $productPrice;
                        $returnQty      += $returnQtys;
                        $returnFreeQty   += $returnFreeQtys;
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item['sale']['invoice'] ?? "0" }}</td>
                            <td>{{ $item['sale']['staff']['name'] ?? "0" }}</td>
                            <td>{{ $item['sale']['staff']['number'] ?? "0" }}</td>
                            <td>{{ $item['product']['product_name'] ?? "0---" }}</td>
                            <td>{{ number_format($item['return_quantity'], 2) }}</td>
                            <td>{{ number_format($item['return_amount']) }}</td>
                            <td>{{ number_format($item['return_free_quantity']) }}</td>
                        </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($returnQty, 2) }}</strong></td>
                        <td><strong>{{ $returnAmount }}</strong></td>
                        <td><strong>{{ $returnFreeQty }}</strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
