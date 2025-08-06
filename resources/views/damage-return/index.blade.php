@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title"> Damage Return List</h5>
                <a href="{{ route('damage-return.create') }}" class="btn btn-primary btn-sm mb-10"> Damage Return</a>
            </div>
            <div class="card-body">
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Invoice</th>
                                <th>Company</th>
                                <th>Supplier</th>
                                <th>Total Quantity</th>
                                <th>Total Price</th>
                                <th>Note</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($damage_returns as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $value->invoice ?? '0' }}</td>
                                    <td style="text-transform: capitalize;">
                                        {{ $value->company?->company_name ?? '--' }}
                                    </td>
                                    <td style="text-transform: capitalize;">
                                        {{ $value->supplier?->supplier_name ?? '--' }}
                                    </td>
                                    <td>{{ $value->total_qty ?? '0' }}</td>
                                    <td>{{ number_format($value->total_price, 2) }}</td>
                                    <td>{{ $value->note ?? '--' }}</td>
                                    <td>{{ $value->sale_date ?? '--' }}</td>
                                    <td>
                                        <form action="{{ route('damage-return.destroy', $value->id) }}" method="POST"
                                            style="display:inline-block;"
                                            onsubmit="return confirm('Are you sure to delete this?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                        </form>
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
