<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateExpenseRequest;
use App\Models\Expense;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['category', 'account', 'recorder']);

        if ($request->filled('q')) {
            $query->where('description', 'like', '%' . $request->q . '%')
                  ->orWhere('reference_no', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate(20)->withQueryString();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($expenses);
        }

        $categories = Category::orderBy('name')->get();
        $accounts = Supplier::orderBy('name')->get();

        return view('expenses.index', compact('expenses', 'categories', 'accounts'));
    }

    public function store(CreateExpenseRequest $request)
    {
        $data = $request->validated();
        $data['recorded_by'] = auth()->id() ?? 1;

        if ($request->hasFile('document')) {
            $data['document'] = $request->file('document')->store('expenses', 'public');
        }

        $expense = Expense::create($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Expense recorded', 'expense' => $expense], 201);
        }

        return redirect()->route('expenses.index')->with('success', 'Expense recorded');
    }

    public function show(Expense $expense, Request $request)
    {
        $expense->load('category', 'account', 'recorder');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($expense);
        }

        return view('expenses.show', compact('expense'));
    }

    public function update(CreateExpenseRequest $request, Expense $expense)
    {
        $data = $request->validated();

        if ($request->hasFile('document')) {
            // delete old
            if ($expense->document && Storage::disk('public')->exists($expense->document)) {
                Storage::disk('public')->delete($expense->document);
            }
            $data['document'] = $request->file('document')->store('expenses', 'public');
        }

        $expense->update($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Expense updated', 'expense' => $expense]);
        }

        return redirect()->route('expenses.index')->with('success', 'Expense updated');
    }

    public function destroy(Request $request, Expense $expense)
    {
        if ($expense->document && Storage::disk('public')->exists($expense->document)) {
            Storage::disk('public')->delete($expense->document);
        }

        $expense->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Expense deleted']);
        }

        return redirect()->route('expenses.index')->with('success', 'Expense deleted');
    }
}
