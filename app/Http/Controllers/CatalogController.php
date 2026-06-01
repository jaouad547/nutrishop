<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        
        $query = Product::with('category');
        
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('benefits', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $products = $query->paginate(12)->appends($request->only(['category', 'search']));
        $currentCategory = $request->category;
        $searchTerm = $request->search;
        
        return view('catalog.index', compact('products', 'categories', 'currentCategory', 'searchTerm'));
    }

    public function show(Product $product)
    {
        // Fetch related products from the same category
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->take(4)
                                  ->get();
                                  
        return view('catalog.show', compact('product', 'relatedProducts'));
    }
}
