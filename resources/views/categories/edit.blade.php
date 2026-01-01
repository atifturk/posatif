@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="max-w-md mx-auto bg-card p-6 rounded">
        <h2 class="text-lg font-bold text-white mb-4">Edit Category</h2>
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm text-muted">Name</label>
                <input name="name" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white" value="{{ $category->name }}" required />
                @error('name') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded bg-gray-500 text-white">Cancel</a>
                <button class="px-4 py-2 rounded bg-black text-white">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
