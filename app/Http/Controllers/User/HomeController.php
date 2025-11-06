<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display user home page
     */
    public function index(): View
    {
        $layanans = Layanan::latest()->take(6)->get();
        return view('user.home', compact('layanans'));
    }
}