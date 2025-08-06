@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Edit Borrow Person</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => ['borrow.update', $borrow->id], 'method' => 'put','files' => true]) !!}
                            <div class="row">

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Name <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="name" value="{{ old('name', $borrow->name) }}" required>
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Mobile Number <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="contact_number" value="{{ old('contact_number', $borrow->contact_number) }}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Address</label>
                                        <input class="form-control" type="text" name="address" value="{{ old('address', $borrow->address) }}">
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
