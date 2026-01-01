@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Payment Accounts</h1>
        <a href="{{ route('payment-accounts.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Add Account
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-100 text-emerald-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-6 rounded-lg border">
            <h3 class="text-gray-600 text-sm font-semibold mb-2">TOTAL BALANCE</h3>
            <p class="text-2xl font-bold">₨ {{ number_format($totalBalance, 2) }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg border">
            <h3 class="text-gray-600 text-sm font-semibold mb-2">CASH ON HAND</h3>
            <p class="text-2xl font-bold">₨ {{ number_format($accounts->where('type', 'Cash')->sum('balance'), 2) }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg border">
            <h3 class="text-gray-600 text-sm font-semibold mb-2">BANK ACCOUNTS</h3>
            <p class="text-2xl font-bold">₨ {{ number_format($accounts->where('type', 'Bank')->sum('balance'), 2) }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg border">
            <h3 class="text-gray-600 text-sm font-semibold mb-2">MOBILE WALLETS</h3>
            <p class="text-2xl font-bold">₨ {{ number_format($accounts->where('type', 'Mobile Wallet')->sum('balance'), 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg border overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Account</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Balance</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $account)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900">{{ $account->name }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-600">{{ $account->type }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-gray-900">₨ {{ number_format($account->balance, 2) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $account->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($account->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('payment-accounts.edit', $account) }}" class="text-blue-600 hover:text-blue-800 mr-4">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('payment-accounts.destroy', $account) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            No payment accounts found. <a href="{{ route('payment-accounts.create') }}" class="text-blue-600">Create one</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
