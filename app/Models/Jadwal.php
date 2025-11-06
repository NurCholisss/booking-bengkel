<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'mekanik_id',
        'kapasitas',
        'kuota_terisi',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'status' => 'boolean',
    ];

    /**
     * Relationship with mekanik
     */
    public function mekanik()
    {
        return $this->belongsTo(Mekanik::class);
    }

    /**
     * Relationship with bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Check if jadwal is available (has quota)
     */
    public function isAvailable(): bool
    {
        return $this->kuota_terisi < $this->kapasitas && $this->status;
    }

    /**
     * Increment kuota terisi
     */
    public function incrementKuota(): void
    {
        $this->increment('kuota_terisi');
    }

    /**
     * Decrement kuota terisi
     */
    public function decrementKuota(): void
    {
        $this->decrement('kuota_terisi');
    }

    /**
     * Scope active jadwal
     */
    public function scopeAktif($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope available jadwal (has quota)
     */
    public function scopeTersedia($query)
    {
        return $query->whereRaw('kuota_terisi < kapasitas')->aktif();
    }

    /**
     * Get formatted date attribute
     */
    public function getTanggalFormattedAttribute()
    {
        return $this->tanggal->format('d F Y');
    }

    /**
     * Get jam range attribute
     */
    public function getJamRangeAttribute()
    {
        return $this->jam_mulai . ' - ' . $this->jam_selesai;
    }
}