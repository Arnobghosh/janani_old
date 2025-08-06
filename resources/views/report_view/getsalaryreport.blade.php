<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Expense Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                {!! Form::open([
                    'url' => 'printExpenseReport',
                    'method' => 'post',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                ]) !!}
                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <input type="hidden" name="staff_id" value="<?php echo $staff_id; ?>">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                <button type="submit" style="float:right;" class="btn btn-success d-none">Print</button>
                {!! Form::close() !!}
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">

                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Added By</th>
                        <th>Staff Name</th>
                        <th>Staff Number</th>
                        <th>Month</th>
                        <th>Year</th>
                        <th>Salary Amount</th>
                        <th>Fine Amount</th>

                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalExpenseAmount = 0;
                        $totalfine = 0;
                    @endphp
                    @foreach ($result as $salary)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($salary['on_expense_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $salary->user->name }}</td>
                            <td>{{ $salary->staff->name }}</td>
                            <td>{{ $salary->staff->number }}</td>
                            <td>{{ $salary->month ?? '' }}</td>
                            <td>{{ $salary->year }}</td>
                            <td>{{ $salary->amount }}</td>
                            <td>{{ $salary->fine_amount }}</td>
                        </tr>
                        @php
                            $totalExpenseAmount += $salary->amount;
                            $totalfine += $salary->fine_amount;
                        @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="7">Total</th>
                        <th>{{ number_format($totalExpenseAmount, 2) }}</th>
                        <th>{{ number_format($totalfine, 2) }}</th>
                    </tr>
                </tfoot>


            </table>


        </div>
    </div>
</div>
