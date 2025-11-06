<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Layanan;
use App\Models\Mekanik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard with statistics
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::where('role', 'pelanggan')->count(),
            'total_mekanik' => Mekanik::aktif()->count(),
            'total_layanan' => Layanan::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'Dikonfirmasi')->count(),
            'active_jadwals' => Jadwal::aktif()->tersedia()->count(),
        ];

        // Recent bookings for dashboard
        $recentBookings = Booking::with(['user', 'jadwal', 'layanan'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}