@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Add Investor</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => ['investors.update', $investor->id],'method' => 'put','files' => true]) !!}
                            <div class="row">

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Investor Name <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="investor_name" value="{{ $investor->investor_name }}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Mobile Number <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="mobile" value="{{ $investor->mobile }}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Address</label>
                                        <input class="form-control" type="text" name="address" value="{{ $investor->address }}">
                                    </div>
                                </div>

                            </div>

                            <input type="hidden" name="investor_id" value="{{ $investor->id }}">

                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit">Submit</button></div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
