@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title"> Damage Return Products</h5>
                <a href="{{ route('damage-return.index') }}" class="btn btn-primary btn-sm mb-10"> Back</a>
            </div>
            <div class="card-body">
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Product/th>
                                <th>Total Quantity</th>
                                <th>Price</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                      <tbody>
                            @foreach ($damage_return_products as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                     <td style="text-transform: capitalize;">
                                        {{ $value->product?->product_name ?? '--' }}
                                    </td>
                                    <td>{{ $value->qty  ?? "0" }}</td>
                                    <td>{{ $value->price  ?? "0" }}</td>
                                    <td>{{ $value->qty * $value->price }}</td>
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
@section('script')
    <script type="text/javascript">
    </script>
@endsection
