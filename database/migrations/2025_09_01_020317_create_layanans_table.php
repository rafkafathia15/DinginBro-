<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('layanans', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->text('deskripsi');
    $table->string('gambar')->nullable(); // tambahin ini
    $table->integer('harga');
    $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
