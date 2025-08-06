<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Commission Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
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
                <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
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
                        <th>Added By</th>
                        <th>Supplier</th>
                        <th>Mobile</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalCollectionAmount = 0;
                        $totalRebateAmount = 0;
                    @endphp

                    @foreach ($result as $item)
                        <?php
                        // Calculate total collection amount
                        $totalCollectionAmount += $item['commission_amount'];
                        
                        ?>
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['transaction_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item['branch']['name'] }}</td>
                            <td>{{ $item['added_by']['name'] }}</td>
                            <td>{{ $item['supplier']['supplier_name'] }}</td>
                            <td>{{ $item['supplier']['contact_number'] }}</td>
                            <td>{{ number_format($item['commission_amount'], 2) }}</td>
                            <td>{{ $item['type'] == 1 ? 'Due Adjust' : 'Cash Adjust' }} <br>
                                @if ($item->transactionables)
                                    @foreach ($item->transactionables as $transaction)
                                        {{ $transaction->bank->bank_name }}
                                    @endforeach
                                @endif
                            </td>
                            <td>{{ $item['remarks'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($totalCollectionAmount, 2) }}</strong></td>
                        <td></td>
                        <td></td>
                        <!-- Remarks column -->
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
