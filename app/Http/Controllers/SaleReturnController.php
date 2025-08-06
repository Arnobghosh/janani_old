<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\SaleProduct;
use App\Models\SaleReturnProduct;
use App\Models\Stock;
use App\Models\ColorStock;
use App\Models\Cashbook;
use App\Models\Customer;
use App\Models\Setting;
use App\Models\CustomerLedger;
use App\Models\Pettycash;
use App\Models\Product_serial;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;
use DB;

class SaleReturnController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $result = SaleReturn::with(['user', 'sale', 'sale.customer'])->orderBy('id', 'desc')->get();
            $this->i = 1;
            return DataTables::of($result)
                ->addColumn('id', function ($data) {
                    return $this->i++;
                })
                ->addColumn('action', function ($data) {
                    $htmlData = '';
                    $htmlData .= '<a href="' . route('salereturn.show', ['salereturn' => "$data->id"]) . '" data-id="' . $data->id . '" class="btn btn-primary btn-sm" title="Permission"><i class="fa fa-eye"></i></a>&nbsp;';
                    $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete d-none" title="Delete"><i class="fa fa-trash"></i></a>';
                    return $htmlData;
                })
                ->rawColumns(['action'])
                ->toJson();
        }

        return view('salereturn.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('salereturn.create');
    }

    public function returninvoice(Request $request)
    {
        $invoice = $request->invoice;


        $sale = Sale::with(['sale_product', 'sale_return', 'sale_return_product', 'customer', 'product_serial'])->where('invoice', $invoice)->first();
        if (!$sale) {
            return redirect()->route('salereturn.create')->with('error', 'No sale found for the given invoice.');
        }

        return view('salereturn.returninvoice', compact('sale'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'sale_id'   => 'required',
            'type'      => 'required',
        ]);

        $sale_id    = $request->sale_id;
        $reason     = $request->reason;
        $type       = $request->type;
        $array_data = json_decode($request->arr, true);

        DB::beginTransaction();
        try {
            # VERY FIRST VALIDATION
            $total_sale_amount      = Sale::with('customer')->where('id', $sale_id)->first();
            $customer_id            = $total_sale_amount->customer_id;
            $total_return_quantity  = 0;
            $total_return_amounts   = 0;
            $total_sale_cost        = 0;
            $total_discount_amount  = 0;
            foreach ($array_data as $item) {

                $product_id         = $item['product_id'];
                // $color_id           = $item['color_id'];
                $serials            = $item['serials'];
                $sale_product_id    = (float)$item['sale_product_id'];
                $return_qty         = (float)$item['return_qty'];
                $unit_price         = (float)$item['net_unit_price'];
                $discount_percentage = (float)$item['discount_percent'];
                $subtotal            = $return_qty * $unit_price;
                // $serial_count        = count($serials);

                if ($discount_percentage > 0) {
                    $discount_amount = $subtotal * ($discount_percentage / 100);
                } else {
                    $discount_amount = 0;
                }

                $now_sub_total_amount   = $subtotal - $discount_amount;
                $total_discount_amount  += $discount_amount;

                $sale_product       = SaleProduct::with('product')->where('id', $sale_product_id)->first();
                $total_sale_cost    += $sale_product->purchase_price * $return_qty;
                $sale_return_info   = SaleReturnProduct::where('sale_product_id', $sale_product_id)->sum('quantity');

                if ($sale_return_info) {
                    $total_sale_return_qty = $return_qty + $sale_return_info;
                } else {
                    $total_sale_return_qty = $return_qty;
                }

                $total_return_quantity += $return_qty;
                $total_return_amounts += $now_sub_total_amount;

                if ($total_sale_return_qty > $sale_product->quantity) {
                    $data = [
                        'status'    => 'error',
                        'message'   => 'Return quantity exceeds sale quantity.',
                    ];

                    return response()->json($data);
                }

                // if($sale_product->serial != "" && $serial_count == 0){
                //     $data = [
                //         'status'    => 'error',
                //         'message'   => 'Select Serial First For This Product : '.$sale_product->product->product_name,
                //     ];

                //     return response()->json($data);
                // }


                // if($sale_product->serial == 1 && $serial_count > 0){
                //     foreach($serials as $serial){
                //         $sale_serial_check = Product_serial::where('product_id', $product_id)
                //         ->where('color_id', $color_id)
                //         ->where('sale_id', $sale_id)
                //         ->where('serial', $serial)
                //         ->where('status', 1)
                //         ->count();

                //         if(!$sale_serial_check){
                //             $data = [
                //                 'status'    => 'error',
                //                 'message'   => 'Invalid Serial For This Product : '.$sale_product->product->product_name ." Serial : ".$serial,
                //             ];

                //             return response()->json($data);
                //         }
                //     }
                // }

            }
            $total_return_amounts   = round($total_return_amounts);
            $pettycash_info         = Pettycash::first();
            if ($type == 1) {
                if ($pettycash_info->pettycash_balance < $total_return_amounts) {
                    $data = [
                        'status'    => 'error',
                        'message'   => 'Insufficient pettycash balance.'
                    ];

                    return response()->json($data);
                }
            }


            $user_id            = Auth::id();
            $check_sale_return  = SaleReturn::orderBy('id', 'desc')->first();

            if ($check_sale_return) {
                $invoice = $check_sale_return->invoice + 1;
            } else {
                $invoice = 1;
            }
            $return_date                            = Carbon::now()->format('Y-m-d');


            if ($total_return_amounts > 0) {
                # CASHBOOK
                if ($type == 1) {
                    $cashbook_data                          = new Cashbook;
                    $cashbook_data['user_id']               = $user_id;
                    $cashbook_data['bank_id']               = 0;
                    $cashbook_data['purpose']               = "Sale Return For - : " . $total_sale_amount->customer->full_name . ' Invoice - ' . $total_sale_amount->invoice;
                    $cashbook_data['credit']                = $total_return_amounts;
                    $cashbook_data['type']                  = 88;
                    $cashbook_data['transaction_date']      = $return_date;
                    $cashbook_data['on_transaction_date']   = $return_date . " " . date("H:i:s");
                    $cashbook_data->save();

                    $cashbook_id                        = $cashbook_data->id;
                    $pettycash_data                     = Pettycash::find($pettycash_info->id);
                    $pettycash_data->pettycash_balance  = $pettycash_info->pettycash_balance - $total_return_amounts;
                    $pettycash_data->save();
                } else {
                    $customer_info              = Customer::find($customer_id);
                    $customer_info->due_amount  = $customer_info->due_amount - $total_return_amounts;
                    $customer_info->save();
                    $cashbook_id                = 0;
                }
            } else {
                $cashbook_id    = 0;
            }


            # CUSTOMER LEDGER UPDATE
            $ledger_data                        = new CustomerLedger;
            $ledger_data->user_id               = Auth::id();
            $ledger_data->customer_id           = $customer_id;
            $ledger_data->purpose               = "Sale Return ";
            if ($type == 1) {
                $total_payable_amounts              = $total_return_amounts + $total_discount_amount;
                $ledger_data->debit                 = $total_payable_amounts;
                $ledger_data->credit                = $total_return_amounts;
                $ledger_data->discount              = $total_discount_amount;
            } else {
                $ledger_data->debit                 = 0;
                $ledger_data->credit                = $total_return_amounts;
                $ledger_data->discount              = $total_discount_amount;
            }

            $ledger_data->type                  = 6;
            $ledger_data->remarks               = $reason;
            $ledger_data->transaction_date      = $return_date;
            $ledger_data->on_transaction_date   = $return_date . " " . date("H:i:s");
            $ledger_data->save();
            $ledger_id                          = $ledger_data->id;

            $data                       = $request->only('sale_id', 'reason', 'type');
            $data['user_id']            = $user_id;
            $data['invoice']            = $invoice;
            $data['customer_id']        = $customer_id;
            $data['total_sale_cost']    = $total_sale_cost;
            $data['total_amount']       = $total_return_amounts;
            $data['total_quantity']     = $total_return_quantity;
            $data['return_amount']      = $total_return_amounts;
            $data['total_discount']     = $total_discount_amount;
            $data['ledger_id']          = $ledger_id;
            $data['return_date']        = $return_date;
            $data['on_return_date']     = $return_date . " " . date("H:i:s");
            $sale_return = SaleReturn::create($data);
            $sale_return_id = $sale_return->id;


            foreach ($array_data as $items) {
                $product_ids         = $items['product_id'];
                // $color_ids           = $items['color_id'];
                $sale_product_ids    = $items['sale_product_id'];
                $return_qtys         = $items['return_qty'];
                $unit_prices         = $items['net_unit_price'];
                $discount_percentages = $items['discount_percent'];
                $serials              = $items['serials'];

                $subtotals           = $unit_price * $return_qty;
                if ($discount_percentage > 0) {
                    $discount_amounts = $subtotals * ($discount_percentage / 100);
                    $unit_discount    = $unit_prices * ($discount_percentage / 100);
                } else {
                    $discount_amounts   = 0;
                    $unit_discount      = 0;
                }
                $now_sub_total_amount   = $subtotals - $discount_amounts;
                $sale_products          = SaleProduct::where('id', $sale_product_ids)->first();

                $sale_datas                     = new SaleReturnProduct;
                $sale_datas->sale_id            = $sale_id;
                $sale_datas->sale_product_id    = $sale_product_ids;
                $sale_datas->sale_return_id     = $sale_return_id;
                $sale_datas->customer_id        = $customer_id;
                $sale_datas->product_id         = $product_ids;
                // $sale_datas->color_id           = $color_ids;
                $sale_datas->purchase_price     = $sale_products->purchase_price;
                $sale_datas->sale_price         = $unit_prices;
                $sale_datas->unit_discount      = $unit_discount;
                $sale_datas->quantity           = $return_qtys;
                $sale_datas->serial             = implode(", ", $serials);
                $sale_datas->return_date        = $return_date;
                $sale_datas->on_return_date     = $return_date . " " . date("H:i:s");
                $sale_datas->save();

                # COLOR STOCK ADJUST
                // if ($color_ids != "") {
                //     $color_stock = ColorStock::where('product_id', $product_ids)
                //         ->where('color_id', $color_ids)
                //         ->first();

                //     $color_stock_data                   = ColorStock::find($color_stock->id);
                //     $color_stock_data->available_stock  = $color_stock_data->available_stock + $return_qtys;
                //     $color_stock_data->save();
                // }

                $main_stock             = Stock::where('product_id', $product_ids)->first();
                $db_stock_value         = $main_stock->purchase_price * $main_stock->available_stock;
                $final_stock_value      = ($sale_products->purchase_price * $return_qtys) + $db_stock_value;
                $final_stock_quantity   = $return_qtys + $main_stock->available_stock;

                if ($main_stock->available_stock > 0) {
                    $avarage_purchase_price = $final_stock_value / $final_stock_quantity;
                } else {
                    $avarage_purchase_price = $sale_products->purchase_price;
                }

                // $stock_data                     = Stock::find($main_stock->id);
                $main_stock->purchase_price     = $avarage_purchase_price;
                $main_stock->available_stock    = $final_stock_quantity;
                $main_stock->save();

                if ($sale_products->serial != "" && count($serials) > 0) {
                    foreach ($serials as $serial) {
                        $sale_serial = Product_serial::where('product_id', $product_id)
                            ->where('color_id', $color_id)
                            ->where('sale_id', $sale_id)
                            ->where('serial', $serial)
                            ->where('status', 1)
                            ->first();

                        $sale_serial->sale_id = 0;
                        $sale_serial->status = 0;
                        $sale_serial->save();
                    }
                }
            }

            DB::commit();
            $data = [
                'status'        => 'success',
                'message'       => 'Sale Return successfully done.',
                'retun_id'      => $sale_return_id
            ];

            return response()->json($data);
        } catch (\Throwable $th) {
            DB::rollBack();
            // Error response
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SaleReturn  $saleReturn
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $sales = SaleReturn::with(['user', 'sale', 'sale.customer', 'return_data'])->where('id', $id)->first();
        $setting = Setting::first();

        return view('salereturn.show', compact('sales', 'setting'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SaleReturn  $saleReturn
     * @return \Illuminate\Http\Response
     */
    public function edit(SaleReturn $saleReturn)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SaleReturn  $saleReturn
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SaleReturn $saleReturn)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SaleReturn  $saleReturn
     * @return \Illuminate\Http\Response
     */
    public function destroy(SaleReturn $saleReturn)
    {
        //
    }
}
