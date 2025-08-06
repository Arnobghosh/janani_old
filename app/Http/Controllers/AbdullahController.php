<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Sale;
use App\Models\User;
use App\Models\Company;
use App\Models\Product;
use App\Models\SaleProduct;
use Illuminate\Http\Request;

class AbdullahController extends Controller
{
    public function saleEdit(Request $request , $id){
        $sale_id   = $id;
        $sale_info = Sale::with('sale_product')->findOrFail($sale_id);

        if (!$sale_info) {
            return abort(404, 'Sale not found');
        }
        // Get sale products
        $sale_product   = SaleProduct::where('sale_id', $sale_info->id)->pluck('product_id')->toArray();
        $other_product  = Product::whereHas('stock', function ($e) {
            $e->where('available_stock', '>', 0);
        })->whereNotIn('id', $sale_product)
            ->get();


        $all_area       = Area::where('status', 1)->orderBy('name', 'asc')->get(['id', 'name']);
        $all_staff      = User::where('status', 1)->orderBy('name', 'asc')->get(['id', 'name']);
        $all_company    = Company::where('status', 1)->orderBy('company_name', 'asc')->get();
        return view('abdullah.sale_edit', compact('sale_info', 'other_product', 'all_area', 'all_staff', 'all_company', 'sale_product'));
    }
}
