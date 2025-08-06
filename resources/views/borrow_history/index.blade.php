@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Borrow Money Send List</h5>
                <a href="{{ route('borrowhistory.create') }}" class="btn btn-primary btn-sm mb-10">Add New</a>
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
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Type</th>
                                <th>Money</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ date('d-m-Y h:i A', strtotime($value->transaction_date)) }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->branch->name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->borrow->name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->borrow->contact_number }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->bank_id == 0 ? 'Cash' : $value->bank->account_name }}</td>
                                    <td style="text-transform:capitalize;">{{ number_format($value->to_lend, 2) }}</td>
                                    <td style="text-transform: capitalize">{{ $value->remarks }}</td>
                                    <td>
                                        <div style="display: flex; gap: 5px;">
                                            <form method="POST" action="{{ route('borrowhistory.destroy', $value->id) }}"
                                                style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure to delete this?')">Delete</button>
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
