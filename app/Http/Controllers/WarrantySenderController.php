<?php

namespace App\Http\Controllers;

use App\Models\WarrantySender;
use Illuminate\Http\Request;

class WarrantySenderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = WarrantySender::orderBy('name', 'asc')->get();
        return view('warranty_sender.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
            'name' => 'required',
            'mobile' => 'required|unique:warranty_senders',
        ]);

        $inputs = $request->all();
        WarrantySender::create($inputs);

        $data = [
            'status' => 'success',
            'message' => 'Warranty Sender was successfully created'
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\WarrantySender  $warrantySender
     * @return \Illuminate\Http\Response
     */
    public function show(WarrantySender $warrantySender)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\WarrantySender  $warrantySender
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $warrantySender  = WarrantySender::find($id);
        return response()->json($warrantySender);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\WarrantySender  $warrantySender
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $warrantySender = WarrantySender::find($id);
        $this->validate($request, [
            'name'   =>'required',
            'mobile' =>'required|unique:warranty_senders,mobile,'. $warrantySender->id,
        ]);

        $inputs         = $request->only('name', 'mobile');
        $warrantySender->update($inputs);

        $data = [
           'status' =>'success'
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\WarrantySender  $warrantySender
     * @return \Illuminate\Http\Response
     */
    public function destroy(WarrantySender $warrantySender)
    {
        //
    }
}
