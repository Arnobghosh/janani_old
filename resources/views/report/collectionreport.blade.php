@extends('admin.masterAdmin')
@section('content')
    <div class="page-content fade-in-up">
        <!-- BEGIN: Page heading-->
        <div class="page-heading">
            <div class="page-breadcrumb">
                <h1 class="page-title">Collection Reports</h1>
            </div>
        </div>
        <!-- BEGIN: Page content-->
        <div>
            <div class="card">
                <div class="card-body">
                    <?php if(Session::get('success') != null) { ?>
                    <div class="alert alert-info alert-dismissible" role="alert">
                        <a href="#" class="fa fa-times" data-dismiss="alert" aria-label="close"></a>
                        <strong><?php echo Session::get('success'); ?></strong>
                        <?php Session::put('success', null); ?>
                    </div>
                    <?php } ?>
                    <?php
                if(Session::get('failed') != null) { ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <a href="#" class="fa fa-times" data-dismiss="alert" aria-label="close"></a>
                        <strong><?php echo Session::get('failed'); ?></strong>
                        <?php echo Session::put('failed', null); ?>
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
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">From <span class="material-icons"
                                            style="color: red;font-size: 10px;">star_rate</span></label>
                                    <div class="md-form m-0">
                                        <input class="form-control datetimepicker_5" value="{{ date('d-m-Y') }}"
                                            type="text" id="from_date" name="from_date" placeholder="Select date"
                                            required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">To <span class="material-icons"
                                            style="color: red;font-size: 10px;">star_rate</span></label>
                                    <div class="md-form m-0">
                                        <input class="form-control datetimepicker_5" type="text" id="to_date"
                                            name="to_date" value="{{ date('d-m-Y') }}" placeholder="Select date" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">Select Customer</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="customer_id" id="customer_id">
                                            <option value="">Select an option</option>
                                            @foreach ($all_customer as $customer)
                                                <option value="{{ $customer->id }}">{{ $customer->full_name }} ->
                                                    {{ $customer->mobile }}-> {{ $customer->address ?? '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">Select bank</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="bank_id" id="bank_id">
                                            <option value="">All</option>
                                            @foreach ($all_bank as $bank)
                                                <option value="{{ $bank['id'] }}">{{ $bank['bank_name'] }} -
                                                    {{ $bank['account_number'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">Select bank</label>
                                    <div class="md-form m-0">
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
                            </div>

                            <div class="col-md-1">
                                <div class="form-group">
                                    <label class=""> AddedBy</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="user_id" id="user_id">
                                            <option value="">Select an option</option>
                                            @foreach ($all_user as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="col-md-1">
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
                    </div> --}}

                            <div class="col-md-1">
                                <div class="form-group">
                                    <button class="btn btn-primary btn-block" id="report" type="submit"
                                        style="margin-top:28px">REPORTS</button>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}
                </div>
            </div>
            <center><img src="{{ URL::to('images/12.gif') }}" style="display: none;" id="loader" alt="">
            </center>
            <span id="get_content"></span>

        </div>
        <!-- END: Page content-->
    </div>
@endsection

@section('script')
    <script>
        $('#report').click(function(e) {
            e.preventDefault();
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            var customer_id = $('#customer_id').val();
            var user_id = $('#user_id').val();
            var type = $('#type').val();
            var bank_id = $('#bank_id').val();


            if (from_date == '') {
                alert('Select From Date');
                return false;
            }
            if (to_date == '') {
                alert('Select To Date');
                return false;
            }


            $('#loader').removeAttr('style');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ url('/getcollectionreport') }}",
                'type': 'get',
                'dataType': 'text',
                data: {
                    from_date: from_date,
                    to_date: to_date,
                    customer_id: customer_id,
                    user_id: user_id,
                    bank_id: bank_id,
                    type: type,
                },
                success: function(data) {
                    if (data == 'f1') {
                        $('#loader').attr("style", "display: none;");
                    } else {
                        $('#loader').attr("style", "display: none;");
                        $('#get_content').html(data);
                    }
                }
            });
        });
    </script>
@endsection
