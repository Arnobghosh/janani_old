@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Create Area</h5>
                        <a href="{{ route('area.index') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'area.store', 'method' => 'post', 'files' => true]) !!}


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

                        <div class="form-group mb-4">
                            <label>Area Name<span style="color: red;">*</span></label>
                            <input class="form-control" type="text" name="name" value="{{ old('category_name') }}"
                                required="">
                        </div>

                        <div class="form-group mb-4">
                            <label>Note</label>
                            <input class="form-control" type="text" name="note" value="{{ old('note') }}">
                        </div>

                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

                        <div class="form-group"><button class="btn btn-primary mr-2" type="submit">Submit</button></div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
