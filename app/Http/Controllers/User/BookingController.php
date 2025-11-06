<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Layanan;
use App\Rules\BookingRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display booking form
     */
    public function create(): View
    {
        $layanans = Layanan::all();
        $jadwals = Jadwal::tersedia()->with('mekanik.user')->get();
        
        return view('user.booking.form', compact('layanans', 'jadwals'));
    }

    /**
     * Store new booking with rule-based validation
     */
    public function store(BookingRequest $request): RedirectResponse
    {
        // Validate using custom booking rule
        $request->validate([
            'jadwal_id' => [new BookingRule($request->jadwal_id)],
        ]);

        // Create booking
        $booking = Booking::create([
            'user_id' => auth()->id(),
            'jadwal_id' => $request->jadwal_id,
            'layanan_id' => $request->layanan_id,
            'code_booking' => Booking::generateCode(),
            'status' => 'Dikonfirmasi',
        ]);

        // Increment jadwal quota
        $booking->jadwal->incrementKuota();

        return redirect()->route('user.booking.status', $booking->code_booking)
            ->with('success', 'Booking berhasil dibuat! Kode booking: ' . $booking->code_booking);
    }

    /**
     * Display booking status by code
     */
    public function status(Request $request): View
    {
        $code = $request->query('code');
        $booking = null;

        if ($code) {
            $booking = Booking::with(['user', 'jadwal.mekanik.user', 'layanan'])
                ->where('code_booking', $code)
                ->first();
        }

        return view('user.booking.status', compact('booking'));
    }

    /**
     * Display user's booking history
     */
    public function riwayat(): View
    {
        $bookings = Booking::with(['jadwal.mekanik.user', 'layanan'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.booking.riwayat', compact('bookings'));
    }

    /**
     * Cancel user's booking
     */
    public function cancel(Booking $booking): RedirectResponse
    {
        // Authorization check
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        if (!$booking->canBeCancelled()) {
            return back()->with('error', 'Booking tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'Batal']);
        $booking->jadwal->decrementKuota();

        return redirect()->route('user.booking.riwayat')
            ->with('success', 'Booking berhasil dibatalkan.');
    }
}