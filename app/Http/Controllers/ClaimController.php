<?php

namespace App\Http\Controllers;

use Session;
use Exception;
use Carbon\Carbon;
use App\Models\Claim;
use App\Models\Supplier;
use App\Models\Manufacturer;
use Illuminate\Http\Request;
use App\Models\SupplierLedger;
use App\Models\ManufacturerDue;
use App\Models\ManufacturerLedger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ClaimController extends Controller
{

    public function index()
    {
        $data = Claim::with('supplier')->get();

        return view('claim.index', compact('data'));
    }

    public function create()
    {
        $all_company = Supplier::get();
        return view('claim.create', compact('all_company'));
    }

    public function show($id){
        $claim = Claim::with('manuLedger', 'supplier')->findOrFail($id);
        return view('claim.show', compact('claim'));

    }
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'manufacturer_id'   => 'required',
            'claim_amount'      => 'required',
            'status'            => 'required',
            'adjusted_date'     => 'required|date',
            'claim_details'     => 'required',
        ]);


        $another_count = Claim::count();
        if ($another_count > 0) {
            $invoice_info   = Claim::orderBy('id', 'desc')->first();
            $payment_number = $invoice_info->claim_number + 1;
        } else {
            $payment_number = 1;
        }



        // dd($request->all());
        $added_id                    = Auth::id();
        $inputs                      = $request->all();
        $inputs['user_id']           = $added_id;
        $inputs['claim_number']      = $payment_number;
        $manufucture                 = Supplier::where('id', $inputs['manufacturer_id'])->first();

        $image_full_name = null;

        if ($request->hasFile('invoice')) {
            $image          = $request->file('invoice');
            $image_name     = time() . '.' . $image->getClientOriginalExtension();
            $image_path     = $image->move('public/images/claim', $image_name);

            if ($image_path) {
                $image_full_name = $image_name;
            }
        }

        $inputs['invoice']      = $image_full_name;

        Claim::create($inputs);

        return back()->with('success', 'Thanks! Claim created successfully');
    }

    public function edit(Claim $claim)
    { 
        $all_company = Supplier::get();
        return view('claim.edit', compact('claim', 'all_company'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'manufacturer_id'   => 'required',
            'claim_amount'      => 'required',
            'adjusted_amount'   => 'required',
            'status'            => 'required',
            'adjusted_date'     => 'required|date',
            'claim_details'     => 'required',
        ]);

        // dd($request->all());
        $claim              = Claim::findOrFail($id);
        $added_id           = Auth::user()->id;
        $claim_amount       = $request->claim_amount;
        $adjusted_amount    = $request->adjusted_amount;
        $inputs             = $request->all();
        $inputs['user_id']  = $added_id;

        
        $manufacturer       = Supplier::where('id', $inputs['manufacturer_id'])->first();
        
        
        // dd($claim_amount, $adjusted_amount);
        if ($claim_amount < $adjusted_amount) {
            return back()->with('failed', 'Claim Adjust amount is greater than due amount');
        }
        if ($inputs['status'] == '1') {
            if ($manufacturer) {

                if($adjusted_amount < 0 ){
                    return back()->with('failed', 'Claim Adjust amount is should be bigger than 0');
                }
                $manuDue          = Supplier::where('id', $inputs['manufacturer_id'])->first();
                // $amountDifference = $inputs['claim_amount'] - $claim->claim_amount;


                $manuDue->due_amount = $manuDue->due_amount - $adjusted_amount;
                $manuDue->save();

                $supplier_ledger                         = new SupplierLedger;
                $supplier_ledger->user_id                = Auth::id();
                $supplier_ledger->supplier_id            = $manuDue->id;
                $supplier_ledger->debit                  = $adjusted_amount;
                $supplier_ledger->type                   = 2;
                $supplier_ledger->remarks                = $request->remark;
                $supplier_ledger->purpose                =  "Claim : " . $manufacturer->supplier_name;
                $supplier_ledger->transaction_date       = $request->adjusted_date;
                $supplier_ledger->on_transaction_date    = $request->adjusted_date . " " . date("H:i:s");
                $supplier_ledger->save();
                $claim->transactionables()->save($supplier_ledger);
            }
        }
        if ($request->hasFile('invoice')) {
            $file = $request->file('invoice');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/claim'), $filename);

            // Optionally delete old file
            if ($claim->invoice && file_exists(public_path('images/claim/' . $claim->invoice))) {
                unlink(public_path('images/claim/' . $claim->invoice));
            }
        }
        else {
            $filename = $claim->invoice;
        }
        $inputs['invoice']   = $filename;

        $claim->update($inputs);

        return back()->with('success', 'Claim updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Claim  $claim
     * @return \Illuminate\Http\Response
     */
    public function destroy(Claim $claim)
    {
        $manufacturer = Supplier::find($claim->manufacturer_id);

        if($claim->status == 1){
            return back()->with('failed', 'Claim Not deletable');
        }

        if (!$manufacturer) {
            return back()->with('failed', 'Manufacturer not found.');
        }

        $manuDue = ManufacturerDue::where('manufacturer_id', $claim->manufacturer_id)->first();

        // If the claim was adjusted, revert the due amount
        if ($claim->status == '1' && $manuDue) {
            $manuDue->due_amount += $claim->claim_amount;
            $manuDue->save();
        }

        ManufacturerLedger::where('claim_id', $claim->id)->delete();
        $claim->delete();

        return back()->with('success', 'Claim deleted successfully.');
    }
}
