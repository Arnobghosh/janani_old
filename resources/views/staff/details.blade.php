@extends('admin.masterAdmin')
@section('content')
    <style>
        li {
            list-style: none
        }
    </style>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Staff Details </h5>
                        <a href="{{ url('staff') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 col-12 border-right">
                                @if ($data->img)
                                    <img src="{{ asset('image/staff') }}/{{ $data->img }}" alt="staff Image"
                                        width="90" height="90">
                                @else
                                    <img src="{{ asset('admin/assets/img/users/u1.jpg') }}" alt="data Image" width="80"
                                        height="80">
                                @endif
                                @if ($data->nid_file)
                                    <img src="{{ asset('image/nid-file') }}/{{ $data->nid_file }}" alt="staff Image"
                                        width="90" height="90">
                                @else
                                    <img src="{{ asset('admin/assets/img/users/u1.jpg') }}" alt="data Image" width="80"
                                        height="80">
                                @endif

                                <br>
                                <a href="{{ url('staff/' . $data->id . '/edit') }}"
                                    class="btn btn-info btn-sm mt-3 text-center">Edit</i></a>
                            </div>
                            <div class="col-md-9 col-12">
                                <li>Staff Name : <b>{{ $data->name }}</b></li>
                                <li>Staff Mobile Number : <b>{{ $data->number }}</b></li>
                                <li>Staff Email : <b>{{ $data->email ?? "" }}</b></li>
                                <li>Present Address : <b>{{ $data->present_address }}</b></li>
                                <li>Permanent Address : <b>{{ $data->permanent_address }}</b></li>
                                <li>Staff NID Number: <b>{{ $data->nid }}</b></li>
                                <li>Father's Name : <b>{{ $data->father_name }}</b></li>
                                <li>Mother's Name : <b>{{ $data->mother_name }}</b></li>
                                <li>Contact Person Name : <b>{{ $data->contact_name }}</b></li>
                                <li>Contact Person Number : <b>{{ $data->contact_number }}</b></li>
                                <li>Contact Person NID Number : <b>{{ $data->contact_nid }}</b></li>
                                <li>Staff Join Date : <b>{{ $data->join_date }}</b></li>
                                <li>Salary Amount : <b>{{ $data->salary_amount }}</b></li>
                                <li>Status :   @if ($data->status == '1')
                                                    <span class="badge bg-primary text-white">Active</span>
                                                @else
                                                 <span class="badge bg-danger text-white">Inactive</span>
                                                @endif</li>
                                <li>Created at : <b>{{ $data->created_at }}</b></li>
                                <li>Note : <p>{{ $data->note }}</p>
                                </li>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div><!-- END: Page content-->
@endsection
@section('script')
    </script>
@endsection
