@extends('admin.masterAdmin')
@section('content')
    <div class="page-content fade-in-up">
        <div>
            <div class="card">
                <div class="card-body" style="padding-bottom: 100px;">
                    <div class="col-md-12 col-lg-12">
                        <div id="invoice">
                            <div class="invoice overflow-auto">
                                <!-- Company Information -->
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td class="text-center">
                                                <h2 class="name" style="text-transform: uppercase;">
                                                    <b>{{ $settings->company_name }}</b>
                                                </h2>
                                                <p><b>Contact No.:</b> {{ $settings->mobile }}, <b>Email:</b>
                                                    {{ $settings->email }}</p>
                                                <p>{{ $settings->address }}</p>
                                                <p><b>Date:</b> {{ date('d-M-Y h:i A', strtotime($exchange->return_date)) }}
                                                </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Divider -->
                                <div class="separator"
                                    style="width: 100%; height: 3px; border-top: 1px solid #036; border-bottom: 1px solid #036;">
                                </div>

                                <!-- Exchange and Invoice Details -->
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td class="text-left" width="50%">
                                                <h4 class="name">Exchange</h4>
                                                <p><b>Exchange No.:</b> {{ $exchange->exchange_invoice }}</p>
                                                <p><b>Invoice No.:</b> {{ $exchange->sale->invoice }}</p>
                                                <p><b>Date:</b> {{ date('d-M-Y h:i A', strtotime($exchange->return_date)) }}
                                                </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Product Details Table -->
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">SL</th>
                                            <th class="text-left">Product</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-center">Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($exchange->products as $key => $value)
                                            @php
                                                $product_color_info = DB::table('product_colors')
                                                    ->where('product_id', $value->product_id)
                                                    ->where('color_id', $value->color_id)
                                                    ->first();
                                            @endphp
                                            <tr>
                                                <td class="text-center">{{ $key + 1 }}</td>
                                                <td class="text-left">{{ $value->product->product_name }} -
                                                    [{{ $value->product->product_code }}]</td>
                                                <td class="text-center">{{ number_format($value->quantity) }}</td>
                                                <td class="text-center">
                                                    <?php
                                                    
                                                    $exchange_price = round($value->sale_price - $value->unit_discount);
                                                    echo number_format($exchange_price * $value->quantity, 2);
                                                    
                                                    ?>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>

                                        @if ($exchange->delivery_charge > 0)
                                            <tr>
                                                <td colspan="3" class="text-right">Exchange Amount</td>
                                                <td class="text-center">{{ $exchange->exchange_amount }} ৳</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-right">Delivery Charge</td>
                                                <td class="text-center">{{ $exchange->delivery_charge }} ৳</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-right">Net Exchange Amount</td>
                                                <td class="text-center">
                                                    {{ $exchange->exchange_amount + $exchange->delivery_charge }} ৳</td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="3" class="text-right">Net Exchange Amount</td>
                                                <td class="text-center">{{ $exchange->exchange_amount }} ৳</td>
                                            </tr>
                                        @endif

                                    </tfoot>
                                </table>

                                <!-- Signature Section -->
                                <table class="table" style="width: 100%;">
                                    <tbody>
                                        <tr>
                                            <!-- Received By Section -->
                                            <td class="text-center">
                                                <div class="signature" style="width: 250px; float: left;">
                                                    <p></p>
                                                    <p class="dashed-border"></p>
                                                    <p>Received By</p>
                                                </div>
                                            </td>
                                            <!-- Generated By Section -->
                                            <td class="text-center">
                                                <div class="signature" style="width: 250px; float: right;">
                                                    <p><b class="text-uppercase"></b><br> 17-Sep-2024 06:39:42 PM</p>
                                                    <p class="dashed-border"></p>
                                                    <p>Generated By</p>

                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- END: Page content-->
    </div>
@endsection
