<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('order.create');
    }

    public function rules(): array
    {
        $rules = [
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'jenis_layanan' => 'required|in:kiloan,satuan',
            'catatan' => 'nullable|max:1000',
            'estimasi_selesai' => 'nullable|date|after:now',
        ];

        if ($this->jenis_layanan === 'kiloan') {
            $rules['berat_input'] = 'required|numeric|min:0.1';
        } else {
            $rules['jumlah'] = 'required|integer|min:1';
        }

        return $rules;
    }
}
