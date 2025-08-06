<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\Bank;
use App\Models\User;
use App\Models\Staff;
use App\Models\Branch;
use App\Models\Degree;
use App\Models\Salary;
use App\Models\Setting;
use App\Models\StaffLedger;
use App\Models\StaffSalary;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\BankTransaction;
use App\Models\StaffCollection;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\DeleteStaffCollection;
use Yajra\DataTables\Facades\DataTables;

class StaffController extends Controller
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
        $data = User::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->get();
        return view('staff.index', compact('data'));
    }

    public function create()
    {
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        $degrees = Degree::where('status', '1')->get();
        return view('staff.create', compact('degrees', 'all_branch'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string',
            'number'             => 'required',
            'branch_id'          => 'required',
            'present_address'    => 'required|string',
            'degree_id'          => 'required|string',
            'salary_amount'      => 'required|numeric',
            'join_date'          => 'required|date',
            'status'             => 'required',
            'img'                => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nid_file'           => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // Handle file uploads
            $imgPath = null;
            $nidFilePath = null;

            if ($request->hasFile('img')) {
                $imgPath = time() . '_img.' . $request->img->extension();
                $request->img->move(public_path('image/staff'), $imgPath);
            }

            if ($request->hasFile('nid_file')) {
                $nidFilePath = time() . '_nid.' . $request->nid_file->extension();
                $request->nid_file->move(public_path('image/nid-file'), $nidFilePath);
            }

            // Prepare join_date
            $joinDate = date('Y-m-d', strtotime($request->join_date));

            // Create staff
            $staffCreate = User::create([
                'name'               => $request->name,
                'branch_id'          => $request->branch_id,
                'degree_id'          => $request->degree_id,
                'number'             => $request->number,
                'email'              => $request->email,
                'present_address'    => $request->present_address,
                'permanent_address'  => $request->permanent_address,
                'father_name'        => $request->father_name,
                'mother_name'        => $request->mother_name,
                'nid'                => $request->nid,
                'contact_name'       => $request->contact_name,
                'contact_number'     => $request->contact_number,
                'contact_nid'        => $request->contact_nid,
                'salary_amount'      => $request->salary_amount,
                'join_date'          => $joinDate,
                'status'             => $request->status,
                'note'               => $request->note,
                'type'               => 'user',
                'balance'            => $request->opening_balance ?? 0,
                'img'                => $imgPath,
                'nid_file'           => $nidFilePath,
            ]);

            // Insert into Staff Ledger if there's an opening balance
            if ($request->opening_balance) {
                StaffLedger::create([
                    'user_id'             => Auth::id(),
                    'staff_id'            => $staffCreate->id,
                    'branch_id'            => $staffCreate->branch_id,
                    'debit'               => $request->opening_balance,
                    'remarks'             => $request->note,
                    'transaction_date'    => now()->format('Y-m-d'),
                    'on_transaction_date' => now()->format('Y-m-d H:i:s'),
                ]);
            }

            // Insert initial staff salary
            StaffSalary::create([
                'staff_id'      => $staffCreate->id,
                'branch_id'     => $staffCreate->branch_id,
                'user_id'       => Auth::id(),
                'month'         => date('m', strtotime($joinDate)),
                'year'          => date('Y', strtotime($joinDate)),
                'salary_amount' => $request->salary_amount,
            ]);

            DB::commit();
            return redirect(url('staff'))->with('success', 'Staff created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('failed', 'Something went wrong: ' . $e->getMessage());
        }
    }


    public function edit($id)
    {
        $staff = User::findOrFail($id);
        $degrees = Degree::get();
        return view('staff.edit', compact('staff', 'degrees'));
    }

    public function update(Request $request, $id)
    {
        $staff = User::findOrFail($id);
        $request->validate([
            'name'               => 'required|string',
            'number'             => 'required',
            'branch_id'          => 'required',
            'present_address'    => 'required|string',
            'degree_id'          => 'required|string',
            'nid'                => 'required',
            // 'salary_amount'      => 'required',
            'join_date'          => 'required',
            'status'             => 'required',
            'img'                => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $staffData = $request->all();

        if ($request->hasFile('img')) {
            $previousImage = public_path('image/staff') . '/' . $staff->img;
            if (File::exists($previousImage)) {
                File::delete($previousImage);
            }
            $imageName = time() . '.' . $request->img->getClientOriginalExtension();
            $request->img->move(public_path('image/staff'), $imageName);
            $staffData['img'] = $imageName;
        } else {
            $staffData['img'] = $staff->img;
        }

        if ($request->hasFile('nid_file')) {
            $previousImage = public_path('image/nid-file') . '/' . $staff->nid_file;
            if (File::exists($previousImage)) {
                File::delete($previousImage);
            }
            $imageName = time() . '.' . $request->nid_file->getClientOriginalExtension();
            $request->nid_file->move(public_path('image/nid-file'), $imageName);
            $staffData['nid_file'] = $imageName;
        } else {
            $staffData['nid_file'] = $staff->nid_file;
        }

        $staff->update($staffData);

        return redirect(url('staff'))->with('success', 'Staff updated successfully!');
    }

    public function destroy($id)
    {
        $data             = Staff::findOrFail($id);
        $exists           = Salary::where('staff_id', $data->id)->exists();

        if ($exists) {
            return redirect()->back()->with('failed', 'Staff is already exists in another table , You can not delete it');
        } else {
            $staff_salay = StaffSalary::where('staff_id', $data->id);
            $staff_salay->delete();
            $data->delete();
            return redirect()->back()->with('success', 'Delete Successful!');
        }
    }
    public function details($id)
    {
        $data = User::findOrFail($id);
        return view('staff.details', compact('data'));
    }
    public function ledger($id)
    {
        $staff = User::findOrFail($id);
        $staff_ledger = StaffLedger::with('staff', 'sale', 'collection')->where('staff_id', $id)->orderBy('on_transaction_date', 'asc')->get();


        return view('staff.show', compact('staff_ledger', 'staff'));
    }
    public function printstaffledger($id)
    {
        $staff = User::findOrFail($id);
        $staff_ledger = StaffLedger::with('staff', 'sale', 'collection')->where('staff_id', $id)->orderBy('on_transaction_date', 'asc')->get();
        $setting         = Setting::first();


        return view('staff.print', compact('staff_ledger', 'staff', 'setting'));
    }

    public function staffcollection()
    {
        return view('staffcollection.index');
    }

    public function collectiondata()
    {
        $posts      = StaffCollection::with('added_by', 'staff', 'branch')->when($this->branch_id > 0, function ($query) {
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function staffcollectioncreate()
    {
        $all_customer = User::where('type', 'user')->get();
        $all_bank = Bank::orderBy('bank_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('staffcollection.create', compact('all_customer', 'all_bank', 'all_branch'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function staffcollectionstore(Request $request)
    {
        $this->validate($request, [
            'customer_id' => 'required',
            'branch_id' => 'required',
            'bank_id' => 'required',
            'collection_amount' => 'required',
        ]);

        $customer_id        = $request->customer_id;
        $branch_id            = $request->branch_id;
        $bank_id            = $request->bank_id;
        $collection_amount  = $request->collection_amount;
        $rebate_amount      = $request->rebate_amount ?? 0;
        $collection_date    = date("Y-m-d", strtotime($request->collection_date));
        $remarks            = $request->remarks;
        $on_collection_date = $collection_date . " " . date("H:i:s");

        DB::beginTransaction(); // Start the transaction
        try {

            $customer_info           = User::find($customer_id);
            $total_collection_amount = $collection_amount + $request->rebate_amount;

            // if ($customer_info->due_amount < $total_collection_amount) {

            //     $data = [
            //         'status' => 'invalid_due',
            //         'message' => 'Collection amount bigger then due amount',
            //     ];

            //     return  response()->json($data);
            // }


            $memo_no        = StaffCollection::orderBy('id', 'desc')->first() ? StaffCollection::orderBy('id', 'desc')->first()->memo_no + 1 : 1;

            $data           = new StaffCollection();
            $data->user_id  = Auth::id();
            $data->memo_no  = $memo_no;
            $data->branch_id  = $branch_id;
            $data->staff_id             = $customer_id;
            $data->collection_amount    = $collection_amount;
            $data->rebate_amount        = $rebate_amount;
            $data->remarks              = $remarks;
            $data->collection_date      = $collection_date;
            $data->on_collection_date   = $on_collection_date;
            $data->save();

            $collection_id = $data->id;

            $bank_infos                             = Bank::find($bank_id);
            # BANK TRANSACTION DATA
            $transaction_data                        = new BankTransaction();
            $transaction_data['user_id']             = Auth::id();
            $transaction_data['bank_id']             = $bank_id;
            $transaction_data['branch_id']             = $branch_id;
            $transaction_data['type']                = 55;
            $transaction_data['purpose']             = "Staff Collection";
            // $transaction_data['tranaction_note']     = $referance_no;
            $transaction_data['debit']               = $collection_amount;
            $transaction_data['transaction_date']    = $collection_date;
            $transaction_data['on_transaction_date'] = $on_collection_date;
            $transaction_data->save();


            $data->transactionables()->save($transaction_data);

            $bank_infos->bank_balance    = $bank_infos->bank_balance + $collection_amount;
            $bank_infos->save();

            # customer
            $staff_ledger = new StaffLedger();
            $staff_ledger->user_id = Auth::user()->id;
            $staff_ledger->staff_id = $customer_id;
            $staff_ledger->branch_id = $branch_id;
            $staff_ledger->collection_id  = $collection_id;
            $staff_ledger->credit = $total_collection_amount;
            $staff_ledger->remarks = $remarks;
            $staff_ledger->transaction_date = $collection_date;
            $staff_ledger->on_transaction_date = $on_collection_date . " " . date("H:i:s");
            $staff_ledger->save();

            $customer_info->balance = $customer_info->balance - $total_collection_amount;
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

    public function collectiondestroy($id)
    {
        $collection = StaffCollection::with('transactionables')->where('id', $id)->first();
        $collection_amount      = $collection->collection_amount;
        $rebate_amount          = $collection->rebate_amount;
        $customer_id            = $collection->staff_id;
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

        DeleteStaffCollection::create([
            'delete_id' => Auth::id(),
            'user_id' => $collection->user_id,
            'memo_no' => $collection->memo_no,
            'manual_memo' => $collection->manual_memo,
            'staff_id' => $collection->staff_id,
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

        $customer_info              = User::find($customer_id);
        $customer_info->balance  = $customer_info->balance + $final_due_amount;
        $customer_info->save();

        StaffLedger::where('collection_id', $collection->id)->delete();
        $collection->transactionables()->delete();
        $collection->delete();

        $response_data = [
            'status' => 'success',
            'message' => 'Collection Memo delete successfully Memo is - ' . $collection->memo_no
        ];

        return response()->json($response_data);
    }
}
