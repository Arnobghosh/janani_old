@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Import Customer</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'customer.importstore','method' => 'post','files' => true]) !!}
                            <div class="row">

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>CSV File </label>
                                        <input class="form-control" type="file" name="file">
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
