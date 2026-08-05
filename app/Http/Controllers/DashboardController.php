<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $inventoryValue = Product::sum('price');

        return view('dashboard', compact(
            'totalCategories',
            'totalProducts',
            'totalUsers',
            'inventoryValue'
        ));
    }
}