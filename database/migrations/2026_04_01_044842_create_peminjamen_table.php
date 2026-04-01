<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('peminjamans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('buku_id')->constrained('bukus')->cascadeOnDelete();
        $table->date('tgl_peminjaman')->nullable(); // Diisi saat disetujui
        $table->date('tgl_pengembalian')->nullable(); // +7 hari dari tgl_peminjaman
        $table->date('tgl_dikembalikan')->nullable(); // Tanggal riil saat user mengembalikan
        $table->enum('status', ['menunggu', 'dipinjam', 'kembali', 'tolak', 'batal'])->default('menunggu');
        $table->integer('denda')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};
