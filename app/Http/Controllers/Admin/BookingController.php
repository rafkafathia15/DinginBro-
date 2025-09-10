<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with('layanan', 'user', 'teknisi');
     // pastikan relasi tersedia untuk modal detail

        // Filter nama pelanggan
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%'.$request->search.'%');
        }

        // Filter status (diproses / selesai)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        $pesanans = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.manajemenbooking', compact('pesanans'));
    }

    public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:diproses,selesai'
    ]);

    $booking = Pesanan::findOrFail($id);

    if($booking->status === 'selesai' && $request->status === 'diproses'){
        return response()->json(['message'=>'Status sudah selesai, tidak bisa diubah lagi'], 400);
    }

    $booking->status = $request->status;
    $booking->save();

    return response()->json(['message' => 'Status berhasil diperbarui']);
}



    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('admin.booking.index')->with('success', 'Booking berhasil dihapus.');
    }

    public function struk($id)
    {
        $pesanan = Pesanan::with('layanan')->findOrFail($id);
        return view('admin.strukadm', compact('pesanan'));
    }


    public function deleteSelected(Request $request)
{
    $ids = $request->ids; // array of selected IDs
    if(!$ids || count($ids) == 0){
        return response()->json(['message'=>'Tidak ada booking yang dipilih'], 400);
    }

    // Hapus semua booking yang dipilih
    \App\Models\Pesanan::whereIn('id', $ids)->delete();

    return response()->json(['message'=>'Booking berhasil dihapus']);
}



}
