@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <p class="text-gray-500 text-sm mb-2">MANAGEMENT</p>
            <h1 class="text-3xl font-bold text-gray-900">Customers</h1>
        </div>
        <a href="{{ route('customers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">+ New Customer</a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-gray-600 font-semibold">Name</th>
                        <th class="px-6 py-3 text-left text-gray-600 font-semibold">Email</th>
                        <th class="px-6 py-3 text-left text-gray-600 font-semibold">Phone</th>
                        <th class="px-6 py-3 text-left text-gray-600 font-semibold">Address</th>
                        <th class="px-6 py-3 text-left text-gray-600 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-900 font-semibold">{{ $customer->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $customer->email ?? '—' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $customer->phone ?? '—' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $customer->address ?? '—' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('customers.edit', $customer) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">Edit</a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">No customers found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
