<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Branch;
use App\Models\Cashbook;
use App\Models\Supplier;
use App\Models\Pettycash;
use App\Models\Commission;
use Illuminate\Http\Request;
use App\Models\SupplierLedger;
use App\Models\BankTransaction;
use App\Models\DeleteCommission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;


class CommissionController extends Controller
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


    public function index(Request $request)
    {

        if ($request->ajax()) {
            $posts      = Commission::with('added_by', 'supplier', 'bank_transaction', 'branch')->when($this->branch_id > 0, function ($query) {
                return $query->where('branch_id', $this->branch_id);
            })->OrderBy('id', 'desc')->get();

            $this->i    = 1;
            return DataTables::of($posts)
                ->addColumn('id', function ($data) {
                    return $this->i++;
                })
                ->addColumn('type', function ($data) {
                    if ($data->type == 1) {
                        $type = "Due Adjust";
                    } else {
                        if ($data->bank_transaction_id) {
                            $type = 'Collection By : ' . $data->bank_transaction->bank->bank_name;
                        } else {
                            $type = 'Cash Collection';
                        }
                    }

                    return $type;
                })
                ->addColumn('action', function ($data) {
                    $htmlData = '';
                    $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
                    return $htmlData;
                })
                ->rawColumns(['action'])
                ->toJson();
        }


        return view('commission.index');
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
        $all_supplier   = Supplier::get();
        $all_bank       = Bank::get();

        return view('commission.create', compact('all_supplier', 'all_bank', 'all_branch'));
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
            'supplier_id'       => 'required',
            'branch_id'         => 'required',
            'type'              => 'required',
            'commission_amount' => 'required',
            'commission_date'   => 'required',
            'bank_id'           => 'required_if:type,2',
        ]);

        $supplier_id        = $request->supplier_id;
        $branch_id          = $request->branch_id;
        $type               = $request->type;
        $bank_id            = $request->bank_id;
        $commission_amount  = $request->commission_amount;
        $commission_date    = date("Y-m-d", strtotime($request->commission_date));
        $on_commission_date = $commission_date . " " . date("H:i:s");
        $remarks            = $request->remarks;

        $all_input = $request->all();



        DB::beginTransaction();

        try {

            $supplier_info              = Supplier::find($supplier_id);


            if ($type == 2) {
                $bank_info = Bank::find($bank_id);
                $purpose = "Commission Collectoin : " . $bank_info->bank_name . " " . $bank_info->account_number;
            }

            $all_input['user_id']               = Auth::id();
            $all_input['transaction_date']      = $on_commission_date;
            $commission = Commission::create($all_input);

            $supplier_ledger                        = new SupplierLedger;
            $supplier_ledger->user_id               = Auth::id();
            $supplier_ledger->supplier_id           = $supplier_id;
            $supplier_ledger->branch_id             = $branch_id;
            if ($type == 1) {
                $supplier_ledger->debit             = $commission_amount;
            } else {
                $supplier_ledger->debit             = $commission_amount;
                $supplier_ledger->credit            = $commission_amount;
            }
            $supplier_ledger->type                  = 4;
            $supplier_ledger->remarks               = $remarks;
            $supplier_ledger->purpose               = "Commission Receive";
            $supplier_ledger->transaction_date      = $commission_date;
            $supplier_ledger->on_transaction_date   = $on_commission_date;

            $commission->supplierlegder()->save($supplier_ledger);

            if ($type == 2) {
                # BANK TRANSACTION DATA 
                $transaction_data                           = new BankTransaction;
                $transaction_data['user_id']                = Auth::id();
                $transaction_data['bank_id']                = $bank_id;
                $transaction_data['branch_id']              = $branch_id;
                $transaction_data['type']                   = 44;
                $transaction_data['purpose']                = $purpose;
                $transaction_data['debit']                  = $commission_amount;
                $transaction_data['transaction_date']       = $commission_date;
                $transaction_data['on_transaction_date']    = $on_commission_date;
                $transaction_data->save();
                $commission->transactionables()->save($transaction_data);

                $bank_info->bank_balance            = $bank_info->bank_balance + $commission_amount;
                $bank_info->save();
                $transaction_id = $transaction_data->id;
            } else {
                $supplier_info->due_amount = $supplier_info->due_amount - $commission_amount;
                $supplier_info->save();
            }


            // If everything is successful, commit the transaction
            DB::commit();

            $response_data = [
                'status' => 'success',
            ];

            return response()->json($response_data);
        } catch (\Exception $e) {
            // If any error occurs, rollback the transaction
            DB::rollBack();

            $response_data = [
                'status' => 'failed',
                'message' => $e->getMessage() . " " . $e->getLine(),
            ];
            return response()->json($response_data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function show(Commission $commission)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function edit(Commission $commission)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Commission $commission)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function destroy(Commission $commission)
    {
        $commission->load('supplierlegder', 'transactionables');
        $info                   = $commission;
        $type                   = $info->type;
        $supplier_id            = $info->supplier_id;
        $branch_id              = $info->branch_id;
        $commission_amount      = $info->commission_amount;

        DB::beginTransaction();

        try {


            foreach ($commission->supplierlegder as $ledger) {
                if ($type == 1) {
                    $supplier_info              = Supplier::find($supplier_id);
                    $supplier_info->due_amount  = $supplier_info->due_amount + $commission_amount;
                    $supplier_info->save();
                }
                $ledger->delete();
            }
            if ($type == 2) {

                foreach ($commission->transactionables as $transaction) {
                    $bank_info               = Bank::find($transaction->bank_id);
                    if ($bank_info->bank_balance < $commission_amount) {
                        $response_data = [
                            'status' => 'failed',
                            'message' => 'Delete Amount Bigger Then Bank Balance',
                        ];

                        return response()->json($response_data);
                    }
                    $bank_info->bank_balance  = $bank_info->bank_balance - $commission_amount;
                    $bank_info->save();
                    $transaction->delete();
                }
            }

            $commission->delete();
            DB::commit();

            $response_data = [
                'status' => 'success',
                'message' => 'Data deleted successfully'
            ];

            return response()->json($response_data);
        } catch (\Exception $e) {
            // If any error occurs, rollback the transaction
            DB::rollBack();

            $response_data = [
                'status' => 'failed',
                'message' => 'Data insertion failed'
            ];
            return response()->json($response_data);
        }
    }
}
