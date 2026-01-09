<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Show homepage OR product listing based on query parameter
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();

        // If 'browse' parameter exists, show product listing
        if ($request->has('browse')) {
            // Start with all products that have stock
            $products = Product::with('category')->where('stock', '>', 0);

            // If user searched something
            if ($request->search) {
                $products = $products->where('name', 'like', '%' . $request->search . '%');
            }

            // If user selected a category
            if ($request->category) {
                $products = $products->where('category_id', $request->category);
            }

            // Get the products
            $products = $products->latest()->get();

            return view('products_public_index', compact('products', 'categories'));
        }

        // Otherwise show homepage
        return view('home', compact('categories'));
    }

    // Show single product details
    public function show(Product $product)
    {
        // Get related products from same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('stock', '>', 0)
            ->limit(4)
            ->get();

        return view('products_show', compact('product', 'relatedProducts'));
    }
}
