<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Return Invoice</title>
  <meta name="description" content="Ecommerce">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0">

  <link rel="shortcut icon" type="image/x-icon" href="assets/">
  <!-- Place favicon.ico in the root directory -->

  <!-- CSS here -->
  <link rel="stylesheet" href="{{ asset('public/fontawsome/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('public/fontawsome/css/fontawesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('public/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('public/css/responsive.css') }}">

  <style>
    /* @media print {
      body {-webkit-print-color-adjust: exact;}
    } */
  </style>
</head>

<body>

  <div class="invoice_area">
    <div class="top_logo">
      <div class="logo">
        <img src="{{ asset('public/images/'.$setting->logo) }}" alt="logo" width="50">
      </div>
      <div class="text">
        <h1 class="logo_title">{{ $setting->company_name }}</h1>
        <p class="logo_title" style="font-size: 14px!important">Return Invoice</p>
      </div>
    </div>
    <div class="invoice_info">
      <div class="left_info">
        <h3 class="t_title">Bill To:</h3>
        <h3 class="t_title">{{ $sales->sale->customer->full_name }}</h3>
        <h3 class="t_title">+88{{ $sales->sale->customer->mobile }}</h3>
        <h3 class="t_title">{{ $sales->sale->customer->address }}</h3>
      </div>
      <div class="right_info">
        <h3 class="t_title"><span>Invoice No:</span>{{ $sales->invoice }}</h3>
        <h3 class="t_title"><span>Date:</span> {{ date("F d, Y", strtotime($sales->return_date)) }}</h3>
      </div>
    </div>
    <div class="invoice_table">
      <table>
        <thead>
          <tr>
            <th>SL</th>
            <th>Item Name</th>
            <th>Unit Price (BDT)</th>
            <th>Qty</th>
            <th style="text-align: right;">Amount (BDT)</th>
          </tr>
        </thead>
        <tbody>

          @foreach($sales->return_data as $key => $sproduct)
          <tr>
            <th>{{ $key + 1 }}</th>
            <th>
              {{ $sproduct->product->product_name }}
              @if($sproduct->color_id)
              <br>
              Color : {{ $sproduct->color->color_name }}
              @endif

              @if($sproduct->serial)
              <br>
                {{ $sproduct->serial }}
              @endif

              @if($sproduct->product->warranty)
                <br>
                {{ $sproduct->product->warranty->warranty_time }}
              @endif

            </th>
            <td>{{ number_format($sproduct->sale_price, 2) }}</td>
            <th>{{ number_format($sproduct->quantity) }}</th>
            <td style="text-align: right;">{{ number_format($sproduct->quantity * $sproduct->sale_price, 2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="invoice_sub_total">
      <div class="left_info">
        <ul>
          <li><i class="fab fa-facebook-f"></i> {{ $setting->facebook_link }}</li>
          <li><i class="far fa-envelope"></i> {{ $setting->email }}</li>
          <li><i class="fas fa-globe"></i> {{ $setting->web_address }}</li>
          <li><i class="fas fa-map-marker-alt"></i> {{ $setting->address }}</li>
        </ul>
      </div>
      <div class="right_info">
        <table>
          <thead>
            <tr>
              <th>Sub Total</th>
              <th style="text-align: right;">{{ $sales->total_amount }}</th>
            </tr>
          </thead>
          <tbody>

            <tr>
              <td>Discount</td>
              <td style="text-align: right;">
                - {{ $sales->total_discount }}
              </td>
            </tr>

            <tr>
              <th>Grand Total</th>
              <th style="text-align: right;">
                <?php
                  $gran_total_amount = $sales->total_amount  - $sales->total_discount;
                ?>
                {{ number_format($gran_total_amount, 2) }}
              </th>
            </tr>
            <tr>
              <td>Payment</td>
              <td style="text-align: right;">
                - {{ $sales->return_amount }}
              </td>
            </tr>
            <tr>
              <td>Return Type</td>
              <td style="text-align: right;">
                @if($sales->type == 1)
                    Cash Return
                @else
                    Due Adjust
                @endif
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="hotline_number">
      <h3>Hotline: {{ $setting->mobile }}</h3>
    </div>

  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script>
    $( document ).ready(function() {
        window.print();
    });
  </script>

</body>

</html>
