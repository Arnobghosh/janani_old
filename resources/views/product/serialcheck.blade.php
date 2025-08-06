@extends('admin.masterAdmin')
@section('content')
<div class="page-content fade-in-up">
    <!-- BEGIN: Page heading-->
    <div class="page-heading">
        <div class="page-breadcrumb">
            <h1 class="page-title">Serial Search</h1>
        </div>
    </div>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-body">
        
                <form id="getserialdata" class=" form-success mb-4" method="post">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="">Serial Number <span class="material-icons" style="color: red;font-size: 10px;">star_rate</span></label>
                                <div class="md-form m-0">
                                    <input class="form-control" type="text" id="serial_number" name="serial_number" placeholder="Enter Serial Number" required>
                                </div>
                                <span class="text-danger d-none">Serial Not Found.</span>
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


    $("#getserialdata").click(function(e){
        e.preventDefault();
    })

    $("#getserialdata").submit(function(e){
        e.preventDefault();

        var serial_number = $('#serial_number').val();
    
        $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"{{ url('/getserialstatus') }}",
            'type':'get',
            'dataType':'text',
            data:{
                serial_number:serial_number,
            },
            beforeSend: function() {
                $('#loader').removeAttr( 'style' );
            },
            success:function(data)
            {
                $('#loader').attr("style", "display: none;");
                if(data =='f1'){
                    $('#loader').attr("style", "display: none;");
                    $(".text-danger").removeClass( 'd-none' );
                }else{
                    $('#loader').attr("style", "display: none;");
                    $(".text-danger").addClass( 'd-none' );
                    $('#get_content').html(data);
                }
            },
            complete: function() {
                // Always hide the loader once the request completes (either success or error)
                $('#loader').attr("style", "display: none;");
            }
        });


    })


     $('#serial_number').change(function(e){
       e.preventDefault();

       var serial_number = $('#serial_number').val();
    
        $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"{{ url('/getserialstatus') }}",
            'type':'get',
            'dataType':'text',
            data:{
                serial_number:serial_number,
            },
            beforeSend: function() {
                $('#loader').removeAttr( 'style' );
            },
            success:function(data)
            {
                $('#loader').attr("style", "display: none;");
                if(data =='f1'){
                    $(".text-danger").removeClass( 'd-none' );
                }else{
                    $(".text-danger").addClass( 'd-none' );
                    $('#get_content').html(data);
                }
            },
            complete: function() {
                // Always hide the loader once the request completes (either success or error)
                $('#loader').attr("style", "display: none;");
            }
        });
    });
    </script>
@endsection
