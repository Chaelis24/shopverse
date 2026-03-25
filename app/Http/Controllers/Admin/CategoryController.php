<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest('updated_at')->paginate(7);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return redirect()->route('admin.category.store');
    }

    public function store(CategoryRequest $request)
    {
        $validated = $request->validated();

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Product added successfully!');
    }

    public function destroy(Category $categories, $id)
    {
        $categories = Category::findOrFail($id);
        $categories->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category successfully deleted!');
    }
}
