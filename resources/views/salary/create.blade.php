@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">All Field</h5>
                        <a href="{{ url('salary') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        <form action="{{ url('salary') }}" method="POST">
                            @csrf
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
                                {{-- date  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Date <span style="color: red;">*</span></label>
                                        <input required
                                            class="form-control datetimepicker_5 @error('salary_date') is-invalid @enderror"
                                            type="text" name="salary_date"
                                            value="{{ old('salary_date', date('Y-m-d')) }}">
                                    </div>
                                </div>

                                {{-- Salary Create  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Search Staff<span style="color: red;">*</span></label>
                                        <select required class="form-control select2_demo" id="staff_id" name="staff_id">
                                            <option value="">Select Staff</option>

                                            @foreach ($staffs as $staff)
                                                <option value="{{ $staff->id }}"
                                                    {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                                    {{ $staff->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>

                                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

                                {{-- Month   --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Search Month<span style="color: red;">*</span></label>
                                        <select required class="form-control select2_demo" id="month" name="month">
                                            <option value="">Select Month</option>

                                            @foreach ($months as $month)
                                                <option value="{{ $month->month_number }}"
                                                    {{ old('month') == $month->id ? 'selected' : '' }}>
                                                    {{ $month->month_name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                {{-- Year  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Year<span style="color: red;">*</span></label>
                                        <select required name="year" id="year" class="form-control">
                                            <option value="">Select Year</option>
                                            @for ($i = 2019; $i <= 2035; $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                {{-- show Salary Amount  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Salary Amount<span style="color: red;">*</span></label>
                                        <input step="any" required placeholder="Enter Salary Amount"
                                            class="form-control @error('amount') is-invalid @enderror" type="number"
                                            name="salary_amount" readonly>
                                    </div>
                                </div>



                                {{-- due Amount  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Due Amount<span style="color: red;">*</span></label>
                                        <input step="any" required placeholder="Enter Salary Amount"
                                            class="form-control @error('amount') is-invalid @enderror" type="number"
                                            name="due_amount" readonly>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Payment Method<span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="bank_id" name="bank_id" required>
                                            <option value="">Select an Option</option>
                                            @foreach ($all_bank as $bank)
                                                <option value="{{ $bank->id }}"
                                                    bank_balance="{{ $bank->bank_balance }}"
                                                    {{ old('bank_id') == $bank->id ? 'selected' : '' }}>
                                                    {{ $bank->bank_name . ' ' . $bank->account_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Bank Balance<span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="bank_balance" value=""
                                            readonly>
                                    </div>
                                </div>

                                {{-- Salary Amount  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Payment Amount<span style="color: red;">*</span></label>
                                        <input step="any" required placeholder="Enter Salary Amount"
                                            class="form-control @error('amount') is-invalid @enderror" type="number"
                                            name="amount" value="{{ old('amount') }}">
                                    </div>
                                </div>




                                {{-- Salary Fine fine_amount  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Salary Fine Amount</label>
                                        <input step="any" placeholder="Enter Salary Fine Amount"
                                            class="form-control @error('fine_amount') is-invalid @enderror" type="number"
                                            name="fine_amount" data="fine_amount" value="{{ old('fine_amount') }}">
                                    </div>
                                </div>


                                {{-- note  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="note" class="form-label">Note </label>
                                        <textarea id="note" name="note" class="form-control @error('note') is-invalid @enderror"
                                            placeholder="Enter Note">{{ old('note') }}</textarea>
                                    </div>
                                </div>

                            </div>

                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit"
                                    id="collection_button">Submit</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
@section('script')
    <script>
        $("#bank_id").change(function(e) {
            e.preventDefault();

            var bank_balance = $("#bank_id :selected").attr('bank_balance');

            if (bank_balance) {
                $("[name=bank_balance]").val(bank_balance);
            } else {
                $("[name=bank_balance]").val('');
            }

        })
        $("[name=year]").change(function(e) {
            e.preventDefault();

            var year = $(this).val();
            var month = $("#month :selected").val();
            var staff_id = $("#staff_id :selected").val();


            if (staff_id == "") {
                alert("Please select a staff");
                return false;
            }

            $.ajax({
                url: "{{ url('/getstaffsalary') }}",
                type: 'GET',
                data: {
                    staff_id: staff_id,
                    year: year,
                    month: month,
                },
                dataType: 'json',
                success: function(response) {

                    if (response.status == 200) {
                        $("[name=salary_amount]").val(response.salary);
                        $("[name=due_amount]").val(response.due_amount);
                        return false
                    } else {
                        $("[name=salary_amount]").val('');
                        $("[name=due_amount]").val('');
                        alert("Salary Not found.");
                        return false;
                    }

                }
            });

        });

        $("[data=fine_amount]").keyup(function(e) {
            e.preventDefault();

            var fine_amount = $("[data=fine_amount]").val() ? $("[data=fine_amount]").val() : 0;
            var amount = $("[name=amount]").val() ? $("[name=amount]").val() : 0;
            var due_amount = $("[name=due_amount]").val() ? $("[name=due_amount]").val() : 0;

            var total_amount = parseFloat(fine_amount) + parseFloat(amount);

            // console.log(fine_amount, total_amount, amount, due_amount);

            if (due_amount < total_amount) {
                $("[data=fine_amount]").val('');
                alert("Sorry! Payment Amount bigger than expected");
                return false;
            }


        });

        $("[name=amount]").keyup(function(e) {
            e.preventDefault();

            var fine_amount = $("[data=fine_amount]").val() ? $("[data=fine_amount]").val() : 0;
            var amount = $("[name=amount]").val() ? $("[name=amount]").val() : 0;
            var due_amount = $("[name=due_amount]").val() ? $("[name=due_amount]").val() : 0;

            var total_amount = parseFloat(fine_amount) + parseFloat(amount);

            // console.log(fine_amount, total_amount, amount, due_amount);

            if (due_amount < total_amount) {
                $("[name=salary_amount]").val('');
                alert("Sorry! Payment Amount bigger than expected");
                return false;
            }


        });
    </script>
@endsection
