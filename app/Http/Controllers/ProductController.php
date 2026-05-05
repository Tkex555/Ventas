<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->with('category', 'images')
            ->paginate(12);
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::with('category', 'images', 'reviews.user')
            ->where('is_active', true)
            ->findOrFail($id);
        
        $averageRating = $product->reviews()
            ->where('is_approved', true)
            ->avg('rating');
        
        return view('products.show', compact('product', 'averageRating'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $products = Product::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                    ->orWhere('description', 'like', "%$query%");
            })
            ->with('category', 'images')
            ->paginate(12);
        
        return view('products.search', compact('products', 'query'));
    }
}
