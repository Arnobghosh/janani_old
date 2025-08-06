<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Stock;
use App\Models\Cashbook;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Pettycash;
use App\Models\ColorStock;
use Illuminate\Http\Request;
use App\Models\Product_serial;
use App\Models\PurchaseReturn;
use App\Models\SupplierLedger;
use App\Models\BankTransaction;
use App\Models\PurchaseProduct;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseReturnProduct;
use DB;

class PurchaseReturnController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $posts          = PurchaseReturn::with(['purchase', 'supplier'])->OrderBy('id', 'desc')->get();
            $this->i        = 1;
            return DataTables::of($posts)
                ->addColumn('id', function ($data) {
                    return $this->i++;
                })
                ->addColumn('action', function ($data) {
                    $htmlData = '';
                    $htmlData .= '<a href="' . route('purchasereturn.show', ['purchasereturn' => "$data->id"]) . '" data-id="' . $data->id . '" class="btn btn-primary btn-sm" title="Permission"><i class="fa fa-eye"></i></a>&nbsp;';
                    $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
                    return $htmlData;
                })
                ->rawColumns(['action'])
                ->toJson();
        }

        return view('purchase_return.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('purchase_return.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $return_data    = json_decode($request->arr, true);
        $purchase_id    = $request->purchase_id;
        $reason         = $request->reason;
        $type           = $request->type;
        $purhcase_info  = Purchase::find($purchase_id);
        $supplier_id    = $purhcase_info->supplier_id;

        $return_date    = date("Y-m-d");
        $on_return_date = date("Y-m-d H:i:s");

        $total_return_amount    = 0;
        $total_quantity         = 0;
        foreach ($return_data as $rvalue) {
            $t_product_id       = $rvalue['product_id'];
            $t_sale_product_id  = $rvalue['sale_product_id'];
            $t_unit_price       = (float)$rvalue['net_unit_price'];
            $t_quantity         = (float)$rvalue['return_qty'];

            $product_stock          = Stock::with('product')->where('product_id', $t_product_id)->first();
            $purchase_product       = PurchaseProduct::where('id', $t_sale_product_id)->first();
            $existing_return_qty = PurchaseReturnProduct::where('purchase_product_id', $t_sale_product_id)->sum('quantity');
            $total_return_quantity = $existing_return_qty + $t_quantity;



            if ($total_return_quantity > $purchase_product->quantity) {
                $data = [
                    'status' => 'not_available_color_stock',
                    'message' => 'Return quantity is more than invoice purchase for product: ' . $product_stock->product->name
                ];
            }

            if ($product_stock->available_stock < $t_quantity) {
                $data = [
                    'status' => 'not_available_stock',
                    'message' => 'Return quantity is more than stock for product: ' . $product_stock->product->name,
                ];

                return response()->json($data);
            }

            $total_return_amount    += $t_unit_price * $t_quantity;
            $total_quantity         += $t_quantity;
        }

        DB::beginTransaction();
        try {

            $datas                       = new PurchaseReturn;
            $datas->purchase_id          = $purchase_id;
            $datas->deleted_id           = Auth::user()->id;
            $datas->user_id              = Auth::user()->id;
            $datas->random_number        = $purhcase_info->random_number;
            $datas->supplier_id          = $supplier_id;
            $datas->payable_amount       = $total_return_amount;
            $datas->total_quantity       = $total_quantity;
            $datas->remarks              = $reason;
            $datas->type                 = $type;
            $datas->purchase_date        = $purhcase_info->purchase_date;
            $datas->on_purhcase_date     = $purhcase_info->on_purhcase_date;
            $datas->deleted_date         = $on_return_date;
            $datas->save();

            foreach ($return_data as $value) {
                $product_id       = $value['product_id'];
                $sale_product_id  = $value['sale_product_id'];
                $unit_price       = (float)$value['net_unit_price'];
                $quantity         = (float)$value['return_qty'];

                $product_stock          = Stock::with('product')->where('product_id', $product_id)->first();
                $purchase_product       = PurchaseProduct::where('id', $sale_product_id)->first();
                // $total_return_quantity  = PurchaseReturnProduct::where('purchase_product_id', $sale_product_id)->sum('quantity') ? PurchaseReturnProduct::where('purchase_product_id', $sale_product_id)->sum('quantity') : 0 + $quantity;

                $total_price                                = $quantity * $unit_price;

                $return_product_data                        = new PurchaseReturnProduct();
                $return_product_data->purchase_delete_id    = $datas->id;
                $return_product_data->purchase_product_id   = $sale_product_id;
                $return_product_data->supplier_id       = $supplier_id;
                $return_product_data->product_id        = $product_id;
                $return_product_data->purchase_price    = $unit_price;
                $return_product_data->quantity          = $quantity;
                $return_product_data->total_price       = $total_price;
                $return_product_data->save();

                $available_stock    = $product_stock->available_stock - $quantity;
                $total_stock_value  = ($product_stock->purchase_price * $product_stock->available_stock);
                $final_stock_value  = $total_stock_value - $total_price;
                if ($available_stock > 0) {
                    $purchase_price = $final_stock_value / $available_stock;
                } else {
                    $purchase_price = $product_stock->purchase_price;
                }
                $product_stock->available_stock = $available_stock;
                $product_stock->purchase_price  = $purchase_price;
                $product_stock->save();
            }

            if ($type > 0) {

                $supplier_ledger                        = new SupplierLedger;
                $supplier_ledger->user_id               = Auth::id();
                $supplier_ledger->supplier_id           = $supplier_id;
                $supplier_ledger->debit                 = $total_return_amount;
                $supplier_ledger->credit                = $total_return_amount;
                $supplier_ledger->type                   = 4;
                $supplier_ledger->remarks                = $reason;
                $supplier_ledger->purpose                = "Purchase Return";
                $supplier_ledger->transaction_date       = $return_date;
                $supplier_ledger->on_transaction_date    = $on_return_date;
                $datas->supplierlegder()->save($supplier_ledger);

                $bank_infos                             = Bank::find($type);
                # BANK TRANSACTION DATA
                $transaction_data                        = new BankTransaction();
                $transaction_data['user_id']             = Auth::id();
                $transaction_data['bank_id']             = $type;
                $transaction_data['type']                = 66;
                $transaction_data['purpose']             = "Purchase Return Adjust";
                $transaction_data['debit']               = $total_return_amount;
                $transaction_data['transaction_date']    = $return_date;
                $transaction_data['on_transaction_date'] = $on_return_date;

                $datas->transactionables()->save($transaction_data);

                $bank_infos->bank_balance    = $bank_infos->bank_balance + $total_return_amount;
                $bank_infos->save();
            } else {
                $supplier_info                      = Supplier::find($supplier_id);
                $supplier_info->due_amount          = $supplier_info->due_amount - $total_return_amount;
                $supplier_info->save();

                $supplier_ledger                        = new SupplierLedger;
                $supplier_ledger->user_id               = Auth::id();
                $supplier_ledger->supplier_id           = $supplier_id;
                $supplier_ledger->debit                 = $total_return_amount;
                $supplier_ledger->credit                = 0;
                $supplier_ledger->type                  = 3;
                $supplier_ledger->remarks               = $reason;
                $supplier_ledger->purpose               = "Purchase Return";
                $supplier_ledger->transaction_date      = $return_date;
                $supplier_ledger->on_transaction_date   = $on_return_date;
                $datas->supplierlegder()->save($supplier_ledger);
            }
            DB::commit();

            $data = [
                'status'    => 'success',
                'message'   => 'Purchase Return Successfully Completed',
                'data'      => $datas
            ];


            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PurchaseReturn  $purchaseReturn
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $purchase = PurchaseReturn::with(['return_product', 'supplier'])->find($id);
        return view('purchase_return.show', compact('purchase'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PurchaseReturn  $purchaseReturn
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseReturn $purchaseReturn)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PurchaseReturn  $purchaseReturn
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PurchaseReturn $purchaseReturn)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PurchaseReturn  $purchaseReturn
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $purchaseReturn = PurchaseReturn::with(['return_product', 'transactionables', 'supplierlegder'])->findOrFail($id);
            // dd($purchaseReturn);


            // Update stock back (reverse the return)
            foreach ($purchaseReturn->return_product as $returnProduct) {
                $stock = Stock::where('product_id', $returnProduct->product_id)->first();

                // Reverse stock and value
                $total_price = $returnProduct->total_price;
                $new_stock = $stock->available_stock + $returnProduct->quantity;
                $stock_value = ($stock->purchase_price * $stock->available_stock) + $total_price;

                $stock->available_stock = $new_stock;
                $stock->purchase_price = $new_stock > 0 ? ($stock_value / $new_stock) : $stock->purchase_price;
                $stock->save();

                $returnProduct->delete(); // Soft delete
            }

            // Reverse supplier due or bank balance
            if ($purchaseReturn->type > 0) {
                // Bank return
                $bank = Bank::find($purchaseReturn->type);
                if ($bank) {
                    $bank->bank_balance -= $purchaseReturn->payable_amount;
                    $bank->save();
                }

                foreach ($purchaseReturn->transactionables as $transaction) {
                    $transaction->delete(); // Soft delete
                }
            } else {
                // Supplier due update
                $supplier = Supplier::find($purchaseReturn->supplier_id);
                if ($supplier) {
                    $supplier->due_amount += $purchaseReturn->payable_amount;
                    $supplier->save();
                }
            }

            foreach ($purchaseReturn->supplierlegder as $ledger) {
                $ledger->delete(); // Soft delete
            }

            $purchaseReturn->delete(); // Soft delete the main record

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Purchase return successfully deleted',
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete purchase return',
                'error' => $e->getMessage()
            ]);
        }
    }


    public function getpurchaseinvoice(Request $request)
    {
        $invoice    = $request->invoice;
        $invoices   = Purchase::with('purchase_product', 'supplier', 'purchase_product.product:id,product_name,box_size', 'purchase_product.product.unit:id,unit_name')->where('invoice', $invoice)->first();
        $all_bank = Bank::orderBy('bank_name')->get();
        if (!$invoices) {
            return back()->with('failed', 'Sorry! Invoice could not be found.');
        }
        return view('purchase_return.invoice', compact('invoices', 'all_bank'));
    }
}
