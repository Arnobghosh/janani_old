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
                </tr>
                <tr>
                    <td><?php echo "Print : ".date('d-m-Y , h:i:s a') ; ?></td>
                </tr>
            </table>

            <table width="100%" class="siam" style="font-size: 10px;">
                <thead class="thead-light">
                    <tr>
                        <th class="siam">SL</th>
                        <th class="siam">Add By</th>
                        <th class="siam">Date</th>
                        <th class="siam">Invoice</th>
                        <th class="siam">Memo Number</th>
                        <th class="siam">Purpose</th>
                        <th class="siam">Debit</th>
                        <th class="siam">Credit</th>
                        <th class="siam">Discount</th>
                        <th class="siam">Balnace</th>
                        <th class="siam">Remarks</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach($customer_ledger as $value)

                    <tr>
                        <td class="siam">{{ $value->id }}</td>
                        <td class="siam" style="text-transform:capitalize;">{{ $value->added_by ? $value->added_by->name : '' }}</td>
                        <td class="siam" style="text-transform:capitalize;">{{ date("d-m-Y h:i A", strtotime($value->on_transaction_date)) }}</td>
                        <td class="siam" style="text-transform:capitalize;">{{ $value->sale ? $value->sale->invoice : '' }} </td>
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
                            <?php
                                $result2 = \App\Models\CustomerLedger::where('on_transaction_date', '<', $value->on_transaction_date)
                                    ->where('customer_id', $value->customer_id)
                                    ->orderBy('on_transaction_date', 'asc')
                                    ->get() ;

                                $total_deposit_amount = 0 ;
                                $total_credit_amount  = 0;
                                foreach($result2 as $llvalue){
                                    $total_deposit_amount   += $llvalue->debit ;
                                    $total_credit_amount  += $llvalue->credit+$llvalue->discount ;
                                }

                                $total_credit  = $value->credit+$total_credit_amount+$value->discount;
                                $total_debit   = $total_deposit_amount + $value->debit;
                                $balance       = $total_debit - $total_credit;

                                echo number_format($balance, 2);
                            ?>    
                        </td>
                        <td class="siam" style="text-transform:capitalize;">{{ $value->remarks }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <script type="text/javascript">
                window.print();
            </script>
    </body>
</html>

   