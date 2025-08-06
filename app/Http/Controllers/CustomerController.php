<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\User;
use App\Models\Branch;
use App\Models\Setting;
use App\Models\Customer;
use App\Models\DeleteSale;
use Illuminate\Http\Request;
use App\Models\CustomerLedger;
use App\Models\DeleteCollection;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\Auth;


class CustomerController extends Controller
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
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $result       = Customer::with('added_by', 'branch')->when($this->branch_id > 0, function ($query) {
                return $query->where('branch_id', $this->branch_id);
            })->orderBy('full_name', 'asc')->get();
            return DataTables::of($result)
                ->addIndexColumn()
                ->addColumn('added_by', function ($data) {
                    return $data->added_by ? $data->added_by->name : '';
                })
                ->addColumn('action', function ($data) {

                    $htmlData = '';
                    $htmlData .= '<div class="dropdown">';
                    $htmlData .= '<button class="btn btn-primary btn-floating btn-sm" type="button" data-toggle="dropdown"><i class="ti-more-alt"></i></button>';
                    $htmlData .= '<div class="dropdown-menu dropdown-menu-right">';
                    $htmlData .= '<a class="dropdown-item" href="' . route('customer.show', ['customer' => $data->id]) . '">View</a>';
                    $htmlData .= '<a class="dropdown-item" href="' . route('customer.edit', ['customer' => $data->id]) . '">Edit</a>';
                    $htmlData .= '<a class="dropdown-item tableDelete" href="javascript:void(0)" data-id="' . $data->id . '" title="Delete">Delete</a>';
                    $htmlData .= '</div>';
                    $htmlData .= '</div>';

                    return $htmlData;
                })
                ->rawColumns(['action', 'added_by', 'types'])
                ->make(true);
        }
        return view('customer.index');
    }


    public function create()
    {
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        $areas  = Area::orderBy('created_at', 'desc')->where('status', '1')->get();
        $staffs = User::where('type', 'user')->where('status', '1')->get();
        return view('customer.create', compact('areas', 'staffs', 'all_branch'));
    }


    public function store(Request $request)
    {
        $this->validate($request, [
            'full_name'     => 'required',
            'area_id'       => 'required|exists:areas,id',
            'mobile'        => 'required',
            'staff_id'      => 'required|exists:users,id',
            'branch_id'     => 'required|exists:branches,id',
        ]);

        $due_date               = date("Y-m-d", strtotime($request->closing_date));
        $on_transaction_date    = $due_date . " " . date("H:i:s");
        $info                   = Customer::create([
            'user_id'       => Auth::id(),
            'branch_id'     => $request->branch_id,
            'area_id'       => $request->area_id,
            'staff_id'      => $request->staff_id,
            'full_name'     => $request->full_name,
            'mobile'        => $request->mobile,
            'address'       => $request->address,
            'note'          => $request->note,
            'due_amount'    => $request->previous_due ? (float)$request->previous_due : 0,
        ]);

        # customer
        $ledger_data                        = new CustomerLedger;
        $ledger_data->user_id               = Auth::id();
        $ledger_data->branch_id             = $info->branch_id;
        $ledger_data->customer_id           = $info->id;
        $ledger_data->purpose               = "Opening Due";
        $ledger_data->debit                 = $request->previous_due;
        $ledger_data->type                  = 0;
        $ledger_data->remarks               = $request->remarks;
        $ledger_data->transaction_date      = $due_date;
        $ledger_data->on_transaction_date   = $on_transaction_date;
        $ledger_data->save();

        if ($request->ajax()) {
            $all_customer = Customer::orderBy('full_name', 'asc')->get();
            // Handle AJAX request
            return response()->json(['success' => true, 'customers' => $all_customer, 'customer_id' => $info->id, 'customer_due' => $info->due_amount]);
        } else {
            // Handle regular HTTP request
            return back()->with('success', 'Thanks! Customer Add Successfully Completed.');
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
        $customer_info = Customer::find($id);
        // $customer_ledger = CustomerLedger::orderBy('on_transaction_date', 'asc')->where('customer_id', $id)->get();
        $customer_ledger    = CustomerLedger::orderBy('on_transaction_date', 'asc')->where('customer_id', $id)->get();


        return view('customer.show', compact('customer_info', 'customer_ledger'));
    }

    public function edit(Customer $customer)
    {
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        $areas  = Area::orderBy('created_at', 'desc')->where('status', '1')->get();
        $staffs = User::where('type', 'user')->where('status', '1')->get();
        return view('customer.edit', compact('customer', 'areas', 'staffs', 'all_branch'));
    }

    public function update(Request $request, Customer $customer)
    {
        $this->validate($request, [
            'full_name'     => 'required',
            'mobile'        => 'required',
            'staff_id'      => 'required|exists:users,id',
            'area_id'       => 'required|exists:areas,id',
            'branch_id'     => 'required|exists:branches,id',
        ]);

        // Get all input data
        $input = $request->all();
        $customer->update($input);
        return redirect()->route('customer.index')->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $check_customer     = CustomerLedger::where('customer_id', $id)->whereNotIn('type', [0])->count();
        if ($check_customer > 0) {
            return response()->json(['status' => 'failed', 'message' => 'This customer has transaction records, it cannot be deleted.']);
        }

        $sale_return_check = DeleteSale::where('customer_id', $id)->count();
        if ($sale_return_check > 0) {
            return response()->json(['status' => 'failed', 'message' => 'This customer has sale/delete records, it cannot be deleted.']);
        }

        $sale_collection_check = DeleteCollection::where('customer_id', $id)->count();
        if ($sale_collection_check > 0) {
            return response()->json(['status' => 'failed', 'message' => 'This customer has collection delete records, it cannot be deleted.']);
        }

        CustomerLedger::where('customer_id', $id)->delete();
        $customer = Customer::find($id);
        $customer->delete();

        return response()->json(['status' => 'success', 'message' => 'Customer deleted successfully.']);
    }

    public function printcustomerfullledger($id)
    {
        $customer_info      = Customer::find($id);
        $setting            = Setting::first();
        $customer_ledger    = CustomerLedger::orderBy('on_transaction_date', 'asc')->where('customer_id', $id)->get();

        return view('customer.printcustomerfullledger', compact('customer_info', 'customer_ledger', 'setting'));
    }

    public function customerimport()
    {
        return view('customer.import');
    }

    public function customerimportstore(Request $request)
    {

        // Validate the uploaded file
        $request->validate([
            'file' => 'required',
        ]);

        // Handle the uploaded file
        $file       = $request->file('file');
        $filePath   = $file->getRealPath();

        // Open the file and read its contents
        if (($handle = fopen($filePath, 'r')) !== false) {
            $i = 1;
            while (($row = fgetcsv($handle, 0, ',', '"')) !== false) {



                // Map header with data
                $data = $row;

                $due_date               = '2025-01-03';
                $on_transaction_date    = $due_date . " " . date("H:i:s");

                $info = Customer::create([
                    'user_id'       => 2,
                    'full_name'     => $data[0],
                    'mobile'        => '0' . $data[3],
                    'address'       => $data[1],
                    'previous_due'  => $data[2],
                    'due_amount'    => $data[2],
                    'due_date'      => $due_date,
                    'type'          => 1,
                ]);


                $check_Count = CustomerLedger::where('customer_id', $info->id)->count();
                if ($check_Count == 0) {
                    $ledger_data        = new CustomerLedger;
                    $ledger_data->user_id = 2;
                    $ledger_data->customer_id = $info->id;
                    $ledger_data->purpose = "Opening Due";
                    $ledger_data->debit = isset($data[2]) && $data[2] ? (float)$data[2] : 0;
                    $ledger_data->type = 0;
                    $ledger_data->transaction_date = $due_date;
                    $ledger_data->on_transaction_date = $on_transaction_date;
                    $ledger_data->save();
                }
            }
            fclose($handle);
        }
        echo 'Import Completed Successfully';
    }
}
