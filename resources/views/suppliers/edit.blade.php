@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="max-w-md mx-auto bg-card p-6 rounded">
        <h2 class="text-lg font-bold text-white mb-4">Edit Supplier</h2>
        <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label class="text-sm text-muted">Name</label>
                <input name="name" value="{{ old('name', $supplier->name) }}" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white" required />
                @error('name') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mt-3">
                <label class="text-sm text-muted">Contact Person</label>
                <input name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white" />
                @error('contact_person') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mt-3">
                <label class="text-sm text-muted">Phone</label>
                <input name="phone" value="{{ old('phone', $supplier->phone) }}" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white" />
                @error('phone') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mt-4 flex justify-end">
                <button class="px-4 py-2 rounded bg-black text-white">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection