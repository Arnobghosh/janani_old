@foreach ($all_product as $product)
@php
    $main_stock_info         = $product->stock->first();
    $available_stock         = $product->stock->sum('available_stock');
    $sale_price              = $main_stock_info ? $main_stock_info->sale_price : $product->sale_price - $product->discount_amount;
@endphp

<div class="d-flex flex-column bg-white p-2 pb-4" style="gap: 12px;">
    <img src="{{ asset('public/images/product/'.$product->image) }}" alt="{{ $product->product_name }}" style="width:100%;height:200px;">
    <span class="text-center" id="product_name_{{ $product->id }}">{{ $product->product_name }}</span>
    <table class="table table-bordered" style="width: fit-content; margin: auto">
        <tbody>
            <tr>
                <td style="padding: 4px 10px">Stock</td>
                <td style="padding: 4px 10px">:</td>
                <td style="padding: 4px 10px">{{ $available_stock }}</td>
            </tr>
        </tbody>
    </table>
    <div class="mx-auto d-flex flex-column align-items-center">
        <span class="font-12">SKU</span>
        <span class="badge badge-warning text-white">{{ $product->product_code }}</span>
        <span class="font-12">Stocks</span>
        <div class="d-flex" style="gap: 4px">
            @foreach ($product->product_color as $color)
                <span class="badge badge-warning text-white">
                    {{ $color->color_name }}:
                    {{ $color->colorstock->sum('available_stock') }}
                </span>
            @endforeach
        </div>
    </div>
    <select class="form-control" id="color_id_{{ $product->id }}" name="color_id" required>
        <option value="" disabled>Select</option>
        @foreach ($product->product_color as $color)
            @php

                $firstColorStock    = $color->colorstock->where('product_id', $product->id)->first();
                $salePrice          = $firstColorStock ? $firstColorStock->sale_price : 0;
                $discountAmount     = $firstColorStock ? $firstColorStock->discount : 0;
                $availableStock     = $color->colorstock->where('product_id', $product->id)->sum('available_stock');

                // Assuming you're trying to get the 'color_code' from the pivot table
                $colorCode = $color->pivot->color_code ?? '';
            @endphp

            <option value="{{ $color->id }}"
                    data-sale-price="{{ $salePrice }}"
                    data-discount-amount="{{ $discountAmount }}"
                    data-size-code="{{ $colorCode }}"
                    data-stock="{{ $availableStock }}"
                    >
                {{ $color->color_name }}
                [৳ {{ sprintf("%.2f", $salePrice - $discountAmount)  }} st( {{ $availableStock }} )]
            </option>
        @endforeach

    </select>

    <button class="btn {{ $available_stock > 0 ? 'btn-primary' : 'btn-danger' }} mx-auto add-to-cart" data-product-id="{{ $product->id }}">
        <i class="ft-shopping-cart"></i>
    </button>
</div>
@endforeach
