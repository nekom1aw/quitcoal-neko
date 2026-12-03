<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel', function (Blueprint $table) {
            $table->id();
            // Label kecil di atas judul (Rekomendasi, Data, Webinar, ...)
            $table->string('kategori', 60)->nullable();
            $table->string('judul_id');
            $table->string('judul_en')->nullable();
            $table->string('deskripsi_id', 500)->nullable();
            $table->string('deskripsi_en', 500)->nullable();
            $table->longText('isi_id')->nullable();
            $table->longText('isi_en')->nullable();
            $table->string('gambar')->nullable();
            $table->string('slug')->unique();
            $table->date('tanggal')->nullable();
            $table->boolean('terbit')->default(false);
            // Tiga artikel terbit bertanda ini tampil sebagai sorotan di beranda
            $table->boolean('beranda')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel');
    }
};
