@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-6 col-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Single SMS Marketing</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'borrow.store','method' => 'post','files' => true]) !!}
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mb-4">
                                        <label>Mobile Number <span class="text-danger">Seprate Number Use Enter</span> </label>
                                        <textarea name="mobile_number" class="form-control" required>{{ old('mobile_number') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-4">
                                        <label>Message <span class="text-danger">*</span></label>
                                        <textarea name="remarks" class="form-control">{{ old('remarks') }}</textarea>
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
