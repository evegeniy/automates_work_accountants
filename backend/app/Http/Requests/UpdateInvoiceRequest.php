<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $invoiceId = $this->route('id');

        return [
            'number' => ['sometimes', 'string', Rule::unique('invoices', 'number')->ignore($invoiceId)],
            'supplier_name' => ['sometimes', 'string', 'max:255'],
            'supplier_tax_id' => ['sometimes', 'string', 'max:255'],
            'net_amount' => ['sometimes', 'numeric', 'min:0.01'],
            'vat_amount' => ['sometimes', 'numeric', 'min:0'],
            'gross_amount' => ['sometimes', 'numeric', 'min:0.01'],
            'currency' => ['sometimes', 'string', 'size:3'],
            'status' => ['sometimes', 'string', Rule::in(['pending', 'approved', 'rejected'])],
            'issue_date' => ['sometimes', 'date'],
            'due_date' => ['sometimes', 'date', 'after_or_equal:issue_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'number.unique' => 'Invoice number must be unique',
            'net_amount.min' => 'Net amount must be greater than 0',
            'gross_amount.min' => 'Gross amount must be greater than 0',
            'due_date.after_or_equal' => 'Due date must be greater than or equal to issue date',
        ];
    }
}
