@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Edit Supplier</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => ['supplier.update', $supplier->id],'method' => 'put','files' => true]) !!}
                            <div class="row">

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Supplier Name <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="supplier_name" value="{{ $supplier->supplier_name }}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Contact Number <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="contact_number" value="{{ $supplier->contact_number }}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Address</label>
                                        <input class="form-control" type="text" name="address" value="{{ $supplier->address }}">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Logo </label>
                                        <br>
                                            <img src="{{ URL::to('public/images/supplier/'.$supplier->logo) }}" alt="" style="width:50px;height:50px">
                                        <br>
                                        <input class="form-control" type="file" name="logo" >
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Remarks </label>
                                        <textarea name="remarks" class="form-control">{{ $supplier->remarks }}</textarea>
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
