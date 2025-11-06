<?php

namespace App\Rules;

use App\Models\Booking;
use App\Models\Jadwal;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;

class BookingRule implements ValidationRule
{
    public function __construct(
        protected ?int $jadwalId = null,
        protected ?int $bookingId = null
    ) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $jadwal = Jadwal::find($this->jadwalId ?? $value);
        
        if (!$jadwal) {
            $fail('Jadwal servis tidak ditemukan.');
            return;
        }

        // Rule 1: Cek apakah jadwal aktif
        if (!$jadwal->status) {
            $fail('Jadwal servis tidak aktif. Silakan pilih jadwal lain.');
            return;
        }

        // Rule 2: Cek apakah kuota penuh
        if (!$jadwal->isAvailable()) {
            $fail('Kuota untuk jadwal ini sudah penuh. Silakan pilih jadwal lain.');
            return;
        }

        // Rule 3: Cek apakah user sudah memiliki booking aktif di tanggal yang sama
        $user = Auth::user();
        if ($user->hasActiveBookingOnDate($jadwal->tanggal)) {
            $fail('Anda sudah memiliki booking aktif pada tanggal ' . $jadwal->tanggal->format('d F Y') . '.');
            return;
        }

        // Rule 4: Untuk update, cek apakah booking yang diupdate adalah milik user
        if ($this->bookingId) {
            $booking = Booking::find($this->bookingId);
            if ($booking && $booking->user_id !== $user->id) {
                $fail('Anda tidak memiliki akses untuk mengubah booking ini.');
                return;
            }
        }
    }
}