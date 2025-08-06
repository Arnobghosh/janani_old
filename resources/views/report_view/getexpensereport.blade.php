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
                <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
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
                        <th>Branch</th>
                        <th>Added By</th>
                        <th>Category</th>
                        <th>Expense Amount</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalExpenseAmount = 0;
                    @endphp
                    @foreach ($result as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['on_expense_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item['branch']['name'] }}</td>
                            <td>{{ $item['added_by']['name'] }}</td>
                            <td>{{ $item['category']['category_name'] }}</td>
                            <td>{{ number_format($item['expense_amount'], 2) }}</td>
                            <td>{{ $item['remarks'] }}</td>
                        </tr>
                        @php
                            $totalExpenseAmount += $item['expense_amount'];
                        @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5">Total</th>
                        <th>{{ number_format($totalExpenseAmount, 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>


            </table>


        </div>
    </div>
</div>
