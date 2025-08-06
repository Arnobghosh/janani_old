@extends('admin.masterAdmin')
@section('content')
<div class="page-content fade-in-up">
    <!-- BEGIN: Page heading-->
    <div class="page-heading">
        <div class="page-breadcrumb">
            <h1 class="page-title">Customer Ledger Reports</h1>
        </div>
    </div>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-body">

                <form class=" form-success mb-4" method="post">
                    <div class="row">

                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="">Date Range <span class="material-icons" style="color: red;font-size: 10px;">star_rate</span></label>
                                <div class="md-form m-0">
                                    <input class="form-control" id="daterange_5" type="text" name="date_range" placeholder="Select date" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-7">
                            <div class="form-group">
                                <label class="">Select Customer</label>
                                <div class="md-form m-0">
                                    <select class="form-control select2_demo" name="customer_id" id="customer_id">
                                        <option value="">Select an option</option>
                                        <?php foreach ($all_customers as $key => $customer): ?>
                                            <option value="{{ $customer->id }}" >{{ $customer->full_name }} - {{ $customer->mobile }} - {{ $customer->address }}</option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-1">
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

       var date_range       = $('#daterange_5').val();
       var customer_id      = $('#customer_id').val();


       if(date_range == ''){
            alert('Select From Date');
            return false ;
       }

       if(customer_id == ''){
            alert('Select Customer');
            return false ;
       }


        $('#loader').removeAttr( 'style' );
            $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"{{ url('/getcustomerlegderdata') }}",
            'type':'post',
            'dataType':'text',
            data:{
                date_range:date_range ,
                customer_id:customer_id ,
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

<script>
    $(function() {
        // Predefined Date Ranges example
        var start = moment().subtract(29, 'days');
        var end = moment();
        $('#daterange_5').daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            },
            buttonClasses: "btn",
            applyClass: "btn-primary",
            cancelClass: "btn-light",
            locale: {
                format: 'DD-MM-YYYY' // Specify the date format here
            }
        });
    });
</script>
@endsection
