<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rating;

class UlasanController extends Controller
{
    public function index()
    {
        // Ambil semua ulasan dari tabel ratings
        $ulasan = Rating::orderBy('created_at', 'desc')->get();

        return view('admin.ulasan', compact('ulasan'));
    }
}
