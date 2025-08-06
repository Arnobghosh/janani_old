@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Receive Invest List</h5>
                <a href="{{ route('invest.return') }}" class="btn btn-primary btn-sm mb-10">Return Invest</a>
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
                                <th>Branch</th>
                                <th>Add By</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Return Amount</th>
                                <th>Profit Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $value)
                                <tr>
                                    <td>{{ $value->id }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ date('d-m-Y h:i A', strtotime($value->on_invest_date)) }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->branch ? $value->branch->name : '' }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->added_by ? $value->added_by->name : '' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->investor->investor_name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->investor->mobile }}</td>
                                    <td style="text-transform:capitalize;">{{ number_format($value->return_amount, 2) }}
                                    </td>
                                    <td style="text-transform:capitalize;">{{ number_format($value->profit_amount, 2) }}
                                    </td>
                                    <td>
                                        <div style="display: flex;gap:5px">
                                            <a href="{{ URL::to('investdelete/' . $value->id) }}"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure to delete this')">Delete</a>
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
