@extends('admin.masterAdmin')
@section('content')
    <div class="page-content fade-in-up">
        <!-- BEGIN: Page heading-->
        <div>


            <div class="card">
                <div class="card-body invoice px-sm-5">
                    <div class="row">
                        <div class="col-md-6">
                            <h1 class="text-muted font-40 mb-5">PURCHASE INVOICE</h1>
                        </div>
                        <div class="col-md-6 text-left text-sm-right">
                            <h2 class="text-danger mb-3"><?php //echo $setting->site_title
                            ?></h2>
                            <div class="font-15 text-muted">

                            </div>
                        </div>
                    </div>
                    <hr class="my-5">
                    <div class="row mb-5">
                        <div class="col-md-4 mb-4">
                            <h5 class="text-primary mb-3">INVOICE TO</h5>
                            <div class="font-15 text-muted">
                                <div><?php echo $purchase->supplier->supplier_name; ?></div>
                                <div><?php echo $purchase->supplier->address; ?></div>
                                <div>Phone: <?php echo $purchase->supplier->mobile; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-fullwidth-block mx-sm-0">
                        <div class="table-responsive">
                            <table class="table invoice-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Sl</th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        {{-- <th>Color</th> --}}
                                        <th>Purchase Price</th>
                                        <th>Quantity</th>
                                        <th class= "text-right">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                foreach($purchase->purchase_product as $key => $products): ?>
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            {{ $products->product->product_name }}
                                            @if ($products->serial)
                                                <br>
                                                Serial : {{ $products->serial }}
                                                <br>
                                            @endif
                                        </td>
                                        <td>{{ $products->product->product_code }}</td>
                                        {{-- <td>{{ $products->color ? $products->color->color_name : '' }}</td> --}}
                                        <td>{{ $products->purchase_price }}</td>
                                        <td>{{ $products->quantity }}</td>
                                        <td class= "text-right">{{ $products->total_price }}</td>
                                    </tr>
                                    <?php endforeach ; ?>
                                    <tr>
                                        <td colspan="5" class="text-right">Total</td>
                                        <td class = "text-right">{{ number_format($purchase->payable_amount, 2) }}</td>
                                    </tr>
                                    @if ($purchase->shipping_cost)
                                        <tr>
                                            <td colspan="5" class="text-right">Shipping Cost</td>
                                            <td class = "text-right">{{ number_format($purchase->shipping_cost, 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="5" class="text-right">Discount</td>
                                        <td class = "text-right">{{ number_format($purchase->discount_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-right">Payment Amount</td>
                                        <td class = "text-right">{{ number_format($purchase->payment_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-right">Due Amount</td>
                                        <td class = "text-right">
                                            {{ number_format($purchase->payable_amount + $purchase->shipping_cost - ($purchase->discount_amount + $purchase->payment_amount), 2) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- END: Page content-->
    </div><!-- BEGIN: Footer-->
@endsection
