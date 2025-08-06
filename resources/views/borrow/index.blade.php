@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Borrow Person List</h5>
                <a href="{{ route('borrow.create') }}" class="btn btn-primary btn-sm mb-10">Add New</a>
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
                                <th>Address</th>
                                <th>Balance</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $value)
                                <tr>
                                    <td>{{ $value->id }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->branch->name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->contact_number }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->address }}</td>
                                    <td style="text-transform:capitalize;">{{ number_format($value->balance, 2) }}</td>
                                    <td>
                                        <div style="display: flex;gap:5px">
                                            <a href="{{ route('borrow.show', $value->id) }}"
                                                class="btn btn-success btn-sm">Ledger</a>
                                            <a href="{{ route('borrow.edit', $value->id) }}"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            <form method="POST" action="{{ route('borrow.destroy', $value->id) }}">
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
