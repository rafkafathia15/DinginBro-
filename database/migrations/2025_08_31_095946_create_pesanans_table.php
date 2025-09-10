<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('telepon');
            $table->string('lokasi');
            $table->enum('layanan', [
                'serviceAC',
                'cuciAC',
                'perawatanAC',
                'pasangBaruAC',   
                'bongkarPasangAC',
                'Isi/GantiFreonAC',
            ]);
            $table->enum('jam', [
                '08.00-10.00',
                '10.00-12.00',
                '13.00-15.00',
                '15.00-17.00'
            ]);
            $table->enum('pembayaran', ['tunai']);
            $table->text('pesan');
            $table->integer('harga')->default(0);
            $table->enum('status', ['diproses','selesai'])->default('diproses');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
