@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Opening Stock List</h5>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Invoice</th>
                                <th>M.Invoice</th>
                                <th>Product</th>
                                <th>Box Size</th>
                                <th>Purchase</th>
                                <th>Box Quantity</th>
                                <th>Single Quantity</th>
                                <th>Total Quantity</th>
                                <th>Sub Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $key => $value)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ date('d-m-Y h:i A', strtotime($value->stock_date)) }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->invoice }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->manual_invoice }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->product->product_name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->product->box_size }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->purchase_price }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->box_quantity }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->quantity }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->box_quantity * $value->product->box_size + $value->quantity }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->total_purhcase_price }}</td>
                                    <td>
                                        <div style="display: flex;gap:10px">
                                            <form method="POST" action="{{ route('opstock.destroy', $value->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure to delete this categroy')">Delete</button>
                                            </form>
                                        </div>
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
