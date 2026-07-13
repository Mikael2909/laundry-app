<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('customer.edit');
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20|unique:customers,no_hp,' . $this->route('customer'),
            'alamat' => 'nullable|string|max:500',
        ];
    }
}
