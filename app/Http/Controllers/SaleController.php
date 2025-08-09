<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Area;
use App\Models\Bank;
use App\Models\Sale;
use App\Models\User;
use App\Models\Stock;
use App\Models\Branch;
use App\Models\Damage;
use App\Models\Company;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Campaign;
use App\Models\Cashbook;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Pettycash;
use App\Models\ColorStock;
use App\Models\DeleteSale;
use App\Models\SaleReturn;
use App\Models\DamageStock;
use App\Models\SaleProduct;
use App\Models\StaffLedger;
use Illuminate\Http\Request;
use App\Models\RefundExpense;
use App\Models\CourierPayment;
use App\Models\CourierService;
use App\Models\CustomerLedger;
use App\Models\Product_serial;
use App\Models\BankTransaction;
use App\Models\CampaignProduct;
use App\Models\ExpenseCategory;
use Yajra\Datatables\Datatables;
use App\Models\DeleteSaleProduct;
use Illuminate\Support\Facades\DB;
use App\Models\RefundExpenseLedger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;


class SaleController extends Controller
{
    public $branch_id;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->branch_id = Auth::user()->branch_id;
            return $next($request);
        });
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('sale.index');
    }


    public function get_product_discount(Request $request)
    {
        $product_id  = $request->product_id;
        $product_qty = floatval($request->totalQuantity);
        $sale_date   = date('Y-m-d');

        // dd($request->all());
        $campaign = Campaign::where('status', 1)
            ->whereHas('campaignProduct', function ($query) use ($product_id, $sale_date) {
                $query->where('product_id', $product_id)
                    ->whereDate('start_date', '<=', $sale_date)
                    ->whereDate('end_date', '>=', $sale_date);
            })
            ->with(['campaignProduct' => function ($q) use ($product_id) {
                $q->where('product_id', $product_id);
            }])->first();

        if ($campaign && $campaign->campaignProduct->isNotEmpty()) {

            $campaignProduct = CampaignProduct::where('campaign_id', $campaign->id)
                ->where('product_id', $product_id)
                ->where('discount_qty', '<=', $product_qty)
                ->orderBy('discount_qty', 'desc')
                ->first();

            $times = 0;
            $type = "";

            $discount_value = 0;
            if ($campaignProduct) {

                if ($campaignProduct->discount_type == 'free' && $campaignProduct->discount_qty && $campaignProduct->free_qty) {
                    if ($product_qty >= $campaignProduct->discount_qty) {
                        $times = floor($product_qty / $campaignProduct->discount_qty) * $campaignProduct->free_qty;
                        $type = 'free';
                    }
                }
                $discount_values = 0;

                // Amount discount type
                if ($campaignProduct->discount_type == 'amount' && $campaignProduct->discount_qty && $campaignProduct->discount_amount) {
                    if ($product_qty >= $campaignProduct->discount_qty) {
                        $times2 = floor($product_qty / $campaignProduct->discount_qty);
                        $discount_value = $times2 * $campaignProduct->discount_amount;
                        $type = 'amount';
                    }
                }
            }

            return response()->json([
                'type'              => $type,
                'free_qty'          => $times,
                'discount_value'    => $discount_value,
            ]);
        }

        // যদি কোন অফার না থাকে:
        return response()->json([
            'type'    => 'none',
            'message' => 'এই প্রোডাক্টের জন্য কোনো ক্যাম্পেইন ডিসকাউন্ট নেই।',
        ]);
    }


    public function sale_list()
    {
        $posts = Sale::with('added_by', 'customer', 'delivery', 'dsr')->OrderBy('id', 'desc');
        return DataTables::of($posts)
            ->addIndexColumn()
            ->addColumn('action', function ($data) {

                $htmlData = '';
                $htmlData .= '<div class="dropdown">';
                $htmlData .= '<button class="btn btn-primary btn-floating btn-sm" type="button" data-toggle="dropdown"><i class="ti-more-alt"></i></button>';
                $htmlData .= '<div class="dropdown-menu dropdown-menu-right">';

                if ($data->status == 0) {
                    $htmlData .= '<a class="dropdown-item" href="' . route('sale.edit', ['sale' => $data->id]) . '">Edit</a>';
                    $htmlData .= '<a class="dropdown-item" href="' . route('sale.finalsubmit', $data->id) . '">Final Submit</a>';
                }
                // $htmlData .= '<a class="dropdown-item" href="' . route('sale.destroy', $data->id) . '">Delete</a>';
                $htmlData .= '<a class="dropdown-item" href="' . route('sale.show', ['sale' => $data->id]) . '">View</a>';
                $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="dropdown-item tableDelete" title="Delete">Delete</a>';

                $htmlData .= '</div>';
                $htmlData .= '</div>';

                return $htmlData;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        $customers      = Customer::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->orderBy('full_name', 'asc')->get(['id', 'full_name', 'mobile', 'due_amount', 'address']);

        $all_bank       = Bank::orderBy('bank_name', 'asc')->get();
        $all_category   = Category::where('status', 1)->orderBy('id', 'asc')->get();

        $all_supplier   = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_company    = Company::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('status', 1)->orderBy('company_name', 'asc')->get();
        $all_area       = Area::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('status', 1)->orderBy('name', 'asc')->get(['id', 'name']);
        $all_dsr      = User::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('status', 1)->where('degree_id', 4)->orderBy('name', 'asc')->get(['id', 'name']);
        $all_delivery      = User::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('status', 1)->where('degree_id', 5)->orderBy('name', 'asc')->get(['id', 'name']);
        $all_staff      = User::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('status', 1)->orderBy('name', 'asc')->get(['id', 'name']);
        $all_expense      = ExpenseCategory::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('status', 1)->orderBy('category_name', 'asc')->get(['id', 'category_name']);
        $all_refund_expense      = RefundExpense::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->where('status', 1)->orderBy('name', 'asc')->get(['id', 'name']);
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();

        return view('sale.create', compact('customers',  'all_bank', 'all_supplier', 'all_company', 'all_area', 'all_dsr', 'all_branch', 'all_category', 'all_delivery', 'all_staff', 'all_expense', 'all_refund_expense'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        // Assign all incoming values to variables
        $area_id              = $request->area_id;
        $dsr_id               = $request->dsr_id;
        $delivery_id          = $request->delivery_id;
        $remarks              = $request->remarks;
        $invoice              = $request->invoice;
        $grand_total          = $request->grand_total;
        $sale_value_1         = $request->sale_value_1;
        $sale_value_2         = $request->sale_value_2;
        $sale_return_1        = $request->sale_return_1;
        $sale_return_2        = $request->sale_return_2;
        $damage_1             = $request->damage_1;
        $damage_2             = $request->damage_2;
        $due_amount           = $request->due_amount;
        $discount_amount      = $request->discount_amount;
        $branch_id            = $request->branch_id;

        // JSON lists (decode if needed)
        $staff_due_list       = json_decode($request->staff_due_list, true);
        $expense_list         = json_decode($request->expense_list, true);
        $refund_expense_list  = json_decode($request->refund_expense_list, true);
        $customer_due_list    = json_decode($request->customer_due_list, true);
        $banks_datas          = json_decode($request->banks_datas, true);
        $sale_date              = date("Y-m-d", strtotime($request->sale_date));

        if ($invoice != "") {
            $check_invoice = Sale::where('manual_invoice', $invoice)->count();
            if ($check_invoice > 0) {
                $messa_data = [
                    'status' => 'invalid_invoice',
                    'message' => 'Invoice Number Already Taken',
                ];
                return response()->json($messa_data);
            }
        }


        DB::beginTransaction();
        try {

            // 0 = Product ID
            // 1 = Sale Price
            // 2 = box quantity
            // 3 = quantity
            // 4 = free quantity
            // 5 = total amount

            # SERIAL TESTING

            $total_free_quantity = 0;
            $total_sale_quanity  = 0;
            $total_sale_cost     = 0;
            $total_sale_amount   = 0;
            $total_sale_return_cost     = 0;
            $total_sale_return_amount   = 0;
            $total_damage_cost     = 0;
            $total_damage_amount   = 0;
            $total_campaign_dis  = 0;
            $total_staff_due     = 0;
            $total_expense       = 0;
            $total_expense       = 0;
            $total_refund_expense = 0;
            $total_customer_due  = 0;
            $total_collection_amount = 0;

            if (!empty($staff_due_list)) {
                foreach ($staff_due_list as $staff) {
                    $total_staff_due += $staff[1];
                }
            }
            if (!empty($expense_list)) {
                foreach ($expense_list as $expense) {
                    $total_expense += $expense[1];
                }
            }

            if (!empty($refund_expense_list)) {
                foreach ($refund_expense_list as $refund_expense) {
                    $total_refund_expense += $refund_expense[1];
                }
            }
            if (!empty($customer_due_list)) {
                foreach ($customer_due_list as $customer_due) {
                    $total_customer_due += $customer_due[1];
                }
            }
            if (!empty($banks_datas)) {
                foreach ($banks_datas as $bank_data) {
                    $total_collection_amount += $bank_data[2];
                }
            }

            $categories = Category::all();
            foreach ($categories as $idx => $category) {
                $index = $idx + 1;
                $variable = "sale_value_" . $index;
                $variable2 = "sale_return_" . $index;
                $variable3 = "damage_" . $index;

                // dd($variable);

                $value = $$variable ?? 0;      // get variable value or 0 if not set
                $return = $$variable2 ?? 0;
                $damage = $$variable3 ?? 0;

                $total_sale_amount += $value;
                $total_sale_cost += ($value - (($value * $category->profit) / 100));
                $total_sale_return_amount += $return;
                $total_sale_return_cost += ($return - (($return * $category->profit) / 100));
                $total_damage_amount += $damage;
                $total_damage_cost += ($damage - (($damage * $category->profit) / 100));
            }


            $sale_invoice   = "INV-" . time();
            $data                       = new Sale;
            $data->user_id              = Auth::id();
            $data->branch_id            = $branch_id;
            $data->invoice              = $sale_invoice;
            $data->manual_invoice       = $invoice;
            $data->dsr_id               = $dsr_id;
            $data->delivery_id          = $delivery_id;
            $data->area_id              = $area_id;
            $data->total_sale_cost      = $total_sale_cost;
            $data->total_amount         = $total_sale_amount;
            $data->total_discount       = $discount_amount;
            $data->sale_value_1         = $sale_value_1;
            $data->sale_value_2         = $sale_value_2;
            $data->sale_return_1        = $sale_return_1;
            $data->sale_return_2        = $sale_return_2;
            $data->damage_1             = $damage_1;
            $data->damage_2             = $damage_2;
            $data->total_return_amount  = $total_sale_return_amount;
            $data->total_return_cost    = $total_sale_return_cost;
            $data->total_damage_amount  = $total_damage_amount;
            $data->total_damage_cost    = $total_damage_cost;
            $data->total_refund_expense = $total_refund_expense;
            $data->collection_amount    = $total_collection_amount;
            $data->total_staff_due      = $total_staff_due;
            $data->total_customer_due   = $total_customer_due;
            $data->total_expense        = $total_expense;
            $data->remarks              = $remarks;
            $data->sale_date            = $sale_date;
            $data->on_sale_date         = $sale_date . " " . date("H:i:s");
            $data->save();
            // dd($data);
            $sale_id                    = $data->id;

            foreach ($categories as $idx => $category) {
                $index = $idx + 1;
                $variable = "sale_value_" . $index;
                $variable2 = "sale_return_" . $index;
                $variable3 = "damage_" . $index;

                // dd($variable);

                $value = $$variable ?? 0;      // get variable value or 0 if not set
                $return = $$variable2 ?? 0;
                $damage = $$variable3 ?? 0;

                $total_sale_amount = $value;
                $total_sale_cost = ($value - (($value * $category->profit) / 100));
                $total_sale_return_amount = $return;
                $total_sale_return_cost = ($return - (($return * $category->profit) / 100));
                $total_damage_amount = $damage;
                $total_damage_cost = ($damage - (($damage * $category->profit) / 100));


                if ($total_sale_amount > 0) {
                    $data->stockLedgers()->create([
                        'user_id'               => Auth::user()->id,
                        'purpose'               => "Sale",
                        'category_id'           => $category->id,
                        'type'                  => 1,
                        'in'                    => "0",
                        'out'                   => $total_sale_cost,
                        'transaction_date'      => $sale_date,
                        'on_transaction_date'   => $sale_date . ' ' . date('H:i:s')
                    ]);
                    $category->stock_value -= $total_sale_cost;
                    $category->save();
                }
                if ($total_sale_return_amount > 0) {
                    $data->stockLedgers()->create([
                        'user_id'               => Auth::user()->id,
                        'purpose'               => "Sale",
                        'category_id'           => $category->id,
                        'type'                  => 1,
                        'out'                   => "0",
                        'in'                    => $total_sale_return_cost,
                        'transaction_date'      => $sale_date,
                        'on_transaction_date'   => $sale_date . ' ' . date('H:i:s')
                    ]);
                    $category->stock_value += $total_sale_return_cost;
                    $category->save();
                }
                if ($total_damage_cost > 0) {
                    $data->stockLedgers()->create([
                        'user_id'               => Auth::user()->id,
                        'purpose'               => "Sale",
                        'category_id'           => $category->id,
                        'type'                  => 2,
                        'out'                   => "0",
                        'in'                    => $total_damage_cost,
                        'transaction_date'      => $sale_date,
                        'on_transaction_date'   => $sale_date . ' ' . date('H:i:s')
                    ]);
                    $category->damage_stock += $total_damage_cost;
                    $category->save();
                }
            }


            if (!empty($banks_datas)) {
                foreach ($banks_datas as $bank_data) {
                    $bank_id = $bank_data[0];
                    $referance_no = $bank_data[1];
                    $collection_amount = $bank_data[2];
                    $bank_infos                             = Bank::find($bank_id);
                    # BANK TRANSACTION DATA
                    $transaction_data                        = new BankTransaction;
                    $transaction_data['user_id']             = Auth::id();
                    $transaction_data['bank_id']             = $bank_id;
                    $transaction_data['branch_id']           = $branch_id;
                    $transaction_data['type']                = 22;
                    $transaction_data['purpose']             = "Sale Collection";
                    $transaction_data['tranaction_note']     = $referance_no;
                    $transaction_data['debit']              = $collection_amount;
                    $transaction_data['transaction_date']    = $sale_date;
                    $transaction_data['on_transaction_date'] = $sale_date . " " . date("H:i:s");
                    $transaction_data->save();


                    $data->transactionables()->save($transaction_data);

                    $bank_infos->bank_balance    = $bank_infos->bank_balance + $collection_amount;
                    $bank_infos->save();
                }
            }

            if (!empty($staff_due_list)) {
                foreach ($staff_due_list as $due) {
                    $staff_id       = $due[0];
                    $amount         = $due[1];

                    if ($staff_id && $amount > 0) {
                        $staff_ledger                       = new StaffLedger();
                        $staff_ledger->user_id              = Auth::user()->id;
                        $staff_ledger->branch_id            = $branch_id;
                        $staff_ledger->staff_id             = $staff_id;
                        $staff_ledger->sale_id              = $sale_id;
                        $staff_ledger->debit                = $amount;
                        $staff_ledger->remarks              = $remarks;
                        $staff_ledger->transaction_date     = $sale_date;
                        $staff_ledger->on_transaction_date  = $sale_date . " " . date("H:i:s");
                        $staff_ledger->save();

                        $staff = User::find($staff_id);
                        $staff->balance += $amount;
                        $staff->save();
                    }
                }
            }
            if (!empty($customer_due_list)) {
                foreach ($customer_due_list as $customer_due) {
                    $customer_id       = $customer_due[0];
                    $amount         = $customer_due[1];

                    if ($customer_id && $amount > 0) {
                        $staff_ledger = new CustomerLedger();
                        $staff_ledger->user_id = Auth::user()->id;
                        $staff_ledger->branch_id = $branch_id;
                        $staff_ledger->customer_id = $customer_id;
                        $staff_ledger->sale_id  = $sale_id;
                        $staff_ledger->debit = $amount;
                        $staff_ledger->remarks = $remarks;
                        $staff_ledger->type = 1;
                        $staff_ledger->purpose = "Daily Sale";
                        $staff_ledger->transaction_date = $sale_date;
                        $staff_ledger->on_transaction_date = $sale_date . " " . date("H:i:s");
                        $staff_ledger->save();

                        $customer_info           = Customer::find($customer_id);
                        $customer_info->due_amount += $amount;
                        $customer_info->save();
                    }
                }
            }

            if (!empty($expense_list)) {
                foreach ($expense_list as $expense) {
                    $expense_id     = $expense[0];
                    $amount         = $expense[1];

                    if ($expense_id && $amount > 0) {
                        $payment_data                   = new Expense();
                        $payment_data->user_id          = Auth::id();
                        $payment_data->category_id      = $expense_id;
                        $payment_data->branch_id        = $branch_id;
                        $payment_data->sale_id          = $sale_id;
                        $payment_data->expense_amount   = $amount;
                        $payment_data->remarks          = $remarks;
                        $payment_data->expense_date     = $sale_date;
                        $payment_data->on_expense_date  = $sale_date . " " . date("H:i:s");
                        $payment_data->save();
                    }
                }
            }
            if (!empty($refund_expense_list)) {
                foreach ($refund_expense_list as $refund_expense) {
                    $refund_expense_id     = $refund_expense[0];
                    $refund_expense_amount = $refund_expense[1];

                    if ($refund_expense_id && $refund_expense_amount > 0) {
                        $payment_data                   = new RefundExpenseLedger();
                        $payment_data->user_id          = Auth::id();
                        $payment_data->branch_id        = $branch_id;
                        $payment_data->refund_expense_id = $refund_expense_id;
                        $payment_data->sale_id          = $sale_id;
                        $payment_data->debit            = $refund_expense_amount;
                        $payment_data->remarks          = $remarks;
                        $payment_data->transaction_date     = $sale_date;
                        $payment_data->on_transaction_date  = $sale_date . " " . date("H:i:s");
                        $payment_data->save();

                        $expense_info              = RefundExpense::find($refund_expense_id);
                        $expense_info->balance    += $refund_expense_amount;
                        $expense_info->save();
                    }
                }
            }

            DB::commit();

            $response_data = [
                'status'    => 'success',
                'message'   => 'Sale invoice create successfully',
                'sale_id'   => $sale_id,
            ];

            return response()->json($response_data);
        } catch (\Exception $e) {
            DB::rollBack();
            // Error response
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function finalstore(Request $request)
    {
        // dd($request->all());
        $sale_id                    = $request->sale_id;
        $invoice_data               = json_decode($request->invoice_product);
        $due_list                   = json_decode($request->due_list);
        $expense_list               = json_decode($request->expense_list);
        $customer_due_list          = json_decode($request->customer_due_list);
        $staff_id                   = $request->staff_id;
        $area_id                    = $request->area_id;
        $grand_total                = $request->grand_total;
        $invoice                    = $request->invoice;
        $remarks                    = $request->remarks;
        $collection_amount          = $request->collection_amount;
        $collection_method          = $request->collection_method;
        $discount_amount            = $request->discount_amount;
        $total_campaign_discount    = $request->total_campaign_discount;
        $sale_date              = date("Y-m-d", strtotime($request->sale_date));
        $data = Sale::find($sale_id);


        DB::beginTransaction();
        try {

            // 0 = Product ID
            // 1 = Sale Price
            // 2 = box quantity
            // 3 = quantity
            // 4 = free quantity
            // 5 = damage rate
            // 6 = damage quantity

            # SERIAL TESTING
            $total_box_quantity  = 0;
            $total_return_cost   = 0;
            $total_quantity      = 0;
            $total_free_quantity = 0;
            $total_sale_quanity  = 0;
            $total_sale_cost     = 0;
            $total_sale_amount   = 0;
            $total_damage_amount = 0;
            $total_damage_qty    = 0;
            $totalexpense = 0;
            $totalcustomerdue = 0;
            $totalstaffdue = 0;
            foreach ($invoice_data as $key => $value) {

                $test_product_id    = $value[0];
                $text_sale_price    = $value[1];
                $text_box_quantity  = $value[2];
                $test_quantity      = $value[3];
                $test_free_quantity = $value[4];
                $test_damage_rate   = $value[5];
                $test_damage_qty    = $value[6];

                $check_product_info       = Product::find($test_product_id);
                $sumqty = ($check_product_info->box_size * $text_box_quantity) + $test_quantity;
                $sale_product_info = SaleProduct::where('sale_id', $sale_id)->where('product_id', $test_product_id)->first();

                $total_box_quantity       += $text_box_quantity;
                $total_quantity           += $test_quantity;
                $total_free_quantity      += $test_free_quantity;

                $total_sale_quanity         += $sumqty;
                $test_sale_amount           = $text_sale_price * $sumqty;
                $total_sale_amount          += $test_sale_amount;
                $total_damage_amount        += ($test_damage_rate * $test_damage_qty);
                $total_damage_qty           += $test_damage_qty;
                if ($sale_product_info) {
                    $total_return_cost      += $sale_product_info->purchase_price * $sumqty;
                }
            }

            foreach ($expense_list as $index => $expense) {
                $totalexpense += $expense[1];
            }
            foreach ($customer_due_list as $value => $due) {
                $totalcustomerdue += $due[1];
            }
            foreach ($due_list as $key => $staff_due) {
                $totalstaffdue += $staff_due[1];
            }


            $total_final_return_amount  = ceil($data->total_amount - ($total_sale_amount + $total_damage_amount));
            $final_amount               = $total_final_return_amount;
            $discountPercentage = $final_amount > 0 ? ($discount_amount / $final_amount) * 100 : 0;
            $due_amount = ($final_amount - ($totalexpense + $discount_amount + $collection_amount + $totalstaffdue + $totalcustomerdue + $total_campaign_discount));
            if ($due_amount != 0) {
                return $response_data = [
                    'status' => 'color_stock_not_availabe',
                    'message' => 'Due amount not 0',

                ];
                return response()->json($response_data);
            }

            $sale_invoice   = "INV-" . time();
            $data->user_id                      = Auth::id();
            $data->invoice                      = $sale_invoice;
            $data->manual_invoice               = $invoice;
            $data->staff_id                     = $staff_id;
            $data->area_id                      = $area_id;
            $data->total_amount                 = $final_amount;
            $data->total_sale_cost             -= ($total_return_cost);
            $data->total_return_amount          = $total_sale_amount;
            $data->total_return_free_quantity   = $total_free_quantity;
            $data->total_return_quantity        = $total_sale_quanity;
            $data->total_sale_quantity         -= $total_sale_quanity;
            $data->total_damage_amount          = $total_damage_amount;
            $data->total_damage_quantity        = $total_damage_qty;
            $data->collection_amount            = $collection_amount;
            $data->total_staff_due              = $totalstaffdue;
            $data->total_customer_due           = $totalcustomerdue;
            $data->total_expense                = $totalexpense;
            $data->total_discount               = $discount_amount;
            $data->discount_percentage          = $discountPercentage;
            $data->campaign_discount            = $total_campaign_discount;
            $data->remarks                      = $remarks;
            $data->sale_date                    = $sale_date;
            $data->on_sale_date                 = $sale_date . " " . date("H:i:s");
            $data->status                       = 1;
            $data->save();
            $sale_id                    = $data->id;


            foreach ($invoice_data as $sale_data) {
                $product_id    = $sale_data[0];
                $sale_price    = $sale_data[1];
                $box_quantity  = $sale_data[2];
                $quantity      = $sale_data[3];
                $free_quantity = $sale_data[4];
                $damage_rate   = $sale_data[5];
                $damage_qty    = $sale_data[6];

                $stock_infos_siam   = Stock::where('product_id', $product_id)->first();
                $check_product_info       = Product::find($product_id);
                $sumqty = ($check_product_info->box_size * $box_quantity) + ($quantity + $free_quantity);

                $checkSaleProduct = SaleProduct::where('sale_id', $sale_id)->where('product_id', $product_id)->first();

                // Reset campaign values
                if ($checkSaleProduct) {
                    $total_prev_qty    = $checkSaleProduct->single_quantity + ($checkSaleProduct->box_quantity * $check_product_info->box_size);
                    $total_return_qty  = ($check_product_info->box_size * $box_quantity) + $quantity;
                    $final_qty         =  $total_prev_qty - $total_return_qty;
                } else {
                    $final_qty =  ($check_product_info->box_size * $box_quantity) + $quantity;
                }
                $campaign_discount = 0;

                // dd($final_qty);
                // Find active campaign for this product
                $campaign = Campaign::where('status', 1)
                    ->whereHas('campaignProduct', function ($query) use ($product_id, $sale_date) {
                        $query->where('product_id', $product_id)
                            ->whereDate('start_date', '<=', $sale_date)
                            ->whereDate('end_date', '>=', $sale_date);
                    })
                    ->with(['campaignProduct' => function ($q) use ($product_id) {
                        $q->where('product_id', $product_id);
                    }])->first();

                if ($campaign && $campaign->campaignProduct->isNotEmpty()) {
                    $campaignProduct = CampaignProduct::where('campaign_id', $campaign->id)
                        ->where('product_id', $product_id)
                        ->where('discount_qty', '<=', $final_qty)
                        ->orderBy('discount_qty', 'desc')
                        ->first();

                    if ($campaignProduct) {
                        if ($campaignProduct->discount_type == 'free' && $campaignProduct->discount_qty && $campaignProduct->free_qty) {
                            $times    = floor($final_qty / $campaignProduct->discount_qty);
                            $free_qty = $times * $campaignProduct->free_qty;
                            // $saleProduct->free_quantity = $free_qty;
                            // $total_free_qty += $free_qty;
                        } elseif ($campaignProduct->discount_type == 'amount' && $campaignProduct->discount_amount) {
                            $times = floor($final_qty / $campaignProduct->discount_qty);
                            $campaign_discount = $times * $campaignProduct->discount_amount;
                        }
                    }
                }

                // dd($campaign_discount);
                if ($checkSaleProduct) {
                    $checkSaleProduct->sale_price           = $sale_price;
                    $checkSaleProduct->damage_quantity      = $damage_qty;
                    $checkSaleProduct->damage_rate          = $damage_rate;
                    $checkSaleProduct->campaign_discount    = $campaign_discount;
                    $checkSaleProduct->damage_value         = ($damage_qty * $damage_rate);
                    $checkSaleProduct->return_quantity      = ($check_product_info->box_size * $box_quantity) + $quantity;
                    $checkSaleProduct->return_amount        = $sale_price * ($sumqty - $free_quantity);
                    $checkSaleProduct->return_free_quantity = $free_quantity;
                    $checkSaleProduct->save();
                } else {
                    $checkSaleProduct                   = new SaleProduct();
                    $checkSaleProduct->sale_id          = $sale_id;
                    $checkSaleProduct->product_id       = $product_id;
                    $checkSaleProduct->company_id       = $check_product_info->company_id;
                    $checkSaleProduct->purchase_price   = $check_product_info->purchase_price;
                    $checkSaleProduct->sale_price       = $sale_price;
                    $checkSaleProduct->single_quantity  = 0;
                    $checkSaleProduct->box_quantity     = 0;
                    $checkSaleProduct->free_quantity    = 0;
                    $checkSaleProduct->total_quantity   = 0;
                    $checkSaleProduct->sale_date        = $sale_date;
                    $checkSaleProduct->on_sale_date     = $sale_date . " " . date("H:i:s");
                    $checkSaleProduct->damage_quantity  = $damage_qty;
                    $checkSaleProduct->damage_rate      = $damage_rate;
                    $checkSaleProduct->damage_value     = ($damage_qty * $damage_rate);
                    $checkSaleProduct->return_quantity  = ($check_product_info->box_size * $box_quantity) + $quantity;
                    $checkSaleProduct->return_amount    = $sale_price * ($sumqty - $free_quantity);
                    $checkSaleProduct->return_free_quantity = $free_quantity;
                    $checkSaleProduct->save();
                }
                $current_value          = $sale_price * ($sumqty - $free_quantity);
                $db_stock_value         = $stock_infos_siam->purchase_price * $stock_infos_siam->available_stock;
                $final_stock_value      = $db_stock_value + $current_value;
                $final_stock_quantity   = $stock_infos_siam->available_stock + $sumqty;

                if ($final_stock_quantity > 0) {
                    $avarage_purchase_price = $final_stock_value / $final_stock_quantity;
                } else {
                    $avarage_purchase_price = $sale_price;
                }
                $stock_infos_siam->available_stock   +=  $sumqty;
                $stock_infos_siam->save();

                if ($sumqty > 0) {
                    $checkSaleProduct->productLedgers()->create([
                        'user_id'               => Auth::user()->id,
                        'purpose'               => "Daily Sale Return",
                        'product_id'            => $product_id,
                        'out'                   => "0",
                        'in'                   => $sumqty,
                        'transaction_date'      => $sale_date,
                        'on_transaction_date'   => $sale_date . ' ' . date('H:i:s')
                    ]);
                }

                if ($damage_qty > 0) {
                    $product_data                   = new Damage();
                    $product_data->company_id       = $check_product_info->company_id;
                    $product_data->user_id          = Auth::user()->id;
                    $product_data->product_id       = $product_id;
                    $product_data->purchase_price   = $damage_rate;
                    $product_data->box_size         = $check_product_info->box_size;
                    $product_data->box_quantity     = 0;
                    $product_data->single_quantity  = $damage_qty;
                    $product_data->total_quantity   = $damage_qty;
                    $product_data->total_price      = ($damage_qty * $damage_rate);
                    $product_data->damage_date      = $sale_date;
                    $product_data->note             = $remarks;
                    $product_data->type             = 'Sale';
                    $product_data->sale_id          = $sale_id;
                    $product_data->save();
                }

                $damage_stock = DamageStock::where('product_id', $product_id)->first();

                if (!$damage_stock) {
                    $stock_data                         = new DamageStock();
                    $stock_data->user_id                = Auth::user()->id;
                    $stock_data->company_id             = $check_product_info->company_id;
                    $stock_data->product_id             = $product_id;
                    $stock_data->available_quantity     = $damage_qty;
                    $stock_data->purchase_price         = $damage_rate;
                    $stock_data->save();
                } else {
                    $current_damage_value   = $damage_rate * $damage_qty;
                    $db_stock_value         = $damage_stock->purchase_price * $damage_stock->available_quantity;
                    $final_stock_value      = $db_stock_value + $current_damage_value;
                    $final_stock_quantity   = $damage_stock->available_quantity + $damage_qty;
                    if ($final_stock_quantity > 0) {
                        $avarage_price = $final_stock_value / $final_stock_quantity;
                    } else {
                        $avarage_price = $damage_rate;
                    }

                    $damage_stock->purchase_price             = $avarage_price;
                    $damage_stock->available_quantity         = $final_stock_quantity;
                    $damage_stock->save();
                }
            }

            if ($collection_method > 0 && $collection_amount > 0) {
                $bank_infos                             = Bank::find($collection_method);
                # BANK TRANSACTION DATA
                $transaction_data                        = new BankTransaction;
                $transaction_data['user_id']             = Auth::id();
                $transaction_data['bank_id']             = $collection_method;
                $transaction_data['type']                = 22;
                $transaction_data['purpose']             = "Sale Collection";
                // $transaction_data['tranaction_note']     = $referance_no;
                $transaction_data['debit']              = $collection_amount;
                $transaction_data['transaction_date']    = $sale_date;
                $transaction_data['on_transaction_date'] = $sale_date . " " . date("H:i:s");
                $transaction_data->save();


                $data->transactionables()->save($transaction_data);

                $bank_infos->bank_balance    = $bank_infos->bank_balance + $collection_amount;
                $bank_infos->save();
            }

            foreach ($due_list as $due) {
                $staff_id       = $due[0];
                $amount         = $due[1];

                if ($staff_id && $amount > 0) {
                    $staff_ledger                       = new StaffLedger();
                    $staff_ledger->user_id              = Auth::user()->id;
                    $staff_ledger->staff_id             = $staff_id;
                    $staff_ledger->sale_id              = $sale_id;
                    $staff_ledger->debit                = $amount;
                    $staff_ledger->remarks              = $remarks;
                    $staff_ledger->transaction_date     = $sale_date;
                    $staff_ledger->on_transaction_date  = $sale_date . " " . date("H:i:s");
                    $staff_ledger->save();

                    $staff = User::find($staff_id);
                    $staff->balance += $amount;
                    $staff->save();
                }
            }
            foreach ($customer_due_list as $customer_due) {
                $customer_id       = $customer_due[0];
                $amount         = $customer_due[1];

                if ($customer_id && $amount > 0) {
                    $staff_ledger = new CustomerLedger();
                    $staff_ledger->user_id = Auth::user()->id;
                    $staff_ledger->customer_id = $customer_id;
                    $staff_ledger->sale_id  = $sale_id;
                    $staff_ledger->debit = $amount;
                    $staff_ledger->remarks = $remarks;
                    $staff_ledger->type = 1;
                    $staff_ledger->purpose = "Daily Sale";
                    $staff_ledger->transaction_date = $sale_date;
                    $staff_ledger->on_transaction_date = $sale_date . " " . date("H:i:s");
                    $staff_ledger->save();

                    $customer_info           = Customer::find($customer_id);
                    $customer_info->due_amount += $amount;
                    $customer_info->save();
                }
            }
            foreach ($expense_list as $expense) {
                $expense_id     = $expense[0];
                $amount         = $expense[1];

                if ($expense_id && $amount > 0) {
                    $payment_data                   = new Expense();
                    $payment_data->user_id          = Auth::id();
                    $payment_data->category_id      = $expense_id;
                    $payment_data->sale_id          = $sale_id;
                    $payment_data->expense_amount   = $amount;
                    $payment_data->remarks          = $remarks;
                    $payment_data->expense_date     = $sale_date;
                    $payment_data->on_expense_date  = $sale_date . " " . date("H:i:s");
                    $payment_data->save();
                }
            }

            DB::commit();

            $response_data = [
                'status'    => 'success',
                'message'   => 'Sale invoice create successfully',
                'sale_id'   => $sale_id,
            ];

            return response()->json($response_data);
        } catch (\Exception $e) {
            DB::rollBack();
            // Error response
            return response()->json(['status' => 'error',  'message' => $e->getMessage() . " " . $e->getLine()]);
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    public function show(Sale $sale)
    {
        $setting = Setting::first();

        return view('sale.show', compact('sale', 'setting'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    public function edit(Sale $sale)
    {
        $customers      = Customer::orderBy('full_name', 'asc')->get(['id', 'full_name', 'mobile', 'due_amount', 'address']);
        $sale_product   = SaleProduct::where('sale_id', $sale->id)->pluck('product_id')->toArray();
        $all_product  = Product::whereHas('stock', function ($e) {
            $e->where('available_stock', '>', 0);
        })->whereNotIn('id', $sale_product)
            ->get();
        $all_bank       = Bank::orderBy('bank_name', 'asc')->get();
        $all_brand      = Brand::orderBy('brand_name', 'asc')->get();
        $all_category   = Category::orderBy('category_name', 'asc')->get();
        $all_supplier   = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_company    = Company::where('status', 1)->orderBy('company_name', 'asc')->get();
        $all_area       = Area::where('status', 1)->orderBy('name', 'asc')->get(['id', 'name']);
        $all_staff      = User::where('status', 1)->orderBy('name', 'asc')->get(['id', 'name']);

        return view('sale.edit', compact('sale', 'customers', 'all_product', 'all_bank', 'all_brand', 'all_category', 'all_supplier', 'all_company', 'all_area', 'all_staff'));
    }
    public function finalsubmit($id)
    {
        $sale = Sale::with('staff', 'sale_product', 'sale_product.product', 'sale_product.product.stock')->where('id', $id)->first();
        $customers      = Customer::orderBy('full_name', 'asc')->get(['id', 'full_name', 'mobile', 'due_amount', 'address']);
        $expenses      = ExpenseCategory::orderBy('category_name', 'asc')->get(['id', 'category_name']);
        $sale_product   = SaleProduct::where('sale_id', $sale->id)->pluck('product_id')->toArray();
        $all_product  = Product::whereHas('stock', function ($e) {
            $e->where('available_stock', '>', 0);
        })->whereNotIn('id', $sale_product)
            ->get();

        $all_bank       = Bank::orderBy('bank_name', 'asc')->get();
        $all_brand      = Brand::orderBy('brand_name', 'asc')->get();
        $all_category   = Category::orderBy('category_name', 'asc')->get();
        $all_supplier   = Supplier::orderBy('supplier_name', 'asc')->get();
        $all_company    = Company::where('status', 1)->orderBy('company_name', 'asc')->get();
        $all_area       = Area::where('status', 1)->orderBy('name', 'asc')->get(['id', 'name']);
        $all_staff      = User::where('status', 1)->orderBy('name', 'asc')->get(['id', 'name']);

        return view('sale.final', compact('customers', 'all_product', 'all_bank', 'all_brand', 'all_category', 'all_supplier', 'all_company', 'all_area', 'all_staff', 'sale', 'expenses'));
    }


    public function update(Request $request, Sale $sale)
    {
        $invoice_data           = json_decode($request->invoice_product);
        $staff_id               = $request->staff_id;
        $area_id                = $request->area_id;
        $grand_total            = $request->grand_total;
        $invoice                = $request->invoice;
        $remarks                = $request->remarks;
        $sale_date              = date("Y-m-d", strtotime($request->sale_date));


        DB::beginTransaction();
        try {

            // 0 = Product ID
            // 1 = Sale Price
            // 2 = box quantity
            // 3 = quantity
            // 4 = free quantity
            // 5 = total amount

            # SERIAL TESTING
            $total_box_quantity  = 0;
            $total_quantity      = 0;
            $total_free_quantity = 0;
            $total_sale_quanity  = 0;
            $total_sale_cost     = 0;
            $total_sale_amount   = 0;
            $total_campaign_dis  = 0;
            foreach ($invoice_data as $key => $value) {

                $test_product_id    = $value[0];
                $text_sale_price    = $value[1];
                $text_box_quantity  = $value[2];
                $test_quantity      = $value[3];
                $test_free_quantity = $value[4];
                $test_total_amount  = $value[5];

                $check_product_info       = Product::find($test_product_id);
                $check_stock_info_siam    = Stock::where('product_id', $test_product_id)->first();
                $previous = SaleProduct::where('sale_id', $sale->id)->where('product_id', $test_product_id)->first();
                $sumqty = ($check_product_info->box_size * $text_box_quantity) + ($test_quantity + $test_free_quantity);
                if ($previous) {
                    $previousqty = ($previous->total_quantity + $previous->free_quantity);
                }
                $total_row_sum_quantity   = $sumqty - $test_free_quantity;

                // ===================== Campaign Discount ======================
                $campaign = Campaign::where('status', 1)
                    ->whereHas('campaignProduct', function ($query) use ($test_product_id, $sale_date) {
                        $query->where('product_id', $test_product_id)
                            ->whereDate('start_date', '<=', $sale_date)
                            ->whereDate('end_date', '>=', $sale_date);
                    })
                    ->with(['campaignProduct' => function ($q) use ($test_product_id) {
                        $q->where('product_id', $test_product_id);
                    }])->first();

                $discount_valuse = 0;
                if ($campaign && $campaign->campaignProduct->isNotEmpty()) {
                    $campaignProduct = CampaignProduct::where('campaign_id', $campaign->id)
                        ->where('product_id', $test_product_id)
                        ->where('discount_qty', '<=', $total_row_sum_quantity)
                        ->orderBy('discount_qty', 'desc')
                        ->first();



                    if ($campaignProduct) {
                        if ($campaignProduct->discount_type == 'amount' &&  $campaignProduct->discount_amount > 0) {

                            if ($total_row_sum_quantity >= $campaignProduct->discount_qty) {
                                $times2 = floor($total_row_sum_quantity / $campaignProduct->discount_qty);
                                $discount_valuse = $times2 * $campaignProduct->discount_amount;
                            }
                        }
                    }
                }
                $total_campaign_dis += $discount_valuse;

                // ===================== Campaign Discount ======================

                if (!$check_stock_info_siam) {
                    $response_data = [
                        'status' => 'color_stock_not_availabe',
                        'message' => 'Stock Not Found' . $check_product_info->product_name,
                    ];
                    return response()->json($response_data);
                }

                if ($check_stock_info_siam->available_stock + $previousqty < $sumqty) {
                    $response_data = [
                        'status' => 'color_stock_not_availabe',
                        'message' => 'Sale Quantity Bigger Then Available Stock - ' . $check_product_info->product_name,
                    ];
                    return response()->json($response_data);
                }

                $total_box_quantity       += $text_box_quantity;
                $total_quantity           += $test_quantity;
                $total_free_quantity      += $test_free_quantity;

                $total_sale_quanity       += $sumqty - $test_free_quantity;

                $test_sale_cost           = $check_stock_info_siam->purchase_price * ($sumqty - $test_free_quantity);
                $test_sale_amount         = $text_sale_price * ($sumqty - $test_free_quantity);
                $total_sale_cost          += $test_sale_cost;
                $total_sale_amount        += $test_sale_amount;
            }

            $sale_invoice   = "INV-" . time();

            $sale->total_sale_cost      = $total_sale_cost;
            $sale->total_amount         = $total_sale_amount;
            $sale->total_box_quantity   = $total_box_quantity;
            $sale->total_quantity       = $total_quantity;
            $sale->total_free_quantity  = $total_free_quantity;
            $sale->total_sale_quantity  = $total_sale_quanity;
            $sale->campaign_discount    = $total_campaign_dis;
            $sale->remarks              = $remarks;
            $sale->sale_date            = $sale_date;
            $sale->on_sale_date         = $sale_date . " " . date("H:i:s");
            $sale->save();
            $sale_id                    = $sale->id;


            foreach ($invoice_data as $sale_data) {
                $product_id    = $sale_data[0];
                $sale_price    = $sale_data[1];
                $box_quantity  = $sale_data[2];
                $quantity      = $sale_data[3];
                $free_quantity = $sale_data[4];
                $total_amount  = $sale_data[5];
                $previousqty = 0;


                $stock_infos_siam   = Stock::where('product_id', $product_id)->first();
                $check_product_info       = Product::find($product_id);
                $sumqty = ($check_product_info->box_size * $box_quantity) + ($quantity + $free_quantity);

                $sale_cost_per = $stock_infos_siam->purchase_price;
                $previousqty = 0;
                $sale_datas = SaleProduct::where('sale_id', $sale->id)->where('product_id', $product_id)->first();
                if ($sale_datas) {
                    $previousqty = ($sale_datas->total_quantity + $sale_datas->free_quantity);
                }

                // ================== Campaign Calculation =================


                $totalQty = ($box_quantity * $check_product_info->box_size) +  $quantity;



                $campaign = Campaign::where('status', 1)
                    ->whereHas('campaignProduct', function ($query) use ($product_id, $sale_date) {
                        $query->where('product_id', $product_id)
                            ->whereDate('start_date', '<=', $sale_date)
                            ->whereDate('end_date', '>=', $sale_date);
                    })
                    ->with(['campaignProduct' => function ($q) use ($product_id) {
                        $q->where('product_id', $product_id);
                    }])->first();

                $discount_valuse = 0;
                if ($campaign && $campaign->campaignProduct->isNotEmpty()) {
                    $campaignProduct = CampaignProduct::where('campaign_id', $campaign->id)
                        ->where('product_id', $product_id)
                        ->where('discount_qty', '<=', $totalQty)
                        ->orderBy('discount_qty', 'desc')
                        ->first();



                    if ($campaignProduct) {
                        if ($campaignProduct->discount_type == 'amount' &&  $campaignProduct->discount_amount > 0) {

                            if ($totalQty >= $campaignProduct->discount_qty) {
                                $times2 = floor($totalQty / $campaignProduct->discount_qty);
                                $discount_valuse = $times2 * $campaignProduct->discount_amount;
                            }
                        }
                    }
                }

                // ================== Campaign Calculation =================

                if ($sale_datas) {
                    $sale_datas->sale_price        = $sale_price;
                    $sale_datas->single_quantity   = $quantity;
                    $sale_datas->box_quantity      = $box_quantity;
                    $sale_datas->free_quantity     = $free_quantity;
                    $sale_datas->campaign_discount = $discount_valuse;
                    $sale_datas->total_quantity    = ($check_product_info->box_size * $box_quantity) + $quantity;
                    $sale_datas->save();
                } else {
                    $sale_datas                     = new SaleProduct();
                    $sale_datas->sale_id            = $sale_id;
                    $sale_datas->product_id         = $product_id;
                    $sale_datas->company_id         = $check_product_info->company_id;
                    $sale_datas->purchase_price     = $sale_cost_per;
                    $sale_datas->sale_price         = $sale_price;
                    $sale_datas->single_quantity    = $quantity;
                    $sale_datas->box_quantity       = $box_quantity;
                    $sale_datas->free_quantity      = $free_quantity;
                    $sale_datas->campaign_discount  = $discount_valuse;

                    $sale_datas->total_quantity     = ($check_product_info->box_size * $box_quantity) + $quantity;
                    $sale_datas->sale_date          = $sale_date;
                    $sale_datas->on_sale_date       = $sale_date . " " . date("H:i:s");
                    $sale_datas->save();
                }
                $updateqty = ($sumqty - $previousqty);

                if ($updateqty > 0) {
                    $sale_datas->productLedgers()->create([
                        'user_id'               => Auth::user()->id,
                        'purpose'               => "Sale",
                        'product_id'            => $product_id,
                        'in'                    => "0",
                        'out'                   => $updateqty,
                        'transaction_date'      => $sale_date,
                        'on_transaction_date'   => $sale_date . ' ' . date('H:i:s')
                    ]);
                }
                if ($updateqty < 0) {
                    $sale_datas->productLedgers()->create([
                        'user_id'               => Auth::user()->id,
                        'purpose'               => "Sale",
                        'product_id'            => $product_id,
                        'out'                    => "0",
                        'in'                   => ($updateqty * -1),
                        'transaction_date'      => $sale_date,
                        'on_transaction_date'   => $sale_date . ' ' . date('H:i:s')
                    ]);
                }

                $stock_infos_siam->available_stock   -= $updateqty;
                $stock_infos_siam->save();
            }

            DB::commit();

            return $response_data = [
                'status'    => 'success',
                'message'   => 'Sale invoice create successfully',
                'sale_id'   => $sale_id,
            ];

            return response()->json($response_data);
        } catch (\Exception $e) {
            DB::rollBack();
            // Error response
            return response()->json(['status' => 'error',  'message' => $e->getMessage() . " " . $e->getLine()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    // public function destroy(Sale $sale)
    // {
    //     $sale->load('sale_product', 'sale_product.product', 'transactionables', 'staff_ledger', 'customerledger', 'expense');
    //     // dd($sale);

    //     DB::beginTransaction();
    //     try {
    //         $customer_id            = $sale->customer_id;
    //         $total_amount           = $sale->total_amount;
    //         $total_discount         = $sale->total_discount;
    //         $total_quantity         = $sale->total_quantity;
    //         $collection_amount      = $sale->collection_amount;
    //         $delivery_charge        = $sale->delivery_charge;
    //         $ledger_info            = CustomerLedger::where('sale_id', $sale->id)->first();

    //         $final_due_amount       = $ledger_info->debit - ($ledger_info->credit + $ledger_info->discount);

    //         $sale_products = $sale->sale_product;
    //         foreach ($sale_products as $key => $value) {

    //             $product_id = $value->product_id;
    //             $purchase_price = $value->sale_price;
    //             $return_quantity = $value->return_quantity;
    //             $quantity   = (($value->box_quantity * $value->product->box_size) + ($value->single_quantity + $value->free_quantity)) - $value->return_quantity;
    //             $damage_qty = $value->damage_quantity;
    //             $damage_rate = $value->damage_rate;

    //             $damage_stock = DamageStock::where('product_id', $product_id)->first();

    //             if ($damage_stock->available_quantity < $damage_qty) {
    //                 $response_data = [
    //                     'status' => 'color_stock_not_availabe',
    //                     'message' => 'Damage Stock Not Found for Product - ' . $value->product->product_name,
    //                 ];
    //                 return response()->json($response_data);
    //             }

    //             $current_damage_value   = $damage_rate * $damage_qty;
    //             $damage_stock_value         = $damage_stock->purchase_price * $damage_stock->available_quantity;
    //             $final_stock_value      = $damage_stock_value - $current_damage_value;
    //             $damage_stock_quantity      = $damage_stock->available_quantity - $damage_qty;
    //             if ($damage_stock_quantity > 0) {
    //                 $avarage_price = $final_stock_value / $damage_stock_quantity;
    //             } else {
    //                 $avarage_price = $damage_rate;
    //             }

    //             $damage_stock->purchase_price             = $avarage_price;
    //             $damage_stock->available_quantity         -= $damage_qty;
    //             $damage_stock->save();


    //             $product_main_stock = Stock::where('product_id', $product_id)->first();

    //             $db_stock_value         = $product_main_stock->purchase_price * $product_main_stock->available_stock;
    //             $final_stock_value      = ($purchase_price * $quantity) + $db_stock_value;
    //             $final_stock_quantity   = $quantity + $product_main_stock->available_stock;

    //             if ($product_main_stock->available_stock > 0) {
    //                 $avarage_purchase_price = $final_stock_value / $final_stock_quantity;
    //             } else {
    //                 $avarage_purchase_price = $purchase_price;
    //             }

    //             $stock_data                     = Stock::find($product_main_stock->id);
    //             $stock_data->purchase_price     = $avarage_purchase_price;
    //             $stock_data->available_stock    = $stock_data->available_stock + $quantity;
    //             $stock_data->save();

    //             if ($quantity > 0) {
    //                 $value->productLedgers()->create([
    //                     'user_id'               => Auth::user()->id,
    //                     'purpose'               => "Sale Delete",
    //                     'product_id'            => $product_id,
    //                     'in'                    => $quantity,
    //                     'out'                   => '0',
    //                     'transaction_date'      => date('Y-m-d'),
    //                     'on_transaction_date'   => date('Y-m-d H:i:s')
    //                 ]);
    //             }
    //         }

    //         foreach ($sale->transactionables as $transaction) {
    //             $bank_info                  = Bank::find($transaction->bank_id);
    //             if ($bank_info) {
    //                 $bank_info->bank_balance -= $transaction->debit;
    //                 $bank_info->save();
    //             }
    //         }
    //         foreach ($sale->staff_ledger as $staff_ledger) {
    //             $staff_info = User::find($staff_ledger->staff_id);
    //             if ($staff_info) {
    //                 $staff_info->balance = $staff_info->balance - $staff_ledger->debit;
    //                 $staff_info->save();
    //             }
    //         }
    //         $customerledger = $sale->customerledger;
    //         if ($customerledger) {
    //             $customer_info = Customer::find($customerledger->customer_id);
    //             if ($customer_info) {
    //                 $customer_info->due_amount -= $customerledger->debit;
    //                 $customer_info->save();
    //             }
    //         }

    //         $sale->delete();

    //         // DB::commit();

    //         $response_data = [
    //             'status' => 'success',
    //             'message' => 'Sale Invoice delete successfully ivnoice is - ' . $sale->invoice
    //         ];


    //         return response()->json($response_data);
    //     } catch (\Exception $e) {
    //         DB::rollBack(); // Error response
    //         return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
    //     }
    // }

    public function destroy(Sale $sale)
    {
        $sale->load('sale_product.product', 'transactionables', 'staff_ledger', 'customerledger', 'expense');

        DB::beginTransaction();

        try {
            foreach ($sale->sale_product as $value) {
                $product = $value->product;
                if (!$product) continue; // safety check

                $product_id     = $product->id;
                $purchase_price = $value->purchase_price;
                $quantity       = (($value->box_quantity * $product->box_size) + ($value->single_quantity + $value->free_quantity)) - ($value->return_quantity + $value->return_free_quantity);
                $damage_qty     = $value->damage_quantity;
                $damage_rate    = $value->damage_rate;

                $damage_stock = DamageStock::where('product_id', $product_id)->first();
                if (!$damage_stock || $damage_stock->available_quantity < $damage_qty) {
                    return response()->json([
                        'status' => 'color_stock_not_availabe',
                        'message' => 'Damage Stock Not Found for Product - ' . $product->product_name,
                    ]);
                }

                // Update damage stock
                $current_damage_value = $damage_rate * $damage_qty;
                $damage_stock_value   = $damage_stock->purchase_price * $damage_stock->available_quantity;
                $final_stock_value    = $damage_stock_value - $current_damage_value;
                $damage_stock_quantity = $damage_stock->available_quantity - $damage_qty;
                $avarage_price = $damage_stock_quantity > 0
                    ? $final_stock_value / $damage_stock_quantity
                    : $damage_rate;

                $damage_stock->purchase_price = $avarage_price;
                $damage_stock->available_quantity -= $damage_qty;
                $damage_stock->save();

                // Update main stock
                $product_main_stock = Stock::where('product_id', $product_id)->first();
                if ($product_main_stock) {
                    $db_stock_value       = $product_main_stock->purchase_price * $product_main_stock->available_stock;
                    $final_stock_value    = ($purchase_price * $quantity) + $db_stock_value;
                    $final_stock_quantity = $quantity + $product_main_stock->available_stock;

                    $avarage_purchase_price = $product_main_stock->available_stock > 0
                        ? $final_stock_value / $final_stock_quantity
                        : $purchase_price;

                    $product_main_stock->purchase_price = $avarage_purchase_price;
                    $product_main_stock->available_stock += $quantity;
                    $product_main_stock->save();
                }

                // Log Product Ledger
                if ($quantity > 0) {
                    $value->productLedgers()->create([
                        'user_id'             => Auth::id(),
                        'purpose'             => "Sale Delete",
                        'product_id'          => $product_id,
                        'in'                  => $quantity,
                        'out'                 => 0,
                        'transaction_date'    => date('Y-m-d'),
                        'on_transaction_date' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            foreach ($sale->transactionables as $transaction) {
                $bank_info = Bank::find($transaction->bank_id);
                if ($bank_info) {
                    $bank_info->bank_balance -= $transaction->debit;
                    $bank_info->save();
                }
            }

            foreach ($sale->staff_ledger as $staff_ledger) {
                $staff_info = User::find($staff_ledger->staff_id);
                if ($staff_info) {
                    $staff_info->balance -= $staff_ledger->debit;
                    $staff_info->save();
                }
            }

            foreach ($sale->customerledger as $customerledger) {
                if ($customerledger) {
                    $customer_info = Customer::find($customerledger->customer_id);
                    if ($customer_info) {
                        $customer_info->due_amount -= $customerledger->debit;
                        $customer_info->save();
                    }
                }
            }

            $sale->delete(); // Triggers model boot events

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Sale Invoice deleted successfully. Invoice: ' . $sale->invoice
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }


    // public function destroy(Sale $sale)
    // {

    //     // dd($sale);

    //     DB::beginTransaction();
    //     try {
    //         $customer_id            = $sale->customer_id;
    //         $total_amount           = $sale->total_amount;
    //         $total_discount         = $sale->total_discount;
    //         $total_quantity         = $sale->total_quantity;
    //         $collection_amount      = $sale->collection_amount;
    //         $delivery_charge        = $sale->delivery_charge;
    //         $cashbook_id            = Cashbook::where('sale_id', $sale->id)->first();
    //         $bank_transaction_id    = $sale->bank_transaction_id;
    //         $ledger_info            = CustomerLedger::where('sale_id', $sale->id)->first();

    //         $final_due_amount       = $ledger_info->debit - ($ledger_info->credit + $ledger_info->discount);

    //         if ($collection_amount > 0) {

    //             $cashbook_transaction_count = Cashbook::where('purchase_id', $sale->id)->first();
    //             $cash_balance = Pettycash::first();
    //             if ($cashbook_transaction_count && $cashbook_transaction_count->debit > $cash_balance->pettycash_balance) {
    //                 $messa_data = [
    //                     'status' => 'cashbook_transaction_not_fonud',
    //                     'message' => 'Sorry! Insuffcient Cash Balance.',
    //                 ];

    //                 return response()->json($messa_data);
    //             }

    //             foreach ($sale->banktransaction as $transaction) {
    //                 $bank_info = Bank::find($transaction->bank_id);
    //                 if ($bank_info->bank_balance < $transaction->debit) {
    //                     $messa_data = [
    //                         'status' => 'cashbook_transaction_not_fonud',
    //                         'message' => 'Sorry! Insuffcient Balance for.' . $bank_info->bank_name,
    //                     ];

    //                     return response()->json($messa_data);
    //                 }
    //             }
    //         }

    //         # SALE COURIER
    //         $sale_courier_info = CourierPayment::where('sale_id', $sale->id)->first();
    //         if ($sale_courier_info) {

    //             $courier_info = CourierService::where('id', $sale_courier_info->courier_id)->first();
    //             if ($courier_info->balance < $sale_courier_info->payable_amount) {
    //                 return $response_data = [
    //                     'status' => 'courier_not_available_balance',
    //                     'message' => 'Sorry! Courier not available balance.'
    //                 ];
    //                 return response()->json($response_data);
    //             }

    //             $courier_info->balance = $courier_info->balance - $sale_courier_info->payable_amount;
    //             $courier_info->save();

    //             $sale_courier_info->delete();
    //         }

    //         $sale_products = $sale->sale_product;
    //         foreach ($sale_products as $key => $value) {

    //             $product_id = $value->product_id;
    //             $purchase_price = $value->purchase_price;
    //             $color_id   = $value->color_id;
    //             $quantity   = $value->quantity;
    //             $serial     = $value->serial;

    //             $color_stock_info = ColorStock::where('product_id', $product_id)->where('color_id', $color_id)->first();
    //             if ($color_stock_info) {
    //                 $color_data = ColorStock::find($color_stock_info->id);
    //                 $color_data->available_stock = $color_stock_info->available_stock + $quantity;
    //                 $color_data->save();
    //             }

    //             if ($serial) {
    //                 if (strpos($serial, ",") !== false) {
    //                     $serial_explode             = explode(",", $serial);
    //                     foreach ($serial_explode as $key => $valueserial) {
    //                         if ($valueserial != "") {
    //                             $serial_data                = array();
    //                             $serial_data['sale_id']     = 0;
    //                             $serial_data['status']      = 0;
    //                             $serial_data['sale_date']   = null;
    //                             Product_serial::where('sale_id', $sale->id)->where('serial', trim($valueserial))->update($serial_data);
    //                         }
    //                     }
    //                 } else {
    //                     $serial_data                = array();
    //                     $serial_data['sale_id']     = 0;
    //                     $serial_data['status']      = 0;
    //                     $serial_data['sale_date']   = null;
    //                     Product_serial::where('sale_id', $sale->id)->where('serial', trim($serial))->update($serial_data);
    //                 }
    //             }

    //             $product_main_stock = Stock::where('product_id', $product_id)->first();

    //             $db_stock_value         = $product_main_stock->purchase_price * $product_main_stock->available_stock;
    //             $final_stock_value      = ($purchase_price * $quantity) + $db_stock_value;
    //             $final_stock_quantity   = $quantity + $product_main_stock->available_stock;

    //             if ($product_main_stock->available_stock > 0) {
    //                 $avarage_purchase_price = $final_stock_value / $final_stock_quantity;
    //             } else {
    //                 $avarage_purchase_price = $purchase_price;
    //             }

    //             $stock_data                     = Stock::find($product_main_stock->id);
    //             $stock_data->purchase_price     = $avarage_purchase_price;
    //             $stock_data->available_stock    = $stock_data->available_stock + $quantity;
    //             $stock_data->save();
    //         }

    //         foreach ($sale->banktransaction as $transaction) {
    //             $bank_info = Bank::find($transaction->bank_id);
    //             $bank_info->bank_balance    = $bank_info->bank_balance - $transaction->debit;
    //             $bank_info->save();
    //             $transaction->delete();
    //         }


    //         $cashbook_transaction_count = Cashbook::where('sale_id', $sale->id)->first();
    //         if ($cashbook_transaction_count) {
    //             $pettycash_info = Pettycash::first();
    //             $pettycash_info->pettycash_balance = $pettycash_info->pettycash_balance - $cashbook_transaction_count->debit;
    //             $pettycash_info->save();
    //             $cashbook_transaction_count->delete();
    //         }


    //         $customer_info              = Customer::find($customer_id);
    //         $customer_info->due_amount  = $customer_info->due_amount - $final_due_amount;
    //         $customer_info->save();

    //         $deleteSale = DeleteSale::create([
    //             'user_id' => $sale->user_id,
    //             'invoice' => $sale->invoice,
    //             'manual_invoice' => $sale->manual_invoice,
    //             'customer_id' => $sale->customer_id,
    //             'total_sale_cost' => $sale->total_sale_cost,
    //             'total_amount' => $sale->total_amount,
    //             'total_discount' => $sale->total_discount,
    //             'total_quantity' => $sale->total_quantity,
    //             'collection_amount' => $sale->collection_amount,
    //             'delivery_charge' => $sale->delivery_charge,
    //             'courier_name' => $sale->courier_name,
    //             'tracking_code' => $sale->tracking_code,
    //             'type' => $sale->type,
    //             'remarks' => $sale->remarks,
    //             'cashbook_id' => $cashbook_id,
    //             'bank_transaction_id' => $sale->bank_transaction_id,
    //             'sale_date' => $sale->sale_date,
    //             'on_sale_date' => $sale->on_sale_date,
    //         ]);

    //         // Copy sale product data to DeleteSaleProduct table
    //         foreach ($sale->sale_product as $saleProduct) {
    //             DeleteSaleProduct::create([
    //                 'delete_sale_id' => $deleteSale->id, // Use the ID of the newly created DeleteSale record
    //                 'sale_id'       => $saleProduct->sale_id, // Use the ID of the newly created DeleteSale record
    //                 'customer_id'   => $saleProduct->customer_id,
    //                 'product_id'    => $saleProduct->product_id,
    //                 'color_id'      => $saleProduct->color_id,
    //                 'purchase_price' => $saleProduct->purchase_price,
    //                 'sale_price'    => $saleProduct->sale_price,
    //                 'unit_discount' => $saleProduct->unit_discount,
    //                 'quantity'      => $saleProduct->quantity,
    //                 'serial'        => $saleProduct->serial,
    //                 'sale_date'     => $saleProduct->sale_date,
    //                 'on_sale_date'  => $saleProduct->on_sale_date,
    //             ]);
    //         }

    //         # DELETE ACTIONS
    //         CustomerLedger::where('sale_id', $sale->id)->delete();
    //         if ($collection_amount > 0) {
    //             Cashbook::where('sale_id', $sale->id)->delete();
    //         }
    //         BankTransaction::where('sale_id', $sale->id)->delete();
    //         SaleProduct::where('sale_id', $sale->id)->delete();
    //         $sale->delete();

    //         DB::commit();

    //         $response_data = [
    //             'status' => 'success',
    //             'message' => 'Sale Invoice delete successfully ivnoice is - ' . $sale->invoice
    //         ];


    //         return response()->json($response_data);
    //     } catch (\Exception $e) {
    //         DB::rollBack(); // Error response
    //         return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
    //     }
    // }

    public function updateproductsalepurhcaseprice()
    {
        $all_sale_product = SaleProduct::get();
        foreach ($all_sale_product as $key => $value) {
            $sale_product_info = Stock::where('product_id', $value->product_id)->first();
            $find_data = SaleProduct::find($value->id);
            $find_data['purchase_price'] = $sale_product_info->purchase_price;
            $find_data->save();
        }

        $all_sale = Sale::get();
        foreach ($all_sale as $key => $svalue) {

            $total_sale_amount = 0;
            foreach ($svalue->sale_product as $key => $ssvalue) {
                $total_sale_amount += $ssvalue->purchase_price * $ssvalue->quantity;
            }

            $sale_data                  = Sale::find($svalue->id);
            $sale_data->total_sale_cost = $total_sale_amount;
            $sale_data->save();
        }

        echo "success";
        exit();
    }

    // public function lasteightdaysales()
    // {
    //     $sales = Sale::where('sale_date', '>=', Carbon::now()->subDays(8))
    //     ->orderBy('sale_date')
    //     ->get(['sale_date', 'total_amount', 'total_discount']);

    //     $salesData = $sales->map(function ($sale) {
    //     // Ensure $sale->created_at is treated as a Carbon instance
    //     $createdAt = Carbon::parse($sale->sale_date);



    //     return [
    //         'date' => $createdAt->format('Y-m-d'),
    //         'units' => $sale->total_amount - $sale->total_discount
    //         ];
    //     });

    //     return response()->json($salesData);
    // }


    public function lasteightdaysales()
    {
        // Get sales data grouped by date with summed total_amount and total_discount
        $sales = Sale::select(
            DB::raw('DATE(sale_date) as sale_day'),
            DB::raw('SUM(total_amount) as total_amount_sum'),
            DB::raw('SUM(total_discount) as total_discount_sum')
        )
            ->where('sale_date', '>=', Carbon::now()->subDays(8))
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->orderBy('sale_day')
            ->get();

        // Map the sales data to format the response
        $salesData = $sales->map(function ($sale) {
            return [
                'date' => $sale->sale_day,
                'units' => $sale->total_amount_sum - $sale->total_discount_sum
            ];
        });

        // Return the sales data as JSON response
        return response()->json($salesData);
    }


    public function lasteightdayallsales()
    {
        $sales = Sale::select(
            DB::raw('DATE(sale_date) as sale_day'),
            DB::raw('SUM(total_amount - total_discount) as online_sales_sum')
        )
            ->where('sale_date', '>=', Carbon::now()->subDays(8))
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->orderBy('sale_day')
            ->get();

        // Map the sales data to format the response, including day names
        $salesData = $sales->map(function ($sale) {
            return [
                'date' => $sale->sale_day,
                'day_name' => Carbon::parse($sale->sale_day)->format('D'), // Get day name (e.g., 'Monday')
                'regular_sales' => $sale->regular_sales_sum,
                'online_sales' => $sale->online_sales_sum
            ];
        });

        // Return the sales data as JSON response
        return response()->json($salesData);
    }


    public function last8dyassalesummery()
    {
        // Define the start of the week (Saturday) and the end (Friday)
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::SATURDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(6);

        // Fetch sales data
        $sales = Sale::select(
            DB::raw('DATE(sale_date) as sale_day'),
            DB::raw('SUM( total_amount - total_discount) as online_sales_sum')
        )
            ->where('sale_date', '>=', $startOfWeek) // Ensure we only fetch from Saturday
            ->where('sale_date', '<=', $endOfWeek) // Ensure we only fetch until Friday
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->orderBy('sale_day')
            ->get();

        $sales_return = SaleReturn::select(
            DB::raw('DATE(return_date) as sale_day'),
            DB::raw('SUM(CASE WHEN type = 0 THEN return_amount ELSE 0 END) as regular_return_sales_sum'),
            DB::raw('SUM(CASE WHEN type = 1 THEN return_amount ELSE 0 END) as online_return_sales_sum')
        )
            ->where('return_date', '>=', $startOfWeek)
            ->where('return_date', '<=', $endOfWeek)
            ->groupBy(DB::raw('DATE(return_date)'))
            ->orderBy('sale_day')
            ->get();

        // $sales_delete = DeleteSale::select(
        //     DB::raw('DATE(updated_at) as sale_day'),
        //     DB::raw('SUM(CASE WHEN type = 0 THEN total_amount - total_discount ELSE 0 END) as regular_delete_sales_sum'),
        //     DB::raw('SUM(CASE WHEN type = 1 THEN total_amount - total_discount ELSE 0 END) as online_delete_sales_sum')
        // )
        //     ->whereDate('updated_at', '>=', $startOfWeek)
        //     ->whereDate('updated_at', '<=', $endOfWeek)
        //     ->groupBy(DB::raw('DATE(updated_at)'))
        //     ->orderBy('sale_day')
        //     ->get();

        // Initialize an array for the days of the week
        $daysOfWeek = [];
        for ($i = 0; $i < 7; $i++) {
            $currentDate = $startOfWeek->copy()->addDays($i)->format('Y-m-d');
            $daysOfWeek[$currentDate] = [
                'day_name' => $startOfWeek->copy()->addDays($i)->format('D'), // Get day name
                'regular_sales' => 0,
                'online_sales' => 0,
                'regular_return_sales' => 0,
                'online_return_sales' => 0,
                'regular_delete_sales' => 0,
                'online_delete_sales' => 0,
            ];
        }

        // Map the sales data to the corresponding day
        foreach ($sales as $sale) {
            if (array_key_exists($sale->sale_day, $daysOfWeek)) {
                $daysOfWeek[$sale->sale_day]['regular_sales'] += $sale->regular_sales_sum;
                $daysOfWeek[$sale->sale_day]['online_sales'] += $sale->online_sales_sum;
            }
        }

        // Map the sales return data
        foreach ($sales_return as $return) {
            if (array_key_exists($return->sale_day, $daysOfWeek)) {
                $daysOfWeek[$return->sale_day]['regular_return_sales'] += $return->regular_return_sales_sum;
                $daysOfWeek[$return->sale_day]['online_return_sales'] += $return->online_return_sales_sum;
            }
        }

        // Map the sales delete data
        // foreach ($sales_delete as $delete) {
        //     if (array_key_exists($delete->sale_day, $daysOfWeek)) {
        //         $daysOfWeek[$delete->sale_day]['regular_delete_sales'] += $delete->regular_delete_sales_sum;
        //         $daysOfWeek[$delete->sale_day]['online_delete_sales'] += $delete->online_delete_sales_sum;
        //     }
        // }

        // Prepare final data for the response
        $salesData = array_values($daysOfWeek); // Get values to return

        return response()->json($salesData);
    }

    public function updatesalecost()
    {
        $sales = Sale::get();

        foreach ($sales as $svalue) {
            $total_sale_amount = 0;
            foreach ($svalue->sale_product as $key => $ssvalue) {
                $total_sale_amount += $ssvalue->purchase_price * $ssvalue->quantity;
            }

            $sale_data                  = Sale::find($svalue->id);
            $sale_data->total_sale_cost = $total_sale_amount;
            $sale_data->save();
        }

        echo "success";
        exit();
    }
}
