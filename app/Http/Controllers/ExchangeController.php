<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Bank;
use App\Models\Sale;
use App\Models\Stock;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Cashbook;
use App\Models\Customer;
use App\Models\Exchange;
use App\Models\Pettycash;
use App\Models\ColorStock;
use App\Models\SaleProduct;
use Illuminate\Http\Request;
use App\Models\CustomerLedger;
use App\Models\BankTransaction;
use App\Models\ExchangeProduct;
use Yajra\Datatables\Datatables;
use App\Models\ExchangeNewProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ExchangeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data   = Exchange::with('sale', 'sale.customer')->orderBy('id', 'desc')->get();

        if ($request->ajax()) {

            $datas = Exchange::with(['sale', 'sale.customer'])->orderBy('id', 'desc');
            $this->i = 1;
            return DataTables::of($datas)
                ->addColumn('id', function ($datas) {
                    return $this->i++;
                })
                ->addColumn('statuss', function ($datas) {
                    if ($datas->status == "Pending") {
                        return '<span class="badge badge-warning text-white">Pending</span>';
                    } else {
                        return '<span class="badge badge-success">Approved</span>';
                    }
                })
                ->addColumn('exchange_amounts', function ($datas) {
                    return $datas->exchange_amount + $datas->delivery_charge;
                })
                ->addColumn('action', function ($datas) {

                    $htmlData = '';
                    $htmlData .= '<div class="dropdown">';
                    $htmlData .= '    <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown"> <i class="fa fa-bars" aria-hidden="true"></i></button>';
                    $htmlData .= '    <div class="dropdown-menu">';
                    $htmlData .= '        <a class="dropdown-item" href="' . route('exchange.show', ['exchange' => $datas->id]) . '">View</a>';
                    if ($datas->status == "Pending") {
                        $htmlData .= '        <a class="dropdown-item changestatus" data-id="' . $datas->id . '" href="javascript:void(0)">Change Status</a>';
                    }
                    $htmlData .= '    </div>';
                    $htmlData .= '</div>';

                    return $htmlData;
                })
                ->rawColumns(['exchange_amounts', 'statuss', 'action']) // Make sure to include 'status' here as well, since it contains raw HTML
                ->toJson();
        }

        return view('exchange.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('exchange.create');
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
            'sale_id'               => 'required',
            'total_new_amount'      => 'required',
            'exchange_product_amount' => 'required',
            'status'                => 'required',
            'payment_status'        => 'required',
            'old_products'          => 'required',
            'new_exchange_products' => 'required',
        ]);
        $sale_id                = $request->sale_id;
        $total_new_amount       = $request->total_new_amount;
        $exchange_product_amount = $request->exchange_product_amount;
        $delivery_charge        = $request->delivery_charge;
        $grand_total            = $request->grand_total;
        $paid_amount            = $request->paid_amount;
        $status                 = $request->status;
        $payment_status         = $request->payment_status;
        $old_products           = json_decode($request->old_products, true);
        $new_exchange_products  = json_decode($request->new_exchange_products, true);
        $payment_method         = json_decode($request->payment_method, true);
        $sale_info              = Sale::find($sale_id);
        $customer_id            = $sale_info->customer_id;

        if ($payment_status == "Paid" && $grand_total != $paid_amount) {
            $data = [
                'status' => "failed_payment_status",
                'message' => 'Sorry! Invalid payment amount'
            ];
            return response()->json($data);
        }

        $sums = [];
        foreach ($new_exchange_products as $item) {
            $productId  = $item['productId'];
            $quantity   = $item['quantity'];
            if (!isset($sums[$productId])) {
                $sums[$productId] = 0;
            }
            $sums[$productId] += $quantity;
        }


        $total_new_order_amount = 0;
        $total_exchange_quantity = 0;
        foreach ($new_exchange_products as $key => $value) {

            $testProductId      = $value['productId'];
            // $testColorId        = $value['colorId'];
            $testQuantity       = $value['quantity'];
            $testTotalPrice     = $value['totalPrice'];
            $total_new_order_amount += $testTotalPrice;
            $total_exchange_quantity += $testQuantity;

            // $colorStock         = ColorStock::with(['product', 'color'])->where('product_id', $testProductId)->where('color_id', $testColorId)->first();

            // if ($colorStock->available_stock < $testQuantity) {
            //     $data = [
            //         'status' => "faild_invalid_stock",
            //         'message' => 'Sorry! Not available stock for product ' . $colorStock->product->product_name . ' ' . $colorStock->color->color_name,
            //     ];
            //     return response()->json($data);
            // }
        }

        // Output the sums
        foreach ($sums as $productId => $sum) {

            $check_prodcut_stock    = Stock::where('product_id', $productId)->first();
            $check_product_info_2   = Product::find($productId);

            if (!$check_prodcut_stock) {
                return $response_data = [
                    'status' => 'stock_not_added',
                    'message' => 'Product stock not added- ' . $check_product_info_2->product_name,
                ];
                return response()->json($response_data);
            }

            if ($check_prodcut_stock->available_stock < $sum) {
                return $response_data = [
                    'status' => 'stock_not_available',
                    'message' => 'Sale Stock Bigger Then Product Stock - ' . $check_product_info_2->product_name,
                ];
                return response()->json($response_data);
            }
        }

        // $productQuantities = DB::table('exchange_products')
        //     ->join('sale_products', 'exchange_products.sale_product_id', '=', 'sale_products.id')
        //     ->select(
        //         'sale_products.product_id',
        //         DB::raw('SUM(exchange_products.exchange_qty) as total_quantity')
        //     )
        //     ->where('exchange_products.sale_id', $sale_id)
        //     ->groupBy('sale_products.product_id')
        //     ->get();

        // $summedQuantities = $productQuantities->keyBy(function ($sitem) {
        //     return $sitem->product_id . '-' . $sitem->color_id;
        // });


        // $matchedArray = [];
        $total_old_quantity = 0;
        foreach ($old_products as $oldItem) {
            // $key                = $oldItem['productId'] . '-' . $oldItem['colorId'];
            $sale_quantity = DB::table('sale_products')
                ->where('sale_id', $sale_id)
                ->where('product_id', $oldItem['productId'])
                ->sum('quantity');

            $total_old_quantity += $oldItem['returnQty'];
            // if (isset($summedQuantities[$key])) {
            //     $total_return_quanity = $summedQuantities[$key]->total_quantity + $oldItem['returnQty'];
            //     if ($total_return_quanity > $sale_quantity) {
            //         $data = [
            //             'status' => "faild_invalid_return_qty",
            //             'message' => 'Sorry! Not available exchange able quantity ',
            //         ];
            //         return response()->json($data);
            //     }
            // }
        }

        DB::beginTransaction();
        try {
            $exchange_date          = Carbon::now()->format("Y-m-d H:i:s");
            $exchange_date_only     = Carbon::now()->format("Y-m-d");
            $random_invoice         = uniqid();


            $return_date            = Carbon::now()->format("Y-m-d H:i:s");
            $exchange_invoice       = "INV-EXC-" . time();


            $exchange_data                      = new Exchange;
            $exchange_data->user_id             = Auth::id();
            $exchange_data->sale_id             = $sale_id;
            $exchange_data->exchange_invoice    = $exchange_invoice;
            $exchange_data->random_invoice      = $random_invoice;
            $exchange_data->customer_id         = $customer_id;
            $exchange_data->exchange_quantity   = $total_exchange_quantity;
            if ($status == 'Approve') {
                $exchange_data->receive_quantity   = $total_old_quantity;
            }
            $exchange_data->old_product_amount  = $exchange_product_amount;
            $exchange_data->exchange_amount     = $total_new_amount;
            $exchange_data->delivery_charge     = $delivery_charge;
            $exchange_data->collection_amount   = $paid_amount;
            $exchange_data->status              = $status;
            $exchange_data->payment_status      = $payment_status;
            $exchange_data->return_date         = $exchange_date;
            $exchange_data->save();
            $exchange_id                        = $exchange_data->id;

            $cashbook_id = 0;
            if ($payment_status != "Due") {

                $sum_payment_data = [];
                $total_cash_collection = 0;
                foreach ($payment_method as $pitem) {

                    $bank_type = $pitem[0];
                    if ($bank_type == 'Cash') {
                        $total_cash_collection += $pitem[3];
                    } else {
                        $bank_ids  = $pitem[1];
                        $amounts   = $pitem[3];
                        if (!isset($sum_payment_data[$bank_ids])) {
                            $sum_payment_data[$bank_ids] = 0;
                        }
                        $sum_payment_data[$bank_ids] += $amounts;
                    }
                }

                if ($total_cash_collection > 0) {
                    # CASHBOOK
                    $cashbook_data                          = new Cashbook;
                    $cashbook_data['user_id']               = Auth::id();
                    $cashbook_data['exchange_id']           = $exchange_id;
                    $cashbook_data['purpose']               = "Exchange Collection";
                    $cashbook_data['debit']                 = $total_cash_collection;
                    $cashbook_data['type']                  = 34;
                    $cashbook_data['transaction_date']      = $exchange_date;
                    $cashbook_data['on_transaction_date']   = $exchange_date . " " . date("H:i:s");
                    $cashbook_data->save();

                    $pettycash_info                     = Pettycash::first();
                    $pettycash_data                     = Pettycash::find($pettycash_info->id);
                    $pettycash_data->pettycash_balance  = $pettycash_info->pettycash_balance + $total_cash_collection;
                    $pettycash_data->save();
                }


                if (count($payment_method) > 0) {
                    foreach ($sum_payment_data as $bank_id => $amounts) {
                        if ($bank_id) {
                            $bank_info                             = Bank::find($bank_id);
                            # CASHBOOK
                            $cashbook_data                          = new Cashbook;
                            $cashbook_data['user_id']               = Auth::id();
                            $cashbook_data['exchange_id']           = $exchange_id;
                            $cashbook_data['bank_id']               = $bank_id;
                            $cashbook_data['purpose']               = "Exchange Collection - " . $bank_info->bank_name;
                            $cashbook_data['debit']                 = $amounts;
                            $cashbook_data['type']                  = 33;
                            $cashbook_data['transaction_date']      = $exchange_date;
                            $cashbook_data['on_transaction_date']   = $exchange_date . " " . date("H:i:s");
                            $cashbook_data->save();
                        }
                    }


                    foreach ($payment_method as $banksums) {
                        $types_is           = $banksums[0];
                        $bank_id_is         = $banksums[1];
                        $referance_no       = $banksums[2];
                        $bank_collection    = $banksums[3];

                        if ($types_is != "Cash" && $bank_id_is != "") {
                            $bank_infos                             = Bank::find($bank_id_is);
                            # BANK TRANSACTION DATA
                            $transaction_data                        = new BankTransaction();
                            $transaction_data['user_id']             = Auth::id();
                            $transaction_data['exchange_id']         = $exchange_id;
                            $transaction_data['bank_id']             = $bank_id_is;
                            $transaction_data['type']                = 44;
                            $transaction_data['purpose']             = "Exchange Collection";
                            $transaction_data['tranaction_note']     = $referance_no;
                            $transaction_data['debit']               = $bank_collection;
                            $transaction_data['transaction_date']    = $exchange_date;
                            $transaction_data['on_transaction_date'] = $exchange_date . " " . date("H:i:s");
                            $transaction_data->save();

                            $transaction_id                 = $transaction_data->id;
                            $bank_infos->bank_balance       = $bank_infos->bank_balance + $bank_collection;
                            $bank_infos->save();
                        }
                    }
                }
            }


            foreach ($new_exchange_products as $key => $newVal) {
                $productId      = $newVal['productId'];
                // $colorId        = $newVal['colorId'];
                $salePrice      = $newVal['productPrice'];
                $saleQuantity   = $newVal['quantity'];

                $single_unit_discount       = $salePrice * $sale_info->discount_percentage / 100;
                $single_unit_tax            = $salePrice * $sale_info->tax_percentage / 100;
                $final_single_discount      = ($salePrice - $single_unit_discount) + $single_unit_tax;

                $single_unit_adjustment     = 0;
                if ($sale_info->adjustment_percentage > 0) {
                    $single_unit_adjustment     = $final_single_discount * $sale_info->adjustment_percentage  / 100;
                }

                $final_singl_sale_amount      = $final_single_discount;
                if ($sale_info->adjustment_type == 1) {
                    $final_singl_sale_amount -= $single_unit_adjustment;
                } else {
                    $final_singl_sale_amount += $single_unit_adjustment;
                }

                $final_unit_discounts = $salePrice - $final_singl_sale_amount;

                $newdata                = new ExchangeNewProduct;
                $newdata->exhcange_id   = $exchange_id;
                $newdata->product_id    = $productId;
                // $newdata->color_id      = $colorId;
                $newdata->sale_price    = $salePrice;
                $newdata->quantity      = $saleQuantity;
                $newdata->unit_discount = $final_unit_discounts;
                $newdata->total_amount  = $saleQuantity * $salePrice;
                $newdata->save();


                // $color_stock_info                       = ColorStock::where('product_id', $productId)->where('color_id', $colorId)->first();
                // if ($color_stock_info) {
                //     $color_stock_info->available_stock -= $saleQuantity;
                //     $color_stock_info->save();
                // }

                $stock_info = Stock::where('product_id', $productId)->first();
                if ($stock_info) {
                    $stock_info->available_stock -= $saleQuantity;
                    $stock_info->save();
                }
            }

            # EXCHANGE NEW PRODUCT
            foreach ($old_products as $key => $oldVal) {

                $oldProductId           = $oldVal['productId'];
                // $oldColorId             = $oldVal['colorId'];
                $saleProductId          = $oldVal['saleProductId'];
                $oldProductPrice        = $oldVal['productPrice'];
                $exchange_qty           = $oldVal['returnQty'];


                $exchange_product                   = new ExchangeProduct;
                $exchange_product->sale_id          = $sale_id;
                $exchange_product->sale_product_id  = $saleProductId;
                $exchange_product->exchange_id      = $exchange_id;
                $exchange_product->exchange_qty     = $exchange_qty;
                $exchange_product->save();

                if ($status == 'Approve') {

                    // $old_color_stock                    = ColorStock::where('product_id', $oldProductId)->where('color_id', $oldColorId)->first();
                    // if ($old_color_stock) {
                    //     $old_color_stock->available_stock += $oldVal['returnQty'];
                    //     $old_color_stock->save();
                    // }

                    $old_stock = Stock::where('product_id', $oldProductId)->first();
                    if ($old_stock) {
                        $old_stock->available_stock += $oldVal['returnQty'];
                        $old_stock->save();
                    }
                }
            }

            $due_amount                 = ($grand_total + $delivery_charge) - $paid_amount;

            # customer
            $ledger_data                        = new CustomerLedger();
            $ledger_data->user_id               = Auth::id();
            $ledger_data->exchange_id           = $exchange_id;
            $ledger_data->customer_id           = $customer_id;
            $ledger_data->purpose               = "Exchange";
            $ledger_data->debit                 = $total_new_amount;
            $ledger_data->credit                = $exchange_product_amount + $paid_amount;
            $ledger_data->type                  = 5;
            $ledger_data->transaction_date      = $exchange_date;
            $ledger_data->on_transaction_date   = $exchange_date . " " . date("H:i:s");
            $ledger_data->save();


            $customer_info              = Customer::find($customer_id);
            $customer_info->due_amount += $due_amount;
            $customer_info->save();

            DB::commit();

            $data = [
                'status' => "success",
                'message' => 'Exchange request successfully submitted',
                'exchange_id' => $exchange_id,
            ];
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollBack(); // Error response
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Exchange  $exchange
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $exchange = Exchange::with(['sale', 'sale.customer', 'products'])->where('id', $id)->first();
        $settings = Setting::first();
        return view('exchange.show', compact('exchange', 'settings'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Exchange  $exchange
     * @return \Illuminate\Http\Response
     */
    public function edit(Exchange $exchange)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Exchange  $exchange
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Exchange $exchange)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Exchange  $exchange
     * @return \Illuminate\Http\Response
     */
    public function destroy(Exchange $exchange)
    {
        //
    }

    public function exchangeinvoice(Request $request)
    {
        $invoice = $request->invoice;
        $sale = Sale::with('sale_product')->where('invoice', $invoice)->first();

        if (!$sale) {
            return redirect()->back()->with('error', 'Invoice not found');
        }

        return view('exchange.exchangeinvoice', compact('sale'));
    }

    public function exchangestatuschange(Request $request)
    {
        $id             = $request->id;
        $exchange_info  = Exchange::with(['old_product', 'sale'])->find($id);
        $branch_id      = $exchange_info->sale->branch_id;

        if ($exchange_info->status != "Pending") {
            $data = [
                'status' => 'failed',
                'message' => 'Invalid status change',
            ];

            return response()->json($data);
        }

        foreach ($exchange_info->old_product as $value) {
            $oldProductId   = $value->sale_product->product_id;
            $oldColorId     = $value->sale_product->color_id;
            $returnQty                  = $value->exchange_qty;
            $old_color_stock            = ColorStock::where('product_id', $oldProductId)->where('color_id', $oldColorId)->where('branch_id', $branch_id)->first();
            if ($old_color_stock) {
                $old_color_stock->available_stock += $returnQty;
                $old_color_stock->save();
            }

            $old_stock = Stock::where('product_id', $oldProductId)->where('branch_id', $branch_id)->first();
            if ($old_stock) {
                $old_stock->available_stock += $returnQty;
                $old_stock->save();
            }
        }

        $exchange_info->status              = "Approve";
        $exchange_info->receive_quantity    = $exchange_info->old_product->sum('exchange_qty');
        $exchange_info->save();

        $data = [
            'status' => 'success',
            'message' => 'Exchange status changed successfully',
        ];
        return response()->json($data);
    }
}
