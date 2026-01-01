<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentAccount;

class PaymentAccountController extends Controller
{
    // Display a listing of payment accounts
    public function index()
    {
        $accounts = PaymentAccount::orderBy('id', 'desc')->get();
        $totalBalance = $accounts->sum('balance');

        return view('payment-accounts.index', compact('accounts', 'totalBalance'));
    }

    // Show the form for creating a new payment account
    public function create()
    {
        return view('payment-accounts.create');
    }

    // Store a newly created payment account in storage
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Cash,Bank,Mobile Wallet',
            'balance' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $account = PaymentAccount::create($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($account, 201);
        }

        return redirect()->route('payment-accounts.index')->with('success', 'Payment account created successfully.');
    }

    // Display the specified payment account
    public function show(PaymentAccount $paymentAccount)
    {
        return view('payment-accounts.show', compact('paymentAccount'));
    }

    // Show the form for editing the specified payment account
    public function edit(PaymentAccount $paymentAccount)
    {
        return view('payment-accounts.edit', compact('paymentAccount'));
    }

    // Update the specified payment account in storage
    public function update(Request $request, PaymentAccount $paymentAccount)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Cash,Bank,Mobile Wallet',
            'balance' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $paymentAccount->update($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($paymentAccount->fresh());
        }

        return redirect()->route('payment-accounts.index')->with('success', 'Payment account updated successfully.');
    }

    // Remove the specified payment account from storage
    public function destroy(PaymentAccount $paymentAccount)
    {
        $paymentAccount->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['deleted' => true]);
        }

        return redirect()->route('payment-accounts.index')->with('success', 'Payment account deleted successfully.');
    }
}
