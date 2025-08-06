<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Product Summery <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-6 col-lg-6">
                <h4>Stock In</h4>
                <div class="table-responsive">
                    <table class="table table-hover">

                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Quantity</th>
                                {{-- <th>Serial</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($opening_stock as $key => $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item['stock_date'])->format('d-m-Y h:i A') }}</td>
                                    <td>Opening Stock</td>
                                    <td style="text-transform:capitalize;">{{ number_format($item->quantity) }}</td>
                                    {{-- <td style="text-transform:capitalize;">{{ $item->serial }}</td> --}}
                                </tr>
                            @endforeach


                            @foreach ($purchase_product as $key => $pitem)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($pitem['on_purhcase_date'])->format('d-m-Y h:i A') }}
                                    </td>
                                    <td>{{ $pitem->supplier->supplier_name }}</td>
                                    <td style="text-transform:capitalize;">{{ number_format($pitem->quantity) }}</td>
                                    {{-- <td style="text-transform:capitalize;">{{ $pitem->serial }}</td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tfoot>
                                <tr>
                                    <th colspan="3">Total</th>
                                    <th>{{ number_format($opening_stock->sum('quantity') + $purchase_product->sum('quantity')) }}
                                    </th>
                                    {{-- <th></th> --}}
                                </tr>
                            </tfoot>
                        </tfoot>

                    </table>

                </div>

                <h4>Sale Return Stock In</h4>
                <div class="table-responsive">
                    <table class="table table-hover">

                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Quantity</th>
                                {{-- <th>Serial</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @foreach ($sale_delete_products as $keyss => $sritem)
                                <tr>
                                    <td>{{ $keyss + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($sritem['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                                    <td>{{ $sritem->customer?->full_name }}</td>
                                    <td style="text-transform:capitalize;">{{ number_format($sritem->quantity) }}</td>
                                </tr>
                            @endforeach --}}
                            @foreach ($sale_returns as $keyss => $sritem)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($sritem['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                                    <td>{{ $sritem->sale->staff?->name }}</td>
                                    <td style="text-transform:capitalize;">{{ number_format($sritem->return_quantity) }}</td>
                                    {{-- <td style="text-transform:capitalize;">{{ $sritem->serial }}</td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">Total</th>
                                <th>{{ number_format($sale_returns->sum('return_quantity')) }}</th>
                                {{-- <th></th> --}}
                            </tr>
                        </tfoot>

                    </table>

                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-6">
                <h4>Sale Info</h4>
                <div class="table-responsive">
                    <table class="table table-hover">

                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Quantity</th>
                                <th>Sale Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale_products as $keys => $sitem)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($sitem['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                                    <td>{{ $sitem->sale->staff?->name }}</td>
                                    <td style="text-transform:capitalize;">{{ number_format($sitem->total_quantity) }}</td>
                                    <td style="text-transform:capitalize;"><b>Daily Sale</b></td>
                                </tr>
                            @endforeach

                            @foreach ($local_sale_products as $keys => $sitem)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($sitem['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                                    <td>{{ $sitem->localSale->customer?->full_name }}</td>
                                    <td style="text-transform:capitalize;">{{ number_format($sitem->total_quantity) }}</td>
                                     <td style="text-transform:capitalize;"><b>Retail Sale</b></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">Total</th>
                                {{-- <th>{{ number_format($sale_products->sum('total_quantity')) }}</th> --}}
                                  <th>{{ number_format($opening_stock->sum('total_quantity') + $local_sale_products->sum('total_quantity')) }}
                                {{-- <th></th> --}}
                            </tr>
                        </tfoot>

                    </table>


                </div>
            </div>
        </div>

    </div>
</div>
