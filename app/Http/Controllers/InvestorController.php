<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Investor;
use Illuminate\Http\Request;
use App\Models\InvestorLedger;
use Illuminate\Support\Facades\Auth;

class InvestorController extends Controller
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
        $data = Investor::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->get();
        return view('investors.index', compact('data'));
    }

    public function create()
    {
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        return view('investors.create', compact('all_branch'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'investor_name'     => 'required',
            'branch_id'         => 'required',
            'mobile'            => 'required|numeric|unique:investors',
            'previous_invest'   => 'required',
            'opening_date'      => 'required|date',
        ]);

        $validatedData['opening_date']      = date("Y-m-d", strtotime($request->opening_date));
        $validatedData['current_balance']   = $request->previous_invest;
        $validatedData['user_id']           = Auth::id();
        $validatedData['address']           = $request->address;
        $data = Investor::create($validatedData);
        $investor_id                        = $data->id;

        $investor_ledger                    = new InvestorLedger;
        $investor_ledger->user_id           = Auth::id();
        $investor_ledger->investor_id       = $investor_id;
        $investor_ledger->branch_id         = $data->branch_id;
        $investor_ledger->invest_id         = 0;
        $investor_ledger->purpose           = "Opening Invest";
        $investor_ledger->debit             = 0;
        $investor_ledger->credit            = $request->previous_invest;
        $investor_ledger->profit_amount     = 0;
        $investor_ledger->remarks           = $request->remarks;
        $investor_ledger->type              = 0;
        $investor_ledger->invest_date       = date("Y-m-d", strtotime($request->opening_date));
        $investor_ledger->on_invest_date    = date("Y-m-d", strtotime($request->opening_date)) . " " . date("H:i:s");
        $investor_ledger->save();


        return redirect('/investors')->with('success', 'Investor created successfully!');
    }

    public function show(Investor $investor)
    {

        $ledger = InvestorLedger::where('investor_id', $investor->id)
            ->orderBy('on_invest_date', 'asc')
            ->get();

        return view('investors.show', compact('investor', 'ledger'));
    }

    public function edit(Investor $investor)
    {
        return view('investors.edit', compact('investor'));
    }

    public function update(Request $request, Investor $investor)
    {
        $validatedData = $request->validate([
            'investor_name' => 'required',
            'mobile' => 'required',
            'address' => 'required',
        ]);

        $investor->update($validatedData);

        return redirect('/investors')->with('success', 'Investor updated successfully!');
    }

    public function destroy(Investor $investor)
    {
        $investor->delete();

        return redirect('/investors')->with('success', 'Investor deleted successfully!');
    }
}
