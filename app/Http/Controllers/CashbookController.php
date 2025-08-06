<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cashbook;
use App\Models\Bank;
use DB;

class CashbookController extends Controller
{
    public function fullcashbook()
    {
        $result         = Cashbook::orderBy('on_transaction_date', 'asc')->get() ;
        $total_earns    = Cashbook::orderBy('on_transaction_date', 'asc')->sum('debit');
        $total_costs    = Cashbook::orderBy('on_transaction_date', 'asc')->sum('credit');
        $all_bank       = Bank::get();


        return view('cashbook.fullcashbook')->with('result', $result)->with('total_earns', $total_earns)->with('total_costs', $total_costs)->with('all_bank', $all_bank);
    }

    public function datewisecashbook()
    {
        return view('cashbook.datewisecashbook');
    }

    public function getdatewisecashbook(Request $request)
    {
        $this->validate($request, [
            'from_date' => 'required',
            'to_date' => 'required',
        ]);

        $form_date      = date('Y-m-d', strtotime($request->from_date));
        $to_date        = date('Y-m-d', strtotime($request->to_date));

        $opening_debit_amount = Cashbook::where('transaction_date', '<', $form_date)
                                ->sum('debit');
        $opening_credit_amount = Cashbook::where('transaction_date', '<', $form_date)
                                ->sum('credit');

        $main_cash_opening_balance = $opening_debit_amount - $opening_credit_amount;             


        $result         = Cashbook::whereBetween('transaction_date', [$form_date, $to_date])->orderBy('on_transaction_date', 'asc')->get() ;
        $all_bank       = Bank::get();


        return view('cashbook.getdatewisecashbook',compact('form_date', 'to_date', 'result', 'all_bank', 'main_cash_opening_balance')) ;
    }

}
