@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Product Details</h1>

    <div class="space-y-2 max-w-lg">
        <div><strong>ID:</strong> {{ $product->id }}</div>
        <div><strong>Name:</strong> {{ $product->name }}</div>
        <div><strong>Description:</strong> {{ $product->description }}</div>
        <div><strong>Price:</strong> {{ $product->price }}</div>
        <div><strong>Stock:</strong> {{ $product->stock ?? '—' }}</div>
    </div>

    <div class="mt-4">
        <a href="{{ route('products.edit', $product) }}" class="bg-blue-600 text-white px-3 py-1 rounded">Edit</a>
        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline-block ml-2">
            @csrf
            @method('DELETE')
            <button class="bg-red-600 text-white px-3 py-1 rounded" onclick="return confirm('Delete this product?')">Delete</button>
        </form>
        <a href="{{ route('products.index') }}" class="ml-2">Back</a>
    </div>
</div>
@endsection