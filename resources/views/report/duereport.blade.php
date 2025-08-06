@extends('admin.masterAdmin')
@section('content')
<div class="page-content fade-in-up">
    <!-- BEGIN: Page heading-->
    <div class="page-heading">
        <div class="page-breadcrumb">
            <h1 class="page-title">Due Reports</h1>
        </div>
    </div>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-body">
                <?php if(Session::get('success') != null) { ?>
                <div class="alert alert-info alert-dismissible" role="alert">
                  <a href="#" class="fa fa-times" data-dismiss="alert" aria-label="close"></a>
                  <strong><?php echo Session::get('success') ;  ?></strong>
                  <?php Session::put('success',null) ;  ?>
                </div>
                <?php } ?>
                <?php
                if(Session::get('failed') != null) { ?>
                 <div class="alert alert-danger alert-dismissible" role="alert">
                  <a href="#" class="fa fa-times" data-dismiss="alert" aria-label="close"></a>
                 <strong><?php echo Session::get('failed') ; ?></strong>
                 <?php echo Session::put('failed',null) ; ?>
                </div>
                <?php } ?>

                  @if (count($errors) > 0)
                    @foreach ($errors->all() as $error)
                 <div class="alert alert-danger alert-dismissible" role="alert">
                   <a href="#" class="fa fa-times" data-dismiss="alert" aria-label="close"></a>
                  <strong>{{ $error }}</strong>
                </div>
                @endforeach
                @endif


            <form class=" form-success mb-4" method="post">
                <div class="row">

                    <div class="col-md-10">
                        <div class="form-group">
                            <label class="">Select Type</label>
                            <div class="md-form m-0">
                                <select class="form-control select2_demo" name="type" id="type">
                                    <option value="">All</option>
                                    <option value="1">Offline</option>
                                    <option value="2">Online</option>
                                </select>
                            </div>
                        </div>
                    </div>
            
                    <div class="col-md-2">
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
       var type        = $('#type').val();

       
        $('#loader').removeAttr( 'style' );
            $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"{{ url('/getduecustomer') }}",
            'type':'get',
            'dataType':'text',
            data:{
                type:type ,
            },
            success:function(data)
            {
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
