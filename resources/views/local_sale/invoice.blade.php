<!DOCTYPE HTML>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>Sale Invoice</title>
    <style type="text/css">
        table.nila {
            border-collapse: collapse;
        }

        table.nila,
        td.nila,
        th.nila {
            border: 1px solid black;
            padding: 7px;
        }

        @media print {

            table.nila,
            td.nila th.nila {
                font-size: 14px;
            }

            .text-right {
                text-align: right;
            }
        }

        .settings-wrapping {
            width: 100%;
            display: flex;
        }

        .col-2 {
            width: 10%;
            text-align: right;
            margin-top: -22px;
            padding-top: 0;
        }

        .col-10 {
            width: 90%;
        }

        .col-12 {
            width: 100%;
        }
    </style>
</head>

<body style="font-family:arial;">
    <div class="settings-wrapping">
        <div class="col-12">
            <div class="compnayInfo">
                <?php
                $settings = App\Models\Setting::first();
                ?>
                <center>
                    <p style="padding:0px;margin:0px;font-family:arial;font-size:20px;font-weight:bold;"><span
                            style="padding-right:4px;">{{ $settings->company_name }}</span></p>
                    <p style="padding:0px;margin:0px;font-size:14px;">{{ $settings->mobile_number }}</p>
                    <p style="padding:0px;margin:0px;font-size:14px;">{{ $settings->address }}</p>
                </center>
                <span style="padding-right:15px;float:right;font-size:10px;">Printed On <span> : </span>
                    <?php echo date('d-m-Y h:i:s A'); ?></span>
            </div>
        </div>
    </div>

    <center>
        <h5><span
                style="font-family:arial;border:1px solid #000;padding-top:4px;padding-bottom:4px;padding-left:27px;padding-right:27px;">LOCAL SALE
                INVOICE</span></h5>
    </center>

    <table style="width: 100%;font-family:arial;font-size:12px;">

        <tr>
            <td>Sale Date</td>
            <td>:</td>
            <td>{{ date('d-m-Y', strtotime($localSale->sale_date)) }}</td>


            <td>Total Amount</td>
            <td>:</td>
            <td class="text-right">{{ number_format($localSale->total_amount + $localSale->total_return_amount, 2) }}
            </td>
        </tr>


        <tr>
            <td>Customer Name</td>
            <td>:</td>
            <td>{{ $localSale->customer ? $localSale->customer->full_name : '' }}</td>
            <td>Discount Amount</td>
            <td>:</td>
            <td class="text-right">{{ number_format($localSale->total_discount, 2) }}</td>
        </tr>


        <tr>
            <td>Invoice</td>
            <td>:</td>
            <td>{{ $localSale->manual_invoice ? $localSale->manual_invoice : $localSale->invoice ?? '' }}</td>

            <td>Final Amount</td>
            <td>:</td>
            <td class="text-right">{{ number_format(ceil($localSale->total_amount - $localSale->total_discount), 2) }}</td>

        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>

            <td>Collection Amount</td>
            <td>:</td>
            <td class="text-right">{{ number_format($localSale->collection_amount, 2) }}</td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>

            <td>Due Amount</td>
            <td>:</td>
            <td class="text-right">{{ number_format(ceil($localSale->total_amount - ($localSale->total_discount + $localSale->collection_amount)), 2) }}</td>
        </tr>

    </table>


    <div class="row" style="margin-top:10px">

        <table width="100%" class="nila" style="font-family:arial;font-size:12px;">

            <thead class="thead-light">
                <tr>
                    <th class="nila">SL</th>
                    <th class="nila">Product</th>
                    <th class="nila">Pur Price</th>
                    <th class="nila">Sale Price</th>
                    <th class="nila">Box Qty</th>
                    <th class="nila">Single Qty</th>
                    <th class="nila">Total Qty</th>
                    <th class="nila">Free Qty</th>
                    <th class="nila">Total Price</th>
                </tr>
            </thead>
         <tbody>
        @php
            $sl = 1;
            $total_final_amount = 0;
            $total_box_qty = 0;
            $total_free_qty = 0;
            $total_qty = 0;
            $total_single_qty = 0;
        @endphp

        @foreach ($localSale->localSaleProduct as $value)
            @php
                $lineTotal = $value->total_quantity * $value->sale_price;
                $total_final_amount += $lineTotal;
                $total_box_qty += $value->box_quantity;
                $total_free_qty += $value->free_quantity;
                $total_qty += $value->total_quantity;
                $total_single_qty += $value->single_quantity;
            @endphp
            <tr>
                <td class="nila">{{ $sl++ }}</td>
                <td class="nila">{{ $value->product->product_name }}</td>
                <td class="nila">{{ $value->purchase_price }}</td>
                <td class="nila text-right">{{ $value->sale_price ?? '0' }}</td>
                <td class="nila text-right">{{ $value->box_quantity ?? '0' }}</td>
                <td class="nila text-right">{{ $value->single_quantity ?? '0' }}</td>
                <td class="nila text-right">{{ $value->total_quantity ?? '0' }}</td>
                <td class="nila text-right">{{ $value->free_quantity }}</td>
                <td class="nila text-right">{{ number_format($lineTotal, 2) }}</td>
            </tr>
        @endforeach

        <tr>
            <td colspan="4" class="nila text-right"><strong>Total</strong></td>
            <td class="nila text-right"><strong></strong></td>
            <td class="nila text-right"><strong></strong></td>
            <td class="nila text-right"><strong>{{ $total_qty }}</strong></td>
            <td class="nila text-right"><strong>{{ $total_free_qty }}</strong></td>
            <td class="nila text-right"><strong>{{ number_format($total_final_amount, 2) }}</strong></td>
        </tr>
    </tbody>

        </table>

        <script type="text/javascript">
            window.print();
        </script>
</body>

</html>
