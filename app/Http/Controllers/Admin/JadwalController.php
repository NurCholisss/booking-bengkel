<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Mekanik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    /**
     * Display listing of jadwals
     */
    public function index(): View
    {
        $jadwals = Jadwal::with('mekanik.user')->latest()->get();
        return view('admin.jadwal.index', compact('jadwals'));
    }

    /**
     * Show form for creating new jadwal
     */
    public function create(): View
    {
        $mekaniks = Mekanik::aktif()->with('user')->get();
        return view('admin.jadwal.create', compact('mekaniks'));
    }

    /**
     * Store a newly created jadwal
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'mekanik_id' => 'required|exists:mekaniks,id',
            'kapasitas' => 'required|integer|min:1|max:20',
        ]);

        // Check if mekanik already has schedule on the same date
        $existingJadwal = Jadwal::where('mekanik_id', $request->mekanik_id)
            ->where('tanggal', $request->tanggal)
            ->exists();

        if ($existingJadwal) {
            return back()->withErrors(['mekanik_id' => 'Mekanik sudah memiliki jadwal pada tanggal tersebut.']);
        }

        Jadwal::create($request->all());

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Show form for editing jadwal
     */
    public function edit(Jadwal $jadwal): View
    {
        $mekaniks = Mekanik::aktif()->with('user')->get();
        return view('admin.jadwal.edit', compact('jadwal', 'mekaniks'));
    }

    /**
     * Update the specified jadwal
     */
    public function update(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'mekanik_id' => 'required|exists:mekaniks,id',
            'kapasitas' => 'required|integer|min:1|max:20',
            'status' => 'required|boolean',
        ]);

        // Check if mekanik already has schedule on the same date (excluding current)
        $existingJadwal = Jadwal::where('mekanik_id', $request->mekanik_id)
            ->where('tanggal', $request->tanggal)
            ->where('id', '!=', $jadwal->id)
            ->exists();

        if ($existingJadwal) {
            return back()->withErrors(['mekanik_id' => 'Mekanik sudah memiliki jadwal pada tanggal tersebut.']);
        }

        $jadwal->update($request->all());

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified jadwal
     */
    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        // Prevent deletion if there are active bookings
        if ($jadwal->bookings()->aktif()->exists()) {
            return redirect()->route('admin.jadwal.index')
                ->with('error', 'Tidak dapat menghapus jadwal yang memiliki booking aktif.');
        }

        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}