@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Suppliers</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-100 text-emerald-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2">
            <div class="overflow-x-auto bg-white border rounded">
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
                        @if($suppliers->isEmpty())
                            <tr class="border-t">
                                <td class="px-4 py-2" colspan="5">No suppliers yet.</td>
                            </tr>
                        @else
                            @foreach($suppliers as $supplier)
                                <tr class="border-t" data-supplier-id="{{ $supplier->id }}">
                                    <td class="px-4 py-2">{{ $supplier->id }}</td>
                                    <td class="px-4 py-2">{{ $supplier->name }}</td>
                                    <td class="px-4 py-2">{{ $supplier->contact_person ?? '—' }}</td>
                                    <td class="px-4 py-2">{{ $supplier->phone ?? '—' }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('suppliers.show', $supplier) }}" class="text-blue-600">View</a>
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="ml-2 text-yellow-600">Edit</a>
                                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this supplier?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-span-1">
            <div class="p-4 bg-white border rounded">
                <h2 class="font-bold mb-3">Add Supplier</h2>

                @if($errors->any())
                    <div class="mb-3 text-red-600">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="add-supplier-form" action="{{ route('suppliers.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm">Name</label>
                        <input name="name" value="{{ old('name') }}" class="w-full border px-2 py-1" required>
                    </div>
                    <div>
                        <label class="block text-sm">Contact Person</label>
                        <input name="contact_person" value="{{ old('contact_person') }}" class="w-full border px-2 py-1">
                    </div>
                    <div>
                        <label class="block text-sm">Phone</label>
                        <input name="phone" value="{{ old('phone') }}" class="w-full border px-2 py-1">
                    </div>
                    <div>
                        <label class="block text-sm">Email</label>
                        <input name="email" type="email" value="{{ old('email') }}" class="w-full border px-2 py-1">
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="bg-black text-white px-3 py-1 rounded">Add</button>
                        <button type="reset" class="px-3 py-1 border rounded">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function(){
            const form = document.getElementById('add-supplier-form');
            const tbody = document.getElementById('suppliers-tbody');

            form.addEventListener('submit', async function(e){
                e.preventDefault();
                const url = form.action;
                const formData = new FormData(form);

                const headers = {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                };

                try{
                    const resp = await fetch(url, {
                        method: 'POST',
                        headers,
                        body: formData
                    });

                    if(resp.status === 422){
                        const data = await resp.json();
                        alert(Object.values(data.errors).flat().join('\n'));
                        return;
                    }

                    if(!resp.ok){
                        const txt = await resp.text();
                        throw new Error(txt || 'Request failed');
                    }

                    const supplier = await resp.json();

                    // prepend new row
                    const tr = document.createElement('tr');
                    tr.className = 'border-t';
                    tr.dataset.supplierId = supplier.id;
                    tr.innerHTML = `
                        <td class="px-4 py-2">${supplier.id}</td>
                        <td class="px-4 py-2">${supplier.name}</td>
                        <td class="px-4 py-2">${supplier.contact_person ?? '—'}</td>
                        <td class="px-4 py-2">${supplier.phone ?? '—'}</td>
                        <td class="px-4 py-2">—</td>
                    `;

                    tbody.prepend(tr);
                    form.reset();

                }catch(err){
                    console.error(err);
                    alert('Error adding supplier. See console for details.');
                }
            });
        })();
    </script>
</div>
@endsection