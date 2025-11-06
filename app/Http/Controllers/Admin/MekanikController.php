<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mekanik;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MekanikController extends Controller
{
    /**
     * Display listing of mekaniks
     */
    public function index(): View
    {
        $mekaniks = Mekanik::with('user')->latest()->get();
        return view('admin.mekanik.index', compact('mekaniks'));
    }

    /**
     * Show form for creating new mekanik
     */
    public function create(): View
    {
        $users = User::where('role', 'pelanggan')->whereDoesntHave('mekanik')->get();
        return view('admin.mekanik.create', compact('users'));
    }

    /**
     * Store a newly created mekanik
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:mekaniks,user_id',
        ]);

        Mekanik::create($request->only('user_id'));

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Mekanik berhasil ditambahkan.');
    }

    /**
     * Show form for editing mekanik
     */
    public function edit(Mekanik $mekanik): View
    {
        return view('admin.mekanik.edit', compact('mekanik'));
    }

    /**
     * Update the specified mekanik
     */
    public function update(Request $request, Mekanik $mekanik): RedirectResponse
    {
        $request->validate([
            'status' => 'required|boolean',
        ]);

        $mekanik->update($request->only('status'));

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Status mekanik berhasil diperbarui.');
    }

    /**
     * Remove the specified mekanik
     */
    public function destroy(Mekanik $mekanik): RedirectResponse
    {
        $mekanik->delete();

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Mekanik berhasil dihapus.');
    }
}