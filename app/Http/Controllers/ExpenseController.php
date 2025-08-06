<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Branch;
use App\Models\Expense;
use App\Models\Cashbook;
use App\Models\Pettycash;
use Illuminate\Http\Request;
use App\Models\BankTransaction;
use App\Models\ExpenseCategory;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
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
        return view('expense.index');
    }

    public function expensedata()
    {
        $posts      = Expense::with('added_by', 'category', 'branch')->when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->OrderBy('id', 'desc');

        return DataTables::of($posts)
            ->addIndexColumn()
            ->addColumn('action', function ($data) {
                $htmlData = '';
                if (!$data->sale_id) {
                    $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
                }
                return $htmlData;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        $all_category = ExpenseCategory::where('status', 1)->orderBy('category_name', 'asc')->get();
        $all_bank     = Bank::orderBy('bank_name', 'asc')->get();


        return view('expense.create', compact('all_category', 'all_bank', 'all_branch'));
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
            'category_id' => 'required',
            'branch_id' => 'required',
            'expense_amount' => 'required',
            'bank_id' => 'required',
        ]);

        $category_id        = $request->category_id;
        $branch_id          = $request->branch_id;
        $bank_id            = $request->bank_id;
        $expense_amount     = $request->expense_amount;
        $remarks            = $request->remarks;
        $expense_date       = date("Y-m-d", strtotime($request->expense_date));
        $on_expense_date    = $expense_date . " " . date("H:i:s");

        # CHECK BALANCE 
        $bank_info = Bank::find($bank_id);
        if ($bank_info->bank_balance < $expense_amount) {
            $data = [
                'status' => 'invalid_bank_balance',
                'message' => 'Your bank account does not have enough balance.',
            ];

            return  response()->json($data);
        }

        $payment_data                   = new Expense;
        $payment_data->user_id          = Auth::id();
        $payment_data->category_id      = $category_id;
        $payment_data->branch_id        = $branch_id;
        $payment_data->bank_id          = $bank_id;
        $payment_data->expense_amount   = $expense_amount;
        $payment_data->remarks          = $remarks;
        $payment_data->expense_date     = $expense_date;
        $payment_data->on_expense_date  = $on_expense_date;
        $payment_data->save();
        $payment_id                      = $payment_data->id;

        # BANK TRANSACTION DATA 
        $transaction_data                           = new BankTransaction;
        $transaction_data['user_id']                = Auth::id();
        $transaction_data['bank_id']                = $bank_id;
        $transaction_data['branch_id']              = $branch_id;
        $transaction_data['type']                   = 6;
        $transaction_data['purpose']                = "Expense";
        $transaction_data['credit']                 = $expense_amount;
        $transaction_data['transaction_date']       = $expense_date;
        $transaction_data['on_transaction_date']    = $on_expense_date;
        $transaction_data->save();

        $payment_data->transactionables()->save($transaction_data);

        $bank_info->bank_balance            = $bank_info->bank_balance - $expense_amount;
        $bank_info->save();



        $data = [
            'status' => 'success',
            'message' => 'Expense Successfully Completed',
        ];

        return  response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function show(Expense $expense)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function edit(Expense $expense)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Expense $expense)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function destroy(Expense $expense)
    {

        try {
            DB::beginTransaction();

            // Get the expense with its related transaction
            $expense->load('transactionables');

            if (!$expense) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Expense not found.',
                ]);
            }

            // Reverse the bank balance
            $bank = Bank::find($expense->bank_id);
            if ($bank) {
                $bank->bank_balance += $expense->expense_amount;
                $bank->save();
            }

            // Soft delete related bank transactions
            foreach ($expense->transactionables as $transaction) {
                $transaction->delete();
            }

            // Soft delete the expense record
            $expense->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Expense deleted successfully.',
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Error occurred while deleting expense: ' . $e->getMessage(),
            ]);
        }
    }
}
