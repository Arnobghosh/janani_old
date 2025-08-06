@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Company Settings </h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'setting.store','method' => 'post','files' => true]) !!}
                            <div class="row">

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Company Name <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="company_name" value="<?php echo $setting?->company_name; ?>" required>
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Contact Number <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="mobile" value="{{ $setting?->mobile }}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Address <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="address" value="{{ $setting?->address }}" required>
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Email</label>
                                        <input class="form-control" type="email" name="email" value="{{ $setting?->email }}">
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Facebook Link</label>
                                        <input class="form-control" type="text" name="facebook_link" value="{{ $setting?->facebook_link }}">
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Website Link</label>
                                        <input class="form-control" type="text" name="web_address" value="{{ $setting?->web_address }}">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Low Stock Limit</label>
                                        <input class="form-control" type="number" name="low_stock" value="{{ $setting?->low_stock }}">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Logo </label>

                                        <input class="form-control" type="file" name="logo">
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
@section('script')
<script>
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2();

        $('#multiselect_1').multiSelect();
    });
</script>
@endsection
