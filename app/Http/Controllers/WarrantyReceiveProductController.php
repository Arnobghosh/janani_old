<?php

namespace App\Http\Controllers;

use App\Models\WarrantyReceiveProduct;
use App\Models\WarrantySender;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;

class WarrantyReceiveProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $all_customer = Customer::orderBy('full_name', 'asc')->get();
        $all_sender = WarrantySender::orderBy('name', 'asc')->get();
        $all_product = Product::orderBy('product_name', 'asc')->get();

        return view('warranty.create', compact('all_customer', 'all_sender', 'all_product'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\WarrantyReceiveProduct  $warrantyReceiveProduct
     * @return \Illuminate\Http\Response
     */
    public function show(WarrantyReceiveProduct $warrantyReceiveProduct)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\WarrantyReceiveProduct  $warrantyReceiveProduct
     * @return \Illuminate\Http\Response
     */
    public function edit(WarrantyReceiveProduct $warrantyReceiveProduct)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\WarrantyReceiveProduct  $warrantyReceiveProduct
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, WarrantyReceiveProduct $warrantyReceiveProduct)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\WarrantyReceiveProduct  $warrantyReceiveProduct
     * @return \Illuminate\Http\Response
     */
    public function destroy(WarrantyReceiveProduct $warrantyReceiveProduct)
    {
        //
    }
}
