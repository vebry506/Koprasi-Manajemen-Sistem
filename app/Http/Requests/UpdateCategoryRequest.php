<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Menentukan apakah user boleh melakukan request ini
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi data update kategori
     */
    public function rules(): array
    {
        return [
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ];
    }

    /**
     * Pesan error validasi
     */
    public function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi',
            'nama_kategori.string' => 'Nama kategori harus berupa teks',
            'nama_kategori.max' => 'Nama kategori maksimal 255 karakter',
        ];
    }
}