@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="bg-card p-6 rounded">
        <h2 class="text-xl font-bold text-white mb-4">Expense: {{ $expense->reference_no }}</h2>
        <dl class="grid grid-cols-2 gap-4">
            <div>
                <dt class="text-muted">Date</dt>
                <dd>{{ $expense->expense_date->format('Y-m-d') }}</dd>
            </div>
            <div>
                <dt class="text-muted">Amount</dt>
                <dd>{{ number_format($expense->amount,2) }}</dd>
            </div>
            <div>
                <dt class="text-muted">Category</dt>
                <dd>{{ $expense->category?->name }}</dd>
            </div>
            <div>
                <dt class="text-muted">Account</dt>
                <dd>{{ $expense->account?->name }}</dd>
            </div>
            <div class="col-span-2">
                <dt class="text-muted">Description</dt>
                <dd>{{ $expense->description }}</dd>
            </div>
            @if($expense->document)
            <div class="col-span-2">
                <a href="{{ asset('storage/'.$expense->document) }}" target="_blank" class="text-blue-400">Download Attachment</a>
            </div>
            @endif
        </dl>
    </div>
</div>
@endsection