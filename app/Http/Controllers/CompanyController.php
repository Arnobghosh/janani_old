<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use Str;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $result = Company::get();

        return view('product.company.index', compact('result'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('product.company.create');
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
            'company_name' => 'required|unique:companies',
        ]);

        $logo               = $request->logo;
        $input              = $request->all();
        $input['status']    = 1;
        if ($logo) {
            $imageName = Str::slug($request->comapny_name) . "-" . rand(9999999, 1111111) . '.' . $logo->extension();
            $logo->move(public_path('images/company/'), $imageName);
            $input['logo'] = $imageName;
        }
        Company::create($input);

        return back()->with('success', 'Thanks! Company Add Successfully.');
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
        $info = Company::find($id);

        return view('product.company.edit', compact('info'));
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
        $this->validate($request, [
            'company_name' => 'required|unique:companies,company_name,' . $id,
        ]);

        $info = Company::find($id);

        if (!$info) {
            return back()->with('failed', 'Sorry! Comapny Not Found.');
        }

        $input = $request->all();
        $logo = $request->file('logo');

        if ($logo) {
            if ($info->logo) {
                $imagePath = public_path('images/company/' . $info->logo);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $imageName = Str::slug($request->company_name) . "-" . rand(9999999, 1111111) . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('images/company/'), $imageName);
            $input['logo'] = $imageName;
        }

        $info->update($input);

        // Optionally, you might want to redirect the user after the update
        return redirect()->route('company.index')->with('success', 'Company updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Change the status of a company.
     *
     * This method toggles the status of a company between active (status = 1) and inactive (status = 2).
     * It receives a POST request containing the ID of the company to be modified.
     * If the company's current status is active (status = 1), it changes it to inactive (status = 2), and vice versa.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    public function changecompanystatus(Request $request)
    {
        // Retrieve the ID of the company from the request
        $id = $request->id;

        // Find the company by its ID
        $info = Company::find($id);

        // Check the current status of the company and toggle it
        if ($info->status == 1) {
            $info->status = 2; // Set status to inactive
        } else {
            $info->status = 1; // Set status to active
        }

        // Save the updated status to the database
        $info->save();

        // Return a success message
        return "success";
    }
}