<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'nama' => 'Jasa Service AC',
                'deskripsi' => 'Perbaikan AC untuk mengatasi berbagai masalah seperti AC tidak dingin, bocor, atau mengeluarkan suara bising. Teknisi akan melakukan pengecekan menyeluruh dan perbaikan komponen yang rusak agar AC kembali berfungsi optimal.',
                'gambar' => 'serac.jpg',
                'harga' => '500000',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Jasa Cuci AC',
                'deskripsi' => 'Pembersihan unit AC secara menyeluruh, termasuk filter, evaporator, dan kondensor, untuk menjaga kinerja AC tetap maksimal dan udara yang dihasilkan tetap bersih. Ideal dilakukan secara rutin setiap 3–6 bulan.',
                'gambar' => 'cuciac.jpg',
                'harga' => '100000',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Perawatan AC',
                'deskripsi' => 'Paket perawatan berkala untuk menjaga performa AC tetap prima, mencegah kerusakan, dan memperpanjang usia pakai unit. Termasuk pengecekan tekanan freon, kebocoran, dan fungsi kelistrikan.',
                'gambar' => 'perawatanac.png',
                'harga' => '120000',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Pasang Baru AC',
                'deskripsi' => 'Layanan instalasi AC baru oleh teknisi berpengalaman, memastikan pemasangan rapi, aman, dan sesuai standar. Kami juga memberikan konsultasi mengenai tipe dan kapasitas AC yang cocok untuk ruangan Anda.',
                'gambar' => 'pasangbac.png',
                'harga' => '800000',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Bongkar Pasang AC',
                'deskripsi' => 'Layanan pembongkaran dan pemasangan kembali AC untuk Anda yang ingin memindahkan unit ke tempat baru. Proses dilakukan dengan hati-hati agar unit tetap dalam kondisi baik dan siap digunakan kembali.',
                'gambar' => 'bpasangac.png',
                'harga' => '650000',
                'status' => 'Aktif'
            ],
            [
                'nama' => 'Isi/Ganti Freon AC',
                'deskripsi' => 'Jasa pengisian ulang atau penggantian freon (refrigerant) untuk memastikan AC tetap dingin dan hemat energi. Kami menggunakan jenis freon sesuai spesifikasi AC Anda, seperti R22, R32, atau R410A.',
                'gambar' => 'freonac.png',
                'harga' => '100000',
                'status' => 'Aktif'
            ],
        ];

        foreach ($services as $service) {
            Layanan::create($service);
        }
    }
}
