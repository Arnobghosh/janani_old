<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Stock;
use App\Models\Company;
use App\Models\Product;
use App\Models\ShortProduct;
use Illuminate\Http\Request;
use App\Models\ShortProductList;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ShortProductController extends Controller
{
    public function index(){
        $shortProducts = ShortProduct::get();
        return view('short_products.index',compact('shortProducts'));
    }

    public function short_product_list()
    {
        $posts = ShortProduct::with('user', 'company')->OrderBy('created_at', 'desc')->get();
        return DataTables::of($posts)
            ->addIndexColumn()
            ->addColumn('action', function ($data) {
                $htmlData = '';
                // $htmlData .= '<a href="' . route('saleEdit', ['id' => $data->id]) . '" data-id="' . $data->id . '" class="btn btn-primary btn-sm" title="Edit"><i class="fa fa-pencil"></i></a>&nbsp;';
                // if ($data->status == 0) {
                //     $htmlData .= '<a href="' . route('sale.finalsubmit', $data->id) . '" data-id="' . $data->id . '" class="btn btn-success btn-sm" title="Final Submit"><i class="fa fa-check"></i></a>&nbsp;';
                // }
                $htmlData .= '<a href="' . route('short-product.show', ['short_product' => "$data->id"]) . '" data-id="' . $data->id . '" class="btn btn-primary btn-sm" title="Permission"><i class="fa fa-eye"></i></a>&nbsp;';
                // $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
                return $htmlData;
            })
            ->rawColumns(['action'])
            ->make(true);
    }


    public function create()
    {
        
        $all_company    = Company::where('status', 1)->orderBy('company_name', 'asc')->get();
        return view('short_products.create', compact('all_company'));
    }

    public function show($id){
        $short_product = ShortProduct::with('short_list')->findOrFail($id);
        return view('short_products.show', compact('short_product'));
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $invoice_data           = json_decode($request->invoice_product);
        $grand_total            = $request->grand_total;
        $invoice                = $request->invoice;
        $remarks                = $request->remarks;
        $company_id             = $request->company_id;
        $sale_date              = date("Y-m-d", strtotime($request->sale_date));

        if ($invoice != "") {
            $check_invoice = ShortProduct::where('invoice', $invoice)->count();
            if ($check_invoice > 0) {
                $messa_data = [
                    'status' => 'invalid_invoice',
                    'message' => 'Invoice Number Already Taken',
                ];
                return response()->json($messa_data);
            }
        }


        DB::beginTransaction();
        try {

            # SERIAL TESTING
            $total_box_quantity  = 0;
            $total_quantity      = 0;
            $total_free_quantity = 0;
            $total_sale_quanity  = 0;
            $total_sale_cost     = 0;
            $total_sale_amount   = 0;
            foreach ($invoice_data as $key => $value) {

                $test_product_id    = $value[0];
                $text_sale_price    = $value[1];
                $text_box_quantity  = $value[2];
                $test_quantity      = $value[3];
                $test_free_quantity = $value[4];
                $test_total_amount  = $value[5];

                $check_product_info       = Product::find($test_product_id);
                $check_stock_info_siam    = Stock::where('product_id', $test_product_id)->first();
                $sumqty = ($check_product_info->box_size * $text_box_quantity) + $test_quantity;

                if (!$check_stock_info_siam) {
                    return $response_data = [
                        'status' => 'color_stock_not_availabe',
                        'message' => 'Stock Not Found' . $check_product_info->product_name,
                    ];
                    return response()->json($response_data);
                }

                if ($check_stock_info_siam->available_stock < $sumqty) {
                    return $response_data = [
                        'status' => 'color_stock_not_availabe',
                        'message' => 'Sale Quantity Bigger Then Available Stock - ' . $check_product_info->product_name,
                    ];
                    return response()->json($response_data);
                }

                $total_box_quantity       += $text_box_quantity;
                $total_quantity           += $test_quantity;
                $total_free_quantity      += $test_free_quantity;

                $total_sale_quanity       += $sumqty;

                $test_sale_cost             = $check_stock_info_siam->purchase_price * $sumqty ;
                $test_sale_amount           = $text_sale_price * $sumqty ;
                $total_sale_cost            += $test_sale_cost;
                $total_sale_amount          += $test_sale_amount;
            }

            $sale_invoice   = "INV-" . time();

            $data                       = new ShortProduct;
            $data->user_id              = Auth::id();
            $data->branch_id            = '1';
            $data->company_id           = $company_id;
            $data->invoice              = $sale_invoice;
            $data->box_quantity         = $total_box_quantity;
            $data->single_quantity      = $total_quantity;
            $data->total_qty            = $total_sale_quanity;
            $data->date                 = $sale_date;
            $data->on_date              = $sale_date . " " . date("H:i:s");
            $data->total_price          = $total_sale_cost;
            $data->note                 = $remarks;
            $data->save();
            $short_product_id           = $data->id;


            foreach ($invoice_data as $sale_data) {
                $product_id    = $sale_data[0];
                $sale_price    = $sale_data[1];
                $box_quantity  = $sale_data[2];
                $quantity      = $sale_data[3];
                $free_quantity = $sale_data[4];
                $total_amount  = $sale_data[5];

                $stock_infos_siam         = Stock::where('product_id', $product_id)->first();
                $check_product_info       = Product::findOrFail($product_id);
                $sumqty                   = ($check_product_info->box_size * $box_quantity) + $quantity ;

                $sale_cost_per = $stock_infos_siam->purchase_price;

                if ($sumqty > 0) {
                    $product_data                       = new ShortProductList();
                    $product_data->short_product_id     = $short_product_id;
                    $product_data->product_id           = $product_id;
                    $product_data->box_quantity         = $box_quantity;
                    $product_data->single_quantity      = $quantity;
                    $product_data->total_qty            = $sumqty;
                    $product_data->total_price          = $sale_price * $sumqty;
                    $product_data->save();
                }

                $product_data->productLedgers()->create([
                    'user_id'               => Auth::user()->id,
                    'purpose'               => "Short Product",
                    'product_id'            => $product_id,
                    'in'                    => "0",
                    'out'                   => $sumqty,
                    'transaction_date'      => $sale_date,
                    'on_transaction_date'   => $sale_date . ' ' . date('H:i:s')
                ]);

                $stock_infos_siam->available_stock   -= $sumqty;
                $stock_infos_siam->save();
            }

            DB::commit();

            return $response_data = [
                'status'    => 'success',
                'message'   => 'Short Product create successfully',
            ];

            return response()->json($response_data);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

}
