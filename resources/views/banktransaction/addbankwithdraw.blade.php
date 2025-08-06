@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Add Bank Withdraw</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['id' => 'collection','method' => 'post','files' => true]) !!}
                            <div class="row">

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Bank<span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="bank_id" name="bank_id" required>
                                            <option value="">Select an option</option>
                                            @foreach($all_bank as $bank)
                                            <option value="{{ $bank->id }}" bank_balance="{{ $bank->bank_balance }}" {{ old('bank_id') == $bank->id ? 'selected' : '' }}>{{ $bank->bank_name." ".$bank->account_number }}</option>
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
                                        <label>Withdraw Amount <span style="color: red;">*</span></label>
                                        <input class="form-control" type="number" step="any" name="withdraw_amount" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Confirm Withdraw Amount <span style="color: red;">*</span></label>
                                        <input class="form-control" type="number" step="any" name="confirm_withdraw_amount" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Transaction Note </label>
                                        <textarea name="tranaction_note" class="form-control">{{ old('tranaction_note') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Remarks </label>
                                        <textarea name="remarks" class="form-control">{{ old('remarks') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Transaction Date <span style="color: red;">*</span></label>
                                        <input class="form-control datetimepicker_5" type="text" name="transaction_date" value="{{ date("d-m-Y") }}" required>
                                    </div>
                                </div>

                            </div>


                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit" id="collection_button">Submit</button></div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
@section('script')
<script>

    $("#bank_id").change(function(e){
        e.preventDefault();
        
        var bank_balance = $("#bank_id :selected").attr('bank_balance');

        if(bank_balance){
            $("[name=bank_balance]").val(bank_balance);
        }else{
            $("[name=bank_balance]").val('');
        }
        
    })

    $("#collection").submit(function(e){
        e.preventDefault();

        let myForm      = document.getElementById('collection');
        let formData    = new FormData(myForm);

        $("#collection_button").prop('disabled', true);
        
        $.ajax({
            'url':"{{ route('bank.withdrawstore') }}",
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
                        title: `Thanks! Bank withdraw successfully completed`,
                        showConfirmButton: false,
                        timer: 2999
                    });

                    setTimeout(() => {
                        location.reload();
                    }, 3000);


                }else{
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
