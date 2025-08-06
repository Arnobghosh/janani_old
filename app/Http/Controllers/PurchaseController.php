<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Bank;
use App\Models\Stock;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Cashbook;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Pettycash;
use App\Models\ColorStock;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use App\Models\DeletePurchase;
use App\Models\Product_serial;
use App\Models\SupplierLedger;
use App\Models\BankTransaction;
use App\Models\PurchaseProduct;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\Auth;
use App\Models\DeletePurchaseProduct;

class PurchaseController extends Controller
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
        return view('purchase.index');
    }

    public function purchasedata()
    {
        $posts = Purchase::with('added_by', 'supplier')->when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->OrderBy('id', 'desc')->get();
        $this->i = 1;
        return DataTables::of($posts)
            ->addColumn('id', function ($data) {
                return $this->i++;
            })
            ->addColumn('action', function ($data) {
                $htmlData = '';
                // $htmlData .= '<a href="' . route('purchase.show', ['purchase' => "$data->id"]) . '" data-id="' . $data->id . '" class="btn btn-primary btn-sm" title="Permission"><i class="fa fa-eye"></i></a>&nbsp;';

                // if ($data->deleted_at) {
                //     $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableRestore" title="Restore"><i class="fa fa-undo"></i></a>';
                // } else {
                $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
                // }

                return $htmlData;
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        $all_supplier   = Supplier::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->orderBy('supplier_name', 'asc')->get();
        $all_company    = Company::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('status', 1)->orderBy('company_name', 'asc')->get();
        $all_bank       = Bank::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->orderBy('bank_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('purchase.create', compact( 'all_supplier', 'all_bank', 'all_company', 'all_branch'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'sale_date'       => 'required',
            'supplier_id'     => 'required|exists:suppliers,id',
            'branch_id'       => 'required|exists:branches,id',
            'bank_id'         => 'required|array',
            'bank_id.*'       => 'nullable|exists:banks,id',
            'referance_no'    => 'required|array',
            'referance_no.*'  => 'nullable|string|max:255',
            'collection_amount'   => 'required|array',
            'collection_amount.*' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'shipping_cost'   => 'nullable|numeric|min:0',
            'invoice'         => 'required|string|max:255',
            'remarks'         => 'nullable|string',
            // 'document_file'   => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'purchase_amount' => 'required|numeric|min:0',
            'vat_amount'      => 'nullable|numeric|min:0',
            'vat_no'          => 'nullable|string|max:100',
            'purchase_qty'    => 'required|numeric|min:0',
        ]);

        $purchase_date      = date("Y-m-d", strtotime($request->sale_date));
        $on_purhcase_date   = $purchase_date . " " . date("H:i:s");
        $supplier_id        = $request->supplier_id;
        $branch_id          = $request->branch_id;
        $bank_id_list       = $request->bank_id;
        $bank_reference_list= $request->referance_no;
        $bank_amount_list   = $request->collection_amount;
        $discount_amount    = $request->discount_amount == '' ? 0 : $request->discount_amount;
        $shipping_cost      = $request->shipping_cost == '' ? 0 : $request->shipping_cost;
        $invoice            = $request->invoice;
        $manual_invoice     = $request->manual_invoice;
        $remarks            = $request->remarks;
        // $document_file      = $request->document_file;
        $total_payable_amount = $request->purchase_amount;
        $vat_amount         = $request->vat_amount;
        $vat_no             = $request->vat_no;
        $total_quantity     = $request->purchase_qty;
        $total_free_quantity = $request->free_qty;
        

        if ($manual_invoice != "") {
            $check_invoice = Purchase::where('manual_invoice', $manual_invoice)->count();
            if ($check_invoice > 0) {
                $messa_data = [
                    'status' => 'invalid_invoice',
                    'message' => 'Invoice Number Already Taken',
                ];
                return response()->json($messa_data);
            }
        }
        if ($invoice != "") {
            $check_invoice = Purchase::where('invoice', $invoice)->count();
            if ($check_invoice > 0) {
                $messa_data = [
                    'status' => 'invalid_invoice',
                    'message' => 'Invoice Number Already Taken',
                ];
                return response()->json($messa_data);
            }
        }

        $payment_amount         = 0;
        foreach ($bank_id_list as $index => $pitem) {
            $bank_ids  = $pitem;
            $amounts   = $bank_amount_list[$index];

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

        $total_payment_amount   = $payment_amount + $discount_amount;
        if ($total_payment_amount > ($total_payable_amount+
        $vat_amount+$shipping_cost)) {
            $messa_data = [
                'status' => 'invalid_payment',
                'message' => 'Payment & Discount Amount Bigger Then Payable Amount.',
            ];
            return response()->json($messa_data);
        }
        try {
            DB::beginTransaction();

            $random_number                  = time();
            $purchase_data                  = new Purchase();
            $purchase_data->user_id         = Auth::id();
            $purchase_data->branch_id       = $branch_id;
            $purchase_data->random_number   = $random_number;
            $purchase_data->invoice         = $invoice;
            $purchase_data->supplier_id     = $supplier_id;
            $purchase_data->payable_amount  = $total_payable_amount;
            $purchase_data->vat_amount      = $vat_amount;
            $purchase_data->vat_no          = $vat_no;
            $purchase_data->total_quantity  = $total_quantity;
            $purchase_data->free_qty        = $total_free_quantity;
            $purchase_data->discount_amount = $discount_amount;
            $purchase_data->shipping_cost   = $shipping_cost;
            $purchase_data->payment_amount  = $payment_amount;
            $purchase_data->remarks         = $remarks;
            $purchase_data->purchase_date   = $purchase_date;
            $purchase_data->on_purhcase_date = $on_purhcase_date;

            // if ($request->hasFile('document_file')) {
            //     $file_name = time() . '.' . $request->document_file->extension();
            //     $request->document_file->move(public_path('images/purchase'), $file_name);
            //     $purchase_data->document_file = $file_name;
            // }

            $purchase_data->save();
            $purchase_id = $purchase_data->id;


            foreach ($bank_id_list as $key => $banksums) {
                $bank_id_is         = $banksums;
                $referance_no       = $bank_reference_list[$key];
                $bank_collection    = $bank_amount_list[$key];

                if ($bank_id_is > 0 && $bank_collection > 0) {
                    $bank_infos                             = Bank::find($bank_id_is);
                    # BANK TRANSACTION DATA
                    $transaction_data                        = new BankTransaction;
                    $transaction_data['user_id']             = Auth::id();
                    $transaction_data['branch_id']           = $branch_id;
                    $transaction_data['bank_id']             = $bank_id_is;
                    $transaction_data['type']                = 33;
                    $transaction_data['purpose']             = "Purchase Payment";
                    $transaction_data['tranaction_note']     = $referance_no;
                    $transaction_data['credit']              = $bank_collection;
                    $transaction_data['transaction_date']    = $purchase_date;
                    $transaction_data['on_transaction_date'] = $purchase_date . " " . date("H:i:s");

                    $purchase_data->transactionables()->save($transaction_data);

                    $bank_infos->bank_balance    = $bank_infos->bank_balance - $bank_collection;
                    $bank_infos->save();
                }
            }

            $invoice_due_amount             = ($total_payable_amount + $vat_amount + $shipping_cost) - $total_payment_amount;
            $supplier_info                  = Supplier::find($supplier_id);
            $supplier_info->due_amount      = $supplier_info->due_amount + $invoice_due_amount;
            $supplier_info->save();



            $supplier_ledger                        = new SupplierLedger;
            $supplier_ledger->user_id               = Auth::id();
            $supplier_ledger->branch_id             = $branch_id;
            $supplier_ledger->supplier_id           = $supplier_id;
            $supplier_ledger->debit                 = $payment_amount;
            $supplier_ledger->discount              = $discount_amount;
            $supplier_ledger->credit                = $total_payable_amount + $shipping_cost + $vat_amount;
            $supplier_ledger->type                  = 1;
            $supplier_ledger->remarks               = $remarks;
            $supplier_ledger->purpose               = "Purchase Invoice";
            $supplier_ledger->transaction_date      = $purchase_date;
            $supplier_ledger->on_transaction_date   = $on_purhcase_date;

            $purchase_data->supplierlegder()->save($supplier_ledger);

            DB::commit();
            return back()->with('success', 'Thanks Purchase Successfully.');
            // $messa_data = [
            //     'status' => 'success',
            //     'message' => 'Purchase Successfully Completed.',
            // ];

            // return response()->json($messa_data);
        } catch (\Exception $e) {
            DB::rollBack(); // Error response
            // return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
            return back()->with('failed', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Purchase  $purchase
     * @return \Illuminate\Http\Response
     */
    public function show(Purchase $purchase)
    {
        $purchase->with('added_by', 'supplier', 'purchase_product');
        return view('purchase.show', compact('purchase'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Purchase  $purchase
     * @return \Illuminate\Http\Response
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Purchase  $purchase
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Purchase $purchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Purchase  $purchase
     * @return \Illuminate\Http\Response
     */
    public function destroy(Purchase $purchase)
    {
        // dd($purchase);
        $purchase->load( 'transactionables');
        $payable_amount     = $purchase->payable_amount;
        $shipping_cost      = $purchase->shipping_cost;
        $vat_amount         = $purchase->vat_amount;
        $discount_amount    = $purchase->discount_amount;
        $payment_amount     = $purchase->payment_amount;
        $supplier_id        = $purchase->supplier_id;
        $branch_id          = $purchase->branch_id;
        DB::beginTransaction();
        try {

            foreach ($purchase->transactionables as $transaction) {
                $bank_info                  = Bank::find($transaction->bank_id);
                $bank_info->bank_balance    = $bank_info->bank_balance + $transaction->credit;
                $bank_info->save();
            }

            $invoice_due_amount  = ($payable_amount + $shipping_cost + $vat_amount) - ($discount_amount + $payment_amount);

            $supplier_info                  = Supplier::find($supplier_id);
            $supplier_info->due_amount      = $supplier_info->due_amount - $invoice_due_amount;
            $supplier_info->save();
            $purchase->delete();

            DB::commit();
            $messa_data = [
                'status' => 'success',
                'message' => 'Thanks! Purchase Delete Successfully',
            ];

            return response()->json($messa_data);
        } catch (\Exception $e) {
            DB::rollBack(); // Error response
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function restore($id)
    {
        DB::beginTransaction();
        try {
            $purchase = Purchase::withTrashed()
                ->with(['purchase_product' => function ($query) {
                    $query->withTrashed();
                }])
                ->findOrFail($id);

            $purchase->restore(); // restore purchase (and children via model events)

            foreach ($purchase->purchase_product as $product) {
                $check_product_stock = Stock::where('product_id', $product->product_id)->first();

                if (!$check_product_stock) {
                    return response()->json([
                        'status' => 'not_available_stock',
                        'message' => 'Sorry! This product is not available in stock - ' . $product->product->product_name,
                    ]);
                }

                $sum_total_quantity = ($product->box_quantity * $product->product->box_size)
                    + $product->quantity + $product->free_qty;

                $check_product_stock->available_stock += $sum_total_quantity;
                $check_product_stock->save();
            }



            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Thanks! Purchase restored successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }
}
