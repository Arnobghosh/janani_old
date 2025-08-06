@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title"> Damage Product List</h5>
                <a href="{{ route('damage.create') }}" class="btn btn-primary btn-sm mb-10">Add Damage</a>
            </div>
            <div class="card-body">
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Add By</th>
                                <th>Date</th>
                                <th>Invoice</th>
                                <th>Product</th>
                                <th>Company</th>
                                <th>Purchase Price</th>
                                <th>Box Size</th>
                                <th>S.Quantity</th>
                                <th>B.Quantity</th>
                                <th>T.Quantity</th>
                                <th>T.Price</th>
                                <th>Note</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($damages as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td style="text-transform: capitalize;">
                                        {{ $value->user?->name ?? '' }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($value->damage_date)->format('d-m-Y') }}
                                    </td>
                                    <td>{{ $value->invoice }}</td>
                                    <td style="text-transform: capitalize;">
                                        {{ $value->product?->product_name ?? '' }}
                                    </td>
                                    <td style="text-transform: capitalize;">
                                        {{ $value->company?->company_name ?? '' }}
                                    </td>
                                    <td>{{ number_format($value->purchase_price, 2) }}</td>
                                    <td>{{ $value->box_size }}</td>
                                    <td>{{ $value->single_quantity }}</td>
                                    <td>{{ $value->box_quantity }}</td>
                                    <td>{{ $value->total_quantity }}</td>
                                    <td>{{ number_format($value->total_price, 2) }}</td>
                                    <td>{{ $value->note }}</td>
                                    <td>
                                        @if ($value->type == 'Manual')
                                            <div style="display: flex; gap: 5px">
                                                <form method="POST" action="{{ route('damage.destroy', $value->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Are you sure to delete this?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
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
@section('script')
    <script type="text/javascript"></script>
@endsection
