<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Campaign;
use App\Models\Medicine;
use Illuminate\Http\Request;
use App\Models\CampaignProduct;
use App\Models\campaignCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class CampaignProductController extends Controller
{
    public $branch_id;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->branch_id = Auth::user()->branch_id;
            return $next($request);
        });
    }
    public function addChampaignProduct($id)
    {
        $campaign_products   = CampaignProduct::with('campaign', 'user', 'product')->where('campaign_id', $id)->get();
        $products            = Product::where('status', 1)->get();
        $customLink          = env('MIAN_URL') . '/public/images/product/';

        $products->transform(function ($item) use ($customLink) {
            // Update the image field by prepending the base URL
            $item->image = $customLink . $item->image;
            return $item;
        });

        $campaign_name       = Campaign::findOrFail($id)->campaign_name;

        $campaign_info = Campaign::where('id', $id)->first();
        return view('campaign.add_product', compact('products', 'campaign_products', 'id', 'campaign_name', 'campaign_info'));
    }
    // public function index()
    // {
    //     $campaign_products   = CampaignProduct::with('campaign', 'user', 'product')->get();
    //     $campaigns           = Campaign::where('status', '1')->get();
    //     $products            = Medicine::get();
    //     return view('pages.campaign-product.index', compact('products', 'campaign_products', 'campaigns'));
    // }


    public function store(Request $request)
    {
        $request->validate([
            'product_id'                => 'required',
            'campaign_id'               => 'required',
            'branch_id'                 => 'required',
            'start_date'                => 'required',
            'end_date'                  => 'required|after:start_date',
            'discount_type'             => 'required|in:amount,free',
            'discount_amount_type'      => 'nullable|in:percentage,flat',
            'discount_percetange'       => 'required|numeric|min:0',
            'user_id'                   => 'required|exists:users,id',
        ]);

        // dd($request->all());
        $campaign_product = $request->all();

        $product_info = Product::findOrFail($request->product_id);
        $sale_price   = $product_info->sale_price;

        $campaign_product = $request->all();
        if ($request->discount_amount_type == "percentage") {
            $discount_percetange = $request->discount_percetange;
            $discount_amount     = $sale_price * $request->discount_percetange / 100;
        } else {
            $discount_amount        = $request->discount_percetange;
            $discount_percetange    = $request->discount_percetange * 100 / $sale_price;
        }

        $serial = 1;
        $column_count = CampaignProduct::orderby('id', 'desc')->where('campaign_id', $request->campaign_id)->count('id');
        if ($column_count > 0) {
            $serial = $column_count + 1;
        }
        $campaign_product['serial']              = $serial;
        $campaign_product['serial']              = $serial;
        $campaign_product['discount_amount']     = $discount_amount;
        $campaign_product['discount_percetange'] = $discount_percetange;

        $discount_product_amount_check = CampaignProduct::where('product_id', $request->product_id)
            ->where('campaign_id', $request->campaign_id)
            ->where('discount_type', $request->discount_type)
            ->where('discount_qty', $request->discount_qty)
            ->first();
        if ($discount_product_amount_check) {
            return back()->with('failed', 'Product already added in this campaign');
        }
        CampaignProduct::create($campaign_product);

        return back()->with('success', 'Campaign added successfully');
    }

    // FOR CHANGE STATUS
    public function create(Request $request)
    {

        $campaign_product_info = CampaignProduct::find($request->id);
        if ($campaign_product_info->status == 1) {
            $campaign_product_info['status'] = 0;
        } else {
            $campaign_product_info['status'] = 1;
        }
        $campaign_product_info->save();
    }

    public function update(Request $request, CampaignProduct $campaign_product)
    {
        $request->validate([
            'product_id'          => 'required|exists:products,id',
            'campaign_id'         => 'required|exists:campaigns,id',
            'start_date'          => 'required|date',
            'end_date'            => 'required|date|after:start_date',
            'discount_type'       => 'required',
            'discount_percetange' => 'required|numeric|min:0',
            'user_id'             => 'required|exists:users,id',
        ]);

        // Fetch the product and calculate discount
        $product = Product::findOrFail($request->product_id);
        $sale_price = $product->sale_price;

        $discount_type = $request->discount_type;
        $input_percentage = $request->discount_percetange;

        if ($discount_type === 'percentage') {
            $discount_amount = $sale_price * $input_percentage / 100;
            $discount_percetange = $input_percentage;
        } else { // flat
            $discount_amount = $input_percentage;
            $discount_percetange = ($sale_price > 0) ? ($input_percentage * 100 / $sale_price) : 0;
        }

        // Optional: Recalculate serial if needed (commented out if not necessary)
        // $serial = CampaignProduct::where('campaign_id', $request->campaign_id)->count() + 1;

        $campaign_product->update([
            'product_id'           => $request->product_id,
            'campaign_id'          => $request->campaign_id,
            'start_date'           => $request->start_date,
            'end_date'             => $request->end_date,
            'discount_type'        => $discount_type,
            'discount_amount'      => $discount_amount,
            'discount_percetange'  => $discount_percetange,
            'user_id'              => $request->user_id,
            // 'serial'            => $serial, // Uncomment if you really want to reassign serial
        ]);

        return back()->with('success', 'Campaign product updated successfully.');
    }


    public function destroy($id)
    {
        $campaign_product = CampaignProduct::find($id);
        $campaign_product->delete();
        return back()->with('success', 'Campaign deleted successfully');
    }

    public function serialCampaignProduct($id)
    {

        $branchId = Branch::where('type', 5)->first()->id;

        $result = DB::table('campaign_products')
            ->join('products', 'campaign_products.product_id', '=', 'products.id')
            ->leftJoin('stocks', 'campaign_products.product_id', '=', 'stocks.product_id') // Assuming the join condition
            ->select(
                'campaign_products.*',
                'products.product_name',
                'products.product_code',
                'products.image',
                'products.ecommerce_status',
                DB::raw("SUM(CASE WHEN stocks.branch_id = {$branchId} THEN stocks.available_stock ELSE 0 END) as total_stock")
            )
            ->where('campaign_products.campaign_id', $id)
            ->where('products.ecommerce_status', 1)
            ->groupBy(
                'campaign_products.id',
                'campaign_products.campaign_id',
                'campaign_products.product_id',
                'campaign_products.serial',
                'products.product_name',
                'products.product_code',
                'products.image',
                'products.ecommerce_status'
            )
            ->orderBy('campaign_products.serial', 'asc')
            ->get();

        $campaign_product   = CampaignProduct::with(['campaign:id,campaign_name', 'product:id,product_name,product_code,image'])->where('campaign_id', $id)->orderby('serial', 'asc')->get();
        $campaign_name      = $campaign_product->first()->campaign->campaign_name ?? 'Campaign';

        return view('pages.campaign.product-serialize', compact('campaign_product', 'campaign_name', 'result'));
    }
    public function updateCamProductSerial(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'category_id' => 'required|array'
        ]);

        $campaign_id = $request->campaign_id;

        // Loop through the submitted category IDs and serial numbers
        foreach ($request->category_id as $index => $categoryId) {
            $serial                 = $index;
            CampaignProduct::where('id', $categoryId)->where('campaign_id', $campaign_id)->update(['serial' => $serial]);
        }

        return back()->with('success', 'Campaign Product Serial numbers updated successfully');
    }
}
