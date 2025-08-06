<!DOCTYPE HTML>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>Staff Ledger</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">
    <style type="text/css">
        body {
            font-family: "Lato", sans-serif;
            font-weight: 400;
            font-style: normal
        }

        table.siam {
            border-collapse: collapse;
        }

        table.siam,
        td.siam,
        th.siam {
            border: 1px solid black;
            padding: 7px;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td>
                <center><img style="padding-top:0px !important;" width="100" height="80"
                        src="{{ URL::to('public/images/' . $setting->logo) }}" alt="" /></center>
            </td>
            <td style="padding-left:300px !important;">
                <div>
                    <span>
                        <?php echo $setting->company_name; ?>
                    </span>
                    <br>
                    <span style="font-size:13px;">
                        Address : <?php echo $setting->address; ?>
                    </span>
                    <br />
                    <span style="font-size:13px;">
                        Cell <span style="padding-left: 21px;">:</span> <?php echo $setting->mobile; ?>
                    </span>
                </div>
            </td>
        </tr>
    </table>
    <center>
        <h3><span
                style="font-family:tahoma;border:1px solid #000;padding-top:4px;padding-bottom:4px;padding-left:27px;padding-right:27px;">Staff
                LEDGER</span></h3>
    </center>
    <div class="row">
        <table style="font-size:12px;">
            <tr>
                <td>Name</td>
                <td>:</td>
                <td>{{ $staff->supplier_name }}</td>
            </tr>
            <tr>
                <td>Address</td>
                <td>:</td>
                <td>{{ $staff->address }}</td>
            </tr>
            <tr>
                <td><?php echo 'Print : ' . date('d-m-Y , h:i:s a'); ?></td>
            </tr>
        </table>

        <table width="100%" class="siam" style="font-size: 10px;">
            <thead class="thead-light">
                <tr>
                    <th class="siam">SL</th>
                    <th class="siam">Date</th>
                    <th class="siam">Invoice</th>
                    <th class="siam">Memo Number</th>
                    {{-- <th class="siam">Purpose</th> --}}
                    <th class="siam">Debit</th>
                    <th class="siam">Credit</th>
                    <th class="siam">Discount</th>
                    <th class="siam">Balance</th>
                    <th class="siam">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($staff_ledger as $key => $value)
                    <tr>
                        <td class="siam">{{ $key + 1 }}</td>
                        <td class="siam" style="text-transform:capitalize;">
                            {{ date('d-m-Y h:i A', strtotime($value->on_transaction_date)) }}</td>
                        <td class="siam" style="text-transform:capitalize;">
                            {{ $value->sale ? $value->sale->invoice : '' }} -
                            {{ $value->sale ? $value->sale->manual_invoice : '' }}</td>
                        <td class="siam" style="text-transform:capitalize;">
                            {{ $value->collection ? $value->collection->memo_no : '' }} -
                            {{ $value->collection ? $value->collection->manual_memo : '' }}</td>
                        {{-- <td class="siam" style="text-transform:capitalize;">{{ $value->purpose }}</td> --}}
                        <td class="siam" style="text-transform:capitalize;">
                            {{ $value->debit ? number_format($value->debit, 2) : '--' }}</td>
                        <td class="siam" style="text-transform:capitalize;">
                            {{ $value->credit ? ($value->type == 0 ? '--' : number_format($value->credit, 2)) : '--' }}
                        </td>
                        <td class="siam" style="text-transform:capitalize;">
                            {{ $value->discount ? number_format($value->discount, 2) : '--' }}</td>
                        <td class="siam" style="text-transform:capitalize;">
                            <?php
                            $result2 = \App\Models\SupplierLedger::where('on_transaction_date', '<', $value->on_transaction_date)->where('supplier_id', $value->supplier_id)->orderBy('on_transaction_date', 'asc')->get();
                            
                            $total_deposit_amount = 0;
                            $total_credit_amount = 0;
                            foreach ($result2 as $llvalue) {
                                $total_deposit_amount += $llvalue->debit + $llvalue->discount;
                                $total_credit_amount += $llvalue->credit;
                            }
                            
                            $total_credit = $value->credit + $total_credit_amount;
                            $total_debit = $total_deposit_amount + $value->discount + $value->debit;
                            
                            $balance = $total_debit - $total_credit;
                            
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
