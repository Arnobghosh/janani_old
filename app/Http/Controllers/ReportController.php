<?php

namespace App\Http\Controllers;

use URL;
use Carbon\Carbon;
use App\Models\Bank;
use App\Models\Sale;
use App\Models\User;
use App\Models\Brand;

use App\Models\Claim;
use App\Models\Stock;
use App\Models\Borrow;
use App\Models\Branch;
use App\Models\Damage;
use App\Models\Salary;
use App\Models\Company;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Cashbook;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\LocalSale;
use App\Models\Collection;
use App\Models\ColorStock;
use App\Models\Commission;
use App\Models\DamageStock;
use App\Models\SaleProduct;
use App\Models\OpeningStock;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use App\Models\BorrowHistory;
use App\Models\InvestHistory;
use App\Models\CustomerLedger;
use App\Models\Product_serial;
use App\Models\PurchaseReturn;
use App\Models\BankTransaction;
use App\Models\ExpenseCategory;
use App\Models\PurchaseProduct;
use App\Models\StaffCollection;
use App\Models\LocalSaleProduct;
use Yajra\Datatables\Datatables;
use App\Models\DeleteSaleProduct;
use App\Models\SaleReturnProduct;
use Illuminate\Support\Facades\DB;
use App\Models\DamageReturnProduct;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseReturnProduct;

class ReportController extends Controller
{
    public $branch_id;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->branch_id = Auth::user()->branch_id;
            return $next($request);
        });
    }

    public function currentstock(Request $request)
    {
        $all_category   = Category::get();
        $all_brand      = Brand::get();
        $all_company    = Company::get();
        $all_branch = Branch::get();
        // dd($all_branch);
        if ($request->ajax()) {
            $category_id    = $request->category_id;
            $brand_id       = $request->brand_id;
            $company_id     = $request->company_id;
            $branch_id      = $request->branch_id;


            $query = Stock::with(['branch', 'product', 'product.unit'])->when($branch_id > 0, function ($q) use ($branch_id) {
                return $q->where('branch_id', $branch_id);
            });
            if ($category_id != "") {
                $query->whereHas('product', function ($q) use ($category_id) {
                    $q->where('category_id', $category_id);
                });
            }

            if ($brand_id != "") {
                $query->whereHas('product', function ($q) use ($brand_id) {
                    $q->where('brand_id', $brand_id);
                });
            }
            if ($company_id != "") {
                $query->whereHas('product', function ($q) use ($company_id) {
                    $q->where('company_id', $company_id);
                });
            }

            $colorStocks = $query->get();
            $this->i    = 1;
            return DataTables::of($colorStocks)
                ->addColumn('id', function ($data) {
                    return $this->i++;
                })
                ->toJson();
        }


        return view('report.currentstock', compact('all_category', 'all_brand', 'all_company', 'all_branch'));
    }

    public function damagestock(Request $request)
    {
        $all_category   = Category::get();
        $all_company    = Company::get();

        return view('report.damageStock', compact('all_category',  'all_company'));
    }

    public function getdamagestockreport(Request $request)
    {
        $company_id  = $request->company_id;
        $category_id = $request->category_id;

        $query = DamageStock::with(['product', 'company']);

        if ($category_id != "") {
            $query->whereHas('product', function ($q) use ($category_id) {
                $q->where('category_id', $category_id);
            });
        }

        if ($company_id != "") {
            $query->whereHas('product', function ($q) use ($company_id) {
                $q->where('company_id', $company_id);
            });
        }
        $result = $query->get();

        return view('report_view.damageStockReport', compact('result'));
    }

    public function colorstock($id)
    {
        $data = ProductColor::where('product_id', $id)->get();
        $info = Product::find($id);

        return view('report.colorstock', compact('data', 'info'));
    }

    public function salereport()
    {
        $all_user       = User::where('type', 'admin')->get();
        $all_customer   = Customer::orderBy('full_name', 'asc')->get();
        $all_bank       = Bank::get();

        return view('report.salereport', compact('all_user', 'all_customer', 'all_bank'));
    }

    public function getsalereport(Request $request)
    {

        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $customer_id    = $request->customer_id;
        $user_id        = $request->user_id;
        $type           = $request->type;

        $query = LocalSale::with('customer', 'added_by')
            ->whereBetween('sale_date', [$from_date, $to_date]);

        if ($customer_id) {
            $query->where('customer_id', $customer_id);
        }

        if ($user_id) {
            $query->where('user_id', $user_id);
        }

        $result = $query->get();


        return view('report_view.getsalereport', compact('from_date', 'to_date', 'customer_id', 'user_id', 'result'));
    }

    // =============== Daily Sale Report ================== 
    public function Dailysalereport()
    {
        $all_user       = User::where('type', 'admin')->get();
        $all_bank       = Bank::get();
        $staffs         = User::where('type', 'user')->get();
        $all_brand      = Company::orderBy('created_at', 'desc')->get();

        return view('report.dailysalereport', compact('all_user', 'staffs', 'all_bank', 'all_brand'));
    }

    public function getdailysalereport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $staff_id       = $request->staff_id;
        $user_id        = $request->user_id;
        $company_id     = $request->company_id;

        $query = Sale::with('staff', 'added_by')
            ->whereBetween('sale_date', [$from_date, $to_date]);

        if ($staff_id) {
            $query->where('staff_id', $staff_id);
        }

        if ($user_id) {
            $query->where('user_id', $user_id);
        }

        if ($company_id) {
            $query->whereHas('sale_product', function ($qb) use ($company_id) {
                $qb->where('company_id', $company_id);
            });
        }
        $result = $query->get();


        return view('report_view.getdailysalereport', compact('from_date', 'to_date', 'staff_id', 'user_id', 'result'));
    }


    // =============== Campaign Discount Report  ================== 
    public function CamDisReport()
    {

        $staffs         = User::where('type', 'user')->get();
        $companies      = Company::orderBy('created_at', 'desc')->get();

        return view('report.campaigndiscountreport', compact('staffs', 'companies'));
    }

    public function getcampaigndiscountreport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $staff_id       = $request->staff_id;
        $company_id     = $request->company_id;

        $query = Sale::with('staff', 'added_by', 'branch')->where('campaign_discount', '>', 0)->whereBetween('sale_date', [$from_date, $to_date]);

        if ($staff_id) {
            $query->where('staff_id', $staff_id);
        }

        if ($company_id) {
            $query->whereHas('sale_product', function ($qb) use ($company_id) {
                $qb->where('company_id', $company_id);
            });
        }
        $result = $query->get();


        return view('report_view.camdisreportview', compact('from_date', 'to_date', 'staff_id', 'result'));
    }



    public function collectionreport()
    {
        $all_user       = User::where('type', 'admin')->get();
        $all_customer   = Customer::orderBy('full_name', 'asc')->get();
        $all_bank       = Bank::get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('report.collectionreport', compact('all_user', 'all_customer', 'all_bank', 'all_branch'));
    }

    public function getcollectionreport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $customer_id    = $request->customer_id;
        $user_id        = $request->user_id;
        $bank_id        = $request->bank_id;
        $type           = $request->type;
        $branch_id           = $request->branch_id;

        // dd($from_date, $to_date);
        $query = Collection::with('customer', 'added_by', 'transactionables', 'branch')
            ->when($this->branch_id > 0, function ($query) {
                return $query->where('branch_id', $this->branch_id);
            })
            ->whereBetween('collection_date', [$from_date, $to_date]);

        if ($customer_id) {
            $query->where('customer_id', $customer_id);
        }

        if ($user_id) {
            $query->where('user_id', $user_id);
        }

        if ($type) {
            $query->whereHas('customer', function ($q) use ($type) {
                $q->where('type', $type);
            });
        }

        if ($bank_id > 0) {
            $query->where('bank_id', $bank_id);
        }

        // if($bank_id == 0){
        //     $query->where('bank_id', 0);
        // }

        $result = $query->get();
        // dd($result);


        return view('report_view.getcollectionreport', compact('from_date', 'to_date', 'customer_id', 'user_id', 'type', 'result', 'bank_id'));
    }
    public function commissionreport()
    {
        $all_user       = User::get();
        $all_customer   = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_bank       = Bank::get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('report.commissionreport', compact('all_user', 'all_customer', 'all_bank', 'all_branch'));
    }

    public function getcommissionreport(Request $request)
    {
        $u_from_date      = date("Y-m-d", strtotime($request->from_date));
        $u_to_date        = date("Y-m-d", strtotime($request->to_date));
        $from_date = \Carbon\Carbon::parse($u_from_date)->startOfDay();
        $to_date = \Carbon\Carbon::parse($u_to_date)->endOfDay();
        $customer_id    = $request->customer_id;
        $user_id        = $request->user_id;
        $bank_id        = $request->bank_id;
        $branch_id      = $request->branch_id;
        $type        = $request->type;

        // dd($from_date, $to_date);
        $query = Commission::with('supplier', 'added_by', 'transactionables')
            ->when($this->branch_id > 0, function ($query) {
                return $query->where('branch_id', $this->branch_id);
            })
            ->whereBetween('transaction_date', [$from_date, $to_date]);

        if ($customer_id) {
            $query->where('supplier_id', $customer_id);
        }

        if ($user_id) {
            $query->where('user_id', $user_id);
        }
        if ($type) {
            $query->where('type', $type);
        }


        if ($bank_id > 0) {
            $query->whereHas('transactionables', function ($q) use ($bank_id) {
                $q->where('bank_id', $bank_id);
            });
        }

        // if($bank_id == 0){
        //     $query->where('bank_id', 0);
        // }

        $result = $query->get();
        // dd($result);


        return view('report_view.getcommissionreport', compact('from_date', 'to_date', 'customer_id', 'user_id', 'type', 'result', 'bank_id'));
    }

    public function profitreport()
    {
        return view('report.profitreport');
    }

    public function getprofitreport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));

        $sale_result = Sale::with('customer', 'added_by')->whereBetween('sale_date', [$from_date, $to_date])->get();
        $local_sale_result = LocalSale::with('customer', 'added_by')->whereBetween('sale_date', [$from_date, $to_date])->get();

        $collection_result = Collection::with('customer', 'added_by')
            ->whereBetween('collection_date', [$from_date, $to_date])
            ->where('rebate_amount', '>', 0)
            ->get();

        $main_date = $to_date . " " . date("H:i:s");

        $commission_result = Commission::with('supplier')->whereBetween('transaction_date', [$from_date, $main_date])->get();

        $expese_result = Expense::with('category', 'added_by')->whereBetween('expense_date', [$from_date, $to_date])->get();


        return view('report_view.getprofitreport', compact('sale_result', 'collection_result', 'expese_result', 'from_date', 'to_date', 'commission_result', 'local_sale_result'));
    }

    public function purhcasereport()
    {
        $all_supplier = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_bank     = Bank::get();
        $all_user     = User::where('type', 'admin')->get();

        return view('report.purhcasereport', compact('all_supplier',  'all_user'));
    }

    public function getpurhcasereport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $supplier_id    = $request->supplier_id;
        $user_id        = $request->user_id;

        $query          = Purchase::with('supplier', 'added_by')
            ->whereBetween('purchase_date', [$from_date, $to_date]);
        if ($supplier_id) {
            $query->where('supplier_id', $supplier_id);
        }

        if ($user_id) {
            $query->where('user_id', $user_id);
        }


        $result = $query->get();


        return view('report_view.getpurhcasereport', compact('result', 'supplier_id', 'user_id', 'from_date', 'to_date'));
    }

    public function paymentreport()
    {
        $all_supplier = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_bank     = Bank::get();
        $all_user     = User::where('type', 'admin')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('report.paymentreport', compact('all_supplier', 'all_bank', 'all_user', 'all_branch'));
    }

    public function getpaymentreport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $supplier_id    = $request->supplier_id;
        $user_id        = $request->user_id;
        $bank_id        = $request->bank_id;
        $branch_id      = $request->branch_id;

        $query          = Payment::with('supplier', 'added_by')->when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->whereBetween('payment_date', [$from_date, $to_date]);
        if ($supplier_id) {
            $query->where('supplier_id', $supplier_id);
        }
        if ($user_id) {
            $query->where('user_id', $user_id);
        }
        if ($bank_id > 0) {
            $query->where('bank_id', $bank_id);
        }

        // if ($bank_id == 0) {
        //     $query->whereNull('bank_id');
        // }

        $result = $query->get();


        return view('report_view.getpaymentreport', compact('result', 'supplier_id', 'user_id', 'bank_id', 'from_date', 'to_date'));
    }

    public function expensereport()
    {
        $all_category = ExpenseCategory::orderBy('category_name', 'asc')->get();
        $all_user     = User::where('type', 'admin')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('report.expensereport', compact('all_category', 'all_user', 'all_branch'));
    }

    public function getexpensereport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $category_id    = $request->category_id;
        $user_id        = $request->user_id;
        $branch_id      = $request->branch_id;

        $query          = Expense::with('category', 'added_by')
            ->when($this->branch_id > 0, function ($query) {
                return $query->where('branch_id', $this->branch_id);
            })
            ->whereBetween('expense_date', [$from_date, $to_date]);
        if ($category_id) {
            $query->where('category_id', $category_id);
        }
        if ($user_id) {
            $query->where('user_id', $user_id);
        }

        // if ($bank_id == 0) {
        //     $query->whereNull('bank_id');
        // }

        $result = $query->get();


        return view('report_view.getexpensereport', compact('result', 'category_id', 'user_id', 'from_date', 'to_date'));
    }
    public function salaryreport()
    {
        $all_user     = User::where('type', 'admin')->get();
        $staffs = User::where('type', 'user')->get();

        return view('report.salaryreport', compact('staffs', 'all_user'));
    }

    public function getsalaryreport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $staff_id       = $request->staff_id;
        $user_id        = $request->user_id;

        $query          = Salary::with('staff', 'user', 'transactionables')
            ->whereBetween('salary_date', [$from_date, $to_date]);
        if ($staff_id) {
            $query->where('staff_id', $staff_id);
        }
        if ($user_id) {
            $query->where('user_id', $user_id);
        }

        // if ($bank_id == 0) {
        //     $query->whereNull('bank_id');
        // }

        $result = $query->get();


        return view('report_view.getsalaryreport', compact('result', 'staff_id', 'user_id', 'from_date', 'to_date'));
    }

    public function productsalereport()
    {
        $all_product    = Product::orderBy('product_name', 'asc')->get();
        $all_brand      = Company::orderBy('created_at', 'desc')->get();
        $all_category   = Category::orderBy('category_name', 'asc')->get();
        $all_customer   = Customer::orderBy('full_name', 'asc')->get();

        return view('report.productsalereport', compact('all_product', 'all_brand', 'all_category', 'all_customer'));
    }

    public function getsproductalereport(Request $request)
    {
        $date_range  = explode(" - ", $request->date_range);

        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $product_id     = $request->product_id;
        $customer_id    = $request->customer_id;
        $brand_id       = $request->brand_id;
        $category_id    = $request->category_id;

        $query = LocalSaleProduct::with('localSale', 'product')
            ->whereBetween('sale_date',  [$from_date, $to_date]);
        if ($product_id) {
            $query->where('product_id', $product_id);
        }
        if ($customer_id) {
            $query->whereHas('localSale', function ($q) use ($customer_id) {
                $q->where('customer_id', $customer_id);
            });
        }
        if ($brand_id) {
            $query->whereHas('product', function ($qb) use ($brand_id) {
                $qb->where('company_id', $brand_id);
            });
        }
        if ($category_id) {
            $query->whereHas('product', function ($qb) use ($category_id) {
                $qb->where('category_id', $category_id);
            });
        }

        $result = $query->get();

        $main_date_range = $request->date_range;


        return view('report_view.getsproductalereport', compact('main_date_range', 'product_id', 'brand_id', 'category_id', 'customer_id', 'result'));
    }

    public function DailyProductSaleReport()
    {
        $all_product    = Product::orderBy('product_name', 'asc')->get();
        $all_brand      = Company::orderBy('created_at', 'desc')->get();
        $staff          = User::where('type', 'user')->get();
        $addedby        = User::where('type', 'admin')->get();

        return view('report.dailysaleproduct', compact('all_product', 'all_brand', 'staff', 'addedby'));
    }

    public function getdailysaleproductreport(Request $request)
    {
        $date_range  = explode(" - ", $request->date_range);

        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $product_id     = $request->product_id;
        $staff_id       = $request->staff_id;
        $brand_id       = $request->brand_id;
        $category_id    = $request->category_id;

        $query = SaleProduct::with('sale', 'product')
            ->whereBetween('sale_date',  [$from_date, $to_date]);
        if ($product_id) {
            $query->where('product_id', $product_id);
        }
        if ($staff_id) {
            $query->whereHas('sale', function ($q) use ($staff_id) {
                $q->where('user_id', $staff_id);
            });
        }
        if ($brand_id) {
            $query->whereHas('product', function ($qb) use ($brand_id) {
                $qb->where('company_id', $brand_id);
            });
        }
        if ($category_id) {
            $query->whereHas('sale', function ($q) use ($category_id) {
                $q->where('staff_id', $category_id);
            });
        }

        $result = $query->get();

        $main_date_range = $request->date_range;


        return view('report_view.getdailysaleproductreport', compact('main_date_range', 'product_id', 'brand_id', 'category_id', 'staff_id', 'result'));
    }

    public function printproductsalereport(Request $request)
    {
        $date_range  = explode(" - ", $request->date_range);

        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $product_id     = $request->product_id;
        $customer_id    = $request->customer_id;
        $brand_id       = $request->brand_id;
        $category_id    = $request->category_id;

        $query = SaleProduct::with('sale', 'product', 'color', 'customers')
            ->whereBetween('sale_date',  [$from_date, $to_date]);
        if ($product_id) {
            $query->where('product_id', $product_id);
        }
        if ($customer_id) {
            $query->whereHas('customers', function ($q) use ($customer_id) {
                $q->where('id', $customer_id);
            });
        }
        if ($brand_id) {
            $query->whereHas('product', function ($qb) use ($brand_id) {
                $qb->where('brand_id', $brand_id);
            });
        }
        if ($category_id) {
            $query->whereHas('product', function ($qb) use ($category_id) {
                $qb->where('category_id', $category_id);
            });
        }

        $result = $query->get();

        $main_date_range = $request->date_range;

        $setting = Setting::first();

        return view('print.printproductsalereport', compact('main_date_range', 'product_id', 'brand_id', 'category_id', 'customer_id', 'result', 'setting'));
    }

    public function check_unused_cashbook()
    {
        $bank_transaction_cashbook_ids = BankTransaction::pluck('cashbook_id')->toArray();
        $collection_cashbook_ids = Collection::pluck('cashbook_id')->toArray();
        $expense_cashbook_ids = Expense::pluck('cashbook_id')->toArray();
        $invest_cashbook_ids = InvestHistory::pluck('cashbook_id')->toArray();
        $payment_cashbook_ids = Payment::pluck('cashbook_id')->toArray();
        $purchase_cashbook_ids = Purchase::pluck('cashbook_id')->toArray();
        $sale_cashbook_ids = Sale::pluck('cashbook_id')->toArray();

        // Merge all arrays into one
        $all_cashbook_ids = array_merge(
            $bank_transaction_cashbook_ids,
            $collection_cashbook_ids,
            $expense_cashbook_ids,
            $invest_cashbook_ids,
            $payment_cashbook_ids,
            $purchase_cashbook_ids,
            $sale_cashbook_ids
        );

        // Get unique values
        $unique_cashbook_ids = array_unique($all_cashbook_ids);

        $data                    = Cashbook::whereNotIn('id', $unique_cashbook_ids)->sum('debit');
        $total_delete_collection = DB::table('invest_histories')->sum('receive_amount');
        $total_return = DB::table('invest_histories')->sum('return_amount');
        $total_profit = DB::table('invest_histories')->sum('profit_amount');

        echo $total_delete_collection . " " . $total_return . ' ' . $total_profit . "<br>";
        dd($data);
    }

    public function duereport()
    {
        return view('report.duereport');
    }

    public function getduecustomer(Request $request)
    {
        $type = $request->type;

        if ($type != "") {
            $result = Customer::where('type', $type)->whereNotIn('due_amount', [0])->get();
        } else {
            $result = Customer::whereNotIn('due_amount', [0])->get();
        }

        return view('report_view.getduecustomer', compact('result', 'type'));
    }

    public function printduecustomer(Request $request)
    {
        $type = $request->type;

        if ($type != "") {
            $result = Customer::where('type', $type)->orderBy('full_name', 'asc')->get();
        } else {
            $result = Customer::orderBy('full_name', 'asc')->get();
        }

        $settings = Setting::first();

        return view('print.printduecustomer', compact('result', 'type', 'settings'));
    }

    public function borrowreport()
    {
        $all_bank = Bank::get();
        $all_borrow = Borrow::orderBy('name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('report.borrowreport', compact('all_borrow', 'all_bank', 'all_branch'));
    }


    public function getborrowreportview(Request $request)
    {
        $from_date  = Carbon::parse($request->from_date)->format("Y-m-d");
        $to_date    = Carbon::parse($request->to_date)->format("Y-m-d") . ' ' . '23:59:59';
        $borrow_id  = $request->borrow_id;
        $bank_id    = $request->bank_id;
        $branch_id    = $request->branch_id;
        $type       = $request->type;


        $query = BorrowHistory::with('borrow', 'transactionables', 'bank')->when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        });
        if ($borrow_id) {
            $query->where('borrow_id', $borrow_id);
        }

        if ($bank_id != "") {
            $query->where('bank_id', $bank_id);
        }

        if ($type) {
            $query->where('type', $type);
        }

        $result = $query->whereBetween('transaction_date', [$from_date, $to_date])->whereNotIn('type', ['Previous Amount'])->get();


        return view('report_view.getborrowreportview', compact('result', 'from_date', 'to_date', 'type', 'borrow_id', 'bank_id'));
    }

    public function productsummery()
    {
        $all_product = Product::orderBy('product_name', 'asc')->get();

        return view('report.productsummery', compact('all_product'));
    }

    public function getproductsummeryreport(Request $request)
    {

        $product_id = $request->product_id;
        // $color_id   = $request->color_id;
        $date_range  = explode(" - ", $request->date_range);

        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $date_time = Carbon::parse($to_date)->format("Y-m-d") . ' ' . '23:59:59';

        // dd($from_date, $to_date, $date_time);
        $op_query = OpeningStock::whereBetween('stock_date', [$from_date, $to_date])->where('product_id', $product_id);
        $opening_stock = $op_query->get();


        $pr_query = PurchaseProduct::with('product', 'supplier', 'purchase_product')
            ->join('purchases', 'purchase_products.purchase_id', '=', 'purchases.id')
            ->select('purchase_products.*', 'purchases.purchase_date', 'purchases.on_purhcase_date')
            ->whereBetween('purchases.purchase_date', [$from_date, $to_date])
            ->where('purchase_products.product_id', $product_id);

        $purchase_product = $pr_query->get();

        $sp_query = SaleProduct::with('product', 'sale')->whereBetween('sale_date', [$from_date, $to_date])->where('product_id', $product_id);

        $sale_products = $sp_query->get();

        $return_p = SaleProduct::with('product', 'sale')->whereBetween('sale_date', [$from_date, $to_date])->where('product_id', $product_id);

        $sale_returns = $return_p->get();

        $rsp_query = LocalSaleProduct::with('product', 'localSale')->whereBetween('sale_date', [$from_date, $to_date])->where('product_id', $product_id);

        $local_sale_products = $rsp_query->get();


        $now_to_date      = $to_date . " 23:59:59";
        $spd_query       = DeleteSaleProduct::with('customer', 'product')->whereBetween('created_at', [$from_date, $now_to_date])->where('product_id', $product_id);

        $sale_delete_products = $spd_query->get();

        return view('report_view.getproductsummeryreport', compact('sale_returns', 'local_sale_products', 'sale_products', 'sale_delete_products', 'purchase_product', 'opening_stock', 'from_date', 'to_date'));
    }



    public function purchaseproductreport()
    {
        $all_supplier   = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_product    = Product::orderBy('product_name', 'asc')->get();
        $all_brand      = Company::get();
        $all_category   = Category::orderBy('category_name', 'asc')->get();

        return view('report.purchaseproductreport', compact('all_supplier', 'all_product', 'all_brand', 'all_category'));
    }

    public function getpurchaseproductreport(Request $request)
    {
        $date_range  = explode(" - ", $request->date_range);
        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $product_id     = $request->product_id;
        $color_id       = $request->color_id;
        $brand_id       = $request->brand_id;
        $category_id    = $request->category_id;
        $supplier_id    = $request->supplier_id;

        $query = PurchaseProduct::with('purchase_product', 'supplier', 'product');
        $query->whereHas('purchase_product', function ($q) use ($from_date, $to_date) {
            $q->whereBetween('purchase_date', [$from_date, $to_date]);
        });

        if ($product_id) {
            $query->where('product_id', $product_id);
        }

        if ($brand_id) {
            $query->whereHas('product', function ($q) use ($brand_id) {
                $q->where('company_id', $brand_id);
            });
        }
        if ($category_id) {
            $query->whereHas('product', function ($q) use ($category_id) {
                $q->where('category_id', $category_id);
            });
        }

        if ($supplier_id) {
            $query->whereHas('purchase_product', function ($q) use ($supplier_id) {
                $q->where('supplier_id', $supplier_id);
            });
        }

        $result = $query->get();

        $main_date_range  = $request->date_range;

        return view('report_view.getpurchaseproductreport', compact('result', 'main_date_range'));
    }

    public function salereturnreport()
    {
        $all_product    = Product::orderBy('product_name', 'asc')->get();
        $all_brand      = Company::orderBy('created_at', 'desc')->get();
        $all_category   = Category::orderBy('category_name', 'asc')->get();
        $all_customer   = Customer::orderBy('full_name', 'asc')->get();

        return view('report.salereturnreport', compact('all_product', 'all_brand', 'all_category'));
    }


    public function getsproductalereturnreport(Request $request)
    {
        $date_range  = explode(" - ", $request->date_range);

        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $product_id     = $request->product_id;
        $staff_id       = $request->staff_id;
        $brand_id       = $request->brand_id;
        $category_id    = $request->category_id;

        $query = SaleProduct::with('sale', 'product')->where('return_quantity', '>', 0)->whereBetween('sale_date',  [$from_date, $to_date]);
        if ($product_id) {
            $query->where('product_id', $product_id);
        }
        if ($staff_id) {
            $query->whereHas('sale', function ($q) use ($staff_id) {
                $q->where('staff_id', $staff_id);
            });
        }
        if ($brand_id) {
            $query->whereHas('product', function ($qb) use ($brand_id) {
                $qb->where('company_id', $brand_id);
            });
        }
        if ($category_id) {
            $query->whereHas('product', function ($qb) use ($category_id) {
                $qb->where('category_id', $category_id);
            });
        }

        $result = $query->get();

        $main_date_range = $request->date_range;

        return view('report_view.getsproductalereturnreport', compact('main_date_range', 'product_id', 'brand_id', 'category_id', 'result'));
    }

    public function customerledgerreport()
    {
        $all_customers = Customer::orderBy('full_name', 'asc')->get();

        return view('report.customerledgerreport', compact('all_customers'));
    }

    public function getcustomerlegderdata(Request $request)
    {
        $date_range     = explode(" - ", $request->date_range);
        $from_date      = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date        = date("Y-m-d", strtotime(trim($date_range[1])));
        $date_time      = Carbon::parse($to_date)->format("Y-m-d") . ' ' . '23:59:59';
        $customer_id    = $request->customer_id;

        $totals         = CustomerLedger::where('customer_id', $customer_id)
            ->where('transaction_date', '<', $from_date)
            ->selectRaw(' SUM(COALESCE(debit, 0)) as total_debit,SUM(COALESCE(credit, 0)) as total_credit,SUM(COALESCE(discount, 0)) as total_discount')
            ->first();

        $debit_sum      = $totals->total_debit;
        $credit_sum     = $totals->total_credit;
        $discount_sum   = $totals->total_discount;
        $previous_due   = $debit_sum - ($credit_sum + $discount_sum);

        $customer_ledger    = CustomerLedger::with(['sale', 'collection', 'sale_return', 'customer'])->orderBy('on_transaction_date', 'asc')
            ->whereBetween('transaction_date', [$from_date, $to_date])
            ->orderBy('on_transaction_date', 'asc')
            ->where('customer_id', $customer_id)
            ->get();

        $customer_info = Customer::find($customer_id);

        return view('report_view.getcustomerlegderdata', compact('customer_id', 'customer_ledger', 'from_date', 'to_date', 'previous_due', 'customer_info'));
    }


    public function printCustomerLedgerSummery(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $date_time      = Carbon::parse($to_date)->format("Y-m-d") . ' ' . '23:59:59';
        $customer_id    = $request->customer_id;

        $totals         = CustomerLedger::where('customer_id', $customer_id)
            ->where('transaction_date', '<', $from_date)
            ->selectRaw(' SUM(COALESCE(debit, 0)) as total_debit,SUM(COALESCE(credit, 0)) as total_credit,SUM(COALESCE(discount, 0)) as total_discount')
            ->first();

        $debit_sum      = $totals->total_debit;
        $credit_sum     = $totals->total_credit;
        $discount_sum   = $totals->total_discount;
        $previous_due   = $debit_sum - ($credit_sum + $discount_sum);

        $customer_ledger    = CustomerLedger::with(['sale', 'collection', 'sale_return', 'customer'])->orderBy('on_transaction_date', 'asc')
            ->whereBetween('transaction_date', [$from_date, $to_date])
            ->orderBy('on_transaction_date', 'asc')
            ->where('customer_id', $customer_id)
            ->get();

        $customer_info = Customer::find($customer_id);
        $setting       = Setting::first();

        return view('print.printCustomerLedgerSummery', compact('customer_id', 'customer_ledger', 'from_date', 'to_date', 'previous_due', 'setting', 'customer_info'));
    }

    // ======================== Opening Stock Report ====================================== 


    public function opStockReport()
    {
        $all_product    = Product::orderBy('product_name', 'asc')->get();
        $all_brand      = Company::orderBy('created_at', 'desc')->get();
        $added_by       = User::where('type', 'admin')->get();

        return view('report.openingStockReport', compact('all_product', 'all_brand', 'added_by'));
    }

    public function getOpStockProduct(Request $request)
    {
        $date_range  = explode(" - ", $request->date_range);

        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $product_id     = $request->product_id;
        $staff_id       = $request->staff_id;
        $brand_id       = $request->brand_id;

        $query = OpeningStock::with('product')
            ->whereBetween('stock_date',  [$from_date, $to_date]);
        if ($product_id) {
            $query->where('product_id', $product_id);
        }
        if ($staff_id) {
            $query->where('user_id', $staff_id);
        }

        if ($brand_id) {
            $query->whereHas('product', function ($qb) use ($brand_id) {
                $qb->where('company_id', $brand_id);
            });
        }

        $result = $query->get();

        $main_date_range = $request->date_range;


        return view('report_view.getOpeningStockProduct', compact('main_date_range', 'product_id', 'brand_id', 'staff_id', 'result'));
    }

    // ==================== Claim Report ===================== 

    public function claimReport()
    {
        $all_supplier = Supplier::orderBy('supplier_name', 'asc')->get();

        return view('report.claimReport', compact('all_supplier'));
    }

    public function getClaimReport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $supplier_id    = $request->supplier_id;

        $query          = Claim::with('supplier')->whereBetween('adjusted_date', [$from_date, $to_date]);

        if ($supplier_id) {
            $query->where('manufacturer_id', $supplier_id);
        }

        $result = $query->get();


        return view('report_view.getClaimReport', compact('result', 'supplier_id', 'from_date', 'to_date'));
    }

    // ========================== Staff Colletion Report ========================= 

    public function staffCollectionReport()
    {
        $all_user       = User::where('type', 'admin')->get();
        $staffs         = User::where('type', 'user')->get();
        $all_bank       = Bank::get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('report.staff_collection', compact('all_user', 'staffs', 'all_bank', 'all_branch'));
    }

    public function getStaffCollectionReport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $staff_id       = $request->staff_id;
        $user_id        = $request->user_id;
        $branch_id      = $request->branch_id;

        // dd($from_date, $to_date);
        $query          = StaffCollection::with('staff', 'added_by')->when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->whereBetween('collection_date', [$from_date, $to_date]);

        if ($staff_id) {
            $query->where('staff_id', $staff_id);
        }

        if ($user_id) {
            $query->where('user_id', $user_id);
        }

        $result = $query->get();
        // dd($result);

        return view('report_view.getStaffCollection', compact('from_date', 'to_date', 'staff_id', 'user_id', 'result'));
    }

    // ============================= Damage Report ======================== 

    public function damageReport()
    {
        $all_product    = Product::orderBy('product_name', 'asc')->get();
        $all_brand      = Company::orderBy('created_at', 'desc')->get();
        $all_category   = Category::orderBy('category_name', 'asc')->get();
        $added_by       = User::where('type', 'admin')->get();

        return view('report.damageReport', compact('all_product', 'all_brand', 'all_category', 'added_by'));
    }


    public function getDamageReport(Request $request)
    {
        $date_range  = explode(" - ", $request->date_range);

        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $product_id     = $request->product_id;
        $type       = $request->type;
        $brand_id       = $request->brand_id;
        $category_id    = $request->category_id;

        $query = Damage::with('company', 'user', 'product')->whereBetween('damage_date',  [$from_date, $to_date]);
        if ($product_id) {
            $query->where('product_id', $product_id);
        }
        if ($type) {
            $query->where('type', $type);
        }
        if ($brand_id) {
            $query->whereHas('product', function ($qb) use ($brand_id) {
                $qb->where('company_id', $brand_id);
            });
        }
        if ($category_id) {
            $query->whereHas('product', function ($qb) use ($category_id) {
                $qb->where('category_id', $category_id);
            });
        }

        $result = $query->get();

        $main_date_range = $request->date_range;

        return view('report_view.damageReport', compact('main_date_range', 'product_id', 'brand_id', 'category_id', 'result'));
    }

    // ============================= Damage Return Report ======================== 

    public function damageReturnReport()
    {
        $all_product    = Product::orderBy('product_name', 'asc')->get();
        $all_brand      = Company::orderBy('created_at', 'desc')->get();
        $addedBy        = User::where('type', 'admin')->get();

        return view('report.damageReturn', compact('all_product', 'all_brand', 'addedBy'));
    }


    public function getDamageReturnReport(Request $request)
    {
        $date_range  = explode(" - ", $request->date_range);

        $from_date   = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date     = date("Y-m-d", strtotime(trim($date_range[1])));

        $product_id     = $request->product_id;
        $user_Id        = $request->user_Id;
        $brand_id       = $request->brand_id;

        $query = DamageReturnProduct::with('product', 'damageReturn')
            ->whereHas('damageReturn', function ($qb) use ($from_date, $to_date) {
                $qb->whereBetween('sale_date',  [$from_date, $to_date]);
            });

        if ($product_id) {
            $query->where('product_id', $product_id);
        }
        if ($user_Id) {
            $query->whereHas('damageReturn', function ($qb) use ($user_Id) {
                $qb->where('user_id', $user_Id);
            });
        }
        if ($brand_id) {
            $query->whereHas('product', function ($qb) use ($brand_id) {
                $qb->where('company_id', $brand_id);
            });
        }

        $result = $query->get();

        $main_date_range = $request->date_range;

        return view('report_view.damageReturnReport', compact('main_date_range', 'product_id', 'brand_id', 'result'));
    }
    public function dailysummery()
    {
        $all_bank = Bank::orderBy('bank_name', 'asc')->get();
        return view('report.dailysummery', compact('all_bank'));
    }

    public function getdailysummeryreport(Request $request)
    {

        $bank_id = $request->bank_id;
        // dd($bank_id);
        $date_range  = explode(" - ", $request->date_range);

        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $opening = BankTransaction::where('transaction_date', '<', $from_date)
            ->selectRaw('SUM(debit - credit) as total')
            ->value('total');

        $debit_datas = BankTransaction::with('bank')->when($bank_id > 0, function ($query) use ($bank_id) {
            $query->where('bank_id', $bank_id);
        })->where('debit', '!=', 0)->wherebetween('transaction_date', [$from_date, $to_date])->get();
        $credit_datas = BankTransaction::with('bank')->when($bank_id > 0, function ($query) use ($bank_id) {
            $query->where('bank_id', $bank_id);
        })->where('credit', '!=', 0)->wherebetween('transaction_date', [$from_date, $to_date])->get();

        return view('report_view.getdailysummeryreport', compact('debit_datas', 'credit_datas', 'from_date', 'to_date', 'opening'));
    }

    public function purchasereturnreport()
    {
        $all_supplier = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_bank     = Bank::get();
        $all_user     = User::where('type', 'admin')->get();

        return view('report.purhcasereturnreport', compact('all_supplier',  'all_user', 'all_bank'));
    }

    public function getpurchasereturnreport(Request $request)
    {
        $from_date      = date("Y-m-d", strtotime($request->from_date));
        $to_date        = date("Y-m-d", strtotime($request->to_date));
        $supplier_id    = $request->supplier_id;
        $user_id        = $request->user_id;

        $query          = PurchaseReturn::with('supplier', 'return_product', 'added_by', 'transactionables')
            ->whereBetween('purchase_date', [$from_date, $to_date]);
        if ($supplier_id) {
            $query->where('supplier_id', $supplier_id);
        }
        if ($user_id) {
            $query->where('user_id', $user_id);
        }
        $result = $query->get();
        // dd($result);

        return view('report_view.getpurhcasereturnreport', compact('result', 'supplier_id', 'user_id', 'from_date', 'to_date'));
    }

    public function purchasereturnproductreport()
    {
        $all_supplier   = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_product    = Product::orderBy('product_name', 'asc')->get();
        $all_brand      = Company::get();
        $all_category   = Category::orderBy('category_name', 'asc')->get();

        return view('report.purchasereturnproductreport', compact('all_supplier', 'all_product', 'all_brand', 'all_category'));
    }

    public function getpurchasereturnproductreport(Request $request)
    {
        $date_range  = explode(" - ", $request->date_range);
        $from_date  = date("Y-m-d", strtotime(trim($date_range[0])));
        $to_date    = date("Y-m-d", strtotime(trim($date_range[1])));

        $product_id     = $request->product_id;
        $color_id       = $request->color_id;
        $brand_id       = $request->brand_id;
        $category_id    = $request->category_id;
        $supplier_id    = $request->supplier_id;

        $query = PurchaseReturnProduct::with('purchase_return', 'supplier', 'product');
        $query->whereHas('purchase_return', function ($q) use ($from_date, $to_date) {
            $q->whereBetween('purchase_date', [$from_date, $to_date]);
        });

        if ($product_id) {
            $query->where('product_id', $product_id);
        }

        if ($brand_id) {
            $query->whereHas('product', function ($q) use ($brand_id) {
                $q->where('company_id', $brand_id);
            });
        }
        if ($category_id) {
            $query->whereHas('product', function ($q) use ($category_id) {
                $q->where('category_id', $category_id);
            });
        }

        if ($supplier_id) {
            $query->where('supplier_id', $supplier_id);
        }

        $result = $query->get();

        $main_date_range  = $request->date_range;

        return view('report_view.getpurchasereturnproductreport', compact('result', 'main_date_range'));
    }
}
