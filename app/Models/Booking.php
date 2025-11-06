<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jadwal_id',
        'layanan_id',
        'code_booking',
        'status',
    ];

    /**
     * Available booking statuses
     */
    const STATUS_DIKONFIRMASI = 'Dikonfirmasi';
    const STATUS_DIPROSES = 'Diproses';
    const STATUS_SELESAI = 'Selesai';
    const STATUS_BATAL = 'Batal';

    /**
     * Relationship with user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with jadwal
     */
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    /**
     * Relationship with layanan
     */
    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    /**
     * Generate unique booking code
     */
    public static function generateCode(): string
    {
        $code = 'BK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        
        // Ensure code is unique
        while (self::where('code_booking', $code)->exists()) {
            $code = 'BK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        }
        
        return $code;
    }

    /**
     * Check if booking is active
     */
    public function isActive(): bool
    {
        return in_array($this->status, [self::STATUS_DIKONFIRMASI, self::STATUS_DIPROSES]);
    }

    /**
     * Check if booking can be cancelled
     */
    public function canBeCancelled(): bool
    {
        return $this->isActive();
    }

    /**
     * Scope active bookings
     */
    public function scopeAktif($query)
    {
        return $query->whereIn('status', [self::STATUS_DIKONFIRMASI, self::STATUS_DIPROSES]);
    }

    /**
     * Get formatted status with color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_DIKONFIRMASI => 'bg-blue-100 text-blue-800',
            self::STATUS_DIPROSES => 'bg-yellow-100 text-yellow-800',
            self::STATUS_SELESAI => 'bg-green-100 text-green-800',
            self::STATUS_BATAL => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}