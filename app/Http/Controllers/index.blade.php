@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Supplier Management</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-100 text-emerald-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-3 gap-6">
        <!-- Suppliers List -->
        <div class="col-span-2">
            <div class="overflow-x-auto bg-white border rounded shadow-sm">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Contact</th>
                            <th class="px-4 py-2 text-left">Phone</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="suppliers-tbody">
                        @forelse($suppliers as $supplier)
                            <tr class="border-t hover:bg-gray-50" data-id="{{ $supplier->id }}">
                                <td class="px-4 py-2">{{ $supplier->id }}</td>
                                <td class="px-4 py-2 font-medium">{{ $supplier->name }}</td>
                                <td class="px-4 py-2">
                                    {{ $supplier->contact_person }}
                                    @if($supplier->email)
                                        <div class="text-xs text-gray-500">{{ $supplier->email }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-2">{{ $supplier->phone ?? '—' }}</td>
                                <td class="px-4 py-2">
                                    <button type="button" data-id="{{ $supplier->id }}" class="text-yellow-600 hover:text-yellow-800 js-edit">Edit</button>
                                    <button type="button" data-id="{{ $supplier->id }}" class="text-red-600 hover:text-red-800 js-delete ml-2">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-4 text-center text-gray-500">No suppliers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Supplier Form -->
        <div class="col-span-1">
            <div class="p-4 bg-white border rounded shadow-sm sticky top-4">
                <h2 class="font-bold mb-3 text-lg">Add New Supplier</h2>

                <form id="add-supplier-form" action="{{ route('suppliers.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Supplier Name <span class="text-red-500">*</span></label>
                        <input name="name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Contact Person</label>
                        <input name="contact_person" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input name="email" type="email" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                        <input name="phone" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Address</label>
                        <textarea name="address" rows="2" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="flex items-center space-x-2 pt-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow-sm">Save Supplier</button>
                        <button type="reset" class="px-4 py-2 border rounded hover:bg-gray-50">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('add-supplier-form');
            const tbody = document.getElementById('suppliers-tbody');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Handle Create
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(form);

                try {
                    const resp = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    if (!resp.ok) {
                        const data = await resp.json();
                        if (data.errors) {
                            alert(Object.values(data.errors).flat().join('\n'));
                        } else {
                            alert('Error saving supplier.');
                        }
                        return;
                    }

                    // Reload to show new data (simple approach) or append row dynamically
                    window.location.reload();

                } catch (err) {
                    console.error(err);
                    alert('An unexpected error occurred.');
                }
            });

            // Handle Delete & Edit
            tbody.addEventListener('click', async function(e) {
                const target = e.target;
                const id = target.dataset.id;

                if (target.matches('.js-delete')) {
                    if (!confirm('Are you sure you want to delete this supplier?')) return;

                    try {
                        const resp = await fetch(`/suppliers/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });

                        if (resp.ok) {
                            target.closest('tr').remove();
                        } else {
                            alert('Failed to delete supplier.');
                        }
                    } catch (err) {
                        console.error(err);
                        alert('Error deleting supplier.');
                    }
                }

                if (target.matches('.js-edit')) {
                    // Simple prompt-based edit for quick prototype
                    const row = target.closest('tr');
                    const nameCell = row.children[1];
                    const newName = prompt("Edit Supplier Name:", nameCell.innerText.trim());
                    
                    if (newName && newName !== nameCell.innerText.trim()) {
                        try {
                            const resp = await fetch(`/suppliers/${id}`, {
                                method: 'PUT',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ name: newName })
                            });
                            if(resp.ok) window.location.reload();
                        } catch(err) {
                            alert('Update failed');
                        }
                    }
                }
            });
        });
    </script>
</div>
@endsection