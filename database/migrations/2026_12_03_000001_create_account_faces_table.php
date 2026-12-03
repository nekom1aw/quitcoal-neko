<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Face unlock CMS: satu baris per browser/perangkat yang diaktifkan
        Schema::create('account_faces', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id')->index();
            $table->string('nama', 100);
            // Hash token perangkat; token aslinya hanya ada di cookie browser yang didaftarkan
            $table->char('token_hash', 64)->unique();
            // Ciri wajah (deretan angka, bukan foto), dienkripsi dengan APP_KEY
            $table->text('descriptors');
            $table->unsignedTinyInteger('gagal')->default(0);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_faces');
    }
};
