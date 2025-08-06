@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Collection</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['id' => 'collection', 'method' => 'post', 'files' => true]) !!}
                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Branch<span style="color: red;">*</span></label>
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
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Customer<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="customer_id" name="customer_id" required>
                                        <option value="">Select an option</option>
                                        @foreach ($all_customer as $customer)
                                            <option value="{{ $customer->id }}" due_amount="{{ $customer->due_amount }}"
                                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->full_name . '->' . $customer->address . '->' . $customer->mobile }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Due Amount<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="due_amount" value="" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Collection Method<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="bank_id" name="bank_id">
                                        <option value="">Select an option</option>
                                        @foreach ($all_bank as $bank)
                                            <option value="{{ $bank->id }}" bank_balance="{{ $bank->bank_balance }}"
                                                {{ old('bank_id') == $bank->id ? 'selected' : '' }}>
                                                {{ $bank->bank_name . ' ' . $bank->account_number }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Bank Balance<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="bank_balance" value="" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Collection Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="collection_amount"
                                        value="{{ old('collection_amount') }}" required>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Rebate Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="rebate_amount"
                                        value="{{ old('rebate_amount') }}">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Collection Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="collection_date"
                                        value="{{ old('collection_date') ? old('collection_date') : date('d-m-Y') }}"
                                        required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Remarks </label>
                                    <textarea name="remarks" class="form-control">{{ old('remarks') }}</textarea>
                                </div>
                            </div>

                        </div>


                        <div class="form-group"><button class="btn btn-primary mr-2" type="submit"
                                id="collection_button">Submit</button></div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
@section('script')
    <script>
        $("#customer_id").change(function(e) {
            e.preventDefault();

            var customer_due = $("#customer_id :selected").attr('due_amount');

            if (customer_due) {
                $("[name=due_amount]").val(customer_due)
            } else {
                $("[name=due_amount]").val('')
            }

        })

        $("#bank_id").change(function(e) {
            e.preventDefault();

            var bank_balance = $("#bank_id :selected").attr('bank_balance');

            if (bank_balance) {
                $("[name=bank_balance]").val(bank_balance);
            } else {
                $("[name=bank_balance]").val('');
            }

        })

        $("#collection").submit(function(e) {
            e.preventDefault();

            let myForm = document.getElementById('collection');
            let formData = new FormData(myForm);

            $("#collection_button").prop('disabled', true);

            $.ajax({
                'url': "{{ route('collection.store') }}",
                'data': formData,
                'processData': false, // prevent jQuery from automatically transforming the data into a query string.
                'contentType': false,
                'type': 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {


                    $("#collection_button").prop('disabled', false);
                    if (data.status == "success") {

                        $('#collection')[0].reset(); // Resetting the form

                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Collection memo create successfully`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 3000);


                    } else {
                        Swal.fire({
                            title: "Sorry !",
                            text: `${data.message}`,
                            type: "error"
                        });
                        return false
                    }
                }
            })


        })
    </script>
@endsection
