<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pesanans', function (Blueprint $table) {
            // hapus enum lama
            $table->dropColumn('jam');
            $table->dropColumn('lokasi');

            // bikin ulang sebagai string
            $table->string('lokasi'); 
            $table->string('jadwal'); // gabungan jam/tanggal
        });
    }

    public function down(): void {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn('jadwal');
            $table->dropColumn('lokasi');

            $table->enum('lokasi', ['Bogor']); // contoh restore awal
            $table->enum('jam', [
                '08.00-10.00',
                '10.00-12.00',
                '13.00-15.00',
                '15.00-17.00'
            ]);
        });
    }
};
