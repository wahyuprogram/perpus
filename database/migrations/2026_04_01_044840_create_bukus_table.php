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
    Schema::create('bukus', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
        $table->string('judul');
        $table->string('penulis');
        $table->string('penerbit');
        $table->integer('tahun_terbit');
        $table->text('deskripsi')->nullable();
        $table->integer('stok')->default(0);
        $table->string('gambar')->nullable(); // Untuk cover buku nanti
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
