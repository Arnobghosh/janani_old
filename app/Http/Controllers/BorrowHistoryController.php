<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Borrow;
use App\Models\Branch;
use App\Models\Cashbook;
use App\Models\Pettycash;
use Illuminate\Http\Request;
use App\Models\BorrowHistory;
use App\Models\BankTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BorrowHistoryController extends Controller
{

    public $branch_id;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->branch_id = Auth::user()->branch_id;
            return $next($request);
        });
    }
    public function index()
    {
        $data = BorrowHistory::with(['borrow', 'transactionables', 'branch'])->when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('type', 'To Lend')->orderBy('id', 'desc')->get();
        return view('borrow_history.index', compact('data'));
    }


    public function create()
    {
        $borrow     = Borrow::orderBy('name', 'asc')->get();
        $all_bank   = Bank::orderBy('bank_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('borrow_history.create', compact('borrow', 'all_bank', 'all_branch'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'borrow_id' => 'required',
            'branch_id' => 'required',
            'to_lend' => 'required',
            'confirm_amount' => 'required|same:to_lend',
            'transaction_date' => 'required',
        ]);

        $borrow_id          = $request->borrow_id;
        $branch_id          = $request->branch_id;
        $to_lend            = $request->to_lend;
        $bank_id            = $request->bank_id;
        $transaction_date   = date("Y-m-d", strtotime($request->transaction_date));
        $on_transaction_date   = date("Y-m-d", strtotime($request->transaction_date)) . " " . date("H:i:s");
        $remarks            = $request->remarks;

        $borrow_person = Borrow::find($borrow_id);

        # CHECK BALANCE 

        $bank_info = Bank::find($bank_id);
        if ($bank_info->bank_balance < $to_lend) {
            return back()->with('failed', "Your bank account does not have enough balance.");
        }
        $purpose = "Borrow Send By : " . $bank_info->bank_name . " " . $bank_info->account_number;
        $cloumn_name = 'bank_credit';


        DB::beginTransaction();

        $borrow_history = BorrowHistory::create([
            'user_id' => Auth::id(),
            'borrow_id' => $borrow_id,
            'branch_id' => $branch_id,
            'to_lend' => $to_lend,
            'back_amount' => 0.00,
            'bank_id' => $bank_id ?? 0,
            'type' => 'To Lend',
            'transaction_date' => $on_transaction_date,
        ]);

        # BANK TRANSACTION DATA 
        $transaction_data                           = new BankTransaction;
        $transaction_data['user_id']                = Auth::id();
        $transaction_data['bank_id']                = $bank_id;
        $transaction_data['branch_id']              = $branch_id;
        $transaction_data['type']                   = 6;
        $transaction_data['purpose']                = $purpose;
        $transaction_data['credit']                 = $to_lend;
        $transaction_data['transaction_date']       = $transaction_date;
        $transaction_data['on_transaction_date']    = $on_transaction_date;
        $transaction_data->save();
        $borrow_history->transactionables()->save($transaction_data);


        $bank_info->bank_balance            = $bank_info->bank_balance - $to_lend;
        $bank_info->save();
        $bank_transaction_id = $transaction_data->id;

        $borrow_person->balance += $to_lend;
        $borrow_person->save();
        DB::commit();

        return back()->with('success', 'Thanks Borrow Send Successfully.');
    }


    public function show(BorrowHistory $borrowHistory)
    {
        //
    }


    public function edit(BorrowHistory $borrowHistory)
    {
        //
    }


    public function update(Request $request, BorrowHistory $borrowHistory)
    {
        //
    }


    public function destroy($id)
    {


        DB::beginTransaction();

        try {
            $borrowHistory = BorrowHistory::with('transactionables')->findOrFail($id);

            // dd($borrowHistory);

            // Reverse bank balance
            $bank = Bank::find($borrowHistory->bank_id);
            if ($bank) {
                if ($borrowHistory->type == 'To Lend') {
                    $bank->bank_balance += $borrowHistory->to_lend;
                } else {
                    $bank->bank_balance -= $borrowHistory->back_amount;
                }
                $bank->save();
            }

            // Reverse borrower's balance
            $borrow = Borrow::find($borrowHistory->borrow_id);
            if ($borrow) {
                if ($borrowHistory->type == 'To Lend') {
                    $borrow->balance -= $borrowHistory->to_lend;
                } else {
                    $borrow->balance += $borrowHistory->back_amount;
                }
                $borrow->save();
            }

            // Soft delete the transaction (if exists)
            if ($borrowHistory->transactionables) {
                foreach ($borrowHistory->transactionables as $transaction) {
                    $transaction->delete();
                }
            }

            // Soft delete the borrow history
            $borrowHistory->delete();

            DB::commit();

            return back()->with('success', 'Borrow transaction deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('failed', 'Failed to delete. ' . $e->getMessage() . " " . $e->getLine());
        }
    }



    public function borrowreceive()
    {
        $borrow     = Borrow::orderBy('name', 'asc')->get();
        $all_bank   = Bank::orderBy('bank_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('borrow_history.borrowreceive', compact('borrow', 'all_bank', 'all_branch'));
    }

    public function borrowreceivestore(Request $request)
    {
        $request->validate([
            'borrow_id' => 'required',
            'branch_id' => 'required',
            'back_amount' => 'required',
            'confirm_amount' => 'required|same:back_amount',
            'transaction_date' => 'required',
            'bank_id' => 'required',
        ]);

        $borrow_id          = $request->borrow_id;
        $branch_id          = $request->branch_id;
        $to_lend            = $request->back_amount;
        $bank_id            = $request->bank_id;
        $transaction_date   = date("Y-m-d", strtotime($request->transaction_date));
        $on_transaction_date   = date("Y-m-d", strtotime($request->transaction_date)) . " " . date("H:i:s");
        $remarks            = $request->remarks;

        $borrow_person  = Borrow::find($borrow_id);
        $bank_info      = Bank::find($bank_id);


        $purpose = "Borrow Receive By : " . $bank_info->bank_name . " " . $bank_info->account_number;


        DB::beginTransaction();
        $borrow_history = BorrowHistory::create([
            'user_id' => Auth::id(),
            'borrow_id' => $borrow_id,
            'branch_id' => $branch_id,
            'to_lend' => 0.00,
            'back_amount' => $to_lend,
            'bank_id' => $bank_id ?? 0,
            'transaction_date' => $on_transaction_date,
            'type' => 'Take Back',
        ]);


        # BANK TRANSACTION DATA 
        $transaction_data                           = new BankTransaction;
        $transaction_data['user_id']                = Auth::id();
        $transaction_data['bank_id']                = $bank_id;
        $transaction_data['branch_id']              = $branch_id;
        $transaction_data['type']                   = 22;
        $transaction_data['purpose']                = $purpose;
        $transaction_data['debit']                  = $to_lend;
        $transaction_data['transaction_date']       = $transaction_date;
        $transaction_data['on_transaction_date']    = $on_transaction_date;
        $transaction_data->save();
        $borrow_history->transactionables()->save($transaction_data);

        $bank_info->bank_balance            = $bank_info->bank_balance + $to_lend;
        $bank_info->save();

        $bank_transaction_id = $transaction_data->id;

        $borrow_person->balance -= $to_lend;
        $borrow_person->save();

        DB::commit();

        return back()->with('success', 'Thanks Borrow Receive Successfully.');
    }

    public function borrowreceivehistory()
    {
        $data = BorrowHistory::with(['borrow', 'transactionables'])->orderBy('id', 'desc')
            ->when($this->branch_id > 0, function ($query) {
                return $query->where('branch_id', $this->branch_id);
            })->where('type', 'Take Back')->get();
        return view('borrow_history.borrowreceivehistory', compact('data'));
    }
}
