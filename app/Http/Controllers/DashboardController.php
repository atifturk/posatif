<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale; // Make sure models exist
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Fetch metrics and product data
        $lowStockProducts = Product::where('stock', '<', 5)->get();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $products = Product::with('category')->limit(12)->get();

        return view('dashboard', compact('lowStockProducts', 'outOfStockCount', 'products'));
    }
}