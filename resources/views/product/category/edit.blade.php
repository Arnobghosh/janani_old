@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Edit Category</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => ['category.update', $info->id], 'method' => 'put', 'files' => true]) !!}

                            <div class="form-group mb-4">
                                <label>Category Name<span style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="category_name" value="{{ $info->category_name }}" required="">
                            </div>
                        
                            <div class="form-group">
                                <button class="btn btn-primary mr-2" type="submit">Submit</button>
                            </div>
                        
                        {!! Form::close() !!}
                    
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
