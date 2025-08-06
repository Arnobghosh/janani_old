@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Color Stock List</h5>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Product</th>
                                <th>Variant</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $key => $value)
                            <tr>
                                <td>{{ $key+1 }}</td>
                                <td style="text-transform:capitalize;">{{ $info->product_name }}</td>
                                <td style="text-transform:capitalize;">{{ $value->color->color_name }}</td>
                                <td style="text-transform:capitalize;">
                                    <?php
                                        $color_stock_info = \App\Models\ColorStock::where('product_id', $value->product_id)->where('color_id', $value->color_id)->first();

                                        echo $color_stock_info?->available_stock;
                                    ?>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->

@endsection
