<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Layanan;
use App\Models\Teknisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    /**
     * Tampilkan pesanan terbaru milik user.
     */
    public function index()
    {
        $pesanan = Pesanan::with('layanan')
            ->where('user_id', auth()->id())
            ->latest()
            ->first(); // ambil hanya 1 pesanan terbaru

        if (!$pesanan) {
            return redirect()->back()->with('error', 'Belum ada pesanan.');
        }

        return view('bpesanan', compact('pesanan'));
    }

    /**
     * Simpan pesanan baru.
     */
    public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'nama'       => 'required|string|max:255',
        'telepon'    => 'required|string|max:20',
        'lokasi'     => 'required|string',
        'layanan_id' => 'required|exists:layanans,id',
        'jadwal'     => 'required|string', // format: "YYYY-MM-DD HH:MM-HH:MM"
        'pembayaran' => 'required|string',
        'pesan'      => 'nullable|string',
    ]);

    $layanan = Layanan::findOrFail($request->layanan_id);

    // Pisahkan tanggal dan jam
    if (!str_contains($request->jadwal, ' ')) {
        return redirect()->back()->withInput()->with('error', 'Format jadwal salah.');
    }
    list($tanggal, $jamString) = explode(' ', $request->jadwal);

    // Cari teknisi yang sesuai layanan & tersedia
    // Cari teknisi yang sesuai layanan & tersedia
    $teknisi = Teknisi::where('status', 'Aktif')
     ->where('layanan_id', $layanan->id) // teknisi harus sesuai layanan
     ->whereDoesntHave('pesanans', function ($q) use ($tanggal, $jamString) {
        $q->where('jadwal_tanggal', $tanggal)
          ->where('jadwal_jam', $jamString)
          ->where('status', '!=', 'selesai'); // Hanya pesanan aktif yang dianggap bentrok
    })
     ->first();


    if (!$teknisi) {
        return redirect()->back()->withInput()->with('error', 'Maaf, teknisi untuk layanan dan jam ini sudah penuh.');
    }

    // Simpan pesanan
    $pesanan = new Pesanan();
    $pesanan->user_id        = Auth::id();
    $pesanan->nama           = $request->nama;
    $pesanan->telepon        = $request->telepon;
    $pesanan->lokasi         = $request->lokasi;
    $pesanan->layanan_id     = $layanan->id;
    $pesanan->teknisi_id     = $teknisi->id;
    $pesanan->jadwal_tanggal = $tanggal;
    $pesanan->jadwal_jam     = $jamString;
    $pesanan->jadwal         = $request->jadwal;
    $pesanan->pembayaran     = $request->pembayaran;
    $pesanan->pesan          = $request->pesan;
    $pesanan->harga          = $layanan->harga; // <- harga ditambahkan
    $pesanan->status         = 'diproses';
    $pesanan->save();


    return redirect()->route('pesanan.index')
        ->with('success', 'Pesanan berhasil dibuat dan teknisi telah ditugaskan.');
}



    /**
     * Tampilkan struk pesanan.
     */
    public function showStruk($id)
    {
        $pesanan = Pesanan::with('layanan')->findOrFail($id);
        return view('struk', compact('pesanan'));
    }

    /**
     * Tandai pesanan selesai.
     */
    public function selesai($id)
{
    $pesanan = Pesanan::findOrFail($id);
    $pesanan->status = 'diproses';
    $pesanan->save();

    // redirect ke halaman struk
    return redirect()->route('pesanan.struk', ['id' => $pesanan->id])
        ->with('success', 'Pesanan berhasil diselesaikan.');
}


    /**
     * Cek ketersediaan jadwal teknisi (AJAX).
     */
    public function cekJadwal(Request $request)
{
    $jadwal = $request->jadwal;
    $layanan_id = $request->layanan_id; // pastikan dikirim dari JS

    if (!str_contains($jadwal, ' ')) {
        return response()->json(['status' => 'format_salah']);
    }

    [$tanggal, $jamString] = explode(' ', $jadwal);

    $jumlahTeknisi = Teknisi::where('status', 'Aktif')
        ->where('layanan_id', $layanan_id) // filter layanan
        ->where('jam', $jamString)
        ->count();

    $jumlahPesanan = Pesanan::where('jadwal_tanggal', $tanggal)
    ->where('jadwal_jam', $jamString)
    ->where('layanan_id', $layanan_id)
    ->where('status', '!=', 'selesai') // Hanya hitung pesanan aktif
    ->count();


    if ($jumlahTeknisi == 0) {
        return response()->json(['status' => 'tidak_ada_teknisi']);
    }

    if ($jumlahPesanan >= $jumlahTeknisi) {
        $nextJadwal = date('Y-m-d', strtotime($tanggal . ' +1 day')) . ' ' . $jamString;
        return response()->json(['status' => 'penuh', 'nextJadwal' => $nextJadwal]);
    }

    return response()->json(['status' => 'tersedia']);
}

public function showRating($id)
{
    $pesanan = Pesanan::with('teknisi')->findOrFail($id);
    return view('rating', compact('pesanan'));
}


}
