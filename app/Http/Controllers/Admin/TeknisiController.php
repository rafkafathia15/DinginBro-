<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teknisi;
use App\Models\Layanan;
use Illuminate\Http\Request;

class TeknisiController extends Controller
{
    // ✅ Tampilkan semua teknisi dengan layanan
    public function index()
{
    $teknisis = Teknisi::with('layanan')->get();
    $layanans = Layanan::all();

    $jam_options = [
        '08:00-10:00',
        '10:00-12:00',
        '13:00-15:00',
        '15:00-17:00',
    ];

    // panggil langsung ke admin/teknisi.blade.php
    return view('admin.teknisi', compact('teknisis', 'layanans', 'jam_options'));
}



    // ✅ Form tambah teknisi
    public function create()
    {
        $layanans = Layanan::all();
        return view('admin.teknisi-create', compact('layanans'));
    }

    // ✅ Simpan teknisi baru
    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:100',
            'telepon'    => 'required|string|max:20',
            'layanan_id' => 'nullable|exists:layanans,id',
        ]);

        Teknisi::create([
            'nama'       => $request->nama,
            'telepon'    => $request->telepon,
            'layanan_id' => $request->layanan_id,
        ]);

        return redirect()->route('admin.teknisi.index')
                         ->with('success', 'Teknisi berhasil ditambahkan!');
    }

    // ✅ Form edit teknisi
    public function edit(Teknisi $teknisi)
    {
        $layanans = Layanan::all();
        return view('admin.teknisi-edit', compact('teknisi', 'layanans'));
    }

    // ✅ Update teknisi
    public function update(Request $request, Teknisi $teknisi)
    {
        $request->validate([
            'nama'       => 'required|string|max:100',
            'telepon'    => 'required|string|max:20',
            'layanan_id' => 'nullable|exists:layanans,id',
        ]);

        $teknisi->update([
            'nama'       => $request->nama,
            'telepon'    => $request->telepon,
            'layanan_id' => $request->layanan_id,
        ]);

        return redirect()->route('admin.teknisi.index')
                         ->with('success', 'Teknisi berhasil diperbarui!');
    }

    // ✅ Hapus teknisi
    public function destroy(Teknisi $teknisi)
    {
        $teknisi->delete();

        return redirect()->route('admin.teknisi.index')
                         ->with('success', 'Teknisi berhasil dihapus!');
    }

    public function toggle(Teknisi $teknisi)
{
    // Toggle enum status
    $teknisi->status = $teknisi->status === 'Aktif' ? 'Non Aktif' : 'Aktif';
    $teknisi->save();

    return redirect()->back()->with('success', 'Status teknisi berhasil diperbarui.');
}

}
