<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">
                    Proudct : {{ $serial_info ? $serial_info->product->product_name :  'Not Found'}} <br>
                    Color : {{ $serial_info ? $serial_info->color->color_name :  'Not Found'}} <br>
                    Serial : {{ $serial_info ? $serial_info->serial :  'Not Found'}}
                </h5>
            </div>
        </div>

        <div class="table-responsive">
            <div class="row">
                <div class="col-12 col-md-5 col-lg-5">
                    <h4>Purchase Info</h4>
                    <table class="table table-hover" >
                        @if($serial_info->purchase)
                        <tr>
                            <td>Supplier</td>
                            <td>:</td>
                            <td>{{ $serial_info->purchase->supplier->supplier_name }}</td>
                        </tr>
                        @else
                            <tr>
                                <td>Opening Stock</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                        @endif

                        <tr>
                            <td>Purchase Price</td>
                            <td>:</td>
                            <?php
                                $stock_info = DB::table('stocks')
                                    ->where('product_id', $serial_info->product_id)
                                    ->first();
                                $purchase_price = $stock_info->purchase_price;     
                            ?>
                            <td>{{ $serial_info->purchase_price < 10 ? $purchase_price : $serial_info->purchase_price }}</td>
                        </tr>

                        <tr>
                            <td>Date</td>
                            <td>:</td>
                            <td>{{ date("d-m-Y h:i A", strtotime($serial_info->created_at)) }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-12 col-md-5 col-lg-5">
                    @if($serial_info->sale)
                        <h4>Sale Info</h4>
                        <table class="table table-hover" >

                            <tr>
                                <td>Customer</td>
                                <td>:</td>
                                <td>{{ $serial_info->sale->customer->full_name }}</td>
                            </tr>

                            <tr>
                                <td>Mobile</td>
                                <td>:</td>
                                <td>{{ $serial_info->sale->customer->mobile }}</td>
                            </tr>

                            <tr>
                                <td>Sale Price</td>
                                <td>:</td>
                                <td>
                                    <?php
                                        $sale_product_info = DB::table('sale_products')
                                            ->where('sale_id', $serial_info->sale_id)
                                            ->where('product_id', $serial_info->product_id)    
                                            ->where('color_id', $serial_info->color_id)    
                                            ->first();

                                        $sale_price = $sale_product_info->sale_price - $sale_product_info->unit_discount;

                                        echo $sale_product_info ? number_format($sale_price, 2) :  'Not Found';
                                    ?>
                                </td>
                            </tr>

                            <tr>
                                <td>Date</td>
                                <td>:</td>
                                <td>{{ date("d-m-Y h:i A", strtotime($serial_info->sale->on_sale_date)) }}</td>
                            </tr>
                        </table>
                    @endif
                </div>
            </div>
        
        </div>
    </div>
</div>
