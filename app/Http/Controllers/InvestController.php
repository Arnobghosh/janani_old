<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Branch;
use App\Models\Setting;
use App\Models\Cashbook;

use App\Models\Investor;
use App\Models\Pettycash;
use Illuminate\Http\Request;
use App\Models\InvestHistory;
use App\Models\InvestorLedger;
use App\Models\BankTransaction;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Models\DeleteInvestHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class InvestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public $branch_id;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->branch_id = Auth::user()->branch_id;
            return $next($request);
        });
    }

    public function investreceivelist()
    {
        $data = InvestHistory::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->orderBy('id', 'desc')->where('type', 1)->get();

        return view('invest.investreceivelist', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function investreceive()
    {
        $investors  = Investor::orderBy('investor_name', 'asc')->get();
        $all_bank   = Bank::orderBy('bank_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        return view('invest.investreceive', compact('investors', 'all_bank', 'all_branch'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function receivestore(Request $request)
    {
        $this->validate($request, [
            'investor_id'       => 'required',
            'branch_id'         => 'required',
            'bank_id'           => 'required',
            'invest_date'       => 'required|date',
            'invest_amount'     => 'required|same:confirm_invest_amount',
        ]);

        $investor_id       = $request->investor_id;
        $branch_id         = $request->branch_id;
        $bank_id           = $request->bank_id;
        $invest_amount     = $request->invest_amount;
        $invest_date       = date("Y-m-d", strtotime($request->invest_date));
        $on_invest_date    = $invest_date . " " . date("H:i:s");
        $remarks           = $request->remarks;

        $investor   = Investor::find($investor_id);
        $bank_info  = Bank::find($bank_id);

        $purpose        = "Invest Receive From : " . $investor->investor_name . " " . $investor->mobile;

        DB::beginTransaction();

        try {

            $data                   = new InvestHistory;
            $data->user_id          = Auth::id();
            $data->investor_id      = $investor_id;
            $data->branch_id        = $branch_id;
            $data->receive_amount   = $invest_amount;
            $data->return_amount    = 0;
            $data->remarks          = $remarks;
            $data->type             = 1;
            $data->invest_date      = $invest_date;
            $data->on_invest_date   = $on_invest_date;
            $data->save();

            # BANK TRANSACTION DATA 
            $transaction_data                           = new BankTransaction;
            $transaction_data['user_id']                = Auth::id();
            $transaction_data['bank_id']                = $bank_id;
            $transaction_data['branch_id']              = $branch_id;
            $transaction_data['type']                   = 5;
            $transaction_data['purpose']                = $purpose;
            $transaction_data['debit']                  = $invest_amount;
            $transaction_data['transaction_date']       = $invest_date;
            $transaction_data['on_transaction_date']    = $on_invest_date;
            $transaction_data->save();

            $data->transactionables()->save($transaction_data);



            $investor_ledger                    = new InvestorLedger;
            $investor_ledger->user_id           = Auth::id();
            $investor_ledger->investor_id       = $investor_id;
            $investor_ledger->branch_id         = $branch_id;
            $investor_ledger->invest_id         = $data->id;
            $investor_ledger->purpose           = "Receive";
            $investor_ledger->debit             = 0;
            $investor_ledger->credit            = $invest_amount;
            $investor_ledger->profit_amount     = 0;
            $investor_ledger->remarks           = $request->remarks;
            $investor_ledger->type              = 1;
            $investor_ledger->invest_date       = $invest_date;
            $investor_ledger->on_invest_date    = $on_invest_date;
            $investor_ledger->save();

            $bank_balance            = $bank_info->bank_balance;
            $bank_info->bank_balance = $bank_balance + $invest_amount;
            $bank_info->save();
            $investor->current_balance  = $investor->current_balance + $invest_amount;
            $investor->save();

            DB::commit();

            $data = [
                'status'    => 'success',
                'message'   => 'Invest Receive Successfully Completed',
            ];

            return  response()->json($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Transaction failed.'], 500);
        }
    }

    public function investreturnlist()
    {
        $data = InvestHistory::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->orderBy('id', 'desc')->where('type', 2)->get();
        return view('invest.investreturnlist', compact('data'));
    }

    public function investreturn()
    {
        $investors  = Investor::orderBy('investor_name', 'asc')->get();
        $all_bank   = Bank::orderBy('bank_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('invest.investreturn', compact('investors', 'all_bank', 'all_branch'));
    }

    public function investreturnstore(Request $request)
    {
        $this->validate($request, [
            'investor_id'       => 'required',
            'branch_id'       => 'required',
            'invest_date'       => 'required|date',
            'return_amount'     => 'required',
            'profit_amount'     => 'required',
        ]);

        $investor_id       = $request->investor_id;
        $branch_id       = $request->branch_id;
        $bank_id           = $request->bank_id;
        $return_amount     = $request->return_amount;
        $profit_amount     = $request->profit_amount;
        $invest_date       = date("Y-m-d", strtotime($request->invest_date));
        $on_invest_date    = $invest_date . " " . date("H:i:s");
        $remarks           = $request->remarks;
        $total_return_amount = $return_amount + $profit_amount;

        $investor   = Investor::find($investor_id);

        if ($investor->current_balance < $return_amount) {
            $data = [
                'status'    => 'big_return_amount',
                'message'   => 'Return Amount Bigger Then Current Balance',
            ];

            return  response()->json($data);
        }

        $bank_info  = Bank::find($bank_id);
        if ($bank_info->bank_balance < $total_return_amount) {
            $data = [
                'status'    => 'insufficient_bank_balance',
                'message'   => 'Insufficient Bank Balance',
            ];

            return  response()->json($data);
        }

        $purpose        = "Invest Return From : " . $investor->investor_name . " " . $investor->mobile;
        $cloumn_name    = 'bank_credit';

        $data                   = new InvestHistory;
        $data->user_id          = Auth::id();
        $data->investor_id      = $investor_id;
        $data->branch_id      = $branch_id;
        $data->return_amount    = $return_amount;
        $data->profit_amount    = $profit_amount;
        $data->remarks          = $remarks;
        $data->type             = 2;
        $data->invest_date      = $invest_date;
        $data->on_invest_date   = $on_invest_date;
        $data->save();

        # BANK TRANSACTION DATA 
        $transaction_data                           = new BankTransaction;
        $transaction_data['user_id']                = Auth::id();
        $transaction_data['bank_id']                = $bank_id;
        $transaction_data['branch_id']                = $branch_id;
        $transaction_data['type']                   = 5;
        $transaction_data['purpose']                = $purpose;
        $transaction_data['credit']                 = $total_return_amount;
        $transaction_data['transaction_date']       = $invest_date;
        $transaction_data['on_transaction_date']    = $on_invest_date;
        $transaction_data->save();
        $data->transactionables()->save($transaction_data);
        $transaction_id = $transaction_data->id;



        $investor_ledger                    = new InvestorLedger;
        $investor_ledger->user_id           = Auth::id();
        $investor_ledger->investor_id       = $investor_id;
        $investor_ledger->branch_id       = $branch_id;
        $investor_ledger->invest_id         = $data->id;
        $investor_ledger->purpose           = "Return";
        $investor_ledger->debit             = $return_amount;
        $investor_ledger->credit            = 0;
        $investor_ledger->profit_amount     = $profit_amount;
        $investor_ledger->remarks           = $request->remarks;
        $investor_ledger->type              = 2;
        $investor_ledger->invest_date       = $invest_date;
        $investor_ledger->on_invest_date    = $on_invest_date;
        $investor_ledger->save();

        $bank_balance            = $bank_info->bank_balance;
        $bank_info->bank_balance = $bank_balance - $total_return_amount;
        $bank_info->save();

        $investor->current_balance  = $investor->current_balance - $return_amount;
        $investor->save();


        $data = [
            'status'    => 'success',
            'message'   => 'Invest Return Successfully Completed',
        ];

        return  response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function investdelete($id)
    {

        $invest_info        = InvestHistory::find($id);
        $investor_id        = $invest_info->investor_id;
        $receive_amount     = $invest_info->receive_amount;
        $return_amount      = $invest_info->return_amount;
        $profit_amount      = $invest_info->profit_amount;
        $type               = $invest_info->type;
        $cashbook_id        = $invest_info->cashbook_id;
        $total_return_amount = $return_amount + $profit_amount;



        try {
            DB::beginTransaction();

            if ($type == 1) {
                foreach ($invest_info->transactionables as $transaction) {
                    $bank_info          = Bank::find($transaction->bank_id);
                    $bank_balance       = $bank_info->bank_balance;

                    if ($bank_balance < $receive_amount) {
                        return back()->with('failed', 'Delete Amount Bigger Then Bank Balance');
                    }
                }
            }

            // $delete_data                    = new DeleteInvestHistory;
            // $delete_data->deleted_id        = Auth::id();
            // $delete_data->user_id           = $invest_info->user_id;
            // $delete_data->investor_id       = $invest_info->investor_id;
            // $delete_data->receive_amount    = $invest_info->receive_amount;
            // $delete_data->return_amount     = $invest_info->return_amount;
            // $delete_data->profit_amount     = $invest_info->profit_amount;
            // $delete_data->remarks           = $invest_info->remarks;
            // $delete_data->type              = $invest_info->type;
            // $delete_data->invest_date       = $invest_info->invest_date;
            // $delete_data->on_invest_date    = $invest_info->on_invest_date;
            // $delete_data->save();

            $investor_info = Investor::find($investor_id);


            foreach ($invest_info->transactionables as $transaction) {
                $bank_info          = Bank::find($transaction->bank_id);
                if ($type == 1) {
                    $bank_info->bank_balance = $bank_info->bank_balance - $receive_amount;
                    $investor_info->current_balance = $investor_info->current_balance - $receive_amount;
                } else {
                    $bank_info->bank_balance = $bank_info->bank_balance + $return_amount + $profit_amount;
                    $investor_info->current_balance = $investor_info->current_balance + $return_amount;
                }
                $bank_info->save();
                $transaction->delete();
            }
            $investor_info->save();

            InvestHistory::find($id)->delete();
            InvestorLedger::where('invest_id', $id)->delete();

            DB::commit();
            return back()->with('success', 'Thanks! Invest History Delete Successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('failed', 'Delete failed. Please try again.');
        }
    }
}
