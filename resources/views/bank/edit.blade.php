@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Edit Bank / Mobile Bank</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => ['bank.update', $bank->id], 'method' => 'put', 'files' => true]) !!}
                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Bank Type<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="type" name="type" required>
                                        <option value="">Select an option</option>
                                        <option {{ $bank->type == 'Cash' ? 'selected' : '' }} value="Cash">Cash</option>
                                        <option value="Bank" {{ $bank->type == 'Bank' ? 'selected' : '' }}>Bank</option>
                                        <option value="Mobile Bank" {{ $bank->type == 'Mobile Bank' ? 'selected' : '' }}>
                                            Mobile
                                            Bank</option>
                                        <option value="Others" {{ $bank->type == 'Others' ? 'selected' : '' }}>Others
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Bank Name<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="bank_name"
                                        value="{{ $bank->bank_name }}" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 bank_class {{ $bank->type == 1 ? '' : 'd-none' }}">
                                <div class="form-group mb-4">
                                    <label>Branch Name <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="branch_name"
                                        value="{{ $bank->branch_name }}" {{ $bank->type == 1 ? 'required' : '' }}>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 bank_class {{ $bank->type == 1 ? '' : 'd-none' }}">
                                <div class="form-group mb-4">
                                    <label>Account Name <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="account_name"
                                        value="{{ $bank->account_name }}" {{ $bank->type == 1 ? 'required' : '' }}>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Account Number <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="account_number"
                                        value="{{ $bank->account_number }}" required>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Remarks </label>
                                    <textarea name="remarks" class="form-control">{{ $bank->remarks }}</textarea>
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
