@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Account Transaction</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['id' => 'collection', 'method' => 'post', 'files' => true]) !!}
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6">
                                <h4 class="mb-4 mt-4">Sender Information</h4>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group mb-4">
                                            <label>Select Branch<span style="color: red;">*</span></label>
                                            <select class="form-control select2_demo" id="send_branch_id"
                                                name="send_branch_id">
                                                <option value="">Select an option</option>
                                                @foreach ($all_branch as $branch)
                                                    <option value="{{ $branch->id }}"
                                                        {{ old('send_branch_id') == $branch->id ? 'selected' : '' }}>
                                                        {{ $branch->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-4">
                                            <label>Account <span style="color: red;">*</span></label>
                                            <select class="form-control select2_demo send_bank_id" id="send_bank_id"
                                                name="send_bank_id" required>
                                                <option value="">Select an option</option>
                                                @foreach ($all_bank as $bank)
                                                    <option value="{{ $bank->id }}"
                                                        bank_balance="{{ $bank->bank_balance }}">{{ $bank->bank_name }} =>
                                                        {{ $bank->account_number }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-2">
                                            <label>Bank Balance<span style="color: red;">*</span></label>
                                            <input class="form-control" type="text" id="send_bank_balance"
                                                name="send_bank_balance" readonly>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-2">
                                            <label>Send Amount<span style="color: red;">*</span></label>
                                            <input class="form-control" type="number" step="any"
                                                name="send_deposit_amount" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-2">
                                            <label>Transaction Document</label>
                                            <input class="form-control" type="file" name="transaction_document">
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <h4 class="mb-4 mt-4">Receiver Information</h4>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group mb-4">
                                            <label>Select Branch<span style="color: red;">*</span></label>
                                            <select class="form-control select2_demo" id="branch_id" name="branch_id">
                                                <option value="">Select an option</option>
                                                @foreach ($transfer_branch as $branch)
                                                    <option value="{{ $branch->id }}"
                                                        {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                                        {{ $branch->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-4">
                                            <label>Account <span style="color: red;">*</span></label>
                                            <select class="form-control select2_demo bank_id" id="bank_id" name="bank_id"
                                                required>
                                                <option value="">Select an option</option>
                                                @foreach ($all_bank as $bank)
                                                    <option value="{{ $bank->id }}"
                                                        bank_balance="{{ $bank->bank_balance }}">{{ $bank->bank_name }} =>
                                                        {{ $bank->account_number }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-2">
                                            <label>Bank Balance<span style="color: red;">*</span></label>
                                            <input class="form-control" type="text" name="receive_bank_balance"
                                                value="" readonly>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-2">
                                            <label>Receive Amount<span style="color: red;">*</span></label>
                                            <input class="form-control" type="number" step="any" name="receive_amount"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-2">
                                            <label>Reference No</label>
                                            <input class="form-control" type="text" name="referance_no">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-2">
                                    <label>Transaction Note </label>
                                    <textarea name="tranaction_note" class="form-control">{{ old('tranaction_note') }}</textarea>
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
        $("#send_bank_type").change(function(e) {
            e.preventDefault();

            var bank_type = $(this).val();
            var branch_id = $("#send_branch_id :selected").val();

            if (bank_type == "Bank" || bank_type == "Mobile Bank") {
                $(".referance_no").removeClass("d-none");
            } else {
                $(".referance_no").addClass("d-none");
            }

            $("[name='send_bank_balance']").val('');
            $("[name='receive_amount']").val('');
            $("[name='bank_balance']").val('');

            // Perform the AJAX request to get accounts based on the selected bank type
            $.ajax({
                url: "{{ route('getbanktypewisebank') }}",
                type: 'GET',
                dataType: 'json',
                data: {
                    branch_id: branch_id,
                    bank_type: bank_type,
                },
                success: function(response) {

                    $('#send_bank_id').empty();
                    $('#send_bank_id').append(`<option value="">Select ${bank_type}</option>`);
                    $.each(response, function(index, item) {
                        $('#send_bank_id').append('<option value="' + item.id +
                            '" bank_balance="' + item.bank_balance + '">' + item.account
                            .bank_name + ' (' + item.branch.name + ')</option>');
                    });
                }
            });



        });

        $("#send_bank_id").change(function(e) {
            e.preventDefault();

            var bank_balance = $("#send_bank_id :selected").attr('bank_balance');

            if (bank_balance) {
                $("[name=send_bank_balance]").val(bank_balance);
            } else {
                $("[name=send_bank_balance]").val('');
            }

        });

        $("[name=send_deposit_amount]").keyup(function(e) {
            e.preventDefault();

            var send_deposit_amount = parseFloat($(this).val()) || 0;
            var bank_balance = parseFloat($("#send_bank_id :selected").attr('bank_balance')) || 0;

            console.log(send_deposit_amount, bank_balance);

            if (send_deposit_amount > bank_balance) {
                $(this).val(''); // Clear the input if deposit exceeds bank balance
                $("[name=receive_amount]").val('');
                alert("Deposit amount exceeds bank balance");
                return false;
            }

            // Update receive_amount field with bank balance if needed
            $("[name=receive_amount]").val(send_deposit_amount);
        });


        $("#bank_id").change(function(e) {
            e.preventDefault();

            var bank_balance = $("#bank_id :selected").attr('bank_balance');

            if (bank_balance) {
                $("[name=receive_bank_balance]").val(bank_balance);
            } else {
                $("[name=receive_bank_balance]").val('');
            }

        })

        $("#collection").submit(function(e) {
            e.preventDefault();

            let myForm = document.getElementById('collection');
            let formData = new FormData(myForm);
            let send_bank_id = formData.get('send_bank_id');
            let bank_id = formData.get('bank_id');
            let send_branch_id = formData.get('send_branch_id');
            let branch_id = formData.get('branch_id');


            if (send_bank_id == bank_id) {
                Swal.fire({
                    title: "Error!",
                    text: "Send and receive bank can't be same.",
                    type: "error",
                    icon: "warning",
                });
                return false;
            }


            $("#collection_button").prop('disabled', true);

            $.ajax({
                'url': "{{ route('bank.depositstore') }}",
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
                            title: `Thanks! Transaction successfully completed`,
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
