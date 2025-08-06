@extends('admin.masterAdmin')
@section('content')
    <div class="page-content fade-in-up">
        <!-- BEGIN: Page heading-->
        <div class="page-heading">
            <div class="page-breadcrumb">
                <h1 class="page-title">Daily Sale Reports</h1>
            </div>
        </div>
        <!-- BEGIN: Page content-->
        <div>
            <div class="card">
                <div class="card-body">

                    @include('components.alert')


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
                                <label class="">Company</label>
                                <div class="md-form m-0">
                                    <select class="form-control select2_demo" name="company_id" id="company_id">
                                        <option value="">Select an option</option>
                                        @foreach($all_brand as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->company_name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">Select Staff</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="staff_id" id="staff_id">
                                            <option value="">Select an option</option>
                                            @foreach ($staffs as $customer)
                                                <option value="{{ $customer->id }}">{{ $customer->name }} ->
                                                    {{ $customer->number }} -> {{ $customer->email ?? '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">Select AddedBy</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="user_id" id="user_id">
                                            <option value="">Select an option</option>
                                            @foreach ($all_user as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }} -
                                                    {{ $user->email }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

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
            <center><img src="{{ URL::to('images/12.gif') }}" style="display: none;" id="loader" alt=""></center>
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
            var staff_id = $('#staff_id').val();
            var user_id = $('#user_id').val();
            var company_id = $('#company_id').val();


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
                'url': "{{ url('/getdailysalereport') }}",
                'type': 'get',
                'dataType': 'text',
                data: {
                    from_date: from_date,
                    to_date: to_date,
                    staff_id: staff_id,
                    user_id: user_id,
                    company_id: company_id,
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
