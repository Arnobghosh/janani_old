@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-6 col-12 col-md-6">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Import Excel Product</h5>
                        <div>
                            <a href="{{ URL::to('public/product_import.xlsx') }}" class="btn btn-success btn-sm" download="">Download Sample</a>
                        </div>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'products.import', 'method' => 'post', 'files' => true]) !!}
                        <div class="row">

                            <div class="col-12">
                                <div class="form-group mb-4">
                                    <label>Select Excel File </label>
                                    <input class="form-control" type="file" name="file" required>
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

