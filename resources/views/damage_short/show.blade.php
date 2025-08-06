@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Damage Short Product List </h5>
                <h5 class="box-title text-primary">Company: {{ $damage_short_product->company?->company_name ?? '--' }} </h5>
                <h5 class="box-title">
                    Date {{ date('y-M-d h:i:s A', strtotime($damage_short_product->on_date ?? now())) }}
                </h5>
                <a href="{{ route('damage-short-product.index') }}" class="btn btn-primary btn-sm mb-10">Back</a>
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
                                <th>Box Qty</th>
                                <th>Single Qty</th>
                                <th>Total Qty</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($damage_short_product->damage_short_list as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->product->product_name ?? '--' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->box_quantity ?? '--' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->single_quantity ?? '--' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->total_qty ?? '--' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->total_price ?? '--' }}</td>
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
