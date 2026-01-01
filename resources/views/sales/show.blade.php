@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Sale #{{ $sale->id }}</h1>

    <div class="space-y-2 max-w-lg">
        <div><strong>Total:</strong> {{ $sale->total }}</div>
        <div><strong>Items:</strong> {{ $sale->items }}</div>
        <div><strong>Status:</strong> {{ $sale->status }}</div>
        <div><strong>Notes:</strong> {{ $sale->notes }}</div>
    </div>

    <div class="mt-4">
        <a href="{{ route('sales.index') }}" class="ml-2">Back</a>
    </div>
</div>
@endsection
