<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Bank;
use App\Models\Stock;
use App\Models\Company;
use App\Models\Product;
use App\Models\Customer;
use App\Models\LocalSale;
use App\Models\Collection;
use Illuminate\Http\Request;
use App\Models\CustomerLedger;
use App\Models\BankTransaction;
use App\Models\LocalSaleProduct;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LocalSaleController extends Controller
{

    public function index()
    {
        return view('local_sale.index');
    }

    public function local_sale_list()
    {
        $posts = LocalSale::with('added_by', 'customer')->OrderBy('id', 'desc')->get();
        $this->i = 1;
        return DataTables::of($posts)
            ->addColumn('id', function ($data) {
                return $this->i++;
            })
            ->addColumn('action', function ($data) {
                $htmlData = '';
                // $htmlData .= '<a href="' . route('saleEdit', ['id' => $data->id]) . '" data-id="' . $data->id . '" class="btn btn-primary btn-sm" title="Edit"><i class="fa fa-pencil"></i></a>&nbsp;';
                // if ($data->status == 0) {
                //     $htmlData .= '<a href="' . route('sale.finalsubmit', $data->id) . '" data-id="' . $data->id . '" class="btn btn-success btn-sm" title="Final Submit"><i class="fa fa-check"></i></a>&nbsp;';
                // }
                $htmlData .= '<a href="' . route('local-sale.show', ['local_sale' => "$data->id"]) . '" data-id="' . $data->id . '" class="btn btn-primary btn-sm" title="Permission"><i class="fa fa-eye"></i></a>&nbsp;';
                $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
                return $htmlData;
            })
            ->rawColumns(['action'])
            ->toJson();
    }


    public function create()
    {
        $all_product    = Product::where('status', 1)->orderBy('product_name', 'asc')->get();
        $customers      = Customer::orderBy('created_at', 'asc')->get();
        $all_company    = Company::where('status', 1)->orderBy('company_name', 'asc')->get();
        $all_bank       = Bank::orderBy('bank_name', 'asc')->get();

        return view('local_sale.create', compact('all_product', 'customers', 'all_bank', 'all_company'));
    }

    public function show($id)
    {
        $localSale = LocalSale::with('localSaleProduct')->findOrFail($id);
        return view('local_sale.invoice', compact('localSale'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $arr                = $request->arr;
        $purchase_date      = date("Y-m-d", strtotime($request->sale_date));
        $on_purhcase_date   = $purchase_date . " " . date("H:i:s");
        $customer_id        = $request->customer_id;
        $status             = $request->sales_type;
        $bank_id            = $request->bank_id;
        $discount_amount    = $request->discount_amount == '' ? 0 : $request->discount_amount;
        $invoice            = $request->invoice;
        $manual_invoice     = $request->manual_invoice;
        $grand_total        = $request->grand_total;
        $remarks            = $request->remarks;
        $user_id            = Auth::user()->id;
        // $document_file      = $request->document_file;
        $invoice_datas      = json_decode($arr, true);
        // dd($invoice_datas);
        $payment_method     = json_decode($request->jsonpaymentmethod, true);

        if ($manual_invoice != "") {
            $check_invoice = LocalSale::where('manual_invoice', $manual_invoice)->count();
            if ($check_invoice > 0) {
                $messa_data = [
                    'status' => 'invalid_invoice',
                    'message' => 'Invoice Number Already Taken',
                ];
                return response()->json($messa_data);
            }
        }


        $total_payable_amount = 0;
        $total_quantity = 0;
        $total_pur_amount     = 0;
        $total_single_quantity = 0;
        $total_box_quantity = 0;
        $total_free_quantity = 0;
        foreach ($invoice_datas as $key => $value) {

            $v_product_id           = $value['product_id'];
            $v_box_quantity         = $value['box_quantity'];
            $v_quantity             = $value['quantity'];
            $free_qty               = $value['free_qty'];
            $product_info           = Product::find($v_product_id);

            $total_box_quantity     += $v_box_quantity;
            $total_single_quantity  += $v_quantity;
            $total_free_quantity    += $free_qty;
            $total_payable_amount   += (($v_box_quantity * $product_info->box_size) + $v_quantity) * $value['sale_price'];
            $total_pur_amount       += (($v_box_quantity * $product_info->box_size) + $v_quantity) * $product_info->purchase_price;
            $total_quantity         += (($v_box_quantity * $product_info->box_size) + $v_quantity);
        }

        // dd($total_quantity);

        $final_payable_amount = ceil($total_payable_amount - $discount_amount);

        $payment_amount         = 0;
        foreach ($payment_method as $pitem) {
            $bank_ids  = $pitem['bankId'];
            $amounts   = $pitem['collectionAmount'];

            if ($bank_ids > 0 && $amounts > 0) {
                $bank_info = Bank::find($bank_ids);
                if ($amounts > $final_payable_amount) {
                    $messa_data = [
                        'status' => 'invalid_payment',
                        'message' => 'Payment Amount Bigger Then Sale Amount.',
                    ];
                    return response()->json($messa_data);
                }
                $payment_amount += $amounts;
            }
        }

        $total_payment_amount   = $payment_amount;
        if ($total_payment_amount > $final_payable_amount) {
            $messa_data = [
                'status' => 'invalid_payment',
                'message' => 'Payment & Discount Amount Bigger Then Payable Amount.',
            ];
            return response()->json($messa_data);
        }


        try {
            DB::beginTransaction();

            $random_number                  = time();
            $sale_data                          = new LocalSale;
            $sale_data->user_id                 = $user_id;
            $sale_data->invoice                 = $invoice;
            $sale_data->sales_type              = $status;
            $sale_data->manual_invoice          = $manual_invoice;
            $sale_data->customer_id             = $customer_id;
            $sale_data->total_purchase_price    = $total_pur_amount;
            $sale_data->total_quantity          = $total_quantity;
            $sale_data->single_quantity         = $total_single_quantity;
            $sale_data->box_quantity            = $total_box_quantity;
            $sale_data->total_discount          = $discount_amount;
            $sale_data->total_amount            = $total_payable_amount;
            $sale_data->collection_amount       = $payment_amount;
            $sale_data->total_free_quantity     = $total_free_quantity;
            $sale_data->campaign_dis            = '0';
            $sale_data->sale_date               = $purchase_date;
            $sale_data->save();
            $localSaleId  = $sale_data->id;



            $purpose = $request->status == 1 ? 'Whole Sale' : 'Retail Sale';
            # customer
            $ledger_data                        = new CustomerLedger;
            $ledger_data->user_id               = Auth::id();
            $ledger_data->local_sale_id         = $localSaleId;
            $ledger_data->customer_id           = $customer_id;
            $ledger_data->purpose               = $purpose;
            $ledger_data->credit                = $payment_amount;
            $ledger_data->debit                 = $total_payable_amount;
            $ledger_data->discount              = $discount_amount;
            $ledger_data->type                  = 1;
            $ledger_data->remarks               = $remarks;
            $ledger_data->transaction_date      = $purchase_date;
            $ledger_data->on_transaction_date   = $purchase_date . " " . date("H:i:s");
            $ledger_data->save();


            $due_amount  = ceil($total_payable_amount - ($payment_amount + $discount_amount));

            $customer_info                     = Customer::find($customer_id);
            if ($customer_info) {
                $customer_info->due_amount = $customer_info->due_amount + $due_amount;
                $customer_info->save();
            }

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
                    $transaction_data['type']                = 3;
                    $transaction_data['purpose']             = "Local Sale";
                    $transaction_data['tranaction_note']     = $referance_no;
                    $transaction_data['debit']               = $bank_collection;
                    $transaction_data['credit']              = 0;
                    $transaction_data['transaction_date']    = $purchase_date;
                    $transaction_data['on_transaction_date'] = $purchase_date . " " . date("H:i:s");
                    $transaction_data->save();


                    $sale_data->transactionables()->save($transaction_data);

                    $bank_infos->bank_balance    = $bank_infos->bank_balance + $bank_collection;
                    $bank_infos->save();
                }
            }


            foreach ($invoice_datas as $values) {

                $product_id         = $values['product_id'];
                $box_quantity       = $values['box_quantity'];
                // $purchase_price     = $values['sale_price'];
                $sale_price         = $values['sale_price'];
                $quantity           = $values['quantity'];
                $free_qty           = $values['free_qty'];

                $product_info                  = Product::find($product_id);
                $main_stock                    = Stock::where('product_id', $product_id)->first();
                $stock_data                    = new LocalSaleProduct;
                $stock_data->local_sale_id     = $localSaleId;
                $stock_data->product_id        = $product_id;
                $stock_data->purchase_price    = $main_stock->purchase_price;
                $stock_data->sale_price        = $sale_price;
                $stock_data->total_quantity    = (($box_quantity * $product_info->box_size) + $quantity);
                $stock_data->single_quantity   = $quantity ?? "0";
                $stock_data->box_quantity      = $box_quantity ?? "0";
                $stock_data->free_quantity     = $free_qty;
                $stock_data->campaign_dis      = 0;
                $stock_data->sale_date         = $purchase_date;
                $stock_data->save();

                $total_qty                      = (($box_quantity * $product_info->box_size) + $quantity + $free_qty);

                $stock_data->productLedgers()->create([
                    'user_id'               => Auth::user()->id,
                    'purpose'               => $purpose,
                    'product_id'            => $product_id,
                    'out'                   => $total_qty,
                    'in'                    => 0,
                    'transaction_date'      => $purchase_date,
                    'on_transaction_date'   => $purchase_date . ' ' . date('H:i:s')
                ]);

                $main_stock->available_stock -= $total_qty;
                $main_stock->save();
            }


            DB::commit();

            $messa_data = [
                'status' => 'success',
                'message' => 'Local Sale Successfully Completed.',
            ];
            return response()->json($messa_data);
        } catch (Exception $e) {
            DB::rollBack(); // Error response
            return response()->json(['status' => 'error', 'message' => $e->getMessage() . $e->getLine()]);
        }
    }

    public function destroy(LocalSale $localSale)
    {
        // dd($localSale);
        $sale = $localSale->load('localSaleProduct.product', 'transactionables', 'customerledger');
        DB::beginTransaction();

        try {
            foreach ($sale->localSaleProduct as $value) {
                $product = $value->product;
                if (!$product) continue; // safety check

                $product_id     = $product->id;
                $purchase_price = $value->purchase_price;
                $quantity       = (($value->box_quantity * $product->box_size) + ($value->single_quantity + $value->free_quantity));

                // Update main stock
                $product_main_stock = Stock::where('product_id', $product_id)->first();
                if ($product_main_stock) {
                    $db_stock_value       = $product_main_stock->purchase_price * $product_main_stock->available_stock;
                    $final_stock_value    = ($purchase_price * $quantity) + $db_stock_value;
                    $final_stock_quantity = $quantity + $product_main_stock->available_stock;

                    $avarage_purchase_price = $product_main_stock->available_stock > 0
                        ? $final_stock_value / $final_stock_quantity
                        : $purchase_price;

                    $product_main_stock->purchase_price = $avarage_purchase_price;
                    $product_main_stock->available_stock += $quantity;
                    $product_main_stock->save();
                }

                // Log Product Ledger
                if ($quantity > 0) {
                    $value->productLedgers()->create([
                        'user_id'             => Auth::id(),
                        'purpose'             => "Local Sale Delete",
                        'product_id'          => $product_id,
                        'in'                  => $quantity,
                        'out'                 => 0,
                        'transaction_date'    => date('Y-m-d'),
                        'on_transaction_date' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            foreach ($sale->transactionables as $transaction) {
                $bank_info = Bank::find($transaction->bank_id);
                if ($bank_info) {
                    $bank_info->bank_balance -= $transaction->debit;
                    $bank_info->save();
                }
            }

            $customerledger = $sale->customerledger;
            if ($customerledger) {
                $customer_info = Customer::find($customerledger->customer_id);
                if ($customer_info) {
                    $customer_info->due_amount -= ($customerledger->debit - ($customerledger->credit + $customerledger->discount));
                    $customer_info->save();
                }
            }

            $sale->delete(); // Triggers model boot events

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Sale Invoice deleted successfully. Invoice: ' . $sale->invoice
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage() . $e->getLine(),
            ]);
        }
    }
}