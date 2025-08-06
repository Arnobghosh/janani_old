@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Designation Edit</h5>
                        <a href="{{ url('designation') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        @include('components.alert')
                        <form action="{{ url('designation', $data->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Branch<span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="branch_id" name="branch_id" required>
                                            <option value="">Select an option</option>
                                            @foreach ($all_branch as $branch)
                                                <option value="{{ $branch->id }}"
                                                    {{ $data->branch_id == $branch->id ? 'selected' : '' }}>
                                                    {{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                {{-- designation Name  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Designation Name<span style="color: red;">*</span></label>
                                        <input placeholder="Enter Designation Name"
                                            class="form-control @error('name') is-invalid @enderror" type="text"
                                            name="name" value="{{ old('name', $data->name) }}">
                                    </div>
                                </div>


                                <input type="hidden" name="user_id" value="{{ $data->user_id }}">

                                {{-- Status  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="status" class="form-label">Status *</label>
                                        <select id="status" name="status"
                                            class="form-control @error('status') is-invalid @enderror">
                                            <option value="">Select status Type</option>
                                            <option value="1" @if (old('status', $data->status) == '1') selected @endif>Active
                                            </option>
                                            <option value="0" @if (old('status', $data->status) == '0') selected @endif>
                                                Inactive
                                            </option>
                                        </select>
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
