@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-white">Expenses</h2>
        <div class="flex items-center space-x-3">
            <div class="flex items-center space-x-2">
                <input id="date_from" type="date" class="border px-3 py-2 rounded bg-[#1f2225] text-white" />
                <input id="date_to" type="date" class="border px-3 py-2 rounded bg-[#1f2225] text-white" />
                <input id="q" type="text" placeholder="Search description or ref" class="border px-3 py-2 rounded bg-[#1f2225] text-white" />
                <button id="filterBtn" class="bg-black text-white px-3 py-2 rounded">Filter</button>
            </div>
            <button id="openModal" class="bg-black text-white px-4 py-2 rounded">Record Expense</button>
        </div>
    </div>

    <div class="bg-card p-4 rounded shadow-sm">
        <div id="alerts"></div>
        <div class="overflow-x-auto">
            <table class="table-auto w-full border-collapse border border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2">Date</th>
                        <th class="border border-gray-300 px-4 py-2">Reference</th>
                        <th class="border border-gray-300 px-4 py-2">Category</th>
                        <th class="border border-gray-300 px-4 py-2">Account</th>
                        <th class="border border-gray-300 px-4 py-2">Amount</th>
                        <th class="border border-gray-300 px-4 py-2">Description</th>
                        <th class="border border-gray-300 px-4 py-2">Recorded By</th>
                        <th class="border border-gray-300 px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="expensesTableBody">
                    @foreach($expenses as $expense)
                    <tr data-id="{{ $expense->id }}">
                        <td class="border border-gray-300 px-4 py-2">{{ $expense->expense_date->format('Y-m-d') }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $expense->reference_no }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $expense->category?->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $expense->account?->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ number_format($expense->amount,2) }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $expense->description }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $expense->recorder?->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">
                            <button class="viewBtn text-sm px-2 py-1 rounded bg-blue-600 text-white" data-id="{{ $expense->id }}">View</button>
                            <button class="editBtn text-sm px-2 py-1 rounded bg-emerald-600 text-white" data-id="{{ $expense->id }}">Edit</button>
                            <button class="deleteBtn text-sm px-2 py-1 rounded bg-red-600 text-white" data-id="{{ $expense->id }}">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $expenses->links() }}
        </div>
    </div>
</div>

<!-- Modal -->
<div id="expenseModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-card w-2/3 rounded p-6">
        <h3 class="text-lg font-bold text-white mb-4">Record Expense</h3>
        <form id="expenseForm" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-muted">Reference No</label>
                    <input name="reference_no" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white" required />
                </div>
                <div>
                    <label class="text-sm text-muted">Amount</label>
                    <input name="amount" type="number" step="0.01" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white" required />
                </div>
                <div>
                    <label class="text-sm text-muted">Category</label>
                    <div class="flex items-center space-x-2">
                        <select name="category_id" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white">
                            <option value="">-- Select --</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('categories.create') }}" class="px-2 py-1 rounded bg-black text-white">+</a>
                    </div>
                </div>
                <div>
                    <label class="text-sm text-muted">Account</label>
                    <div class="flex items-center space-x-2">
                        <select name="account_id" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white">
                            <option value="">-- Select --</option>
                            @foreach($accounts as $a)
                                <option value="{{ $a->id }}">{{ $a->name }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('suppliers.create') }}" class="px-2 py-1 rounded bg-black text-white">+</a>
                    </div>
                </div>
                <div>
                    <label class="text-sm text-muted">Expense Date</label>
                    <input name="expense_date" type="date" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white" required />
                </div>
                <div class="col-span-2">
                    <label class="text-sm text-muted">Description</label>
                    <textarea name="description" class="w-full px-3 py-2 rounded bg-[#1f2225] text-white" rows="3"></textarea>
                </div>
                <div class="col-span-2">
                    <label class="text-sm text-muted">Attachment</label>
                    <input name="document" type="file" class="w-full text-sm text-white" />
                </div>
            </div>

            <div class="mt-4 flex justify-end space-x-2">
                <button type="button" id="closeModal" class="px-4 py-2 rounded bg-gray-600 text-white">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded bg-black text-white">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function(){
        const modal = document.getElementById('expenseModal');
        const open = document.getElementById('openModal');
        const close = document.getElementById('closeModal');
        const form = document.getElementById('expenseForm');
        const alerts = document.getElementById('alerts');

        open.addEventListener('click', ()=> modal.classList.remove('hidden'));
        close.addEventListener('click', ()=> modal.classList.add('hidden'));

        form.addEventListener('submit', async (e)=>{
            e.preventDefault();
            alerts.innerHTML = '';
            const data = new FormData(form);

            try {
                const resp = await fetch("{{ route('expenses.store') }}",{
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: data
                });

                const json = await resp.json();
                if (!resp.ok) throw json;

                // Prepend new row
                // Fetch full expense for display
                const newExpense = json.expense;
                const row = document.createElement('tr');
                row.setAttribute('data-id', newExpense.id);
                row.innerHTML = `
                    <td class="border border-gray-300 px-4 py-2">${newExpense.expense_date}</td>
                    <td class="border border-gray-300 px-4 py-2">${newExpense.reference_no}</td>
                    <td class="border border-gray-300 px-4 py-2">${newExpense.category_id ? '—' : ''}</td>
                    <td class="border border-gray-300 px-4 py-2">${newExpense.account_id ? '—' : ''}</td>
                    <td class="border border-gray-300 px-4 py-2">${parseFloat(newExpense.amount).toFixed(2)}</td>
                    <td class="border border-gray-300 px-4 py-2">${newExpense.description ?? ''}</td>
                    <td class="border border-gray-300 px-4 py-2">${newExpense.recorded_by}</td>
                    <td class="border border-gray-300 px-4 py-2">
                        <button class="viewBtn text-sm px-2 py-1 rounded bg-blue-600 text-white" data-id="${newExpense.id}">View</button>
                        <button class="editBtn text-sm px-2 py-1 rounded bg-emerald-600 text-white" data-id="${newExpense.id}">Edit</button>
                        <button class="deleteBtn text-sm px-2 py-1 rounded bg-red-600 text-white" data-id="${newExpense.id}">Delete</button>
                    </td>
                `;
                const tbody = document.getElementById('expensesTableBody');
                tbody.prepend(row);

                modal.classList.add('hidden');
                form.reset();
                showAlert('Expense recorded', 'success');

            } catch (err) {
                if (err.errors) {
                    for (const k in err.errors) {
                        showAlert(err.errors[k].join(', '),'error');
                    }
                } else if (err.message) {
                    showAlert(err.message,'error');
                } else {
                    showAlert('An unexpected error occurred','error');
                }
            }
        });

        document.getElementById('filterBtn').addEventListener('click', ()=>{
            const q = document.getElementById('q').value;
            const date_from = document.getElementById('date_from').value;
            const date_to = document.getElementById('date_to').value;
            const params = new URLSearchParams();
            if (q) params.set('q', q);
            if (date_from) params.set('date_from', date_from);
            if (date_to) params.set('date_to', date_to);
            window.location = '?'+params.toString();
        });
        // Delegated handlers for delete/view/edit
        document.getElementById('expensesTableBody').addEventListener('click', async (e)=>{
            const tr = e.target.closest('tr');
            if (!tr) return;
            const id = tr.dataset.id;

            if (e.target.classList.contains('deleteBtn')) {
                if (!confirm('Delete this expense?')) return;
                try {
                    const resp = await fetch(`/expenses/${id}`,{
                        method: 'DELETE',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                    if (!resp.ok) throw await resp.json();
                    tr.remove();
                    showAlert('Expense deleted', 'success');
                } catch (err) {
                    showAlert('Could not delete expense','error');
                }
            }

            if (e.target.classList.contains('viewBtn')) {
                window.location = `/expenses/${id}`;
            }

            if (e.target.classList.contains('editBtn')) {
                // Fetch expense and prefill modal for simple edit
                try {
                    const resp = await fetch(`/expenses/${id}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    const data = await resp.json();
                    // populate form
                    form.querySelector('[name="reference_no"]').value = data.reference_no || '';
                    form.querySelector('[name="amount"]').value = data.amount || '';
                    form.querySelector('[name="description"]').value = data.description || '';
                    form.querySelector('[name="expense_date"]').value = data.expense_date || '';
                    form.querySelector('[name="category_id"]').value = data.category_id || '';
                    form.querySelector('[name="account_id"]').value = data.account_id || '';
                    // change form action to update
                    form.dataset.editId = id;
                    // show modal
                    modal.classList.remove('hidden');
                } catch (err) {
                    showAlert('Could not load expense for edit','error');
                }
            }
        });

        // If editing, send PUT to update
        form.addEventListener('submit', async (e)=>{
            e.preventDefault();
            alerts.innerHTML = '';
            const data = new FormData(form);
            const editId = form.dataset.editId;
            let url = "{{ route('expenses.store') }}";
            let method = 'POST';
            if (editId) {
                url = `/expenses/${editId}`;
                method = 'POST';
                data.append('_method', 'PUT');
            }

            try {
                const resp = await fetch(url,{
                    method: method,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: data
                });

                const json = await resp.json();
                if (!resp.ok) throw json;

                // If editing, update row in place
                if (editId) {
                    const row = document.querySelector(`tr[data-id="${editId}"]`);
                    if (row) {
                        row.querySelector('td:nth-child(1)').innerText = json.expense.expense_date || '';
                        row.querySelector('td:nth-child(2)').innerText = json.expense.reference_no || '';
                        row.querySelector('td:nth-child(5)').innerText = parseFloat(json.expense.amount).toFixed(2);
                        row.querySelector('td:nth-child(6)').innerText = json.expense.description || '';
                    }
                    showAlert('Expense updated', 'success');
                } else {
                    const newExpense = json.expense;
                    const row = document.createElement('tr');
                    row.setAttribute('data-id', newExpense.id);
                    row.innerHTML = `
                        <td class="border border-gray-300 px-4 py-2">${newExpense.expense_date}</td>
                        <td class="border border-gray-300 px-4 py-2">${newExpense.reference_no}</td>
                        <td class="border border-gray-300 px-4 py-2">${newExpense.category_id ? '—' : ''}</td>
                        <td class="border border-gray-300 px-4 py-2">${newExpense.account_id ? '—' : ''}</td>
                        <td class="border border-gray-300 px-4 py-2">${parseFloat(newExpense.amount).toFixed(2)}</td>
                        <td class="border border-gray-300 px-4 py-2">${newExpense.description ?? ''}</td>
                        <td class="border border-gray-300 px-4 py-2">${newExpense.recorded_by}</td>
                        <td class="border border-gray-300 px-4 py-2">
                            <button class="viewBtn text-sm px-2 py-1 rounded bg-blue-600 text-white" data-id="${newExpense.id}">View</button>
                            <button class="editBtn text-sm px-2 py-1 rounded bg-emerald-600 text-white" data-id="${newExpense.id}">Edit</button>
                            <button class="deleteBtn text-sm px-2 py-1 rounded bg-red-600 text-white" data-id="${newExpense.id}">Delete</button>
                        </td>
                    `;
                    const tbody = document.getElementById('expensesTableBody');
                    tbody.prepend(row);

                    showAlert('Expense recorded', 'success');
                }

                modal.classList.add('hidden');
                form.reset();
                delete form.dataset.editId;

            } catch (err) {
                if (err.errors) {
                    for (const k in err.errors) {
                        showAlert(err.errors[k].join(', '),'error');
                    }
                } else if (err.message) {
                    showAlert(err.message,'error');
                } else {
                    showAlert('An unexpected error occurred','error');
                }
            }
        });
        function showAlert(message,type='success'){
            const el = document.createElement('div');
            el.className = type === 'success' ? 'p-3 bg-emerald-600 text-white rounded mb-3' : 'p-3 bg-red-600 text-white rounded mb-3';
            el.innerText = message;
            alerts.appendChild(el);
            setTimeout(()=> el.remove(), 4000);
        }
    })();
</script>

@endsection