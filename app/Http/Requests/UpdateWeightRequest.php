<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWeightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('order.update-weight');
    }

    public function rules(): array
    {
        return [
            'berat_aktual' => 'required|numeric|min:0',
        ];
    }
}
