<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use DB;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branches = Branch::all();
        return view('branch.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $branch_info = Branch::find($request->id);
        if ($branch_info->status == 'Active') {
            $branch_info->status = 'In Active';
        } else {
            $branch_info->status = 'Active';
        }
        $branch_info->save();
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
            'name'       => 'required|unique:branches',
            'address'    => 'required',
            'contact_number'    => 'required',
        ]);

        DB::beginTransaction();
        try {
            Branch::create($request->all());
            DB::commit();
            return response()->json([
                'success' => true,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'error' => 'Invalid',
                'error_message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function show(Branch $branch)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function edit(Branch $branch)
    {
        return response()->json($branch);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Branch $branch)
    {
        // Validate the request data
        $this->validate($request, [
            'name'       => 'required|unique:branches,name,' . $branch->id,
            'address'    => 'required',
            'contact_number'    => 'required',
        ]);


        DB::beginTransaction();
        try {
            // Update the existing branch record
            $branch->update($request->all());
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Branch updated successfully.',
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'An error occurred while updating the branch.',
                'error_message' => $th->getMessage(),
            ]);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function destroy(Branch $branch) {}
}
