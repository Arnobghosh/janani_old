<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Purchase Return Product Report From {{ $main_date_range }}
                </h5>
            </div>
        </div>
        <?php
        function insert_line_breaks($text, $word_limit = 5)
        {
            $words = explode(' ', $text);
            $newContent = '';
            for ($i = 0; $i < count($words); $i++) {
                $newContent .= $words[$i] . ' ';
                // Check if current word count is a multiple of the word limit
                if (($i + 1) % $word_limit == 0) {
                    $newContent .= '<br>';
                }
            }
            return trim($newContent);
        }
        ?>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Product</th>
                        {{-- <th>Variant</th> --}}
                        <th>Price</th>
                        <th>Discount</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        {{-- <th>Serial</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalAmount = 0;
                        $totalDiscount = 0;
                        $totalQuantity = 0;
                    @endphp

                    @foreach ($result as $item)
                        @php
                            $total_amount = ($item->purchase_price - $item->unit_discount) * $item->quantity;
                            $totalAmount += $total_amount;
                            $totalDiscount += $item->unit_discount * $item->quantity;
                            $totalQuantity += $item->quantity;
                        @endphp


                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->purchase_return->on_purhcase_date)->format('d-m-Y h:i A') }}
                            </td>
                            <td>{{ $item['product']['product_name'] }}</td>
                            {{-- <td>
                                @if (isset($item['color']['color_name']))
                                    {{ $item['color']['color_name'] }}
                                @else
                                    N/A
                                @endif
                            </td> --}}
                            <td>{{ number_format($item['purchase_price'], 2) }}</td>
                            <td>{{ number_format($item['unit_discount'], 2) }}</td>
                            <td>{{ number_format($item['quantity']) }}</td>
                            <td>{{ number_format($total_amount, 2) }}</td>

                        </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($totalDiscount, 2) }}</strong></td>
                        <td><strong>{{ $totalQuantity }}</strong></td>
                        <td><strong>{{ number_format($totalAmount, 2) }}</strong></td>

                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
