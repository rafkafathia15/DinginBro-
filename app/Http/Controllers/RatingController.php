<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Rating;

class RatingController extends Controller
{
    // Tampilkan form rating untuk pesanan tertentu
    public function create($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        return view('rating', compact('pesanan'));
    }

    // Simpan rating
    public function store(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        Rating::create([
            'pesanan_id' => $pesanan->id,
            'rating'     => $request->rating,
            'review'     => $request->review,
        ]);

        return redirect()->route('homeusr')->with('success', 'Terima kasih atas ulasannya!');
    }

    // Tampilkan form detail rating (opsional)
    public function show($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        return view('rating', compact('pesanan'));
    }

    // Tampilkan semua ulasan untuk admin
    public function index()
    {
        $ulasan = Rating::with('pesanan')->latest()->get();
        return view('admin.ulasan', compact('ulasan'));
    }
}
