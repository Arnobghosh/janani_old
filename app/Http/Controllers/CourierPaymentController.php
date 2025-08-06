<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Request;
use App\Models\CourierPayment;
use App\Models\CourierService;
use App\Models\BankTransaction;
use App\Models\Bank;
use App\Models\Pettycash;
use App\Models\Cashbook;
use DB;

class CourierPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('courier.index');
    }

    public function courierpaymentdata()
    {
        $posts = CourierPayment::with(['courier', 'bank', 'added_by'])->where('type', 2)->get();

        $this->i    = 1;
        return DataTables::of($posts)
            ->addColumn('id', function ($data) {
                return $this->i++;
            })
            ->addColumn('payment_type', function ($data) {
                if($data->bank_id){
                    $payment_type  = $data->bank->bank_name;
                }else{
                    $payment_type  = "Cash";
                }

                return $payment_type;
            })
            ->addColumn('action', function ($data) {
                $htmlData = '';
                $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
                return $htmlData;
            })
            ->rawColumns(['action', 'payment_type'])
            ->toJson();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $all_bank       = Bank::get();
        $all_courier    = CourierService::get();

        return view('courier.create', compact('all_courier', 'all_bank'));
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
            'courier_id'        => 'required',
            'payment_amount'    => 'required',
            'payment_date'      => 'required',
        ]);


        DB::beginTransaction();
        try {
            $courier_id     = $request->courier_id;
            $bank_id        = $request->bank_id;
            $payment_amount = $request->payment_amount;
            $payment_date   = date("Y-m-d", strtotime($request->payment_date));
            $on_payment_date = $payment_date." ".date('H:i:s');
            $remarks         = $request->remarks;

            $courier_info    = CourierService::find($courier_id);

            if ($courier_info->balance < $payment_amount) {

                $data = [
                    'status' => 'invalid_due',
                    'message' => 'Payment amount bigger then due amount',
                ];

                return  response()->json($data);
            }

            # CHECK BALANCE
            if($bank_id != ""){
                $bank_info = Bank::find($bank_id);
                if($bank_info->bank_balance < $payment_amount){
                    $data = [
                        'status' => 'invalid_bank_balance',
                        'message' => 'Your bank account does not have enough balance.',
                    ];

                    return  response()->json($data);
                }
            }else{
                $pettycash_info                     = Pettycash::first();
                $pettycash_data                     = Pettycash::find($pettycash_info->id);
                if($pettycash_data->pettycash_balance < $payment_amount){
                    $data = [
                        'status' => 'invalid_bank_balance',
                        'message' => "You don't have enough money in your balance.",
                    ];

                    return  response()->json($data);
                }
            }

            if ($bank_id != "") {

                $bank_info = Bank::find($bank_id);

                if ($payment_amount > 0) {
                    # CASHBOOK
                    $cashbook_data                          = new Cashbook;
                    $cashbook_data['user_id']               = Auth::id();
                    $cashbook_data['bank_id']               = $bank_info->id;
                    $cashbook_data['purpose']               = "Courier Payment : " . $bank_info->bank_name . " " . $bank_info->account_number;
                    $cashbook_data['bank_debit']            = 0;
                    $cashbook_data['bank_credit']           = $payment_amount;
                    $cashbook_data['type']                  = 88;
                    $cashbook_data['transaction_date']      = $payment_date;
                    $cashbook_data['on_transaction_date']   = $on_payment_date;
                    $cashbook_data->save();

                    # BANK TRANSACTION DATA
                    $transaction_data                           = new BankTransaction;
                    $transaction_data['user_id']                = Auth::id();
                    $transaction_data['bank_id']                = $bank_info->id;
                    $transaction_data['type']                   = 88;
                    $transaction_data['purpose']                = "Courier Payment";
                    $transaction_data['credit']                 = $payment_amount;
                    $transaction_data['transaction_date']       = $payment_date;
                    $transaction_data['on_transaction_date']    = $on_payment_date;
                    $transaction_data['cashbook_id']            = $cashbook_data->id;
                    $transaction_data->save();

                    $cashbook_id            = $cashbook_data->id;
                    $bank_transaction_id    = $transaction_data->id;

                    $bank_info->bank_balance    = $bank_info->bank_balance - $payment_amount;
                    $bank_info->save();
                } else {
                    $cashbook_id            = 0;
                    $bank_transaction_id    = 0;
                }
            } else {
                if ($payment_amount > 0) {
                    # CASHBOOK
                    $cashbook_data                          = new Cashbook;
                    $cashbook_data['user_id']               = Auth::id();
                    $cashbook_data['bank_id']               = 0;
                    $cashbook_data['purpose']               = "Courier Payment ";
                    $cashbook_data['credit']                = $payment_amount;
                    $cashbook_data['type']                  = 88;
                    $cashbook_data['transaction_date']      = $payment_date;
                    $cashbook_data['on_transaction_date']   = $on_payment_date;
                    $cashbook_data->save();

                    $cashbook_id                        = $cashbook_data->id;
                    $pettycash_info                     = Pettycash::first();
                    $pettycash_data                     = Pettycash::find($pettycash_info->id);
                    $pettycash_data->pettycash_balance  = $pettycash_info->pettycash_balance - $payment_amount;
                    $pettycash_data->save();
                }else{
                    $cashbook_id            = 0;
                }

                $bank_transaction_id    = 0;
                $bank_id                = 0;
            }

            $payment_data                       = new CourierPayment;
            $payment_data->added_id             = Auth::id();
            $payment_data->courier_id           = $courier_id;
            $payment_data->bank_id              = $bank_id;
            $payment_data->bank_transaction_id  = $bank_transaction_id;
            $payment_data->payable_amount       = 0;
            $payment_data->payment_amonut       = $payment_amount;
            $payment_data->remarks              = $remarks;
            $payment_data->cashbook_id          = $cashbook_id;
            $payment_data->type                 = 2;
            $payment_data->payment_date         = $on_payment_date;
            $payment_data->save();

            # COURER DUE ADJUST
            $courier_info->balance = $courier_info->balance - $payment_amount;
            $courier_info->save();

            DB::commit();

            $data = [
                'status' => 'success',
                'message' => 'Payment Successfully Completed',
            ];

            return  response()->json($data);

        } catch (\Exception $e) {
            //throw $th;
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $payment_info           = CourierPayment::find($id);
        $bank_id                = $payment_info->bank_id;
        $bank_transaction_id    = $payment_info->bank_transaction_id;
        $cashbook_id            = $payment_info->cashbook_id;
        $payment_amount         = $payment_info->payment_amonut;

        $courier_info = CourierService::where('id', $payment_info->courier_id)->first();

        if ($bank_id) {
            $bank_info                  = Bank::find($bank_id);
            $bank_info->bank_balance    = $bank_info->bank_balance + $payment_amount;
            $bank_info->save();

            BankTransaction::where('id', $bank_transaction_id)->delete();

        } else {
            $pettycash_info                     = Pettycash::first();
            $pettycash_data                     = Pettycash::find($pettycash_info->id);
            $pettycash_data->pettycash_balance  = $pettycash_info->pettycash_balance + $payment_amount;
            $pettycash_data->save();
        }

        $courier_info->balance = $courier_info->balance + $payment_amount;
        $courier_info->save();

        Cashbook::where('id', $cashbook_id)->delete();
        $payment_info->delete();

        $data = [
            'status' => 'success',
            'message' => 'Payment Delete Successfully Completed',
        ];

        return  response()->json($data);
    }
}
