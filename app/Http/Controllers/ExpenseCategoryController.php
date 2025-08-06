<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\ExpenseCategory;
use Illuminate\Support\Facades\Auth;

class ExpenseCategoryController extends Controller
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
        $data = ExpenseCategory::get();
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        return view('expense_category.index', compact('data', 'all_branch'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id             = $request->id;
        $color_info     = ExpenseCategory::find($id);

        if ($color_info->status == 1) {
            $color_info->status = 2;
        } else {
            $color_info->status = 1;
        }

        $color_info->save();

        return "success";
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
            'category_name' => 'required|unique:expense_categories',
            'branch_id' => 'required',
        ]);

        $category_name = $request->category_name;
        $branch_id = $request->branch_id;

        $check_count = ExpenseCategory::where('category_name', $category_name)->count();
        if ($check_count > 0) {
            return "category_failed";
        }

        $data                 = new ExpenseCategory;
        $data->user_id        = Auth::id();
        $data->branch_id      = $branch_id;
        $data->category_name  = $category_name;
        $data->status         = 1;
        $data->save();

        if ($data) {
            return "success";
        } else {
            return "failed";
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ExpenseCategory  $expenseCategory
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $id             = $request->id;
        $color_info     = ExpenseCategory::find($id);

        if ($color_info->status == 1) {
            $color_info->status = 2;
        } else {
            $color_info->status = 1;
        }

        $color_info->save();

        return "success";
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ExpenseCategory  $expenseCategory
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $info = ExpenseCategory::find($id);

        return response()->json($info);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ExpenseCategory  $expenseCategory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'category_name' => 'required|unique:expense_categories,category_name,' . $id,
            'branch_id' => 'required',
        ]);

        $category_name = $request->category_name;
        $branch_id = $request->branch_id;

        $check_count = ExpenseCategory::where('category_name', $category_name)->whereNotIn('id', [$id])->count();
        if ($check_count > 0) {
            return "category_failed";
        }

        $data                 = ExpenseCategory::find($id);
        $data->user_id        = Auth::id();
        $data->branch_id        = $branch_id;
        $data->category_name  = $category_name;
        $data->save();

        return "success";
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ExpenseCategory  $expenseCategory
     * @return \Illuminate\Http\Response
     */
    public function destroy(ExpenseCategory $expenseCategory)
    {
        //
    }
}
