<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\Bank;
use App\Models\User;
use App\Models\Month;
use App\Models\Staff;
use App\Models\Branch;
use App\Models\Salary;
use App\Models\StaffSalary;
use Illuminate\Http\Request;
use App\Models\BankTransaction;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use SebastianBergmann\CodeCoverage\Report\Xml\Project;

class SalaryController extends Controller
{

    public $branch_id;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->branch_id = Auth::user()->branch_id;
            return $next($request);
        });
    }
    public function index()
    {
        $data = Salary::orderBy('salary_date', 'desc')->with('fullmonth', 'user', 'staff', 'branch')->get();
        return view('salary.index', compact('data'));
    }

    public function create()
    {
        $staffs = User::where('type', 'user')->get();
        $months = Month::get();
        $all_bank       = Bank::orderBy('bank_name', 'asc')->get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        return view('salary.create', compact('staffs', 'months', 'all_bank', 'all_branch'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'staff_id'          => 'required',
            'month'             => 'required',
            'year'              => 'required',
            'amount'            => 'required',
            'salary_date'       => 'required',
            'bank_id'           => 'required',
        ]);

        DB::beginTransaction();

        $salaryData                 = $request->all();
        $salaryData['salary_date']  = date('Y-m-d', strtotime($request->salary_date));
        $bank_id                    = $request->bank_id;
        $amount                    = $request->amount;
        // $salaryData['month']     = $salaryData['month'];
        if ($salaryData['fine_amount'] == null) {
            $salaryData['fine_amount'] = 0;
        }
        $staff_salary               = StaffSalary::where('staff_id', $salaryData['staff_id'])
            ->where('month', '<=', $salaryData['month'])
            ->where('year', '=', $salaryData['year'])->orderBy('id', 'desc')->first();


        $given_amount               = $salaryData['amount'] + $salaryData['fine_amount'];
        $payment_amounts            = Salary::where('staff_id', $salaryData['staff_id'])
            ->where('month', '<=', $salaryData['month'])
            ->where('year', '<=', $salaryData['year'])
            ->sum(DB::raw('amount + fine_amount'));

        $due_amount                 = $staff_salary->salary_amount - $payment_amounts;
        $bank_info = Bank::find($bank_id);
        if ($due_amount < $given_amount) {
            return redirect()->back()->with('failed', 'Your given amount is bigger than due amount');
        } else if ($bank_info->bank_balance < $amount) {
            return redirect()->back()->with('failed', 'Your given amount is bigger than Payment Method Balance');
        } else {

            $salary = Salary::create($salaryData);
            # BANK TRANSACTION DATA
            $transaction_data                           = new BankTransaction;
            $transaction_data['user_id']                = Auth::id();
            $transaction_data['bank_id']                = $bank_id;
            $transaction_data['branch_id']              = $salaryData['branch_id'];
            $transaction_data['type']                   = 99;
            $transaction_data['purpose']                = "Salary Payment";
            $transaction_data['credit']                 = $amount;
            $transaction_data['transaction_date']       = $salaryData["salary_date"];
            $transaction_data['on_transaction_date']    = $salaryData["salary_date"] . " " . date('H:i:s');
            $transaction_data->save();
            $salary->transactionables()->save($transaction_data);

            $bank_info->bank_balance            = $bank_info->bank_balance - $amount;
            $bank_info->save();
        }
        DB::commit();
        return redirect(url('salary'))->with('success', 'Salary created successfully!');
    }

    public function getstaffsalary(Request $request)
    {
        $staff_id   = $request->staff_id;
        $year       = $request->year;
        $month      = $request->month;
        // dd($month);

        $staff_salary = StaffSalary::where('staff_id', $staff_id)->where('month', '<=', $month)->where('year', '=', $year)->orderBy('id', 'desc')->first();

        if (!$staff_salary) {
            $data = [
                'status' => 404,
            ];
            return response()->json($data);
        }

        $salary_amount      = $staff_salary->salary_amount;
        $payment_amounts    = Salary::where('staff_id', $staff_id)
            ->where('month', '<=', $month)
            ->where('year', '=', $year)
            ->sum(DB::raw('amount + fine_amount'));

        $data = [
            'status' => 200,
            'salary' => $salary_amount,
            'due_amount' => $salary_amount - $payment_amounts,
        ];

        return response()->json($data);
    }
}
