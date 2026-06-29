<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_supplier'  => 'required|string|max:150',
            'nama_kontak'    => 'nullable|string|max:100',
            'alamat'         => 'nullable|string|max:300',
            'no_hp'          => 'required|string|max:20',
            'email'          => 'nullable|email|max:100',
            'jenis'          => 'required|in:konsinyasi,reguler',
            'komisi_persen'  => 'nullable|numeric|min:0|max:100',
            'keterangan'     => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'no_hp.required'         => 'Nomor HP wajib diisi.',
            'jenis.required'         => 'Jenis supplier wajib dipilih.',
            'jenis.in'               => 'Jenis supplier tidak valid.',
            'komisi_persen.numeric'  => 'Komisi harus berupa angka.',
            'komisi_persen.max'      => 'Komisi tidak boleh melebihi 100%.',
            'email.email'            => 'Format email tidak valid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Jika jenis reguler, komisi 0
        if ($this->jenis === 'reguler') {
            $this->merge(['komisi_persen' => 0]);
        }
    }
}
