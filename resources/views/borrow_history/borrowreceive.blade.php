@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Borrow Receive</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'receive.store', 'method' => 'post', 'files' => true]) !!}
                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Branch<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="branch_id" name="branch_id" required>
                                        <option value="">Select an option</option>
                                        @foreach ($all_branch as $branch)
                                            <option value="{{ $branch->id }}"
                                                {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Borrow Person<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="borrow_id" name="borrow_id" required>
                                        <option value="">Select an option</option>
                                        @foreach ($borrow as $person)
                                            <option value="{{ $person->id }}"
                                                {{ old('borrow_id') == $person->id ? 'selected' : '' }}
                                                data-borrow-balance="{{ $person->balance }}">{{ $person->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Borrow Balance<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="borrow_balance" value=""
                                        readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Borrow Type<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="bank_id" name="bank_id">
                                        <option value="">Select an Option</option>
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
                                    <label>Borrow Receive Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="back_amount"
                                        value="{{ old('back_amount') }}" required>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Confirm Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="confirm_amount"
                                        value="{{ old('confirm_amount') }}" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Transaction Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="transaction_date"
                                        value="{{ old('transaction_date') ? old('transaction_date') : date('d-m-Y') }}"
                                        required>
                                </div>
                            </div>

                            <div class="col-12">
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
        $(document).ready(function() {
            $('#branch_id').change(function() {
                var branchId = $(this).val();

                if (branchId) {
                    $.ajax({
                        url: "{{ route('borrow.branch', ':id') }}".replace(':id', branchId),
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            $('#borrow_id').empty();
                            $('#borrow_id').append(
                                '<option value="">Select an option</option>');

                            $.each(response, function(key, person) {
                                $('#borrow_id').append(
                                    `<option value="${person.id}" data-borrow-balance="${person.balance}">${person.name}</option>`
                                );
                            });
                        },
                        error: function() {
                            alert('Failed to load borrowers.');
                        }
                    });
                } else {
                    $('#borrow_id').empty().append('<option value="">Select an option</option>');
                }
            });
        });
        $("#bank_id").change(function(e) {
            e.preventDefault();

            var bank_balance = $("#bank_id :selected").attr('bank_balance');

            if (bank_balance) {
                $("[name=bank_balance]").val(bank_balance);
            } else {
                $("[name=bank_balance]").val('');
            }

        })


        $("#borrow_id").change(function(e) {
            e.preventDefault();

            var borrow_balance = $("#borrow_id :selected").attr('data-borrow-balance');
            $("[name=borrow_balance]").val(borrow_balance);
        });
    </script>
@endsection
