<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LayananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_layanan' => 'required|string|max:255',
            'estimasi_waktu' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_layanan.required' => 'Nama layanan harus diisi',
            'estimasi_waktu.required' => 'Estimasi waktu harus diisi',
            'estimasi_waktu.integer' => 'Estimasi waktu harus berupa angka',
            'estimasi_waktu.min' => 'Estimasi waktu minimal 1 menit',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif',
        ];
    }
}