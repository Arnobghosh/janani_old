<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Bank;
use App\Models\Color;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Cashbook;
use App\Models\Customer;
use App\Models\Pettycash;
use App\Models\Collection;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use App\Models\CustomerLedger;
use App\Models\Product_serial;
use App\Models\BankTransaction;
use App\Models\DeleteCollection;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class CollectionController extends Controller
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
        return view('collection.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $all_customer = Customer::orderBy('full_name', 'asc')->get();
        $all_bank = Bank::orderBy('bank_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('collection.create', compact('all_customer', 'all_bank', 'all_branch'));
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
            'customer_id' => 'required',
            'branch_id' => 'required',
            'bank_id' => 'required',
            'collection_amount' => 'required',
        ]);

        $customer_id        = $request->customer_id;
        $branch_id        = $request->branch_id;
        $bank_id            = $request->bank_id;
        $collection_amount  = $request->collection_amount;
        $rebate_amount      = $request->rebate_amount ?? 0;
        $collection_date    = date("Y-m-d", strtotime($request->collection_date));
        $remarks            = $request->remarks;
        $on_collection_date = $collection_date . " " . date("H:i:s");

        DB::beginTransaction(); // Start the transaction
        try {

            $customer_info           = Customer::find($customer_id);
            $total_collection_amount = $collection_amount + $request->rebate_amount;

            // if ($customer_info->due_amount < $total_collection_amount) {

            //     $data = [
            //         'status' => 'invalid_due',
            //         'message' => 'Collection amount bigger then due amount',
            //     ];

            //     return  response()->json($data);
            // }


            $memo_no        = Collection::orderBy('id', 'desc')->first() ? Collection::orderBy('id', 'desc')->first()->memo_no + 1 : 1;

            $data           = new Collection();
            $data->user_id  = Auth::id();
            $data->memo_no  = $memo_no;
            $data->branch_id  = $branch_id;
            // $data->manual_memo  = $manual_memo;
            $data->customer_id  = $customer_id;
            $data->collection_amount  = $collection_amount;
            $data->rebate_amount  = $rebate_amount;
            $data->remarks  = $remarks;
            $data->collection_date      = $collection_date;
            $data->on_collection_date  = $on_collection_date;
            $data->save();

            $collection_id = $data->id;

            $bank_infos                             = Bank::find($bank_id);
            # BANK TRANSACTION DATA
            $transaction_data                        = new BankTransaction();
            $transaction_data['user_id']             = Auth::id();
            $transaction_data['bank_id']             = $bank_id;
            $transaction_data['branch_id']           = $branch_id;
            $transaction_data['type']                = 55;
            $transaction_data['purpose']             = "Customer Collection";
            // $transaction_data['tranaction_note']     = $referance_no;
            $transaction_data['debit']               = $collection_amount;
            $transaction_data['transaction_date']    = $collection_date;
            $transaction_data['on_transaction_date'] = $on_collection_date;
            $transaction_data->save();


            $data->transactionables()->save($transaction_data);

            $bank_infos->bank_balance    = $bank_infos->bank_balance + $collection_amount;
            $bank_infos->save();

            # customer
            $staff_ledger = new CustomerLedger();
            $staff_ledger->user_id = Auth::user()->id;
            $staff_ledger->customer_id = $customer_id;
            $staff_ledger->branch_id = $branch_id;
            $staff_ledger->collection_id  = $collection_id;
            $staff_ledger->credit = $total_collection_amount;
            $staff_ledger->remarks = $remarks;
            $staff_ledger->transaction_date = $collection_date;
            $staff_ledger->on_transaction_date = $on_collection_date . " " . date("H:i:s");
            $staff_ledger->save();

            $customer_info->due_amount = $customer_info->due_amount - $total_collection_amount;
            $customer_info->save();

            DB::commit();
            $data = [
                'status' => 'success',
                'message' => 'Collection Successfully Completed',
            ];

            return  response()->json($data);
        } catch (Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of an error
            return response()->json([
                'status'    => 'failed_save',
                'message'   => 'Failed to save data.',
                'error'     => $e->getMessage()
            ], 500);
        }
    }

    public function collectiondata()
    {
        $posts      = Collection::with('added_by', 'customer', 'branch')->when($this->branch_id > 0, function ($query) {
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
     * Display the specified resource.
     *
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function show(Collection $collection)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function edit(Collection $collection)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Collection $collection)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function destroy(Collection $collection)
    {

        $collection_amount      = $collection->collection_amount;
        $rebate_amount          = $collection->rebate_amount;
        $customer_id            = $collection->customer_id;
        $bank_id                = $collection->bank_id;
        $bank_transaction_id    = $collection->bank_transaction_id;
        $cashbook_id            = $collection->cashbook_id;
        $type                   = $collection->type;
        $final_due_amount       = $collection_amount + $rebate_amount;


        $transactions = $collection->transactionables;

        if ($transactions->isNotEmpty()) {
            foreach ($transactions as $transaction) {
                $transaction_info   = BankTransaction::find($transaction->id);
                $bank_info          = Bank::find($transaction_info->bank_id);
                $bank_balance       = $bank_info->bank_balance;
                if ($bank_balance < $transaction->debit) {
                    return $response_data = [
                        'status' => 'not_available_balance',
                        'message' => 'Collection Amount Bigger Then Bank Balnace - ' . $bank_info->bank_name . " - " . $bank_info->account_number,
                    ];
                    return response()->json($response_data);
                }
            }
        }

        DeleteCollection::create([
            'delete_id' => Auth::id(),
            'user_id' => $collection->user_id,
            'memo_no' => $collection->memo_no,
            'manual_memo' => $collection->manual_memo,
            'customer_id' => $collection->customer_id,
            'collection_amount' => $collection->collection_amount,
            'rebate_amount' => $collection->rebate_amount,
            'remarks' => $collection->remarks,
            'collection_date' => $collection->collection_date,
            'on_collection_date' => $collection->on_collection_date,
        ]);

        if ($transactions->isNotEmpty()) {
            foreach ($transactions as $transaction) {
                $transaction_info   = BankTransaction::find($transaction->id);
                $bank_info          = Bank::find($transaction_info->bank_id);
                $bank_info->bank_balance  -= $transaction->debit;
                $bank_info->save();
            }
        }

        $customer_info              = Customer::find($customer_id);
        $customer_info->due_amount  = $customer_info->due_amount + $final_due_amount;
        $customer_info->save();

        CustomerLedger::where('collection_id', $collection->id)->delete();
        $collection->transactionables()->delete();
        $collection->delete();

        $response_data = [
            'status' => 'success',
            'message' => 'Collection Memo delete successfully Memo is - ' . $collection->memo_no
        ];

        return response()->json($response_data);
    }


    public function collection_adjust()
    {
        $cashbook_data  = Cashbook::where('type', 4)->get();
        foreach ($cashbook_data as $key => $value) {
            if ($value->bank_id == 0) {
                $bank_debit             = $value->bank_debit;
                $cashbook               = Cashbook::find($value->id);
                $cashbook->debit        =  $bank_debit;
                $cashbook->bank_debit   = 0;
                $cashbook->save();
            }
        }

        echo "success";
    }
}
