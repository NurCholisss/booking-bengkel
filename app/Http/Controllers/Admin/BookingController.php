<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display listing of bookings
     */
    public function index(): View
    {
        $bookings = Booking::with(['user', 'jadwal.mekanik.user', 'layanan'])
            ->latest()
            ->get();
            
        return view('admin.booking.index', compact('bookings'));
    }

    /**
     * Display specific booking details
     */
    public function show(Booking $booking): View
    {
        $booking->load(['user', 'jadwal.mekanik.user', 'layanan']);
        return view('admin.booking.show', compact('booking'));
    }

    /**
     * Show form for editing booking status
     */
    public function edit(Booking $booking): View
    {
        $booking->load(['user', 'jadwal.mekanik.user', 'layanan']);
        return view('admin.booking.edit', compact('booking'));
    }

    /**
     * Update booking status
     */
    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:Dikonfirmasi,Diproses,Selesai,Batal',
        ]);

        $oldStatus = $booking->status;
        $newStatus = $request->status;

        $booking->update(['status' => $newStatus]);

        // Update jadwal kuota if booking is cancelled from active status
        if (in_array($oldStatus, ['Dikonfirmasi', 'Diproses']) && $newStatus === 'Batal') {
            $booking->jadwal->decrementKuota();
        }

        // Update jadwal kuota if booking is activated from cancelled status
        if ($oldStatus === 'Batal' && in_array($newStatus, ['Dikonfirmasi', 'Diproses'])) {
            $booking->jadwal->incrementKuota();
        }

        return redirect()->route('admin.booking.index')
            ->with('success', 'Status booking berhasil diperbarui.');
    }
}