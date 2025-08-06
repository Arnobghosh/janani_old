<link href="{{URL::to('public/assets/global/plugins/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
<!--invoice print-->
<style>
    body{
        font-family: Arial, sans-serif;
    }
   .font_sml{ font-size:11px;}
   .table_tr_td {
       border-top: 1px solid #dddddd;
       line-height: 1.42857;
       padding: 5px;
       vertical-align: middle;
   }

   .page-break{
        margin-top: 20px!important;
   }

   /* @media all {
    .page-break { display: none; }
   } */
</style>
 <div class="row" style="margin:0px;padding:0px;height:max-height:768px;">
   <div class="col-md-3" style="!border:1px dashed #333;">
     <div class="block-web">
      <div class="header" style="width:215px;">
         <div style="height:auto;padding:5px; padding-bottom:0px;text-align:center;font-family:tahoma;">
            <div class="row">

                       <div class="col-xs-12">

                            <!-- BEGIN EXAMPLE TABLE PORTLET-->
                            <div class="row">

                                <?php for ($i=0; $i < $quantity; $i++) { ?>
                                    <div class="col-xs-12 page-break">

                                        <?php
                                            $string_lenth_count = strlen($product_info->product_name);

                                            $color_infos    = DB::table('product_colors')
                                                ->join('colors', 'product_colors.color_id', '=', 'colors.id')
                                                ->select('product_colors.*', 'colors.color_name')
                                                ->where('product_id',$product_id)->where('color_id',$color_id)
                                                ->first();

                                            $sale_price     = number_format($color_infos->sale_price -$color_infos->discount);
                                            $product_code   = $color_infos->color_code;
                                        ?>
                                        <div style="line-height: 10px">
                                            <p style="font-size: 16px;"><strong><?php echo $settings->company_name; ?></strong></p>
                                            <p style="padding-left: 0px;padding:1px;font-size:13px;"><strong>MRP - <?php echo $sale_price ; ?> TK</strong></p>
                                        </div>
                                        <p style="padding:1px;margin:1px;"></p>
                                        <img src="{{ 'data:image/png;base64,' . DNS1D::getBarcodePNG($product_code, 'C128') }}" alt="barcode" style="color: black"/>
                                        <p style="padding:1px;margin:1px;"></p>
                                        <span style="font-size:14px">SKU: <strong>{{ $product_code }} , {{ $color_infos->color_name }}</strong></span>
                                    </div>
                                <?php } ?>

                            </div>
                           <!-- END EXAMPLE TABLE PORTLET-->
                       </div>
                   <!-- END DASHBOARD STATS 1-->
               </div><!-- END PAGE CONTENT BODY -->

           </div>
     </div><!--/block-web-->
   </div><!--/col-md-12-->
 </div><!--/row-->
 <!--inovice print-->

   <script type="text/javascript">
window.print();
</script>
