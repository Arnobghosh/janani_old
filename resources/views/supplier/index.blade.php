@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Supplier List</h5>
                <a href="{{ route('supplier.create') }}" class="btn btn-primary btn-sm mb-10">Add Supplier</a>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Branch</th>
                                <th>Add By</th>
                                <th>Name</th>
                                <th>Contact Number</th>
                                <th>Address</th>
                                <th>Logo</th>
                                <th>Due</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $value)
                            <tr> 
                                <td>{{ $value->id }}</td>
                                <td style="text-transform:capitalize;">{{ $value->branch ? $value->branch->name : '' }}</td>
                                <td style="text-transform:capitalize;">{{ $value->added_by ? $value->added_by->name : '' }}</td>
                                <td style="text-transform:capitalize;">{{ $value->supplier_name }}</td>
                                <td style="text-transform:capitalize;">{{ $value->contact_number }}</td>
                                <td style="text-transform:capitalize;">{{ $value->address }}</td>
                                <td style="text-transform:capitalize;">
                                    @if($value->logo)
                                        <img src="{{ URL::to('public/images/supplier/'.$value->logo) }}" alt="" width="50" height="50">
                                    @endif
                                </td>
                                <td style="text-transform:capitalize;">{{ number_format($value->due_amount, 4) }}</td>
                                <td>
                                    <div style="display: flex;gap:5px">
                                        <a href="{{ route('supplier.show', $value->id) }}" class="btn btn-success btn-sm">Ledger</a>
                                        <a href="{{ route('supplier.edit', $value->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('supplier.destroy', $value->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this')">Delete</button>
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