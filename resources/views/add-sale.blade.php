@extends('layouts.app')

@section('content')
<main class="flex-1 p-8">
    <header class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-white">Add Sale</h1>
    </header>

    <form action="{{ route('pos.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="customer" class="block text-sm font-medium text-muted">Customer</label>
                <select id="customer" name="customer_id" class="mt-1 block w-full rounded-md border shadow-sm bg-card text-white">
                    <option value="">Select Customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="payment_method" class="block text-sm font-medium text-muted">Payment Method</label>
                <select id="payment_method" name="payment_method" class="mt-1 block w-full rounded-md border shadow-sm bg-card text-white">
                    <option value="Cash">Cash</option>
                    <option value="Card">Card</option>
                    <option value="UPI">UPI</option>
                </select>
            </div>
        </div>

        <div>
            <label for="products" class="block text-sm font-medium text-muted">Products</label>
            <div class="overflow-x-auto bg-card border rounded mt-2">
                <table class="table-auto w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2">Product</th>
                            <th class="border px-4 py-2">Price</th>
                            <th class="border px-4 py-2">Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td class="border px-4 py-2">{{ $product->name }}</td>
                            <td class="border px-4 py-2">{{ $product->price }}</td>
                            <td class="border px-4 py-2">
                                <input type="number" name="items[{{ $product->id }}][quantity]" class="w-full rounded-md bg-card text-white border">
                                <input type="hidden" name="items[{{ $product->id }}][product_id]" value="{{ $product->id }}">
                                <input type="hidden" name="items[{{ $product->id }}][price]" value="{{ $product->price }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 rounded bg-black text-white">Submit Sale</button>
        </div>
    </form>
</main>
@endsection