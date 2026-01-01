@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Sales</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-100 text-emerald-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white border rounded overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">ID</th>
                    <th class="px-4 py-2 text-left">Total</th>
                    <th class="px-4 py-2 text-left">Items</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $sale->id }}</td>
                        <td class="px-4 py-2">{{ $sale->total }}</td>
                        <td class="px-4 py-2">{{ $sale->items }}</td>
                        <td class="px-4 py-2">{{ $sale->status }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('sales.show', $sale) }}" class="text-blue-600">View</a>
                        </td>
                    </tr>
                @empty
                    <tr class="border-t">
                        <td class="px-4 py-2" colspan="5">No sales yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
