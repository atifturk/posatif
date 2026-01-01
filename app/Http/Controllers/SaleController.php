<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use App\Models\Customer;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::orderBy('id', 'desc')->get();
        return view('sales.index', compact('sales'));
    }

    public function pos()
    {
        $products = Product::all();
        return view('pos', compact('products'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        return view('add-sale', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'total' => 'required|numeric',
            'items' => 'nullable|string',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $sale = Sale::create($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($sale, 201);
        }

        return redirect()->route('sales.index')->with('success', 'Sale recorded.');
    }

    public function show(Sale $sale)
    {
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        return view('sales.edit', compact('sale'));
    }

    public function update(Request $request, Sale $sale)
    {
        $data = $request->validate([
            'total' => 'required|numeric',
            'items' => 'nullable|string',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $sale->update($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($sale->fresh());
        }

        return redirect()->route('sales.index')->with('success', 'Sale updated.');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['deleted' => true]);
        }

        return redirect()->route('sales.index')->with('success', 'Sale deleted.');
    }

    public function handlePosSale(Request $request)
    {
        $sale = Sale::create([
            'customer_id' => $request->customer_id,
            'total' => $request->total,
            'payment_method' => $request->payment_method,
        ]);

        foreach ($request->items as $item) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            // Update product stock
            $product = Product::find($item['product_id']);
            $product->stock -= $item['quantity'];
            $product->save();
        }

        return response()->json(['success' => true, 'sale_id' => $sale->id]);
    }
}
