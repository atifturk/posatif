@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Supplier Details</h1>

    <div class="bg-white p-4 border rounded">
        <p><strong>Name:</strong> {{ $supplier->name }}</p>
        <p><strong>Contact Person:</strong> {{ $supplier->contact_person ?? '—' }}</p>
        <p><strong>Email:</strong> {{ $supplier->email ?? '—' }}</p>
        <p><strong>Phone:</strong> {{ $supplier->phone ?? '—' }}</p>
        <p><strong>Address:</strong> <pre class="whitespace-pre-wrap">{{ $supplier->address ?? '—' }}</pre></p>

        <div class="mt-4">
            <a href="{{ route('suppliers.edit', $supplier) }}" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded">Edit</a>
            <a href="{{ route('suppliers.index') }}" class="px-3 py-1 border rounded ml-2">Back</a>
        </div>
    </div>
</div>
@endsection