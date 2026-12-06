<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'dimensi' => ['nullable', 'string', 'max:255'],
            'jenis_kayu' => ['nullable', 'string', 'max:100'],
            'berat' => ['nullable', 'numeric', 'min:0'],
            'harga' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'stok' => ['required', 'integer', 'min:0'],
            'kategori_id' => ['required', 'integer', 'exists:categories,id'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=4000,max_height=4000'],
            'galeri' => ['nullable', 'array', 'max:8'],
            'galeri.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=4000,max_height=4000'],
        ];
    }
}
