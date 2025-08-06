@extends('admin.masterAdmin')
@section('content')
    <div class="page-content fade-in-up">
        <!-- BEGIN: Page heading-->
        <div class="page-heading">
            <div class="page-breadcrumb">
                <h1 class="page-title">Exchange</h1>
            </div>
        </div>
        <!-- BEGIN: Page content-->
        <div>
            <div class="card">
                <div class="card-body">
                    {!! Form::open(['route' => 'exchange.invoice', 'method' => 'get', 'files' => true]) !!}
                    <div class="row">

                        <div class="col-md-10">
                            <div class="form-group">
                                <label class="">Invoice</label>
                                <div class="md-form m-0">
                                    @if (Session::has('error'))
                                        <p class="text-danger">{{ Session::get('error') }}</p>
                                    @endif
                                    <input type="text" class="form-control" name="invoice" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <button class="btn btn-primary btn-block" id="report" type="submit"
                                    style="margin-top:28px">Search</button>
                            </div>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>

        </div>
        <!-- END: Page content-->
    </div>
@endsection
