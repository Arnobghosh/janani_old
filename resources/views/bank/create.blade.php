@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Add Bank / Mobile Bank</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'bank.store', 'method' => 'post', 'files' => true]) !!}
                        <div class="row">


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label for="branch_id">Select Branch<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="branch_id" name="branch_id" required>
                                        <option value="">Select an option</option>
                                        @foreach ($all_branch as $branch)
                                            <option value="{{ $branch->id }}"
                                                {{ Auth::user()->branch_id == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Bank Type<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="type" name="type" required>
                                        <option value="">Select an option</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Bank">Bank</option>
                                        <option value="Mobile Bank">Mobile Bank</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Bank Name<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="bank_name"
                                        value="{{ old('bank_name') }}" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6 bank_class">
                                <div class="form-group mb-4">
                                    <label>Account Name <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="account_name"
                                        value="{{ old('account_name') }}">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 bank_class">
                                <div class="form-group mb-4">
                                    <label>Branch Name <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="branch_name"
                                        value="{{ old('branch_name') }}">
                                </div>
                            </div>



                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Account Number <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="account_number"
                                        value="{{ old('account_number') }}" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Bank Balance <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="bank_balance"
                                        value="{{ old('bank_balance') }}" required>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Closing Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="closing_date"
                                        value="{{ old('closing_date') ? old('closing_date') : date('d-m-Y') }}" required>
                                </div>
                            </div>


                            <div class="col-12 col-md-12 col-lg-12">
                                <div class="form-group mb-4">
                                    <label>Remarks </label>
                                    <textarea name="remarks" class="form-control"></textarea>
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
@section('script')
    <script>
        $("#type").change(function(e) {
            e.preventDefault();

            var type = $(this).val();
            if (type == "Bank") {
                $(".bank_class").removeClass('d-none');
                $("[name=account_name]").attr('required', true);
                $("[name=account_number]").attr('required', true);
            } else {
                $(".bank_class").addClass('d-none');
                $("[name=account_name]").attr('required', false);
                $("[name=account_number]").attr('required', false);
            }

        })
    </script>
@endsection
