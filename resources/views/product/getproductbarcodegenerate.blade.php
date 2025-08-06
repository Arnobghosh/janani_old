<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-10">
                <table>
                    <tr>
                        <td>Product</td>
                        <td>:</td>
                        <td><strong>{{ $product_info->product_name }}</strong></td>
                    </tr>
                    <tr>
                        <td>Variant</td>
                        <td>:</td>
                        <td><strong>{{ $color_info?->color_name }}</strong></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-2">
                {!! Form::open(['url' =>'printproductbarcodegenerate','method' => 'post','role' => 'form','class'=>'form-horizontal']) !!}
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="color_id" value="<?php echo $color_id; ?>">
                    <input type="hidden" name="quantity" value="<?php echo $quantity; ?>">
                    <button type="submit" style="float:right;" class="btn btn-success" >Print</button>
                {!! Form::close() !!}
            </div>
        </div>

        <div class="table-responsive">


            @php
                $color_infos = DB::table('product_colors')->where('product_id',$product_id)->where('color_id',$color_id)->first();
            @endphp

            <div class="row">

                <?php for ($i=0; $i < $quantity; $i++) { ?>
                    <div class="col-md-2">
                        <span style="padding-left: 0px;"><strong>MRP
                            <?php echo $product_info->sale_price ; ?></strong></span>
                            <br/>
                        <?php
                            $barcode = $color_infos->color_code;
                        ?>
                        <img src="{{ 'data:image/png;base64,' . DNS1D::getBarcodePNG($barcode, 'C128') }}" alt="barcode" style="font-family: sans-serif; color: black"/>
                        <br/>
                        <span style="padding-left: 0px;"><strong> <?php echo $product_info->product_name ; ?></strong></span>
                        <br>
                        <span><strong>
                            <?php echo $barcode; ?> <?php if($color_info){echo "- ".$color_info->color_name; } ?></strong></span>,
                        <br/> <br/> <br/>
                    </div>
                <?php } ?>

            </div>

        </div>
    </div>
</div>
