<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Branch;

use App\Models\Company;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\ColorStock;
use App\Models\OpeningStock;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use App\Models\Product_serial;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OpeningStockController extends Controller
{
    public $branch_id;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->branch_id = Auth::user()->branch_id;
            return $next($request);
        });
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = OpeningStock::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->orderBy('id', 'desc')->get();
        return view('opening_stock.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $all_product = Product::where('status', 1)->orderBy('product_name', 'asc')->get();
        $all_company = Company::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('status', 1)->orderBy('company_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        return view('opening_stock.create', compact('all_product', 'all_company', 'all_branch'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $arr            = $request->arr;
            $stock_date     = date("Y-m-d", strtotime($request->stock_date));
            $invoice_number = $request->invoice_number;
            $remarks        = $request->remarks;
            $branch_id        = $request->branch_id;
            $invoice_datas  = json_decode($arr, true);


            if ($invoice_number != "") {
                $check_invoice = OpeningStock::where('manual_invoice', $invoice_number)->count();
                if ($check_invoice > 0) {
                    $messa_data = [
                        'status' => 'invalid_invoice',
                        'message' => 'Invoice Number Already Taken',
                    ];
                    return response()->json($messa_data);
                }
            }

            $stock_invoice = 'OPSTOCK-' . time();

            foreach ($invoice_datas as $values) {

                $product_id         = $values['product_id'];
                $purchase_price     = $values['sale_price'];
                $quantity           = $values['quantity'];
                $box_quantity       = $values['box_quantity'];

                $product_color_info = Product::where('id', $product_id)->first();
                $total_qty = (($box_quantity * $product_color_info->box_size) + $quantity);

                if ($total_qty > 0) {
                    $stock_data                         = new OpeningStock;
                    $stock_data->user_id                = Auth::id();
                    $stock_data->branch_id              = $branch_id;
                    $stock_data->invoice                = $stock_invoice;
                    $stock_data->manual_invoice         = $invoice_number;
                    $stock_data->product_id             = $product_id;
                    $stock_data->box_quantity           = $box_quantity ? $box_quantity : 0;
                    $stock_data->purchase_price         = $purchase_price;
                    $stock_data->quantity               = $quantity;
                    $stock_data->total_purhcase_price   = $total_qty * $purchase_price;
                    $stock_data->stock_date             = $stock_date . " " . date('H:i:s');
                    $stock_data->remarks                = $remarks;
                    $stock_data->save();

                    $stock_data->productLedgers()->create([
                        'user_id'               => Auth::user()->id,
                        'branch_id'             => $branch_id,
                        'purpose'               => "Opening Stock",
                        'product_id'            => $product_id,
                        'out'                    => "0",
                        'in'                    => $total_qty,
                        'transaction_date'      => $stock_date,
                        'on_transaction_date'   => $stock_date . ' ' . date('H:i:s')
                    ]);

                    $main_stock                 = Stock::where('product_id', $product_id)->where('branch_id', $branch_id)->first();
                    if ($main_stock) {
                        $db_stock_value         = $main_stock->purchase_price * $main_stock->available_stock;
                        $current_value          = $purchase_price * $total_qty;
                        $final_stock_value      = $current_value + $db_stock_value;
                        $final_stock_quantity   = $total_qty + $main_stock->available_stock;
                        if ($final_stock_quantity > 0) {
                            $avarage_purchase_price = $final_stock_value / $final_stock_quantity;
                        } else {
                            $avarage_purchase_price = $purchase_price;
                        }

                        $stock_data                     = Stock::find($main_stock->id);
                        $stock_data->purchase_price     = $avarage_purchase_price;
                        $stock_data->available_stock    = $stock_data->available_stock + $total_qty;
                        $stock_data->save();
                    } else {
                        $stock_data                     = new Stock;
                        $stock_data->branch_id          = $branch_id;
                        $stock_data->product_id         = $product_id;
                        $stock_data->purchase_price     = $purchase_price;
                        $stock_data->sale_price         = $product_color_info->sale_price;
                        $stock_data->available_stock    = $total_qty;
                        $stock_data->save();
                    }
                }
            }

            DB::commit();

            $messa_data = [
                'status' => 'success',
                'message' => 'Opening Stock Add Successfully Completed.',
            ];
            return response()->json($messa_data);
        } catch (\Exception $e) {
            DB::rollBack(); // Error response
            return response()->json(['status' => 'error', 'message' => $e->getMessage() . " " . $e->getLine()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\OpeningStock  $openingStock
     * @return \Illuminate\Http\Response
     */
    public function show(OpeningStock $openingStock)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\OpeningStock  $openingStock
     * @return \Illuminate\Http\Response
     */
    public function edit(OpeningStock $openingStock)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\OpeningStock  $openingStock
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OpeningStock $openingStock)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\OpeningStock  $openingStock
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $openingStock   = OpeningStock::find($id);
        $product_id     = $openingStock->product_id;
        $branch_id     = $openingStock->branch_id;
        $product_info   = Product::where('id', $product_id)->first();
        $purchase_price = $openingStock->purchase_price;
        $quantity       = (($openingStock->box_quantity * $product_info->box_size) + $openingStock->quantity);

        DB::beginTransaction();
        try {
            $check_stock        = Stock::where('product_id', $product_id)->where('branch_id', $branch_id)->first();
            $available_stock    = $check_stock->available_stock;
            $db_purchase_price  = $check_stock->purchase_price;

            if ($available_stock < $quantity) {
                return back()->with('failed', 'Sorry! Not Available Stock Quantity.');
            }

            $openingStock->productLedgers()->create([
                'user_id'               => Auth::user()->id,
                'branch_id'             => $branch_id,
                'purpose'               => "Opening Stock Delete",
                'product_id'            => $product_id,
                'out'                   => $quantity,
                'in'                    => "0",
                'transaction_date'      => date('Y-m-d'),
                'on_transaction_date'   => date('Y-m-d H:i:s')
            ]);

            # STOCK UPDATE

            $db_stock_value         = $check_stock->purchase_price * $check_stock->available_stock;
            $current_value          = $purchase_price * $quantity;
            $final_stock_value      = $db_stock_value - $current_value;
            $final_stock_quantity   = $check_stock->available_stock - $quantity;
            if ($final_stock_quantity > 0) {
                $avarage_purchase_price = $final_stock_value / $final_stock_quantity;
            } else {
                $avarage_purchase_price = $purchase_price;
            }

            $stock_data                     = Stock::find($check_stock->id);
            $stock_data->purchase_price     = $avarage_purchase_price;
            $stock_data->available_stock    = $stock_data->available_stock - $quantity;
            $stock_data->save();
            // dd($stock_data);

            OpeningStock::where('id', $openingStock->id)->delete();
            DB::commit();

            return back()->with('success', 'Thanks! Stock History Delete Successfully.');
        } catch (\Exception $e) {
            DB::rollBack(); // Error response
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
