<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LayananRequest;
use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LayananController extends Controller
{
    /**
     * Display listing of layanans
     */
    public function index(): View
    {
        $layanans = Layanan::latest()->get();
        return view('admin.layanan.index', compact('layanans'));
    }

    /**
     * Show form for creating new layanan
     */
    public function create(): View
    {
        return view('admin.layanan.create');
    }

    /**
     * Store a newly created layanan
     */
    public function store(LayananRequest $request): RedirectResponse
    {
        Layanan::create($request->validated());

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Show form for editing layanan
     */
    public function edit(Layanan $layanan): View
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    /**
     * Update the specified layanan
     */
    public function update(LayananRequest $request, Layanan $layanan): RedirectResponse
    {
        $layanan->update($request->validated());

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified layanan
     */
    public function destroy(Layanan $layanan): RedirectResponse
    {
        // Prevent deletion if there are bookings using this service
        if ($layanan->bookings()->exists()) {
            return redirect()->route('admin.layanan.index')
                ->with('error', 'Tidak dapat menghapus layanan yang sudah digunakan dalam booking.');
        }

        $layanan->delete();

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}