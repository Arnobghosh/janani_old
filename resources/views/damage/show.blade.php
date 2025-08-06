<!DOCTYPE HTML>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>Print Order Invoice</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Saira+Stencil+One&display=swap" rel="stylesheet">
    <style>
        #company_title {
            font-family: "Saira Stencil One", sans-serif;
            font-weight: 400;
            font-style: normal;
        }

        .font_sml {
            font-size: 11px;
        }

        .table_tr_td {
            border-top: 1px solid #dddddd;
            line-height: 1.42857;
            padding: 7px;
            vertical-align: top;
        }

        table.nila {
            border-collapse: collapse;
        }

        table.nila,
        td.nila,
        th.nila {
            border: 1px solid black;
        }

        table.roni {
            border-collapse: none;
        }

        table.roni,
        td.roni,
        th.roni {
            border: none;
        }

        .siam ul li {
            float: left;
        }

        .fixed {
            position: fixed;
            bottom: 0;
            right: 0;
            width: 100%;
        }

        .table>thead>tr>th,
        .table>tbody>tr>th,
        .table>tfoot>tr>th,
        .table>thead>tr>td,
        .table>tbody>tr>td,
        .table>tfoot>tr>td {
            padding: 8px;
            line-height: 1.42857143;
            vertical-align: top;
            border-top: 1px solid #000;
        }

        .table>thead>tr>th {
            vertical-align: bottom;
            border-bottom: 2px solid #000;
        }

        .main-info {
            display: flex;
        }

        .invoice_data {
            float: left;
            width: 55%;
        }

        .invoice_total {
            width: 45%;
            float: right;
            text-align: right;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                margin: 0;
                padding: 0;
            }

            body::after {
                content: "";
                background-image: url('path/to/your/logo.png');
                /* Adjust the path to your logo */
                background-repeat: no-repeat;
                background-size: contain;
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 9999;
                pointer-events: none;
                opacity: 0.2;
                width: 200px;
                height: 200px;
            }

            .fixed {
                display: none;
            }

            .last-page-footer {
                position: fixed;
                bottom: 0;
                width: 100%;
                text-align: center;
            }

        }

        .text-danger {
            color: red;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12" style="!border:1px dashed #333;">
                <div class="block-web">
                    <div class="header">
                        <table width="100%">
                            <tr>
                                <td>
                                    <center>
                                        <div>
                                            <span id="company_title"
                                                style="font-size:18px;"><?php echo $setting->company_name; ?></span><br>
                                            <span style="font-size:14px;">
                                                <?php echo $setting->address; ?>
                                            </span>
                                            <br />
                                            <span style="font-size:14px;">
                                                <?php echo $setting->mobile; ?>
                                            </span>

                                        </div>
                                    </center>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <center>
                        <h3>INVOICE</h3>
                    </center>
                    <div class="main-info">
                        <div class="invoice_data">

                            <table style="font-size:14px;padding:5px;">
                                <h4 style="margin:0px;padding:0px;font-size:20px">Invoice Details</h4>

                                <tr>
                                    <td><strong>Customer name</strong></td>
                                    <td style="text-transform: capitalize">{{ $sale->customer->full_name }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Phone</strong></td>
                                    <td>{{ $sale->customer->mobile }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Address</strong></td>
                                    <td style="text-transform: capitalize">{{ $sale->customer->address }}</td>
                                </tr>
                            </table>

                        </div>
                        <div class="invoice_total">
                            <table style="font-size:14px;padding:5px;width:100%;">

                                <tr>
                                    <td><strong>Invoice</strong></td>
                                    <td>{{ $sale->invoice }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Area</strong></td>
                                    <td><b>Date:</b> {{ Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}</td>
                                </tr>

                            </table>
                        </div>
                    </div>
                    <br />
                    <div class="porlets-content">
                        <div class="table-responsive">
                            <table style="font-size:14px;!font-family:tahoma;" border="1" width="100%"
                                class="table table-hover font_sml nila">
                                <thead>
                                    <tr>
                                        <th style="padding:5px;">Sl</th>
                                        <th style="padding:5px;">Product</th>
                                        <th style="padding:5px;">Price</th>
                                        <th style="padding:5px;">Qty</th>
                                        <th style="padding:5px;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total_product_discount = 0;
                                    @endphp
                                    @foreach ($sale->sale_product as $key => $sproduct)
                                        <tr>
                                            <td style="padding:5px;">{{ $key + 1 }}</td>
                                            <td style="padding:5px;">
                                                {{ $sproduct->product->product_name }} &nbsp;
                                            </td>
                                            @php
                                                $total_product_discount +=
                                                    $sproduct->unit_discount * $sproduct->quantity;
                                            @endphp
                                            <td style="padding:5px;text-align:right">{{ $sproduct->sale_price }}</td>
                                            <td style="padding:5px;text-align:right">
                                                {{ number_format($sproduct->quantity) }}</td>
                                            <td style="padding:5px;text-align:right">
                                                {{ number_format($sproduct->quantity * $sproduct->sale_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <br />
                            <div class="main-info">
                                <div class="invoice_data">
                                    @php
                                        $gran_total_amount = 0;
                                    @endphp

                                </div>
                                <div class="invoice_total">
                                    <table style="font-size:14px;padding:5px;width:100%;">
                                        <tr>
                                            <td><strong>Amount</strong></td>
                                            <td>{{ number_format($sale->total_amount + $total_product_discount, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Discount</strong></td>
                                            <td>{{ number_format($sale->total_discount + $total_product_discount, 2) }}
                                            </td>
                                        </tr>
                                        @if ($sale->adjustment_amount > 0)
                                            <tr>
                                                <td><strong>Adjustment</strong></td>
                                                @if ($sale->adjustment_type == 0)
                                                    <td>+
                                                        {{ number_format($sale->adjustment_amount, 2) }}
                                                    </td>
                                                    @php
                                                        $gran_total_amount = $sale->adjustment_amount;
                                                    @endphp
                                                @else
                                                    <td>-
                                                        {{ number_format($sale->adjustment_amount, 2) }}
                                                    </td>
                                                    @php
                                                        $gran_total_amount = $sale->adjustment_amount * -1;
                                                    @endphp
                                                @endif
                                            </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Grand Total</strong></td>
                                            <td>

                                                <strong>
                                                    <?php
                                                    $gran_total_amount += $sale->total_amount - $sale->total_discount;
                                                    ?>
                                                    {{ number_format($gran_total_amount, 2) }}
                                                </strong>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Collection Amount</strong></td>
                                            <td>
                                                <strong>
                                                    {{ number_format($sale->collection_amount, 2) }}
                                                </strong>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><strong>Due Amount</strong></td>
                                            <td>
                                                <strong>
                                                    {{ number_format($gran_total_amount - $sale->collection_amount, 2) }}
                                                </strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Previous Due</strong></td>
                                            <td>
                                                <strong>
                                                    {{ number_format($previous_due, 2) }}
                                                </strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Due</strong></td>
                                            <td>
                                                <strong>
                                                    {{ number_format($previous_due + ($gran_total_amount - $sale->collection_amount), 2) }}
                                                </strong>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div><!--/table-responsive-->
                    </div><!--/porlets-content-->
                </div><!--/block-web-->
            </div><!--/col-md-12-->
        </div><!--/row-->
    </div><!--/container-fluid-->
    <!-- invoice print -->
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            window.print();
        });
    </script>
</body>

</html>
