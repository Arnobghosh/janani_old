<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\RefundExpense;
use App\Models\RefundExpenseLedger;
use Illuminate\Support\Facades\Auth;

class RefundExpenseController extends Controller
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
        $data = RefundExpense::get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        return view('refund_category.index', compact('data', 'all_branch'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id             = $request->id;
        $color_info     = RefundExpense::find($id);

        if ($color_info->status == 1) {
            $color_info->status = 2;
        } else {
            $color_info->status = 1;
        }

        $color_info->save();

        return "success";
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
            'name' => 'required|unique:refund_expenses',
            'branch_id' => 'required',
        ]);

        $name = $request->name;
        $branch_id = $request->branch_id;
        $balance = $request->balance ?? 0;

        $check_count = RefundExpense::where('name', $name)->count();
        if ($check_count > 0) {
            return "category_failed";
        }

        $data                 = new RefundExpense;
        $data->user_id        = Auth::id();
        $data->branch_id      = $branch_id;
        $data->name           = $name;
        $data->balance        = $balance;
        $data->status         = 1;
        $data->save();

        # customer
        $ledger_data                        = new RefundExpenseLedger();
        $ledger_data->user_id               = Auth::id();
        $ledger_data->branch_id             = $data->branch_id;
        $ledger_data->expense_id            = $data->id;
        $ledger_data->purpose               = "Opening";
        $ledger_data->debit                 = $request->balance;
        $ledger_data->type                  = 0;
        $ledger_data->remarks               = $request->remarks;
        $ledger_data->transaction_date      = date('Y-m-d');
        $ledger_data->on_transaction_date   = date('Y-m-d H:i:s');
        $ledger_data->save();

        if ($data) {
            return "success";
        } else {
            return "failed";
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\RefundExpense  $refundExpense
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
        $id             = $request->id;
        $color_info     = RefundExpense::find($id);

        if ($color_info->status == 1) {
            $color_info->status = 2;
        } else {
            $color_info->status = 1;
        }

        $color_info->save();

        return "success";
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RefundExpense  $refundExpense
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $info = RefundExpense::find($id);
        return response()->json($info);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\RefundExpense  $refundExpense
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        $this->validate($request, [
            'name' => 'required|unique:refund_expenses,name,' . $id,
            'branch_id' => 'required',
        ]);

        $name = $request->name;
        $branch_id = $request->branch_id;
        $balance = $request->balance ?? 0;

        $check_count = RefundExpense::where('name', $name)->count();
        if ($check_count > 0) {
            return "category_failed";
        }

        $data                 = RefundExpense::find($id);
        $data->user_id        = Auth::id();
        $data->branch_id      = $branch_id;
        $data->name           = $name;
        $data->status         = 1;
        $data->save();

        if ($data) {
            return "success";
        } else {
            return "failed";
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RefundExpense  $refundExpense
     * @return \Illuminate\Http\Response
     */
    public function destroy(RefundExpense $refundExpense)
    {
        //
    }
}
