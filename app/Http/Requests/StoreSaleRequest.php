<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal'              => 'required|date',
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.jumlah'       => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required'            => 'Tanggal transaksi wajib diisi.',
            'items.required'              => 'Minimal satu produk harus ditambahkan.',
            'items.min'                   => 'Minimal satu produk harus ditambahkan.',
            'items.*.product_id.required' => 'Produk wajib dipilih.',
            'items.*.jumlah.required'     => 'Jumlah wajib diisi.',
            'items.*.jumlah.min'          => 'Jumlah minimal 1.',
        ];
    }
}