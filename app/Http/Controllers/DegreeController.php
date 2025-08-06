<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Staff;
use App\Models\Branch;
use App\Models\Degree;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DegreeController extends Controller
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
        $data = Degree::when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->get();
        return view('degree.index', compact('data'));
    }

    public function create()
    {
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        return view('degree.create', compact('all_branch'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'branch_id'     => 'required',
            'status'        => 'required',
            'user_id'       => 'required',
        ]);
        $degreeData = $request->all();
        Degree::create($degreeData);
        return redirect(url('designation'))->with('success', 'Designation created successfully!');
    }

    public function edit($id)
    {
        $data = Degree::findOrFail($id);
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        return view('degree.edit', compact('data', 'all_branch'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'            => 'required',
            'branch_id'     => 'required',
            'status'          => 'required',
            'user_id'         => 'required',
        ]);
        $degreeData = $request->all();
        $degree = Degree::findOrFail($id);
        $degree->update($degreeData);
        return redirect(url('/designation'))->with('success', 'Designation Update Successfully!');
    }

    public function destroy($id)
    {
        $data                    = Degree::findOrFail($id);
        $staff_exists            = User::where('degree_id', $data->id)->exists();

        if ($staff_exists) {
            return redirect()->back()->with('failed', 'Designation is already exists in another table , You can not delete it');
        } else {
            $data->delete();
            return redirect()->back()->with('success', 'Delete Successful!');
        }
    }
}
