<?php

namespace App\Http\Controllers;

use URL;
use Carbon\Carbon;
use App\Models\Bank;
use App\Models\Sale;
use App\Models\Stock;
use App\Models\Damage;
use App\Models\Setting;
use App\Models\Cashbook;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Pettycash;
use App\Models\Collection;
use App\Models\ColorStock;
use App\Models\DamageStock;
use App\Models\SaleProduct;
use App\Models\OpeningStock;
use Illuminate\Http\Request;
use App\Models\CustomerLedger;
use App\Models\Expense;
use App\Models\InvestorLedger;
use App\Models\LocalSale;
use App\Models\Product_serial;
use App\Models\StaffCollection;
use Yajra\Datatables\Datatables;
use App\Models\SaleReturnProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $pettycash_info         = Pettycash::first();
        $customer_due           = Customer::sum('due_amount');
        $supplier_due           = Supplier::sum('due_amount');
        $stock_value_purchase   = 0;
        $sale_value_with        = 0;

        $total_bank_balance     = Bank::sum('bank_balance');

        $total_selling_product = "";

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
        // $monthly_purchase_delete = DB::table('delete_purchases')
        //     ->select(
        //         DB::raw("DATE_FORMAT(updated_at, '%M') as month_name"),
        //         DB::raw("SUM(payable_amount - discount_amount) as total_purchase_delete_amount")
        //     )
        //     ->whereYear('updated_at', Carbon::now()->year)
        //     ->groupBy(DB::raw("DATE_FORMAT(updated_at, '%M')"))
        //     ->get()
        //     ->keyBy('month_name') // Use month_name as key
        //     ->toArray();

        // Prepare final merged data
        $merged_data    = [];
        $months         = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

        foreach ($months as $month) {
            $merged_data[] = [
                'month' => $month,
                'total_purchase_amount' => isset($monthly_purchase[$month]) ? $monthly_purchase[$month]->total_purchase_amount : 0,
                'total_purchase_return_amount' => isset($monthly_purchase_return[$month]) ? $monthly_purchase_return[$month]->total_purchase_return_amount : 0,
                // 'total_purchase_delete_amount' => isset($monthly_purchase_delete[$month]) ? $monthly_purchase_delete[$month]->total_purchase_delete_amount : 0,
                'total_return_main_amount' => (
                    (isset($monthly_purchase_return[$month]) ? $monthly_purchase_return[$month]->total_purchase_return_amount : 0)
                    // (isset($monthly_purchase_delete[$month]) ? $monthly_purchase_delete[$month]->total_purchase_delete_amount : 0)
                )
            ];
        }
        // Extract data for JavaScript
        $purchaseAmounts    = collect($merged_data)->pluck('total_purchase_amount');
        $returnAmounts      = collect($merged_data)->pluck('total_return_main_amount');
        $monthNames         = collect($merged_data)->pluck('month');

        // Calculate total sale amounts for online and offline sales
        $total_online_sale = Sale::sum(DB::raw('total_amount - total_discount'));


        // ========================== New Query Start Here ==============================================
        // ========================== New Query Start Here ==============================================
        $availableStock                 = Stock::sum('available_stock');
        $purchaseStockValue             = DB::table('stocks')->select(DB::raw('SUM(purchase_price * available_stock) as total'))->value('total');
        $saleStockValue                 = DB::table('stocks')->select(DB::raw('SUM(sale_price * available_stock) as total'))->value('total');
        $availableDamageStock           = DamageStock::sum('available_quantity');
        $availableDamageStockValue      = DB::table('damage_stocks')->select(DB::raw('SUM(purchase_price * available_quantity) as total'))->value('total');
        $totalCustomerDue               = Customer::sum('due_amount');
        $totalSupplierDue               = Supplier::sum('due_amount');

        // =============== Daily Sale =========================
        $today                          = Carbon::now()->format('Y-m-d');
        $todayTotalDailySale = Sale::where('status', '1')
            ->whereDate('on_sale_date', $today)
            ->sum(DB::raw('total_amount - ( total_discount + campaign_discount)'));


        $totalDailySale = Sale::where('status', '1')
            ->sum(DB::raw('total_amount - ( total_discount + campaign_discount )'));

        $totalDailySaleCollection  = Sale::where('status', '1')->sum('collection_amount');
        $todayDailySaleCollection  = Sale::where('status', '1')->whereDate('on_sale_date', $today)->sum('collection_amount');

        // 1 = WholeSale 2 = RetailSale

        $totaRetailCollection   = LocalSale::where('sales_type', '2')->sum('collection_amount');
        $todayRetailCollection  = LocalSale::where('sales_type', '2')->whereDate('sale_date', $today)->sum('collection_amount');


        $totaWholeSaleCollection   = LocalSale::where('sales_type', '1')->sum('collection_amount');
        $todayWholeSaleCollection  = LocalSale::where('sales_type', '1')->whereDate('sale_date', $today)->sum('collection_amount');


        // =============== WholeSale ==================
        $todayWholeSale                 =  LocalSale::where('sales_type', '1')
            ->whereDate('sale_date', $today)
            ->sum(DB::raw('total_amount - ( total_discount + campaign_dis)'));

        $totalWholeSale = LocalSale::where('sales_type', '1')
            ->sum(DB::raw('total_amount - ( total_discount + campaign_dis )'));
        // =============== WholeSale ==================

        // 1 = WholeSale 2 = RetailSale
        // =============== WholeSale ==================
        $todayRetaileSale                 =  LocalSale::where('sales_type', '2')
            ->whereDate('sale_date', $today)
            ->sum(DB::raw('total_amount - ( total_discount + campaign_dis)'));

        $totalRetailSale = LocalSale::where('sales_type', '2')
            ->sum(DB::raw('total_amount - ( total_discount + campaign_dis )'));
        // =============== WholeSale ==================

        $todayDamageValue               = Damage::whereDate('damage_date', $today)->sum('total_price');
        $totalDamageValue               = Damage::sum('total_price');
        $todayStaffCollection           = StaffCollection::whereDate('on_collection_date', $today)->sum('collection_amount');
        $totalStaffCollection           = StaffCollection::sum('collection_amount');
        $todayCustomerCollection        = Collection::whereDate('on_collection_date', $today)->sum('collection_amount');
        $totalCustomerCollection        = Collection::sum('collection_amount');
        $todayExpense                   = Expense::whereDate('on_expense_date', $today)->sum('expense_amount');
        $totalExpense                   = Expense::sum('expense_amount');


        // ========================== Bank Balance ==============================================
        $totalCashInHand  = Bank::where('type', 'Cash')->sum('bank_balance');
        $totalBankBalance = Bank::where('type', 'Bank')->sum('bank_balance');
        $totalMobileBank  = Bank::where('type', 'Mobile Bank')->sum('bank_balance');
        // ========================== Bank Balance ==============================================


        // ========================== New Query end Here ==============================================
        // ========================== New Query end Here ==============================================

        return view('admin.dashboard', compact(
            'pettycash_info',
            'customer_due',
            'supplier_due',
            'stock_value_purchase',
            'sale_value_with',
            'total_bank_balance',
            'total_selling_product',
            'total_online_sale',
            'today_total_sales',
            'today_expense_amount',
            'today_collection',
            'monthly_sales',
            'purchaseAmounts',
            'returnAmounts',
            'monthNames',
            'availableStock',
            'purchaseStockValue',
            'saleStockValue',
            'availableDamageStock',
            'availableDamageStockValue',
            'totalCustomerDue',
            'totalSupplierDue',
            'todayTotalDailySale',
            'totalDailySale',
            'todayDamageValue',
            'totalDamageValue',
            'todayStaffCollection',
            'totalStaffCollection',
            'todayCustomerCollection',
            'totalCustomerCollection',
            'todayExpense',
            'totalExpense',
            'todayWholeSale',
            'totalWholeSale',
            'todayRetaileSale',
            'totalRetailSale',
            'totalDailySaleCollection',
            'todayDailySaleCollection',
            'totaRetailCollection',
            'todayRetailCollection',
            'totaWholeSaleCollection',
            'todayWholeSaleCollection',
            'totalMobileBank',
            'totalBankBalance',
            'totalCashInHand',
        ));
    }

    public function loginForm()
    {
        return view('auth.login_form');
    }
}
