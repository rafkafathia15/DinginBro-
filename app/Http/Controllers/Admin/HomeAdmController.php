<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Rating;

class HomeAdmController extends Controller
{
    public function index()
    {
        // Total semua booking
        $totalBooking = Pesanan::count();

        // Booking yang sedang diproses
        $bookingProses = Pesanan::where('status', 'Diproses')->count();

        // Booking yang selesai
        $bookingSelesai = Pesanan::where('status', 'Selesai')->count();

        // Jumlah ulasan masuk
        $ulasanMasuk = Rating::count();

        // Ambil semua pesanans terbaru
        $pesanans = Pesanan::orderBy('created_at', 'desc')->get();

        // Kirim data ke view
        return view('admin.homeadm', compact(
            'totalBooking',
            'bookingProses',
            'bookingSelesai',
            'ulasanMasuk',
            'pesanans'
        ));
    }
}
