<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel katalog / produk yang tampil di guest (CRUD 1, dikelola dengan Eloquent).
     * Relasi: katalogs.kategori_id -> kategoris.id
     */
    public function up(): void
    {
        Schema::create('katalogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategoris')->restrictOnDelete();
            $table->string('nama', 150);
            $table->string('tipe', 80)->nullable();            // teks kecil di atas nama (mis. Tas, Footwear)
            $table->unsignedInteger('harga');
            $table->unsignedInteger('harga_coret')->nullable(); // harga lama (dicoret)
            $table->string('label', 30)->nullable();            // Sale / Baru / Best seller
            $table->string('gambar_url', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katalogs');
    }
};
