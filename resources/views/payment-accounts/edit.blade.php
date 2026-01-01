@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-3xl font-bold mb-6">Edit Payment Account</h1>

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg border p-8 max-w-2xl">
        <form action="{{ route('payment-accounts.update', $paymentAccount) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-900">Account Name *</label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name', $paymentAccount->name) }}"
                    placeholder="e.g., a.physical wallet, Bank of Burujab"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-900">Account Type *</label>
                <select 
                    name="type" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                >
                    <option value="" class="text-gray-500">-- Select Type --</option>
                    <option value="Cash" {{ old('type', $paymentAccount->type) === 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="Bank" {{ old('type', $paymentAccount->type) === 'Bank' ? 'selected' : '' }}>Bank</option>
                    <option value="Mobile Wallet" {{ old('type', $paymentAccount->type) === 'Mobile Wallet' ? 'selected' : '' }}>Mobile Wallet</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-900">Balance *</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-700 font-semibold">₨</span>
                    <input 
                        type="number" 
                        name="balance" 
                        value="{{ old('balance', $paymentAccount->balance) }}"
                        step="0.01"
                        min="0"
                        placeholder="0.00"
                        class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required
                    >
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2 text-gray-900">Status *</label>
                <select 
                    name="status" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                >
                    <option value="active" {{ old('status', $paymentAccount->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $paymentAccount->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="flex gap-4 pt-4">
                <button 
                    type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold"
                >
                    Update Account
                </button>
                <a 
                    href="{{ route('payment-accounts.index') }}"
                    class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-semibold"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
