<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'          => 'required|string|max:200',
            'dari_tanggal'   => 'required|date',
            'sampai_tanggal' => 'required|date|after_or_equal:dari_tanggal',
            'keterangan'     => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required'                  => 'Judul laporan wajib diisi.',
            'dari_tanggal.required'           => 'Tanggal awal wajib diisi.',
            'sampai_tanggal.required'         => 'Tanggal akhir wajib diisi.',
            'sampai_tanggal.after_or_equal'   => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ];
    }
}