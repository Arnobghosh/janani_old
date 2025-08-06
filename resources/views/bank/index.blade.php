@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Bank List</h5>
                <a href="{{ route('bank.create') }}" class="btn btn-primary btn-sm mb-10">Add Bank</a>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Add By</th>
                                <th>Branch</th>
                                <th>Type</th>
                                <th>Bank Name</th>
                                <th>Bank Branch</th>
                                <th>Account Name</th>
                                <th>Account Number</th>
                                <th>Bank Balance</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $value)
                                <tr>
                                    <td>{{ $value->id }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->added_by ? $value->added_by->name : '' }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->branch ? $value->branch->name : '' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->type }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->bank_name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->branch_name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->account_name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->account_number }}</td>

                                    <td style="text-transform:capitalize;">{{ number_format($value->bank_balance, 2) }}</td>
                                    <td>
                                        <div style="display: flex;gap:5px">
                                            <a href="{{ route('bank.show', $value->id) }}"
                                                class="btn btn-success btn-sm">Transaction</a>
                                            <a href="{{ route('bank.edit', $value->id) }}"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            <form method="POST" action="{{ route('bank.destroy', $value->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure to delete this')">Delete</button>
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
