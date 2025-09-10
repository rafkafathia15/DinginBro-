<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;

class ServiceController extends Controller
{
    // Method untuk halaman service
    public function serviceUser()
    {
        $layanans = Layanan::where('status', 1)->get(); // hanya layanan aktif
        return view('serviceusr', compact('layanans'));
    }

    // Method untuk halaman kontak
    public function kontakUser()
    {
        $layanans = Layanan::where('status', 1)->get(); // hanya layanan aktif
        return view('kontakusr', compact('layanans'));
    }
}
