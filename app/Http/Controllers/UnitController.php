<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Unit::orderBy('id', 'desc')->get();

        return view('product.unit.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id     = $request->id;
        $info   = Unit::find($id);

        if ($info->status == 1) {
            $info->status = 2;
        } else {
            $info->status = 1;
        }
        $info->save();

        return "success";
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
            'unit_name'     => 'required|unique:units',
        ]);

        $input              = $request->all();
        $input['status']    = 1;
        $input['user_id']   = Auth::id();
        Unit::create($input);

        return "success";
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function show(Unit $unit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function edit(Unit $unit)
    {
        return response()->json($unit, 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'unit_name'     => 'required|unique:units,unit_name,' . $id,
        ]);

        $data               = Unit::find($id);
        $data->unit_name    = $request->unit_name;
        $data->save();

        return "success";
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function destroy(Unit $unit)
    {
        if (!$unit) {
            return redirect()->route('unit.index')->with('failed', 'Unit not found.');
        }

        if ($unit->product()->exists()) {
            return redirect()->route('unit.index')->with('failed', 'Cannot delete unit because it has associated product.');
        }
        $unit->delete();
        return redirect()->route('unit.index')->with('success', 'Unit deleted successfully.');
    }
}
