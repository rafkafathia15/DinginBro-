<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LayananController extends Controller
{
    // List semua layanan
    public function index()
    {
        $layanans = Layanan::all();
        return view('admin.layanan2', compact('layanans'));
    }

    // Form tambah layanan
    public function create()
    {
        return view('admin.createlayanan');
    }

    // Simpan layanan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'nullable|string|max:50',
            'status' => 'required|in:Aktif,Nonaktif',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only(['nama','deskripsi','harga','status']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Form edit layanan
    public function edit(Layanan $layanan)
    {
        return view('admin.editlayanan', compact('layanan'));
    }

    // Update layanan
    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $data = $request->only(['nama','deskripsi','harga','status']);

        if ($request->hasFile('gambar')) {
            // hapus gambar lama kalau ada
            if ($layanan->gambar) {
                Storage::disk('public')->delete($layanan->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui!');
    }

    // Toggle status layanan
    public function toggle(Layanan $layanan)
    {
        try {
            $layanan->status = $layanan->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
            $layanan->save();

            return redirect()->back()->with('success', 'Status layanan berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    // Hapus layanan
    public function destroy(Layanan $layanan)
    {
        if ($layanan->gambar) {
            Storage::disk('public')->delete($layanan->gambar);
        }

        $layanan->delete();

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil dihapus!');
    }

    
}
