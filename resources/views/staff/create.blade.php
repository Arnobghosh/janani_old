@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Staff</h5>
                        <a href="{{ url('staff') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        @include('components.alert')
                        <form action="{{ url('staff') }}" method="POST" enctype="multipart/form-data">
                            @csrf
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
                                {{-- Staff name  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="name" class="form-label">Staff Name <span
                                                style="color: red;">*</span></label>
                                        <input required type="text" id="name" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            placeholder="Enter Staff Name" value="{{ old('name') }}">
                                    </div>
                                </div>

                                {{-- degree_id  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Designation/Degree<span style="color: red;">*</span></label>
                                        <select required
                                            class="form-control select2_demo @error('degree_id') is-invalid @enderror"
                                            id="degree_id" name="degree_id">
                                            <option value="">Select a Degree</option>
                                            @foreach ($degrees as $degree)
                                                <option value="{{ $degree->id }}"
                                                    {{ old('degree') == $degree->id ? 'selected' : '' }}>
                                                    {{ $degree->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>


                                {{-- Mobile Number  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="number" class="form-label">Mobile Number <span
                                                style="color: red;">*</span></label>
                                        <input required type="number" id="number" name="number"
                                            class="form-control @error('number') is-invalid @enderror"
                                            placeholder="Enter Staff Number" value="{{ old('number') }}">
                                    </div>
                                </div>


                                {{-- Email Address  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="email" class="form-label">Staff Email <span
                                                style="color: red;">*</span></label>
                                        <input required type="email" id="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            placeholder="Enter Staff Email" value="{{ old('email') }}">
                                    </div>
                                </div>


                                {{-- Present Address  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="present_address" class="form-label">Present Address <span
                                                style="color: red;">*</span></label>
                                        <textarea required id="present_address" name="present_address"
                                            class="form-control @error('present_address') is-invalid @enderror" placeholder="Enter Present Address">{{ old('present_address') }}</textarea>
                                    </div>
                                </div>

                                {{-- Permanent Address  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="permanent_address" class="form-label">Permanent Address </label>
                                        <textarea id="permanent_address" name="permanent_address"
                                            class="form-control @error('permanent_address') is-invalid @enderror" placeholder="Enter Permanent Address">{{ old('permanent_address') }}</textarea>
                                    </div>
                                </div>

                                {{-- Father Name  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="father_name" class="form-label">Father Name </label>
                                        <input type="text" id="father_name" name="father_name"
                                            class="form-control @error('father_name') is-invalid @enderror"
                                            placeholder="Enter Father Name" value="{{ old('father_name') }}">
                                        @error('father_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Mother Name  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="mother_name" class="form-label">Mother Name </label>
                                        <input type="text" id="mother_name" name="mother_name"
                                            class="form-control @error('mother_name') is-invalid @enderror"
                                            placeholder="Enter Mother Name" value="{{ old('mother_name') }}">
                                        @error('mother_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>


                                {{-- NID Number  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="nid" class="form-label">NID Number </label>
                                        <input type="number" id="nid" name="nid"
                                            class="form-control @error('nid') is-invalid @enderror"
                                            placeholder="Enter Staff NID Number" value="{{ old('nid') }}">
                                        @error('nid')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>


                                {{-- Contact Persone Name  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="contact_name" class="form-label">Contact Persone Name </label>
                                        <input type="text" id="contact_name" name="contact_name"
                                            class="form-control @error('contact_name') is-invalid @enderror"
                                            placeholder="Enter Contact Persone Name" value="{{ old('contact_name') }}">
                                        @error('contact_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Contact Persone Number  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="contact_number" class="form-label">Contact Persone Number </label>
                                        <input type="text" id="contact_number" name="contact_number"
                                            class="form-control @error('contact_number') is-invalid @enderror"
                                            placeholder="Enter Contact Persone Number"
                                            value="{{ old('contact_number') }}">
                                        @error('contact_number')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Contact Persone NID Number  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="contact_nid" class="form-label">Contact Persone NID Number </label>
                                        <input type="number" id="contact_nid" name="contact_nid"
                                            class="form-control @error('contact_nid') is-invalid @enderror"
                                            placeholder="Enter Contact Persone NID Number"
                                            value="{{ old('contact_nid') }}">
                                        @error('contact_nid')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Salary Amount  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="salary_amount" class="form-label">Salary Amount <span
                                                style="color: red;">*</span></label>
                                        <input required type="number" id="salary_amount" name="salary_amount"
                                            class="form-control @error('salary_amount') is-invalid @enderror"
                                            placeholder="Enter Staff Salary Amount" value="{{ old('salary_amount') }}">
                                        @error('salary_amount')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>


                                {{-- join_date  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Join Date <span style="color: red;">*</span></label>
                                        <input required
                                            class="form-control datetimepicker_5 @error('join_date') is-invalid @enderror"
                                            type="text" name="join_date"
                                            value="{{ old('join_date', date('Y-m-d')) }}">
                                    </div>
                                </div>

                                {{-- Status  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="status" class="form-label">Status <span
                                                style="color: red;">*</span></label>
                                        <select required id="status" name="status"
                                            class="form-control @error('status') is-invalid @enderror">
                                            <option value="">Select status Type</option>
                                            <option value="1" selected>
                                                Active
                                            </option>
                                            <option value="0" @if (old('status') == '0') selected @endif>
                                                Inactive
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                {{-- Salary Amount  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="salary_amount" class="form-label">Opening Balance </label>
                                        <input type="number" step="any" id="opening_balance" name="opening_balance"
                                            class="form-control @error('opening_balance') is-invalid @enderror"
                                            placeholder="Enter Staff Opening Balance"
                                            value="{{ old('opening_balance') }}">
                                        @error('opening_balance')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>





                                {{-- Image  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="img" class="form-label">Image</label>
                                        <input type="file" id="img" name="img"
                                            class="form-control @error('img') is-invalid @enderror">
                                        @error('img')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Staff NID   --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="nid_file" class="form-label">Staff NID </label>
                                        <input type="file" id="nid_file" name="nid_file"
                                            class="form-control @error('nid_file') is-invalid @enderror">
                                        @error('nid_file')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                {{-- note  --}}
                                <div class="col-12 col-md-12 col-lg-12">
                                    <div class="form-group mb-4">
                                        <label for="note" class="form-label">Note </label>
                                        <textarea id="note" name="note" class="form-control @error('note') is-invalid @enderror"
                                            placeholder="Enter Note">{{ old('note') }}</textarea>
                                        @error('note')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                            </div>


                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
