@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Password Change</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['url' => 'updateuserpassword','method' => 'post','files' => true]) !!}

                            <div class="form-group mb-4">
                                <label>Old Password<span style="color: red;">*</span></label>
                                <input class="form-control" type="password" name="old_password" value="{{ old('old_password') }}" required>
                                @error('old_password')
                                    <div style="color: red;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label>New Password <span style="color: red;">*</span></label>
                                <input class="form-control" type="password" step="any" name="password" value="{{ old('password') }}" required>
                            </div>


                            <div class="form-group mb-4">
                                <label>Confirm Password <span style="color: red;">*</span></label>
                                <input class="form-control" type="password" name="confirm_password" value="{{ old('confirm_password') }}" required>
                                @error('confirm_password')
                                    <div style="color: red;">{{ $message }}</div>
                                @enderror
                            </div>


                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit" id="collection_button">Submit</button></div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
