<?php

namespace App\Imports;

use App\Models\Company;
use App\Models\Category;
use App\Models\OpeningStock;
use App\Models\Unit;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Log;

class ProductImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {

        $company    = Company::firstOrCreate(['company_name' => ucfirst($row['company_name']), 'status' => 1]);
        $category   = Category::firstOrCreate(['category_name' => ucfirst($row['category_name']), 'status' => 1]);
        $unit       = Unit::firstOrCreate(['unit_name' => ucfirst($row['unit_name']), 'status' => 1, 'user_id' => 2]);

        $latestProduct  = Product::latest('id')->first();
        $nextId         = $latestProduct ? $latestProduct->id + 1 : 1;
        $productCode    = str_pad($nextId, 4, '1', STR_PAD_LEFT);

        $product = Product::create([
            'user_id' => 2,
            'company_id' => $company->id,
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'product_name' => ucfirst($row['product_name']),
            'product_code' => $productCode,
            'box_size' => $row['box_size'],
            'purchase_price' => $row['purchase_price'],
            'sale_price' => $row['sale_price'],
            'retail_price' => $row['retail_price'],
            'status' => 1,
        ]);

        if (isset($row['opening_stock'])) {

            $stock_data                         = new OpeningStock;
            $stock_data->user_id                = Auth::id();
            $stock_data->invoice                = 'OPSTOCK-' . time();
            $stock_data->product_id             = $product->id;
            $stock_data->box_quantity           = 0;
            $stock_data->purchase_price         = $row['purchase_price'];
            $stock_data->quantity               = $row['opening_stock'];
            $stock_data->total_purhcase_price   = $row['opening_stock'] * $row['purchase_price'];
            $stock_data->stock_date             = date("Y-m-d");
            $stock_data->remarks                = "Product Imported";
            $stock_data->save();

            $stock_data->productLedgers()->create([
                'user_id'               => Auth::user()->id,
                'purpose'               => "Opening Stock",
                'product_id'            => $product->id,
                'out'                   => "0",
                'in'                    => $row['opening_stock'],
                'transaction_date'      => date("Y-m-d"),
                'on_transaction_date'   => date('Y-m-d H:i:s')
            ]);

            Stock::create([
                'product_id' => $product->id,
                'purchase_price' => $row['purchase_price'],
                'sale_price' => $row['sale_price'],
                'available_stock' => $row['opening_stock'],
            ]);
        }

        return $product;
    }
}
