<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Borrow;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\BorrowHistory;
use Illuminate\Support\Facades\Auth;

class BorrowController extends Controller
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
        $data = Borrow::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->orderBy('name', 'asc')->get();
        return view('borrow.index', compact('data'));
    }

    public function create()
    {
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        return view('borrow.create', compact('all_branch'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required',
            'branch_id'         => 'required',
            'contact_number'    => 'required|unique:borrows',
            'balance'           => 'required',
            'transaction_date'  => 'required|date'
        ]);

        $inputs             = $request->all();
        $inputs['user_id']  = Auth::id();
        $borrow          = Borrow::create($inputs);

        // Create a borrow history record
        $history = new BorrowHistory();
        $history->user_id = Auth::id();
        $history->borrow_id = $borrow->id;
        $history->branch_id = $borrow->branch_id;
        $history->to_lend = $request->balance;
        $history->back_amount = 0.00;
        $history->remarks = $request->remarks;
        $history->type = 'Previous Amount';
        $history->cashbook_id = 0;
        $history->bank_id = 0;
        $history->transaction_date = Carbon::parse($request->transaction_date)->format('Y-m-d') . ' ' . date("H:i:s");
        $history->save();

        return back()->with('success', 'Thanks! Borrow Person Create Successfully');
    }

    public function show(Borrow $borrow)
    {
        $borrow_history = BorrowHistory::orderBy('transaction_date', 'asc')->where('borrow_id', $borrow->id)->get();
        return view('borrow.show', compact('borrow', 'borrow_history'));
    }

    public function edit(Borrow $borrow)
    {
        return view('borrow.edit', compact('borrow'));
    }


    public function update(Request $request, Borrow $borrow)
    {
        // Validate incoming request data
        $request->validate([
            'name'              => 'required',
            'contact_number'    => 'required|unique:borrows,contact_number,' . $borrow->id,
        ]);

        $inputs             = $request->all();
        $inputs['user_id']  = Auth::id();
        $borrow->update($inputs);

        // Redirect to the index page with success message
        return redirect()->route('borrow.index')->with('success', 'Thanks! Borrow Person Updated Successfully');
    }


    public function destroy(Borrow $borrow)
    {
        $borrow_history = BorrowHistory::where('borrow_id', $borrow->id)->whereNotIn('type', ['Previous Amount'])->count();
        if ($borrow_history > 0) {
            return back()->with('error', 'This borrow person has transaction history. You can not delete it.');
        }

        $borrow->delete();

        return redirect()->route('borrow.index')->with('success', 'Thanks! Borrow Person Deleted Successfully');
    }


    public function listbybranch($branch_id)
    {
        $borrowers = Borrow::where('branch_id', $branch_id)->get(['id', 'name', 'balance']);
        return response()->json($borrowers);
    }
}
