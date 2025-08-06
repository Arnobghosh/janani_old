<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Purchase Return Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To
                    <?php echo date('d-m-Y', strtotime($to_date)); ?>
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
                <input type="hidden" name="supplier_id" value="<?php echo $supplier_id; ?>">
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
                        <th>Invoice</th>
                        <th>Supplier</th>
                        <th>Total Return</th>
                        <th>Quantity</th>
                        <th>Adjust Type</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalPayable = 0;
                        $totalPayment = 0;
                        $totalQuantity = 0;
                        $totalDiscount = 0;
                    @endphp
                    @foreach ($result as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['on_purhcase_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item->added_by->name }}</td>
                            <td>{{ $item['random_number'] }}</td>
                            <td>{{ $item['supplier']['supplier_name'] }}</td>
                            <td>{{ number_format($item['payable_amount'], 2) }}</td>
                            <td>{{ $item['total_quantity'] }}</td>
                            <td>
                                @if ($item->type == 0)
                                    Due Adjust
                                @else
                                    @foreach ($item->transactionables as $transaction)
                                        {{ $transaction->bank->bank_name }}
                                    @endforeach
                                @endif

                            </td>

                        </tr>
                        @php
                            $totalPayable += $item['payable_amount'];
                            $totalPayment += $item['payment_amount'];
                            $totalQuantity += $item['total_quantity'];
                            $totalDiscount += $item['discount_amount'];
                        @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5">Total</th>
                        <th>{{ number_format($totalPayable, 2) }}</th>
                        <th>{{ $totalQuantity }}</th>
                        <th></th>
                    </tr>
                </tfoot>

            </table>


        </div>
    </div>
</div>
