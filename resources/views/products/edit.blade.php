@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Edit Product</h1>

    @if($errors->any())
        <div class="mb-4 text-red-600">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-4 max-w-lg">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium">Description</label>
            <textarea name="description" class="w-full border px-3 py-2">{{ old('description', $product->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium">Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="w-full border px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium">Stock</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="w-full border px-3 py-2">
        </div>
        <div>
            <button class="bg-black text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('products.index') }}" class="ml-2">Cancel</a>
        </div>
    </form>
</div>
@endsection