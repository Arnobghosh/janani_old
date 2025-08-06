<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Bank;
use App\Models\User;
use App\Models\StaffLedger;
use Illuminate\Http\Request;
use App\Models\BankTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class StaffDueAddController extends Controller
{
    public function index()
    {
        return view('staffdue.index');
    }
    public function staffDueData()
    {
        $posts      = StaffLedger::with('staff','user')->where('type', 5)->get();

        $this->i    = 1;
        return DataTables::of($posts)
            ->addColumn('id', function ($data) {
                return $this->i++;
            })
            ->addColumn('action', function ($data) {
                $htmlData = '';
                // $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
                return $htmlData;
            })
            ->rawColumns(['action'])
            ->toJson();
    }
    
    public function create()
    {
        $staffs             = User::where('type', 'user')->get();
        $all_bank           = Bank::orderBy('bank_name', 'asc')->get();


        // $branch_id          = Auth::guard('admin')->user()->branch_id;
        // $branches           = Branch::when($branch_id > 0, function ($query) use ($branch_id) {
        //     return $query->where('id', $branch_id);
        // })->where('status', '1')->get();

        return view('staffdue.create', compact('staffs', 'all_bank'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'staff_id'           => 'required',
            'bank_id'            => 'required',
            'new_due_amount'     => 'required|same:confirm_amount',
        ]);

        // dd($request->all());

        $staff_id           = $request->staff_id;
        $bank_id            = $request->bank_id;
        $new_due_amount     = $request->new_due_amount;
        $due_date           = date("Y-m-d", strtotime($request->due_date));
        $remarks            = $request->remarks;
        $on_due_date        = $due_date . " " . date("H:i:s");

        DB::beginTransaction(); 
        try {

            $staff_info           = User::find($staff_id);

            $bank_infos                             = Bank::find($bank_id);
            if ($bank_infos->bank_balance < $new_due_amount) {

                $data = [
                    'status' => 'invalid_due',
                    'message' => 'Bank amount bigger then new due amount',
                ];
                return  response()->json($data);
            }


            # staff
            $staff_ledger                        = new StaffLedger();
            $staff_ledger->user_id               = Auth::user()->id;
            $staff_ledger->staff_id              = $staff_id;
            $staff_ledger->debit                 = $new_due_amount;
            $staff_ledger->remarks               = $remarks;
            $staff_ledger->type                  = 5;
            $staff_ledger->transaction_date      = $due_date;
            $staff_ledger->on_transaction_date   = $on_due_date;
            $staff_ledger->save();

            $staff_info->balance = $staff_info->balance + $new_due_amount;
            $staff_info->save();


            # BANK TRANSACTION DATA
            $transaction_data                        = new BankTransaction();
            $transaction_data['user_id']             = Auth::id();
            $transaction_data['bank_id']             = $bank_id;
            $transaction_data['type']                = 50;
            $transaction_data['purpose']             = "Staff Due Add";
            // $transaction_data['tranaction_note']  = $referance_no;
            $transaction_data['credit']              = $new_due_amount;
            $transaction_data['transaction_date']    = $due_date;
            $transaction_data['on_transaction_date'] = $on_due_date;
            $transaction_data->save();


            $staff_ledger->transactionables()->save($transaction_data);

            $bank_infos->bank_balance    = $bank_infos->bank_balance - $new_due_amount;
            $bank_infos->save();


            DB::commit();
            $data = [
                'status' => 'success',
                'message' => 'Collection Successfully Completed',
            ];

            return  response()->json($data);
        } catch (Exception $e) {
            DB::rollBack(); 
            return response()->json([
                'status'    => 'failed_save',
                'message'   => 'Failed to save data.',
                'error'     => $e->getMessage()
            ], 500);
        }
    }



    public function destroy($id)
    {
        $info           = StaffLedger::find($id);
        $payable_amount = $info->due_amount;

        $staff_due_info          = User::where('id', $info->staff_id)->where('type', 'user')->first();
        if ($staff_due_info->due_amount < $payable_amount) {
            return back()->with('failed', 'Sorry! Delete amount bigger then due amount.');
        }

        $due_amount_is           = $staff_due_info->due_amount - $payable_amount;
        $staff_due               = Admin::find($staff_due_info->id);
        $staff_due->due_amount   = $due_amount_is;
        $staff_due->save();

        $info->delete();

        return back()->with('failed', 'Thanks! staff due information delete successfully.');
    }
}
