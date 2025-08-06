<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Bank;
use App\Models\Color;
use App\Models\Branch;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Cashbook;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Pettycash;
use App\Models\Collection;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use App\Models\DeletePayment;
use App\Models\CustomerLedger;
use App\Models\Product_serial;
use App\Models\SupplierLedger;
use App\Models\BankTransaction;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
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
        return view('payment.index');
    }

    public function paymentdata()
    {
        $posts      = Payment::with('added_by', 'supplier', 'branch')->when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->OrderBy('id', 'desc')->get();

        $this->i    = 1;
        return DataTables::of($posts)
            ->addColumn('id', function ($data) {
                return $this->i++;
            })
            ->addColumn('action', function ($data) {
                $htmlData = '';
                $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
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
        $all_bank       = Bank::orderBy('bank_name', 'asc')->get();
        $all_supplier   = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('payment.create', compact('all_bank', 'all_supplier', 'all_branch'));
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
            'supplier_id' => 'required',
            'branch_id' => 'required',
            'payment_amount' => 'required',
            'bank_id' => 'required',
        ]);

        $supplier_id        = $request->supplier_id;
        $branch_id          = $request->branch_id;
        $bank_id            = $request->bank_id;
        $payment_amount     = $request->payment_amount;
        $memo_no            = $request->memo_no;
        $remarks            = $request->remarks;
        $payment_date       = date("Y-m-d", strtotime($request->payment_date));
        $on_payment_date    = $payment_date . " " . date("H:i:s");

        DB::beginTransaction();

        try {
            $supplier_info      = Supplier::find($supplier_id);

            # CHECK BALANCE
            // if($bank_id != ""){
            $bank_info = Bank::find($bank_id);
            if ($bank_info->bank_balance < $payment_amount) {
                $data = [
                    'status' => 'invalid_bank_balance',
                    'message' => 'Your bank account does not have enough balance.',
                ];

                return  response()->json($data);
            }

            if ($bank_id != "") {
                $purpose = "Supplier Payment By : " . $bank_info->bank_name . " " . $bank_info->account_number;
                $cloumn_name = 'bank_credit';
            } else {
                $purpose = "Supplier Payment By : Cash";
                $cloumn_name = 'credit';
            }


            $payment_no = Payment::orderBy('id', 'desc')->first() ? Payment::orderBy('id', 'desc')->first()->payment_no + 1 : 1;

            $payment_data                   = new Payment;
            $payment_data->user_id        = Auth::id();
            $payment_data->branch_id      = $branch_id;
            $payment_data->payment_no     = $payment_no;
            $payment_data->manual_number  = $memo_no;
            $payment_data->supplier_id    = $supplier_id;
            $payment_data->bank_id        = $bank_id;
            $payment_data->payment_amount = $payment_amount;
            $payment_data->remarks        = $remarks;
            $payment_data->payment_date    = $payment_date;
            $payment_data->on_payment_date = $on_payment_date;
            $payment_data->save();
            $payment_id                    = $payment_data->id;


            $supplier_ledger                        = new SupplierLedger;
            $supplier_ledger->user_id               = Auth::id();
            $supplier_ledger->branch_id             = $branch_id;
            $supplier_ledger->supplier_id           = $supplier_id;
            $supplier_ledger->debit                 = $payment_amount;
            $supplier_ledger->type                   = 2;
            $supplier_ledger->remarks                = $remarks;
            $supplier_ledger->purpose                = "Supplier Payment By : " . $bank_info->bank_name . " " . $bank_info->account_number;
            $supplier_ledger->transaction_date       = $payment_date;
            $supplier_ledger->on_transaction_date    = $on_payment_date;
            $payment_data->legerable()->save($supplier_ledger);

            # BANK TRANSACTION DATA
            $transaction_data                           = new BankTransaction;
            $transaction_data['user_id']                = Auth::id();
            $transaction_data['bank_id']                = $bank_id;
            $transaction_data['branch_id']              = $branch_id;
            $transaction_data['type']                   = 5;
            $transaction_data['purpose']                = "Supplier Payment";
            $transaction_data['credit']                 = $payment_amount;
            $transaction_data['transaction_date']       = $payment_date;
            $transaction_data['on_transaction_date']    = $on_payment_date;
            $transaction_data->save();
            $payment_data->transactionables()->save($transaction_data);

            $bank_info->bank_balance            = $bank_info->bank_balance - $payment_amount;
            $bank_info->save();

            $supplier_info->due_amount = $supplier_info->due_amount - $payment_amount;
            $supplier_info->save();

            DB::commit();
            $data = [
                'status' => 'success',
                'message' => 'Payment Successfully Completed',
            ];

            return  response()->json($data);
        } catch (Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of an error

            return response()->json([
                'success' => false,
                'message' => 'Failed to save data.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function edit(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Payment $payment)
    {
        DB::beginTransaction();
        try {
            $payment_amount = $payment->payment_amount;
            $bank_id        = $payment->bank_id;
            $supplier_id    = $payment->supplier_id;

            $supplier_info = Supplier::find($supplier_id);
            $due_amount     = $supplier_info->due_amount;

            $transactions = $payment->transactionables;
            $legerables = $payment->legerable;
            if ($transactions->isNotEmpty()) {
                foreach ($transactions as $transaction) {
                    $transaction_info   = BankTransaction::find($transaction->id);
                    $bank_info          = Bank::find($transaction_info->bank_id);
                    $bank_info->bank_balance  += $transaction->credit;
                    $bank_info->save();
                }
            }
            if ($legerables->isNotEmpty()) {
                foreach ($legerables as $legerable) {
                    // dd($legerable);
                    $transaction_info   = SupplierLedger::find($legerable->id);
                    $supplier_info          = Supplier::find($transaction_info->supplier_id);
                    $supplier_info->due_amount = $supplier_info->due_amount + $payment_amount;
                    $supplier_info->save();
                }
            }

            $transactionData               = $payment->toArray();
            $transactionData['deleted_by'] = Auth::id();
            DeletePayment::create($transactionData);

            $payment->transactionables()->delete();
            $payment->legerable()->delete();
            $payment->delete();

            DB::commit();

            return $response_data = [
                'status' => 'success',
                'message' => 'Payment History Delete Successfully. ',
            ];
            return response()->json($response_data);
        } catch (Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of an error
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() . " " . $e->getLine(),
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
