<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Opeinig Stock Report From {{ $main_date_range }}
                </h5>
            </div>
            {{-- <div class="col-md-2">
                {!! Form::open([
                    'url' => 'printproductsalereport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                ]) !!}
                <input type="hidden" name="date_range" value="<?php echo $main_date_range; ?>">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <input type="hidden" name="staff_id" value="<?php echo $staff_id; ?>">
                <input type="hidden" name="brand_id" value="<?php echo $brand_id; ?>">
                <button type="submit" style="float:right;" class="btn btn-success">Print</button>
                {!! Form::close() !!}
            </div> --}}
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Invoice</th>
                        <th>M.Invoice</th>
                        <th>Product</th>
                        <th>Purchase Price</th>
                        <th>Qty</th>
                        <th>Total P.Price</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalAmount = 0;
                        $totalQuantity = 0;
                    @endphp

                    @foreach ($result as $item)
                        @php
                            // Calculating product price
                            $productPrice = $item->total_purhcase_price;
                            // Accumulating totals
                            $totalAmount += $productPrice;
                            $totalQuantity += $item['quantity'];
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item['invoice'] ?? '0' }}</td>
                            <td>{{ $item['manual_invoice'] ?? '0' }}</td>
                            <td>{{ $item['product']['product_name'] ?? '0' }}</td>
                            <td>{{ $item['purchase_price'] ?? '0' }}</td>
                            <td>{{ $item['quantity'] ?? '0' }}</td>
                            <td>{{ $item['total_purhcase_price'] ?? '0' }}</td>
                        </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6"><strong>Total:</strong></td>
                        <td><strong>{{ $totalQuantity }}</strong></td>
                        <td><strong>{{ number_format($totalAmount, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
