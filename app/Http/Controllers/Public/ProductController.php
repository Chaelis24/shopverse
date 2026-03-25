<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $products = Product::latest()->take(9)->get();

        return view('landing', compact('products', 'categories'));
    }

    public function shop(Request $request)
    {
        $categories = Category::all();

        $products = Product::query()
            ->when($request->category_id, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })->latest()->paginate(12)->withQueryString();

        return view('public.shop', compact('products', 'categories'));
    }
}
