<!DOCTYPE HTML>
<html lang="en-US">
<head>
	<meta charset="UTF-8">
	<title>Customer Ledger</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
	<style type="text/css">

        body{
            font-family: "Lato", sans-serif;
            font-weight: 400;
            font-style: normal
        }

		table.siam {
			border-collapse: collapse;
		}

		table.siam, td.siam, th.siam {
			border: 1px solid black;
			padding:7px;
		}

	</style>
</head>
<body>
        <table>
            <tr>
                <td style="padding-left:150px !important;text-align:center">
                    <div>
                    <span>
                    <?php echo $setting->company_name ; ?>
                    </span>
                    <br>
                    <span style="font-size:13px;">
                    <?php echo $setting->address ; ?>
                    </span>
                    <br/>
                    <span style="font-size:13px;">
                        <?php echo $setting->mobile ; ?>
                    </span>
                    </div>
                </td>
            </tr>
        </table>
      <center><h3><span style="font-family:tahoma;border:1px solid #000;padding-top:4px;padding-bottom:4px;padding-left:27px;padding-right:27px;">CUSTOMER LEDGER</span></h3></center>
      <div class="row">
          <table style="font-size:12px;">
                <tr>
                    <td><strong>Date Rang</strong></td>
                    <td>:</td>
                    <td><?php echo date('d-m-Y', strtotime($from_date)); ?> - <?php echo  date('d-m-Y', strtotime($to_date)); ?></td>
                </tr>
                <tr>
                    <td>Name</td>
                    <td>:</td>
                    <td>{{ $customer_info->full_name }}</td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td>:</td>
                    <td>{{ $customer_info->address }}</td>
                </tr>
                <tr>
                    <td>Mobile</td>
                    <td>:</td>
                    <td>{{ $customer_info->mobile }}</td>
                    <td><?php echo "Print : ".date('d-m-Y , h:i:s a') ; ?></td>
                </tr>
            </table>

            <table width="100%" class="siam" style="font-size: 10px;">
                <thead class="thead-light">
                    <tr>
                        <th class="siam">SL</th>
                        <th class="siam">Date</th>
                        <th class="siam">Invoice</th>
                        <th class="siam">Memo No</th>
                        <th class="siam">Product</th>
                        <th class="siam">Sale Price</th>
                        <th class="siam">Quantity</th>
                        <th class="siam">Purpose</th>
                        <th class="siam">Debit</th>
                        <th class="siam">Credit</th>
                        <th class="siam">Discount</th>
                        <th class="siam">Balnace</th>
                        <th class="siam">Remarks</th>
                    </tr>
                </thead>
                <tbody>

                    @if($previous_due > 0)
                    <tr>
                        <td></td>
                        <td class="siam" style="text-transform:capitalize;">{{ date("d-m-Y", strtotime($from_date)) }}</td>
                        <td class="siam" style="text-transform:capitalize;"></td>
                        <td class="siam" style="text-transform:capitalize;"></td>
                        <td class="siam" style="text-transform:capitalize;"></td>
                        <td class="siam" style="text-transform:capitalize;"></td>
                        <td class="siam" style="text-transform:capitalize;"></td>
                        <td class="siam" style="text-transform:capitalize;">Previous Due</td>
                        <td class="siam" style="text-transform:capitalize;"></td>
                        <td class="siam" style="text-transform:capitalize;">
                            {{ number_format($previous_due, 2) }}
                        </td>
                        <td class="siam" style="text-transform:capitalize;">

                        </td>
                        <td class="siam" style="text-transform:capitalize;">
                            {{ number_format($previous_due, 2) }}
                        </td>
                        <td class="siam" style="text-transform:capitalize;"></td>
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
                                        <td class="siam">{{ $loop->iteration }}</td>
                                        <td class="siam" style="text-transform:capitalize;">{{ date("d-m-Y h:i A", strtotime($value->on_transaction_date)) }}</td>
                                        <td class="siam" style="text-transform:capitalize;">{{ $value->sale->invoice }}</td>
                                        <td class="siam" style="text-transform:capitalize;">{{ $value->collection ? $value->collection->memo_no : '' }}</td>
                                    @else
                                        <!-- Empty cells for subsequent products -->
                                        <td class="siam"></td>
                                        <td class="siam"></td>
                                        <td class="siam"></td>
                                        <td class="siam"></td>
                                    @endif

                                    <!-- Product-specific details -->
                                    <td class="siam" style="text-transform:capitalize;">{{ $product->product->product_name }}</td>
                                    <td class="siam" style="text-transform:capitalize;">{{ number_format($product->sale_price, 2) }}</td>
                                    <td class="siam" style="text-transform:capitalize;">{{ $product->quantity }}</td>

                                    <!-- Only show these fields for the first product -->
                                    @if($index == 0)
                                        <td class="siam" style="text-transform:capitalize;">{{ $value->purpose }}</td>
                                        <td class="siam" style="text-transform:capitalize;">{{ $value->debit ? number_format($value->debit, 2) : '--' }}</td>
                                        <td class="siam" style="text-transform:capitalize;">
                                            {{ $value->credit ? number_format($value->credit, 2) : '--' }}
                                        </td>
                                        <td class="siam" style="text-transform:capitalize;">
                                            {{ $value->discount ? number_format($value->discount, 2) : '--' }}
                                        </td>
                                        <td class="siam" style="text-transform:capitalize;">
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
                                        <td class="siam" style="text-transform:capitalize;">{{ $value->remarks }}</td>
                                    @else
                                        <!-- Empty cells for subsequent products -->
                                        <td class="siam"></td>
                                        <td class="siam"></td>
                                        <td class="siam"></td>
                                        <td class="siam"></td>
                                        <td class="siam"></td>
                                    @endif
                                </tr>
                            @endforeach
                        @else
                            <!-- No sale case -->
                            <tr>
                                <td class="siam">{{ $loop->iteration  }}</td>
                                <td class="siam" style="text-transform:capitalize;">{{ date("d-m-Y h:i A", strtotime($value->on_transaction_date)) }}</td>
                                <td class="siam" style="text-transform:capitalize;">{{ $value->sale ? $value->sale->invoice : '' }}</td>
                                <td class="siam" style="text-transform:capitalize;">{{ $value->collection ? $value->collection->memo_no : '' }}</td>
                                <td class="siam" style="text-transform:capitalize;"></td>
                                <td class="siam" style="text-transform:capitalize;"></td>
                                <td class="siam" style="text-transform:capitalize;"></td>
                                <td class="siam" style="text-transform:capitalize;">{{ $value->purpose }}</td>
                                <td class="siam" style="text-transform:capitalize;">{{ $value->debit ? number_format($value->debit, 2) : '--' }}</td>
                                <td class="siam" style="text-transform:capitalize;">
                                    {{ $value->credit ? number_format($value->credit, 2) : '--' }}
                                </td>
                                <td class="siam" style="text-transform:capitalize;">
                                    {{ $value->discount ? number_format($value->discount, 2) : '--' }}
                                </td>
                                <td class="siam" style="text-transform:capitalize;">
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
                                <td class="siam" style="text-transform:capitalize;">{{ $value->remarks }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
            <script type="text/javascript">
                window.print();
            </script>
    </body>
</html>

