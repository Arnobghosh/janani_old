<?php

namespace App\Http\Controllers;

use App\Models\Cashbook;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Pettycash;
use App\Models\Stock;
use App\Models\Setting;
use App\Models\Bank;
use App\Models\CustomerLedger;
use App\Models\InvestorLedger;
use App\Models\ColorStock;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleProduct;
use App\Models\Product_serial;
use App\Models\OpeningStock;
use App\Models\SaleReturnProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use DB;
use URL;

class PettycashController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pettycash.create');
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
            'pettycash_balance' => 'required',
            'opening_date' => 'required',
        ]);

        $check_count = Pettycash::count();
        if ($check_count > 0) {
            return back()->with('failed', 'Sorry! Software opening balance already added.');
        }

        $opening_date = date("Y-m-d", strtotime($request->opening_date));

        # CASHBOOK
        $cashbook_data                          = new Cashbook;
        $cashbook_data['user_id']               = Auth::id();
        $cashbook_data['bank_id']               = 0;
        $cashbook_data['purpose']               = "Opening Balance";
        $cashbook_data['debit']                 = $request->pettycash_balance;
        $cashbook_data['type']                  = 0;
        $cashbook_data['transaction_date']      = $opening_date;
        $cashbook_data['on_transaction_date']   = $opening_date . " " . date("H:i:s");
        $cashbook_data->save();

        $cashbook_id                        = $cashbook_data->id;

        $input                  = $request->all();
        $input['user_id']       = Auth::id();
        $input['cashbook_id']   = $cashbook_id;
        $input['opening_date']  = $opening_date;
        Pettycash::create($input);

        return back()->with('success', 'Thanks! Software opening balance added successfully completed.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pettycash  $pettycash
     * @return \Illuminate\Http\Response
     */
    public function show(Pettycash $pettycash)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pettycash  $pettycash
     * @return \Illuminate\Http\Response
     */
    public function edit(Pettycash $pettycash)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pettycash  $pettycash
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pettycash $pettycash)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pettycash  $pettycash
     * @return \Illuminate\Http\Response
     */
    public function destroy(Pettycash $pettycash)
    {
        //
    }

    public function olddashboard()
    {
        $pettycash_info         = Pettycash::first();
        $customer_due           = Customer::sum('due_amount');
        $supplier_due           = Supplier::sum('due_amount');
        $stock_value_purchase   = Stock::sum(\DB::raw('purchase_price * available_stock'));
        $sale_value_with        = DB::table('stocks')
            ->join('products', 'stocks.product_id', '=', 'products.id')
            ->select('stock.*', 'products.sale_price')
            ->sum(\DB::raw('stocks.available_stock * products.sale_price'));

        $total_bank_balance     = Bank::sum('bank_balance');

        $total_selling_product = DB::table('sale_products')
            ->select(
                'sale_products.product_id',
                DB::raw("sum(total_quantity) as total_sale_quantity"),
                DB::raw("sum(total_quantity * (sale_price - unit_discount)) as total_sale_amount")
            )
            ->orderBy('total_quantity', 'desc')
            ->groupBy('sale_products.product_id')
            ->limit(5)
            ->get();

        $today_total_sales = DB::table('sales')
            ->select(
                'sales.sale_date',
                DB::raw("SUM(total_sale_cost) as today_sale_cost"),
                DB::raw("SUM(total_amount) as today_total_sales"),
                DB::raw("SUM(total_discount) as today_total_discount"),
                DB::raw("SUM(total_quantity) as today_total_quantity"),
                DB::raw("SUM(collection_amount) as today_collection_amount")
            )
            ->where('sales.sale_date', Carbon::now()->format('Y-m-d'))
            ->first();

        $today_collection = DB::table('collections')
            ->where('collection_date', Carbon::now()->format('Y-m-d'))
            ->sum('collection_amount');

        $today_expense_amount = DB::table('expenses')
            ->where('expense_date', Carbon::now()->format('Y-m-d'))
            ->sum('expense_amount');


        $monthly_sales = DB::table('sales')
            ->select(
                DB::raw("DATE_FORMAT(sale_date, '%M') as month_name"),
                DB::raw("SUM((total_amount - total_discount)-total_sale_cost) as monthly_sale_profit"),
                DB::raw("SUM(total_amount - total_discount) as monthly_total_sales"),
                DB::raw("SUM(total_discount) as monthly_total_discount"),
                DB::raw("SUM(total_quantity) as monthly_total_quantity"),
                DB::raw("SUM(collection_amount) as monthly_collection_amount")
            )
            ->whereYear('sale_date', Carbon::now()->year)
            ->groupBy(DB::raw("DATE_FORMAT(sale_date, '%M')"))
            ->get();

        // Get monthly purchases
        $monthly_purchase = DB::table('purchases')
            ->select(
                DB::raw("DATE_FORMAT(purchase_date, '%M') as month_name"),
                DB::raw("SUM(payable_amount - discount_amount) as total_purchase_amount")
            )
            ->whereYear('purchase_date', Carbon::now()->year)
            ->groupBy(DB::raw("DATE_FORMAT(purchase_date, '%M')"))
            ->get()
            ->keyBy('month_name') // Use month_name as key
            ->toArray();

        // Get monthly purchase returns
        $monthly_purchase_return = DB::table('purchase_returns')
            ->select(
                DB::raw("DATE_FORMAT(purchase_date, '%M') as month_name"),
                DB::raw("SUM(payable_amount) as total_purchase_return_amount")
            )
            ->whereYear('purchase_date', Carbon::now()->year)
            ->groupBy(DB::raw("DATE_FORMAT(purchase_date, '%M')"))
            ->get()
            ->keyBy('month_name') // Use month_name as key
            ->toArray();

        // Get monthly purchase deletes
        $monthly_purchase_delete = DB::table('delete_purchases')
            ->select(
                DB::raw("DATE_FORMAT(updated_at, '%M') as month_name"),
                DB::raw("SUM(payable_amount - discount_amount) as total_purchase_delete_amount")
            )
            ->whereYear('updated_at', Carbon::now()->year)
            ->groupBy(DB::raw("DATE_FORMAT(updated_at, '%M')"))
            ->get()
            ->keyBy('month_name') // Use month_name as key
            ->toArray();

        // Prepare final merged data
        $merged_data    = [];
        $months         = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

        foreach ($months as $month) {
            $merged_data[] = [
                'month' => $month,
                'total_purchase_amount' => isset($monthly_purchase[$month]) ? $monthly_purchase[$month]->total_purchase_amount : 0,
                'total_purchase_return_amount' => isset($monthly_purchase_return[$month]) ? $monthly_purchase_return[$month]->total_purchase_return_amount : 0,
                'total_purchase_delete_amount' => isset($monthly_purchase_delete[$month]) ? $monthly_purchase_delete[$month]->total_purchase_delete_amount : 0,
                'total_return_main_amount' => (
                    (isset($monthly_purchase_return[$month]) ? $monthly_purchase_return[$month]->total_purchase_return_amount : 0) +
                    (isset($monthly_purchase_delete[$month]) ? $monthly_purchase_delete[$month]->total_purchase_delete_amount : 0)
                )
            ];
        }
        // Extract data for JavaScript
        $purchaseAmounts    = collect($merged_data)->pluck('total_purchase_amount');
        $returnAmounts      = collect($merged_data)->pluck('total_return_main_amount');
        $monthNames         = collect($merged_data)->pluck('month');

        // Calculate total sale amounts for online and offline sales
        $total_online_sale = Sale::sum(DB::raw('total_amount - total_discount'));

        return view('admin.dashboard', compact('pettycash_info', 'customer_due', 'supplier_due', 'stock_value_purchase', 'sale_value_with', 'total_bank_balance', 'total_selling_product', 'total_online_sale', 'today_total_sales', 'today_expense_amount', 'today_collection', 'monthly_sales', 'purchaseAmounts', 'returnAmounts', 'monthNames'));
    }


    public function balancesheet()
    {
        return view('pettycash.balancesheet');
    }

    public function getbalancesheet(Request $request)
    {
        $from_date                  = date("Y-m-d", strtotime($request->from_date));
        $pettycash_amount           = Cashbook::where('transaction_date', '<=', $from_date)->sum(DB::raw('debit - credit'));
        $bank_balance               = Cashbook::where('transaction_date', '<=', $from_date)->sum(DB::raw('bank_debit - bank_credit'));
        $total_customer_due         = CustomerLedger::where('transaction_date', '<=', $from_date)->sum(DB::raw('debit - credit + discount'));
        $total_op_stock_value       = OpeningStock::where('stock_date', '<=', $from_date)->sum('total_purhcase_price');
        $total_purchase_value       = Purchase::where('stock_date', '<=', $from_date)->sum(DB::raw('payable_amount - discount_amount'));
        $total_sale_purchase_prce   = Sale::where('sale_date', '<=', $from_date)->sum('total_sale_cost');
        $investor_balance           = InvestorLedger::where('invest_date', '<=', $from_date)->sum(DB::raw('debit - credit'));
    }

    public function lowstockdata()
    {
        $settings               = Setting::first();
        $low_stock = Stock::with('product')->where('available_stock', '<', $settings->low_stock)
            ->whereHas('product', function ($q) {
                $q->where('status', 1)
                    ->orderBy('product_name', 'asc');
            })
            ->orderBy('available_stock', 'asc')
            ->get();

        $this->i = 1;
        return DataTables::of($low_stock)
            ->addColumn('id', function ($data) {
                return $this->i++;
            })
            ->addColumn('serials', function ($data) {
                $all_serial = Product_serial::where('product_id', $data->product_id)->where('status', 0)->get();
                $serials_html = '';
                foreach ($all_serial as $serials) {
                    $serials_html .= '<span class="badge badge-primary" style="margin:5px 0px">' . $serials->serial . '</span>';
                }
                return $serials_html;
            })
            ->addColumn('total_value', function ($data) {
                return number_format($data->available_stock * $data->purchase_price, 2);
            })
            ->rawColumns(['serials', 'total_value']) // Enable raw HTML for 'action' and 'serials'
            ->toJson();
    }
}
