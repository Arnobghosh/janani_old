<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Borrow Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?></h5>
            </div>
            <div class="col-md-2">
                {!! Form::open([
                    'url' => 'printBorrowReport',
                    'method' => 'post',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                ]) !!}
                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <input type="hidden" name="borrow_id" value="<?php echo $borrow_id; ?>">
                <input type="hidden" name="type" value="<?php echo $type; ?>">
                <input type="hidden" name="bank_id" value="<?php echo $bank_id; ?>">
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
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Type</th>
                        <th>Send Money</th>
                        <th>Receive Money</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result as $key => $value)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td style="text-transform:capitalize;">
                                {{ date('d-m-Y h:i A', strtotime($value->transaction_date)) }}</td>
                            <td style="text-transform:capitalize;">{{ $value->borrow->name }}</td>
                            <td style="text-transform:capitalize;">{{ $value->branch->name }}</td>
                            <td style="text-transform:capitalize;">{{ $value->borrow->contact_number }}</td>
                            <td style="text-transform:capitalize;">
                                {{ $value->bank_id == 0 ? 'Cash' : $value->bank->account_name }}</td>
                            <td style="text-transform:capitalize;">{{ number_format($value->to_lend, 2) }}</td>
                            <td style="text-transform:capitalize;">{{ number_format($value->back_amount, 2) }}</td>
                            <td style="text-transform: capitalize">{{ $value->remarks }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($result->sum('to_lend'), 2) }}</strong></td>
                        <td><strong>{{ number_format($result->sum('back_amount'), 2) }}</strong></td>
                        <td></td> <!-- Remarks column -->
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
