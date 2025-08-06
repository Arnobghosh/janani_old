@extends('admin.masterAdmin')
@section('content')
<div class="page-content fade-in-up">
    <!-- BEGIN: Page heading-->
    <div class="page-heading">
        <div class="page-breadcrumb">
            <h1 class="page-title">Damage Product Reports</h1>
        </div>
    </div>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-body">

                <form class=" form-success mb-4" method="post">
                    <div class="row">


                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="">Brand</label>
                                <div class="md-form m-0">
                                    <select class="form-control select2_demo" name="brand_id" id="brand_id">
                                        <option value="">Select an option</option>
                                        @foreach($all_company as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->company_name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="">Select Category</label>
                                <div class="md-form m-0">
                                    <select class="form-control select2_demo" name="category_id" id="category_id">
                                        <option value="">Select an option</option>
                                        @foreach($all_category as $category)
                                            <option value="{{ $category->id }}">{{ $category->category_name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <button class="btn btn-primary btn-block" id="report" type="submit" style="margin-top:28px">REPORTS</button>
                            </div>
                        </div>
                        
                    </div>
                {!! Form::close() !!}
            </div>
        </div>
        <center><img src="{{URL::to('images/12.gif')}}" style="display: none;" id="loader" alt=""></center>
        <span id="get_content"></span>

    </div>
    <!-- END: Page content-->
</div>
@endsection

@section('script')
   <script>

     $('#report').click(function(e){
       e.preventDefault();

       var brand_id         = $('#brand_id').val();
       var category_id      = $('#category_id').val();

        $('#loader').removeAttr( 'style' );
            $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"{{ url('/getdamagestockreport') }}",
            'type':'get',
            'dataType':'text',
            data:{
                brand_id:brand_id,
                category_id:category_id,
            },
            success:function(data)
            {
                console.log(data);

                if(data =='f1'){
                    $('#loader').attr("style", "display: none;");
                }else{
                    $('#loader').attr("style", "display: none;");
                    $('#get_content').html(data);
                }
            }
        });
    });
    </script>

@endsection
