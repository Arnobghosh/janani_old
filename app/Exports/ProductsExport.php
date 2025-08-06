<?php
namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::with(['company', 'category', 'unit', 'stock'])
            ->get()
            ->map(function ($product) {
                return [
                    'Company'           => $product->company ? $product->company->company_name : '',
                    'Category'          => $product->category ? $product->category->category_name : '',
                    'Unit'              => $product->unit ? $product->unit->unit_name : '',
                    'Name'              => $product->product_name,
                    'Box Size'          => $product->box_size,
                    'Purchase'          => $product->purchase_price,
                    'Sale'              => $product->sale_price,
                    'Retail'            => $product->retail_price,
                    'Stock'             => $product->stock ? $product->stock->available_stock : 0,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'company_name',
            'category_name',
            'unit_name',
            'product_name',
            'box_size',
            'purchase_price',
            'sale_price',
            'retail_price',
            'opening_stock',
        ];
    }
}
