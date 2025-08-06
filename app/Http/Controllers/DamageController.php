<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Stock;
use App\Models\Damage;
use App\Models\Company;
use App\Models\Product;
use App\Models\DamageStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DamageController extends Controller
{
    public function DamageStock(Request $request)
    {
        $stocks = DamageStock::with([
            'product:id,product_name',
            'company:id,company_name'
        ])->get();
        if ($request->ajax()) {
            return datatables()->of($stocks)
                ->addIndexColumn()
                ->addColumn('total_value', function ($stock) {
                    return number_format($stock->available_quantity * $stock->purchase_price, 2);
                })
                ->make(true);
        }
        return view('damage.damage_stock');
    }
    public function index()
    {

        $damages = Damage::orderBy('created_at', 'desc')->get();
        return view('damage.index', compact('damages'));
    }

    public function create()
    {
        $all_company    = Company::where('status', 1)->orderBy('company_name', 'asc')->get();
        return view('damage.create', compact('all_company'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $invoice_data           = json_decode($request->invoice_product);
        $grand_total            = $request->grand_total;
        $invoice                = $request->invoice;
        $remarks                = $request->remarks;
        $damage_date            = date("Y-m-d", strtotime($request->damage_date));


        DB::beginTransaction();
        try {

            foreach ($invoice_data as $key => $value) {

                $test_product_id          = $value[0];
                $purchase_price           = $value[1];
                $text_box_quantity        = $value[2];
                $test_quantity            = $value[3];
                $total_purchase_price     = $value[5];

                $check_product_info       = Product::find($test_product_id);
                $check_stock_info_siam    = Stock::where('product_id', $test_product_id)->first();
                $sumqty                   = ($check_product_info->box_size * $text_box_quantity) + $test_quantity;
                $company_id               = $check_product_info->company_id;
                $product_id               = $check_product_info->id;

                if ($check_stock_info_siam->available_stock < $sumqty) {
                    return $response_data = [
                        'status' => 'color_stock_not_availabe',
                        'message' => 'Sale Quantity Bigger Then Available Stock - ' . $check_product_info->product_name,
                    ];
                    return response()->json($response_data);
                }

                if ($sumqty > 0) {

                    $product_data                   = new Damage();
                    $product_data->company_id       = $company_id;
                    $product_data->user_id          = Auth::user()->id;
                    $product_data->product_id       = $product_id;
                    $product_data->purchase_price   = $purchase_price;
                    $product_data->box_size         = $check_product_info->box_size;
                    $product_data->box_quantity     = $text_box_quantity;
                    $product_data->single_quantity  = $test_quantity;
                    $product_data->total_quantity   = $sumqty;
                    $product_data->total_price      = $total_purchase_price;
                    $product_data->damage_date      = $damage_date;
                    $product_data->note             = $remarks;
                    $product_data->type             = "Manual";
                    $product_data->save();


                    $main_stock = Stock::where('product_id', $product_id)->first();
                    $damage_stock = DamageStock::where('product_id', $product_id)->where('company_id', $company_id)->first();
                    if (!$damage_stock) {
                        $stock_data                         = new DamageStock;
                        $stock_data->user_id                = Auth::user()->id;
                        $stock_data->company_id             = $company_id;
                        $stock_data->product_id             = $product_id;
                        $stock_data->available_quantity     = $sumqty;
                        $stock_data->purchase_price         = $purchase_price;
                        $stock_data->save();
                    } else {
                        $damage_stock_id                = $damage_stock->id;
                        $database_product_price         = $damage_stock->purchase_price;
                        $database_table_stock           = $damage_stock->available_quantity;
                        $multipi_database_priceAndStock = $database_product_price * $database_table_stock;

                        $multipi_invoice_product_price  = $purchase_price * $sumqty;
                        $sum_two_price                  = $multipi_database_priceAndStock + $multipi_invoice_product_price;
                        $now_total_quantity             = $database_table_stock + $sumqty;

                        if ($database_table_stock > 0) {
                            $avarage_price = $sum_two_price / $now_total_quantity;
                        } else {
                            $avarage_price = $purchase_price;
                        }

                        $stock_data                             = DamageStock::find($damage_stock_id);
                        $stock_data->purchase_price             = $avarage_price;
                        $stock_data->available_quantity         = $now_total_quantity;
                        $stock_data->save();
                    }

                    // Update Stock
                    $stock_data                     = Stock::find($main_stock->id);
                    $stock_data->available_stock    = $main_stock->available_stock - $sumqty;
                    $stock_data->save();

                    $product_data->productLedgers()->create([
                        'user_id'               => Auth::user()->id,
                        'purpose'               => "Create Damage",
                        'product_id'            => $product_id,
                        'in'                    => "0",
                        'out'                   => $sumqty,
                        'transaction_date'      => $damage_date,
                        'on_transaction_date'   => $damage_date . ' ' . date('H:i:s')
                    ]);
                }
            }

            DB::commit();

            return $response_data = [
                'status'    => 'success',
                'message'   => 'Sale invoice create successfully',
            ];
        } catch (Exception $e) {
            DB::rollBack();
            // Error response
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $damage = Damage::findOrFail($id);


            // Update DamageStock
            $damage_stock = DamageStock::with('product')->where('product_id', $damage->product_id)->first();
            if (!$damage_stock) {
                return back()->with('failed', 'Damage record not found of - ' . $damage->product->product_name);
            }
            if ($damage_stock) {
                $checked_stock = $damage_stock->available_quantity;

                if ($damage->total_quantity > $checked_stock) {
                    return back()->with('failed', 'Sorry! this product not available stock - ' . $damage->product->product_name);
                }
            }
            $damage_stock->available_quantity -= $damage->total_quantity;
            $damage_stock->save();

            $damage->delete();
            DB::commit();
            return back()->with('success', 'Damage record deleted successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('failed', $e->getMessage() . " " . $e->getLine());
        }
    }
}
