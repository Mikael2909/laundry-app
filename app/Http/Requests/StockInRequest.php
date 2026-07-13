<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('inventory.stock-in');
    }

    public function rules(): array
    {
        return [
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'jumlah' => 'required|numeric|min:0',
            'harga_beli' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
        ];
    }
}
