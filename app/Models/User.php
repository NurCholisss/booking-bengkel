<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is pelanggan
     */
    public function isPelanggan(): bool
    {
        return $this->role === 'pelanggan';
    }

    /**
     * Relationship with mekanik (if user is mekanik)
     */
    public function mekanik()
    {
        return $this->hasOne(Mekanik::class);
    }

    /**
     * Relationship with bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Check if user has active booking on specific date
     */
    public function hasActiveBookingOnDate($tanggal): bool
    {
        return $this->bookings()
            ->whereHas('jadwal', function ($query) use ($tanggal) {
                $query->where('tanggal', $tanggal);
            })
            ->whereIn('status', ['Dikonfirmasi', 'Diproses'])
            ->exists();
    }
}