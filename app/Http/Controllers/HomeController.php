<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('status',1)
                    ->latest()
                    ->paginate(8);

        return view('home', compact('products'));
    }

    public function show(Product $product)
    {
        return view('product-details', compact('product'));
    }
}