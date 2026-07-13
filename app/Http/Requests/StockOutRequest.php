<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('inventory.stock-out');
    }

    public function rules(): array
    {
        return [
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ];
    }
}
