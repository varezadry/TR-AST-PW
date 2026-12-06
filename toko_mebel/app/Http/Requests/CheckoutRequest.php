<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'user';
    }

    public function rules(): array
    {
        return [
            'nama_pembeli' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:2000'],
        ];
    }
}
