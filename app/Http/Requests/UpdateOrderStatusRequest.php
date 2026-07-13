<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('order.update-status');
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:baru,sedang_dicuci,siap,selesai',
        ];
    }
}
