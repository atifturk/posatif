@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Products</h1>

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
                            <th class="px-4 py-2 text-left">Price</th>
                            <th class="px-4 py-2 text-left">Stock</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="products-tbody">
                        @if($products->isEmpty())
                            {{-- Dummy sample rows when DB is empty --}}
                            @php
                                $dummy = [
                                    (object)['id'=>1,'name'=>'Sample Widget','price'=>'9.99','stock'=>12],
                                    (object)['id'=>2,'name'=>'Example Gizmo','price'=>'19.99','stock'=>5],
                                    (object)['id'=>3,'name'=>'Demo Item','price'=>'4.50','stock'=>0],
                                ];
                            @endphp
                            @foreach($dummy as $p)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $p->id }}</td>
                                    <td class="px-4 py-2">{{ $p->name }}</td>
                                    <td class="px-4 py-2">{{ $p->price }}</td>
                                    <td class="px-4 py-2">{{ $p->stock }}</td>
                                    <td class="px-4 py-2">—</td>
                                </tr>
                            @endforeach
                        @else
                            @foreach($products as $product)
                                <tr class="border-t" data-product-id="{{ $product->id }}">
                                    <td class="px-4 py-2">{{ $product->id }}</td>
                                    <td class="px-4 py-2">{{ $product->name }}</td>
                                    <td class="px-4 py-2">{{ $product->price }}</td>
                                    <td class="px-4 py-2">{{ $product->stock ?? '—' }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('products.show', $product) }}" class="text-blue-600">View</a>
                                        <a href="#" data-id="{{ $product->id }}" class="ml-2 text-yellow-600 js-edit">Edit</a>
                                        <button type="button" data-id="{{ $product->id }}" class="text-red-600 js-delete ml-2">Delete</button>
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
                <h2 class="font-bold mb-3">Add Product</h2>

                @if($errors->any())
                    <div class="mb-3 text-red-600">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="add-product-form" action="{{ route('products.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm">Name</label>
                        <input name="name" value="{{ old('name') }}" class="w-full border px-2 py-1" required>
                    </div>
                    <div>
                        <label class="block text-sm">Price</label>
                        <input name="price" type="number" step="0.01" value="{{ old('price') }}" class="w-full border px-2 py-1" required>
                    </div>
                    <div>
                        <label class="block text-sm">Stock</label>
                        <input name="stock" type="number" value="{{ old('stock', 0) }}" class="w-full border px-2 py-1">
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
            const form = document.getElementById('add-product-form');
            const tbody = document.getElementById('products-tbody');

            function clearDummyRows(){
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const hasReal = rows.some(r => r.dataset.productId);
                if(!hasReal){
                    tbody.innerHTML = '';
                }
            }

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

                    const product = await resp.json();

                    clearDummyRows();

                    const tr = document.createElement('tr');
                    tr.className = 'border-t';
                    tr.dataset.productId = product.id;
                    tr.innerHTML = `
                        <td class="px-4 py-2">${product.id}</td>
                        <td class="px-4 py-2">${product.name}</td>
                        <td class="px-4 py-2">${product.price}</td>
                        <td class="px-4 py-2">${product.stock ?? '—'}</td>
                        <td class="px-4 py-2">
                            <a href="/products/${product.id}" class="text-blue-600">View</a>
                            <a href="#" data-id="${product.id}" class="ml-2 text-yellow-600 js-edit">Edit</a>
                            <button type="button" data-id="${product.id}" class="text-red-600 js-delete ml-2">Delete</button>
                        </td>
                    `;


                    tbody.prepend(tr);

                    form.reset();

                }catch(err){
                    console.error(err);
                    alert('Error adding product. See console for details.');
                }
            });

            // Delegate clicks for edit/delete
            tbody.addEventListener('click', async function(e){
                const target = e.target;

                // Delete
                if(target.matches('.js-delete')){
                    const id = target.dataset.id;
                    if(!confirm('Delete this product?')) return;

                    try{
                        const resp = await fetch(`/products/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });

                        if(!resp.ok) throw new Error('Delete failed');

                        const row = target.closest('tr');
                        if(row) row.remove();
                    }catch(err){
                        console.error(err);
                        alert('Failed to delete product');
                    }
                }

                // Edit (simple prompt-based inline edit)
                if(target.matches('.js-edit')){
                    e.preventDefault();
                    const id = target.dataset.id;
                    const row = target.closest('tr');
                    const cells = row.querySelectorAll('td');
                    const current = {
                        name: cells[1].textContent.trim(),
                        price: cells[2].textContent.trim(),
                        stock: cells[3].textContent.trim()
                    };

                    const name = prompt('Name', current.name);
                    if(name === null) return;
                    const price = prompt('Price', current.price.replace(/[^0-9.]/g, ''));
                    if(price === null) return;
                    const stock = prompt('Stock', current.stock === '—' ? '0' : current.stock);
                    if(stock === null) return;

                    try{
                        const resp = await fetch(`/products/${id}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ name, price, stock })
                        });

                        if(resp.status === 422){
                            const data = await resp.json();
                            alert(Object.values(data.errors).flat().join('\n'));
                            return;
                        }

                        if(!resp.ok) throw new Error('Update failed');

                        const product = await resp.json();
                        // update row cells
                        cells[1].textContent = product.name;
                        cells[2].textContent = product.price;
                        cells[3].textContent = product.stock ?? '—';

                    }catch(err){
                        console.error(err);
                        alert('Failed to update product');
                    }
                }
            });
        })();
    </script>
</div>
@endsection