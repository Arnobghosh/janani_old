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

                        {!! Form::open(['route' => 'investors.store', 'method' => 'post', 'files' => true]) !!}
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Branch<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="branch_id" name="branch_id" required>
                                        <option value="">Select an option</option>
                                        @foreach ($all_branch as $branch)
                                            <option value="{{ $branch->id }}"
                                                {{ Auth::user()->branch_id == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Investor Name <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="investor_name"
                                        value="{{ old('investor_name') }}" required>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Mobile Number <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="mobile" value="{{ old('mobile') }}"
                                        required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Address</label>
                                    <input class="form-control" type="text" name="address" value="{{ old('address') }}">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Previous Invest <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" name="previous_invest"
                                        value="{{ old('previous_invest') }}" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Closing Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="opening_date"
                                        value="{{ old('opening_date') ? old('closing_date') : date('d-m-Y') }}" required>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Remarks </label>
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
