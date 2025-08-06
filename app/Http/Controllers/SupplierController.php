<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Setting;
use App\Models\Supplier;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\SupplierLedger;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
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
        $data = Supplier::with('branch','added_by')->when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->orderBy('supplier_name', 'asc')->get();

        return view('supplier.index', compact('data'));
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
        return view('supplier.create',compact('all_branch'));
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
            'supplier_name'     => 'required',
            'branch_id'         => 'required',
            'contact_number'    => 'required|unique:suppliers',
            'previous_due'      => 'required',
            'closing_date'      => 'required',
            'logo'              => 'mimes:jpeg,jpg,png,webp',
        ]);

        $time = date("H:i:s");

        $inputs                 = $request->all();
        $inputs['closing_date'] = date("Y-m-d", strtotime($request->closing_date));
        $inputs['user_id']      = Auth::id();
        $inputs['due_amount']   = $request->previous_due;

        if($request->logo){
            $imageName      = Str::slug($request->supplier_name).'-'.time().$request->logo->extension();
            $request->logo->move(public_path('images/supplier/'), $imageName);
            $inputs['logo'] = $imageName;
        }
        $info = Supplier::create($inputs);

        $ledger_data                        = new SupplierLedger;
        $ledger_data->user_id               = Auth::id();
        $ledger_data->branch_id             = $info->branch_id;
        $ledger_data->supplier_id           = $info->id;
        $ledger_data->credit                = $request->previous_due;
        $ledger_data->type                  = 0;
        $ledger_data->remarks               = $request->remarks;
        $ledger_data->purpose               = "Previous Due";
        $ledger_data->transaction_date      = date("Y-m-d", strtotime($request->closing_date));
        $ledger_data->on_transaction_date   = date("Y-m-d", strtotime($request->closing_date))." ".$time;
        $ledger_data->save();

        return back()->with('success', 'Thanks! Supplier Add Successfully.');
    }
    

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show(Supplier $supplier)
    {
        $supplier_ledger = SupplierLedger::with('payment', 'purchase')->where('supplier_id', $supplier->id)->orderBy('on_transaction_date', 'asc')->get();

        return view('supplier.show', compact('supplier_ledger', 'supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'supplier_name'     => 'required',
            'branch_id'         => 'required',
            'contact_number'    => 'required|unique:suppliers,contact_number,'.$id,
            'logo'              => 'mimes:jpeg,jpg,png,webp',
        ]);

        $suplier_data           = Supplier::find($id);

        $inputs                 = $request->all();
        $inputs['user_id']      = Auth::id();
        if($request->logo){

            if($suplier_data->logo){
                $image_link = "public/images/supplier/".$suplier_data->logo;
                if (file_exists($image_link)) {
                    unlink($image_link);
                }
            }

            $imageName      = Str::slug($request->supplier_name).'-'.time().'.'.$request->logo->extension();
            $request->logo->move(public_path('images/supplier/'), $imageName);
            $inputs['logo'] = $imageName;
        }
        $suplier_data->update($inputs);

        return redirect()->route('supplier.index')->with('success', 'Thanks! Supplier Update Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function destroy(Supplier $supplier)
    {

        $check_count = SupplierLedger::where('supplier_id', $supplier->id)->whereNotIn('type', [0])->count();
        if($check_count > 0){
            return redirect()->route('supplier.index')->with('failed', 'Sorry! Supplier Already Has Transaction');
        }

        if($supplier->logo){
            $image_link = "public/images/supplier/".$supplier->logo;
            if (file_exists($image_link)) {
                unlink($image_link);
            }
        }

        $supplier->delete();

        return redirect()->route('supplier.index')->with('success', 'Thanks! Supplier Delete Successfully.');
    }

    public function printsupplierledger($id)
    {
        $supplier_ledger = SupplierLedger::with('payment', 'purchase')->where('supplier_id', $id)->orderBy('on_transaction_date', 'asc')->get();
        $supplier        = Supplier::find($id); 
        $setting         = Setting::first();

        return view('supplier.printsupplierledger', compact('supplier_ledger', 'supplier', 'setting'));
    }

}
