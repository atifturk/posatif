<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;

class ProductController extends Controller
{
    // Display a listing of products
    public function index()
    {
        $products = Product::with('supplier')->orderBy('id', 'desc')->get();

        // Prepare data for charts and metrics
        $chartData = [
            'names' => $products->pluck('name')->toArray(),
            'stocks' => $products->pluck('stock')->toArray(),
            'prices' => $products->pluck('price')->toArray(),
        ];
        $totalStock = $products->sum('stock');
        $totalValue = $products->sum(function ($product) {
            return $product->price * $product->stock;
        });

        return view('products.index', compact('products', 'chartData', 'totalStock', 'totalValue'));
    }

    // Show the form for creating a new product
    public function create()
    {
        $suppliers = Supplier::all();
        return view('products.create', compact('suppliers'));
    }

    // Store a newly created product in storage
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'nullable|integer',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        $data['stock'] = $data['stock'] ?? 0;

        $product = Product::create($data);

        // If the request expects JSON (AJAX), return the created product
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($product, 201);
        }

        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    // Display the specified product
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // Show the form for editing the specified product
    public function edit(Product $product)
    {
        $suppliers = Supplier::all();
        return view('products.edit', compact('product', 'suppliers'));
    }

    // Update the specified product in storage
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'nullable|integer',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        $data['stock'] = $data['stock'] ?? 0;

        $product->update($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($product->fresh());
        }

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    // Remove the specified product from storage
    public function destroy(Product $product)
    {
        $product->delete();
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['deleted' => true]);
        }

        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }
}
