<?php

namespace App\Http\Requests;

use App\Support\PaymentChannels;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'payment_channel' => ['required', 'string', Rule::in(PaymentChannels::keys())],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_channel.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'payment_channel.in' => 'Metode pembayaran tidak valid.',
        ];
    }
}
