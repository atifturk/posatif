@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Sales Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Sales</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-2">PKR 0</h3>
                </div>
                <div class="text-3xl text-blue-500">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>

        <!-- Total Customers Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Customers</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-2">0</h3>
                </div>
                <div class="text-3xl text-green-500">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Total Products Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Products</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-2">0</h3>
                </div>
                <div class="text-3xl text-yellow-500">
                    <i class="fas fa-box"></i>
                </div>
            </div>
        </div>

        <!-- Pending Expenses Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Expenses</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-2">PKR 0</h3>
                </div>
                <div class="text-3xl text-red-500">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('sales.create') }}" class="flex items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                <div class="text-center">
                    <i class="fas fa-plus text-xl text-blue-500 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-800">New Sale</p>
                </div>
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center justify-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition">
                <div class="text-center">
                    <i class="fas fa-cube text-xl text-green-500 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-800">Products</p>
                </div>
            </a>
            <a href="{{ route('customers.index') }}" class="flex items-center justify-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                <div class="text-center">
                    <i class="fas fa-user text-xl text-purple-500 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-800">Customers</p>
                </div>
            </a>
            <a href="{{ route('reports.index') }}" class="flex items-center justify-center p-4 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition">
                <div class="text-center">
                    <i class="fas fa-chart-bar text-xl text-yellow-500 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-800">Reports</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Recent Sales</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-gray-600 font-semibold">Date</th>
                        <th class="px-4 py-3 text-left text-gray-600 font-semibold">Customer</th>
                        <th class="px-4 py-3 text-left text-gray-600 font-semibold">Amount</th>
                        <th class="px-4 py-3 text-left text-gray-600 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales ?? [] as $sale)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-800">{{ $sale->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-gray-800">{{ $sale->customer_name ?? 'Walk-in Customer' }}</td>
                        <td class="px-4 py-3 text-gray-800 font-semibold">PKR {{ number_format($sale->total ?? 0, 2) }}</td>
                        <td class="px-4 py-3">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Completed</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">No recent sales</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
