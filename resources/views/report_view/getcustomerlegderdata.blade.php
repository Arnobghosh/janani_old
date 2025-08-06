<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <table style="width: 300px">
                    <tr>
                        <td><strong>Date Rang</strong></td>
                        <td>:</td>
                        <td><?php echo date('d-m-Y', strtotime($from_date)); ?> - <?php echo  date('d-m-Y', strtotime($to_date)); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Customer Name</strong></td>
                        <td>:</td>
                        <td>{{ $customer_info->full_name }}</td>
                    </tr>

                    <tr>
                        <td><strong>Mobile</strong></td>
                        <td>:</td>
                        <td>{{ $customer_info->mobile }}</td>
                    </tr>

                    <tr>
                        <td><strong>Address</strong></td>
                        <td>:</td>
                        <td>{{ $customer_info->address }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-2">
               {!! Form::open(['url' =>'printCustomerLedgerSummery','method' => 'post','role' => 'form','class'=>'form-horizontal']) !!}
                    <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                    <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                    <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                    <button type="submit" style="float:right;" class="btn btn-success" >Print</button>
              {!! Form::close() !!}
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" >
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Invoice</th>
                        <th>Memo No</th>
                        <th>Product</th>
                        <th>Sale Price</th>
                        <th>Quantity</th>
                        <th>Purpose</th>
                        <th>Debit</th>
                        <th>Credit</th>
                        <th>Discount</th>
                        <th>Balnace</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @if($previous_due > 0)
                    <tr>
                        <td></td>
                        <td style="text-transform:capitalize;">{{ date("d-m-Y", strtotime($from_date)) }}</td>
                        <td style="text-transform:capitalize;"></td>
                        <td style="text-transform:capitalize;"></td>
                        <td style="text-transform:capitalize;"></td>
                        <td style="text-transform:capitalize;"></td>
                        <td style="text-transform:capitalize;"></td>
                        <td style="text-transform:capitalize;">Previous Due</td>
                        <td style="text-transform:capitalize;"></td>
                        <td style="text-transform:capitalize;">
                            {{ number_format($previous_due, 2) }}
                        </td>
                        <td style="text-transform:capitalize;">

                        </td>
                        <td style="text-transform:capitalize;">
                            {{ number_format($previous_due, 2) }}
                        </td>
                        <td style="text-transform:capitalize;"></td>
                    </tr>
                    @endif
                    @foreach($customer_ledger as $value)
                        @if($value->sale)
                            @php
                                $sale_products = $value->sale->sale_product;
                            @endphp
                            @foreach($sale_products as $index => $product)
                                <tr>
                                    <!-- Only show this data for the first product in the sale -->
                                    @if($index == 0)
                                        <td>{{ $loop->iteration }}</td>
                                        <td style="text-transform:capitalize;">{{ date("d-m-Y h:i A", strtotime($value->on_transaction_date)) }}</td>
                                        <td style="text-transform:capitalize;">{{ $value->sale->invoice }}</td>
                                        <td style="text-transform:capitalize;">{{ $value->collection ? $value->collection->memo_no : '' }}</td>
                                    @else
                                        <!-- Empty cells for subsequent products -->
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    @endif

                                    <!-- Product-specific details -->
                                    <td style="text-transform:capitalize;">{{ $product->product->product_name }}</td>
                                    <td style="text-transform:capitalize;">{{ number_format($product->sale_price, 2) }}</td>
                                    <td style="text-transform:capitalize;">{{ $product->quantity }}</td>

                                    <!-- Only show these fields for the first product -->
                                    @if($index == 0)
                                        <td style="text-transform:capitalize;">{{ $value->purpose }}</td>
                                        <td style="text-transform:capitalize;">{{ $value->debit ? number_format($value->debit, 2) : '--' }}</td>
                                        <td style="text-transform:capitalize;">
                                            {{ $value->credit ? number_format($value->credit, 2) : '--' }}
                                        </td>
                                        <td style="text-transform:capitalize;">
                                            {{ $value->discount ? number_format($value->discount, 2) : '--' }}
                                        </td>
                                        <td style="text-transform:capitalize;">
                                            @php
                                                $result2 = \App\Models\CustomerLedger::where('on_transaction_date', '<', $value->on_transaction_date)
                                                    ->whereBetween('transaction_date', [$from_date, $to_date])
                                                    ->where('customer_id', $value->customer_id)
                                                    ->orderBy('on_transaction_date', 'asc')
                                                    ->get();

                                                $total_deposit_amount = 0;
                                                $total_credit_amount = 0;
                                                foreach ($result2 as $llvalue) {
                                                    $total_deposit_amount += $llvalue->debit;
                                                    $total_credit_amount += $llvalue->credit + $llvalue->discount;
                                                }

                                                $total_credit = $value->credit + $total_credit_amount + $value->discount;
                                                $total_debit = $total_deposit_amount + $value->debit;
                                                $balance = $total_debit - $total_credit;

                                                echo number_format($balance + $previous_due, 2);
                                            @endphp
                                        </td>
                                        <td style="text-transform:capitalize;">{{ $value->remarks }}</td>
                                    @else
                                        <!-- Empty cells for subsequent products -->
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    @endif
                                </tr>
                            @endforeach
                        @else
                            <!-- No sale case -->
                            <tr>
                                <td>{{ $loop->iteration  }}</td>
                                <td style="text-transform:capitalize;">{{ date("d-m-Y h:i A", strtotime($value->on_transaction_date)) }}</td>
                                <td style="text-transform:capitalize;">{{ $value->sale ? $value->sale->invoice : '' }}</td>
                                <td style="text-transform:capitalize;">{{ $value->collection ? $value->collection->memo_no : '' }}</td>
                                <td style="text-transform:capitalize;"></td>
                                <td style="text-transform:capitalize;"></td>
                                <td style="text-transform:capitalize;"></td>
                                <td style="text-transform:capitalize;">{{ $value->purpose }}</td>
                                <td style="text-transform:capitalize;">{{ $value->debit ? number_format($value->debit, 2) : '--' }}</td>
                                <td style="text-transform:capitalize;">
                                    {{ $value->credit ? number_format($value->credit, 2) : '--' }}
                                </td>
                                <td style="text-transform:capitalize;">
                                    {{ $value->discount ? number_format($value->discount, 2) : '--' }}
                                </td>
                                <td style="text-transform:capitalize;">
                                    @php
                                        $result2 = \App\Models\CustomerLedger::where('on_transaction_date', '<', $value->on_transaction_date)
                                            ->whereBetween('transaction_date', [$from_date, $to_date])
                                            ->where('customer_id', $value->customer_id)
                                            ->orderBy('on_transaction_date', 'asc')
                                            ->get();

                                        $total_deposit_amount = 0;
                                        $total_credit_amount = 0;
                                        foreach ($result2 as $llvalue) {
                                            $total_deposit_amount += $llvalue->debit;
                                            $total_credit_amount += $llvalue->credit + $llvalue->discount;
                                        }

                                        $total_credit = $value->credit + $total_credit_amount + $value->discount;
                                        $total_debit = $total_deposit_amount + $value->debit;
                                        $balance = $total_debit - $total_credit;

                                        echo number_format($balance + $previous_due, 2);
                                    @endphp
                                </td>
                                <td style="text-transform:capitalize;">{{ $value->remarks }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>
</div>
