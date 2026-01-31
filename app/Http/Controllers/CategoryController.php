<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withSum('transactions', 'amount')->get();

        // return $categories;

        return view('categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:categories,name',
            'type' => 'required|integer',
        ]);

        Category::create($data);

        return successResponse('Category added successfully');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|exists:categories,id',
            'name' => 'required|unique:categories,name,' . $request->id,
            'type' => 'required|integer',
        ]);

        $category = Category::findOrFail($request->id);
        $category->update($data);

        return successResponse('Category updated successfully');
    }

}
