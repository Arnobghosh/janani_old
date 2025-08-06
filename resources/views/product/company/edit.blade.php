@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Edit Company</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => ['company.update', $info->id],'method' => 'put','files' => true]) !!}
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Company Name<span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="company_name" value="{{ $info->company_name }}" required="">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Conact Number</label>
                                        <input class="form-control" type="text" name="contact_number" value="{{ $info->contact_number }}" >
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Address</label>
                                        <input class="form-control" type="text" name="address" value="{{ $info->address }}" >
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Logo </label>
                                        <br>
                                            <img src="{{ asset('public/images/company/'.$info->logo) }}" alt="" width="50" height="50">
                                        <br>
                                        <input class="form-control" type="file" name="logo" >
                                    </div>
                                </div>
                            </div>


                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit">Submit</button></div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
