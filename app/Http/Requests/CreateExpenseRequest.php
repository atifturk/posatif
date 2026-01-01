<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateExpenseRequest extends FormRequest
{
    public function authorize()
    {
        return true; // adjust to auth checks if needed
    }

    public function rules()
    {
        return [
            'reference_no' => 'required|string|max:255|unique:expenses,reference_no,' . $this->route('expense'),
            'category_id' => 'nullable|exists:categories,id',
            'account_id' => 'nullable|exists:suppliers,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'document' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'expense_date' => 'required|date',
        ];
    }

    public function messages()
    {
        return [
            'reference_no.required' => 'Reference number is required',
        ];
    }
}
