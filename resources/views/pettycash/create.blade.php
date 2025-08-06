@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Software Start</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'pettycash.store','method' => 'post','files' => true]) !!}
                            <div class="row">


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Pettycash Balance <span style="color: red;">*</span></label>
                                        <input class="form-control" type="number" step="any" name="pettycash_balance" value="{{ old('pettycash_balance') }}" required>
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Opening Date <span style="color: red;">*</span></label>
                                        <input class="form-control datetimepicker_5" type="text" name="opening_date" value="{{ old('opening_date') ? old('opening_date') : date("d-m-Y") }}" required>
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Remarks </label>
                                        <textarea name="remarks" class="form-control"></textarea>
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