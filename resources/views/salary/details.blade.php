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
                        <h5 class="box-title">Company Details</h5>
                        <a href="{{ url('company') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 col-12">
                               <li>Company Name : <b>{{ $data->company_name }}</b></li>
                                <li>Passport Number : <b>{{ $data->company_sl }}</b></li>
                                <li>Passport Name : <b>{{ $data->contact_person_name }}</b></li>
                                <li>Agency Name : <b>{{ $data->contact_person_number }}</b></li>
                                <li>Airline Name : <b>{{ $data->opening_balance }}</b></li>
                                <li>Flight Number : <b>{{ $data->balance }}</b></li>
                                <li>Flight Number : <b>{{ $data->salary_date }}</b></li>
                                <li>Flight Number : <b>
                                    @if ($data->status == 0)
                                                  <span class="badge badge-danger">{{'DeActive'}}</span>
                                                @else
                                                    <span class="badge badge-primary">{{'Active'}}</span>
                                                @endif
                                </b></li>
                            </div>
                            <a href="{{ url('company/' . $data->id . '/edit') }}" class="btn btn-primary">Edit</a>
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
