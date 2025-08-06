@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Add Customer</h5>
                        <a href="{{ route('customer.index') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'customer.store', 'method' => 'post', 'files' => true]) !!}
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
                            {{-- Customer Name --}}
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Customer Name <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="full_name"
                                        value="{{ old('full_name') }}" required>
                                </div>
                            </div>

                            {{-- Mobile Number --}}
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Mobile Number <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="mobile" value="{{ old('mobile') }}"
                                        required>
                                </div>
                            </div>

                            {{-- Area --}}
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Area <span style="color: red;">*</span></label>
                                    <select required
                                        class="form-control select2_demo @error('area_id') is-invalid @enderror"
                                        name="area_id">
                                        <option value="">Select an Area</option>
                                        @foreach ($areas as $area)
                                            <option value="{{ $area->id }}"
                                                {{ old('area_id') == $area->id ? 'selected' : '' }}>
                                                {{ $area->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Staff --}}
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Staff</label><span style="color: red;">*</span>
                                    <select required
                                        class="form-control select2_demo @error('staff_id') is-invalid @enderror"
                                        name="staff_id">
                                        <option value="">Select a staff</option>
                                        @foreach ($staffs as $staff)
                                            <option value="{{ $staff->id }}"
                                                {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                                {{ $staff->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Address --}}
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Address</label>
                                    <input class="form-control" type="text" name="address" value="{{ old('address') }}">
                                </div>
                            </div>

                            {{-- Previous Due --}}
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Previous Due <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" name="previous_due" step="any"
                                        value="{{ old('previous_due') }}" required>
                                </div>
                            </div>

                            {{-- Closing Date --}}
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Closing Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="closing_date"
                                        value="{{ old('closing_date', date('d-m-Y')) }}" required>
                                </div>
                            </div>

                            {{-- Remarks --}}
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Remarks</label>
                                    <textarea name="note" class="form-control">{{ old('note') }}</textarea>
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
