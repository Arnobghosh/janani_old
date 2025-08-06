<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Bank;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\DamageStock;
use App\Models\DamageReturn;
use Illuminate\Http\Request;
use App\Models\PurchaseReturn;
use App\Models\SupplierLedger;
use App\Models\BankTransaction;
use Illuminate\Support\Facades\DB;
use App\Models\DamageReturnProduct;
use Illuminate\Support\Facades\Auth;

class DamageStockController extends Controller
{

    public function index()
    {
        $damage_returns = DamageReturn::with(['supplier', 'company'])->orderBy('created_at', 'desc')->get();
        return view('damage-return.index', compact('damage_returns'));
    }
    public function show($id)
    {
        $damage_return_products = DamageReturnProduct::with(['product', 'damageReturn'])->where('damage_return_id', $id)->get();
        return view('damage-return.show', compact('damage_return_products'));
    }
    public function create()
    {
        $damage_stock = DamageStock::get();
        $all_company = $damage_stock->unique('company_id');
        $all_supplier   = Supplier::orderBy('supplier_name', 'asc')->get();
        return view('damage-return.create', compact('all_company', 'all_supplier'));
    }
    public function getproductcompanywisefordareturn(Request $request)
    {
        $company_id = $request->company_id;
        $products = DamageStock::with('product')->where('company_id', $company_id)->get();

        if ($products->isEmpty()) {
            return response()->json(['message' => 'No data found'], 404);
        }
        $data = [
            'products'     => $products,
            'status'            => 'success',
        ];

        return response()->json($data);
    }


    public function getcompanywiseproductdmreturn(Request $request)
    {
        $company_id = $request->company_id;

        // Fetch the product with its colors
        $damage_products = Product::with(['unit', 'stock', 'damage_stock'])
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->whereHas('damage_stock', function ($query) {
                $query->where('available_quantity', '>', 0);
            })
            ->get();


        if (!$damage_products) {
            return response()->json(['status' => 'error', 'message' => 'Product not found'], 404);
        }

        // Prepare response
        $data = [
            'color_stock_data' => $damage_products,
            'status'           => 'success',
        ];

        return response()->json($data);
    }

    public function store(Request $request)
    {

        $return_date        = date("Y-m-d", strtotime($request->return_date));
        $on_raturn_date     = $return_date . " " . date("H:i:s");
        $invoice            = $request->invoice;
        $grand_total        = $request->grand_total;
        $remarks            = $request->remarks;
        $supplier_id        = $request->supplier_id;
        $company_id         = $request->company_id;
        $return_type         = $request->return_type;
        $invoice_datas      = json_decode($request->invoice_data, true);
        $payment_method     = json_decode($request->jsonpaymentmethod, true);

        if ($invoice != "") {
            $check_invoice = DamageReturn::where('invoice', $invoice)->count();
            if ($check_invoice > 0) {
                $messa_data = [
                    'status' => 'invalid_invoice',
                    'message' => 'Invoice Number Already Taken',
                ];
                return response()->json($messa_data);
            }
        }


        $total_single_quantity     = 0;
        $total_box_quantity = 0;
        $total_amount      = 0;
        $total_quantity    = 0;
        foreach ($invoice_datas as $key => $value) {

            $v_product_id           = $value['product_id'];
            $box_quantity           = $value['box_quantity'] ? $value['box_quantity'] : 0;
            $single_quantity        = $value['single_quantity'] ? $value['single_quantity'] : 0;
            $product_info           = Product::find($v_product_id);

            $total_box_quantity     += $box_quantity;
            $total_single_quantity  += $single_quantity;
            $total_amount           += (($box_quantity * $product_info->box_size) + $single_quantity) * $value['sale_price'];
            $total_quantity         += ($box_quantity * $product_info->box_size) + $single_quantity;
        }

        $payment_amount         = 0;
        foreach ($payment_method as $pitem) {
            $bank_ids  = $pitem['bankId'];
            $amounts   = $pitem['collectionAmount'];

            if ($bank_ids > 0 && $amounts > 0) {
                $bank_info = Bank::find($bank_ids);
                if ($amounts > $bank_info->bank_balance) {
                    $messa_data = [
                        'status' => 'invalid_payment',
                        'message' => 'Payment Amount Bigger Then ' . $bank_info->bank_name . ' Balance.',
                    ];
                    return response()->json($messa_data);
                }
                $payment_amount += $amounts;
            }
        }

        $total_payment_amount   = $payment_amount;
        if ($total_payment_amount > $total_amount) {
            $messa_data = [
                'status' => 'invalid_payment',
                'message' => 'Payment & Discount Amount Bigger Then Payable Amount.',
            ];
            return response()->json($messa_data);
        }

        try {
            DB::beginTransaction();
            // Insert into damage_returns table
            $damageReturn = DamageReturn::create([
                'user_id'           => Auth::id(),
                'invoice'           => $request->invoice,
                'total_qty'         => $total_quantity,
                'total_price'       => $total_amount,
                'note'              => $request->note,
                'sale_date'         => $return_date,
                'supplier_id'       => $supplier_id,
                'company_id'       => $company_id,
            ]);



            // Insert into damage_return_products and update stock
            foreach ($invoice_datas as $key => $value) {

                $v_product_id           = $value['product_id'];
                $box_quantity           = $value['box_quantity'] ? $value['box_quantity'] : 0;
                $single_quantity        = $value['single_quantity'] ? $value['single_quantity'] : 0;
                $product_info           = Product::find($v_product_id);
                $total_quantity         = ($box_quantity * $product_info->box_size) + $single_quantity;
                $price                  = $value['sale_price'];

                DamageReturnProduct::create([
                    'damage_return_id'  => $damageReturn->id,
                    'product_id'        => $v_product_id,
                    'qty'               => $total_quantity,
                    'price'             => $price,
                ]);

                $damageStock = DamageStock::where('company_id', $company_id)
                    ->where('product_id', $v_product_id)
                    ->first();

                // dd('product id ' . $v_product_id . ' company id ' . $company_id);
                if (!$damageStock) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Product ID: ' . $v_product_id . ' not found a',
                    ]);
                }

                if ($total_quantity > $damageStock->available_quantity) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Not enough stock for product ID: ' . $v_product_id . ' in company ID: ' . $company_id,
                    ]);
                }

                $damageStock->update(['available_quantity' => $damageStock->available_quantity - $total_quantity]);
            }

            if ($request->return_type == 'cash') {
                if ($total_quantity > 0) {
                    foreach ($payment_method as $banksums) {
                        $types_is           = $banksums['bankType'];
                        $bank_id_is         = $banksums['bankId'];
                        $referance_no       = $banksums['referanceNo'];
                        $bank_collection    = $banksums['collectionAmount'];

                        if ($bank_id_is > 0 && $bank_collection > 0) {
                            $bank_infos                             = Bank::find($bank_id_is);
                            # BANK TRANSACTION DATA
                            $transaction_data                        = new BankTransaction;
                            $transaction_data['user_id']             = Auth::id();
                            $transaction_data['bank_id']             = $bank_id_is;
                            $transaction_data['type']                = 33;
                            $transaction_data['purpose']             = "Purchase Payment";
                            $transaction_data['tranaction_note']     = $referance_no;
                            $transaction_data['debit']               = $bank_collection;
                            $transaction_data['transaction_date']    = $return_date;
                            $transaction_data['on_transaction_date'] = $return_date . " " . date("H:i:s");
                            $transaction_data->save();


                            $damageReturn->transactionables()->save($transaction_data);

                            $bank_infos->bank_balance    = $bank_infos->bank_balance + $bank_collection;
                            $bank_infos->save();
                        }
                    }

                    // Manufacturer Ledger Entry
                    $supplier_ledger                        = new SupplierLedger;
                    $supplier_ledger->user_id               = Auth::id();
                    $supplier_ledger->supplier_id           = $supplier_id;
                    $supplier_ledger->debit                 = $payment_amount;
                    $supplier_ledger->discount              = 0;
                    $supplier_ledger->credit                = $total_amount;
                    $supplier_ledger->type                  = 1;
                    $supplier_ledger->remarks               = $remarks;
                    $supplier_ledger->purpose               = "Damage Return";
                    $supplier_ledger->transaction_date      = $return_date;

                    $supplier_ledger->on_transaction_date   = $on_raturn_date;
                    $damageReturn->supplierlegder()->save($supplier_ledger);
                    $supplier = Supplier::where('id', $supplier_id)->first();
                    $supplier->due_amount -= ($total_amount - $payment_amount);
                    $supplier->save();
                }
            } elseif ($request->return_type == 'due') {

                $supplier = Supplier::where('id', $supplier_id)->first();

                if (!$supplier) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Supplier not found with ID: ' . $supplier_id,
                    ]);
                } else {
                    $supplier->due_amount -= $total_amount;
                    $supplier->save();
                }

                // Manufacturer Ledger Entry
                $supplier_ledger                        = new SupplierLedger;
                $supplier_ledger->user_id               = Auth::id();
                $supplier_ledger->supplier_id           = $supplier_id;
                $supplier_ledger->debit                 = $total_amount;
                $supplier_ledger->discount              = 0;
                $supplier_ledger->credit                = 0;
                $supplier_ledger->type                  = 22;
                $supplier_ledger->remarks               = $remarks;
                $supplier_ledger->purpose               = "Damage Return";
                $supplier_ledger->transaction_date      = $return_date;

                $supplier_ledger->on_transaction_date   = $on_raturn_date;
                $supplier_ledger->save();
                $damageReturn->supplierlegder()->save($supplier_ledger);
            }



            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Damage Return Created Successfully',
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Error occurred while creating damage return: ' . $e->getMessage(),
            ]);
        }
    }

    public function destroy(DamageReturn $damageReturn)
    {
        // dd($damageReturn);
        try {
            DB::beginTransaction();

            $damageReturn->load([
                'damageReturnProducts',
                'supplierlegder',
                'transactionables'
            ]);

            if (!$damageReturn) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Damage Return not found.',
                ]);
            }

            // Soft delete related damage return products
            foreach ($damageReturn->damageReturnProducts as $product) {
                $damage_stock = DamageStock::where('product_id', $product->product_id)->first();

                $database_product_price         = $damage_stock->purchase_price;
                $database_table_stock           = $damage_stock->available_quantity;
                $multipi_database_priceAndStock = $database_product_price * $database_table_stock;

                $multipi_invoice_product_price  = $product->price * $product->qty;
                $sum_two_price                  = $multipi_database_priceAndStock + $multipi_invoice_product_price;
                $now_total_quantity             = $database_table_stock + $product->qty;

                if ($database_table_stock > 0) {
                    $avarage_price = $sum_two_price / $now_total_quantity;
                } else {
                    $avarage_price = $product->price;
                }

                $damage_stock->purchase_price             = $avarage_price;
                $damage_stock->available_quantity         = $now_total_quantity;
                $damage_stock->save();
                $product->delete();
            }

            // Soft delete related bank transactions
            foreach ($damageReturn->transactionables as $transaction) {
                $bank = Bank::find($transaction->bank_id);
                if ($bank) {
                    $bank->bank_balance -= $transaction->debit;
                    $bank->save();
                }
                $transaction->delete();
            }

            // Soft delete supplier ledger entries
            foreach ($damageReturn->supplierlegder as $ledger) {
                $supplier = Supplier::find($ledger->supplier_id);
                if ($supplier) {
                    $supplier->due_amount += ($ledger->debit - ($ledger->credit + $ledger->discount));
                    $supplier->save();
                }
                $ledger->delete();
            }

            // Finally, soft delete the damage return
            $damageReturn->delete();

            DB::commit();

            return back()->with('success', 'Damage Return deleted successfully');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('failed', 'Error occurred while deleting damage return: ' . $e->getMessage());
        }
    }
}
