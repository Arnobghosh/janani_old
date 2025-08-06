<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Profit Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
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
                        <th>Memo No</th>
                        <th>Purpose</th>
                        <th>Earn</th>
                        <th>Cost</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total_earn = 0;
                        $total_cost = 0;
                        $sl = 1;
                    @endphp

                    @foreach ($sale_result as $item)
                        <tr>
                            <td>{{ $sl++ }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item['added_by']['name'] }}</td>
                            <td>{{ $item['invoice'] }}</td>
                            <td></td>
                            <td>Daily Sale</td>
                            <td><?php
                            $total_invoice_profit = $item->total_amount - ($item->total_sale_cost + $item->total_discount);
                            echo number_format($total_invoice_profit, 2);
                            
                            $total_earn += $total_invoice_profit;
                            ?></td>
                            <td></td>
                            <td>{{ $item['remarks'] }}</td>
                        </tr>
                    @endforeach
                    @foreach ($local_sale_result as $item1)
                        <tr>
                            <td>{{ $sl++ }}</td>
                            <td>{{ \Carbon\Carbon::parse($item1['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item1['added_by']['name'] }}</td>
                            <td>{{ $item1['invoice'] }}</td>
                            <td></td>
                            <td>{{ $item1->sales_type == 1 ? 'Whole Sale' : 'Retail Sale' }}</td>
                            <td><?php
                            $total_invoice_profit1 = $item1->total_amount - ($item1->total_purchase_price + $item1->total_discount);
                            echo number_format($total_invoice_profit1, 2);
                            
                            $total_earn += $total_invoice_profit1;
                            ?></td>
                            <td></td>
                            <td>{{ $item1['remarks'] }}</td>
                        </tr>
                    @endforeach


                    @foreach ($commission_result as $commission)
                        <tr>
                            <td>{{ $sl++ }}</td>
                            <td>{{ \Carbon\Carbon::parse($commission['transaction_date'])->format('d-m-Y h:i A') }}
                            </td>
                            <td>{{ $commission['added_by']['name'] }}</td>
                            <td>{{ $commission->supplier->supplier_name }}</td>
                            <td></td>
                            <td>Commission</td>
                            <td><?php
                            echo number_format($commission->commission_amount, 2);
                            
                            $total_earn += $commission->commission_amount;
                            ?></td>
                            <td></td>
                            <td>{{ $commission['remarks'] }}</td>
                        </tr>
                    @endforeach


                    @foreach ($expese_result as $expense)
                        <tr>
                            <td>{{ $sl++ }}</td>
                            <td>{{ \Carbon\Carbon::parse($expense['on_expense_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $expense['added_by']['name'] }}</td>
                            <td></td>
                            <td></td>
                            <td>{{ $expense['category']['category_name'] }}</td>
                            <td></td>
                            <td><?php echo number_format($expense->expense_amount, 2);
                            $total_cost += $expense->expense_amount; ?></td>
                            <td>{{ $expense['remarks'] }}</td>
                        </tr>
                    @endforeach

                    @foreach ($collection_result as $collection)
                        <tr>
                            <td>{{ $sl++ }}</td>
                            <td>{{ \Carbon\Carbon::parse($collection['on_collection_date'])->format('d-m-Y h:i A') }}
                            </td>
                            <td>{{ $collection['added_by']['name'] }}</td>
                            <td></td>
                            <td>{{ $collection->memo_no }}</td>
                            <td>Collection Rebate</td>
                            <td></td>
                            <td><?php echo number_format($collection->rebate_amount, 2);
                            $total_cost += $collection->rebate_amount; ?></td>
                            <td>{{ $collection['remarks'] }}</td>
                        </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($total_earn, 2) }}</strong></td>
                        <td><strong>{{ number_format($total_cost, 2) }}</strong></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td colspan="7"><strong>Profit:</strong></td>
                        <td><strong>{{ number_format($total_earn - $total_cost, 2) }}</strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
