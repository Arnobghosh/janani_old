<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $result = Category::get();

        return view('product.category.index', compact('result'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('product.category.create');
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
            'category_name' => 'required|string|unique:categories'
        ]);

        $input              = $request->all();
        $input['status']    = 1;

        Category::create($input);

        return back()->with('success', 'Thanks! Category Create Successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $info = Category::find($id);

        return view('product.category.edit', compact('info'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'category_name' => 'required|string|unique:categories,category_name,id' . $id,
        ]);

        $category                   = Category::find($id);
        $category->category_name    = $request->category_name;
        $category->save();

        return back()->with('success', 'Thanks! Category Update Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return redirect()->route('category.index')->with('failed', 'Category not found.');
        }

        if ($category->product()->exists()) {
            return redirect()->route('category.index')->with('failed', 'Cannot delete category because it has associated product.');
        }
        $category->delete();
        return redirect()->route('category.index')->with('success', 'Category deleted successfully.');
    }


    public function changecategorystatus(Request $request)
    {
        $id     = $request->id;
        $info   = Category::find($id);

        if ($info->status == 1) {
            $info->status = 2;
        } else {
            $info->status = 1;
        }
        $info->save();

        return "success";
    }

    public function allcategory()
    {
        $data = Category::where('status', 1)->orderBy('category_name', 'asc')->get();

        return response()->json($data);
    }
}
