<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Collection Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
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
                        <th>Memo No</th>
                        <th>M.Memo</th>
                        <th>Customer</th>
                        <th>Mobile</th>
                        <th>Collection Amount</th>
                        <th>Rebate Amount</th>
                        <th>Bank Name</th>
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
                        $totalCollectionAmount += $item['collection_amount'];
                        
                        // Calculate total rebate amount
                        $totalRebateAmount += $item['rebate_amount'];
                        ?>
                        <tr>
                            <td>{{ $item['id'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['on_collection_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item['branch']['name'] }}</td>
                            <td>{{ $item['added_by']['name'] }}</td>
                            <td>{{ $item['memo_no'] }}</td>
                            <td>{{ $item['manual_memo'] }}</td>
                            <td>{{ $item['customer']['full_name'] }}</td>
                            <td>{{ $item['customer']['mobile'] }}</td>
                            <td>{{ number_format($item['collection_amount'], 2) }}</td>
                            <td>{{ number_format($item['rebate_amount'], 2) }}</td>
                            <td>
                                @foreach ($item->transactionables as $value)
                                    {{ $value->bank?->bank_name ?? '' }}
                                @endforeach
                            </td>
                            <td>{{ $item['remarks'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="8"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($totalCollectionAmount, 2) }}</strong></td>
                        <td><strong>{{ number_format($totalRebateAmount, 2) }}</strong></td>
                        <td></td> <!-- Remarks column -->
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
