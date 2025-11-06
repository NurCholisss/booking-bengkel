<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled by controller/middleware
    }

    public function rules(): array
    {
        return [
            'jadwal_id' => 'required|exists:jadwals,id',
            'layanan_id' => 'required|exists:layanans,id',
        ];
    }

    public function messages(): array
    {
        return [
            'jadwal_id.required' => 'Pilih jadwal servis terlebih dahulu',
            'jadwal_id.exists' => 'Jadwal servis tidak valid',
            'layanan_id.required' => 'Pilih layanan servis terlebih dahulu',
            'layanan_id.exists' => 'Layanan servis tidak valid',
        ];
    }
}