<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Passkey (WebAuthn) akun CMS untuk login biometrik: sidik jari, Face ID, Windows Hello, kunci keamanan
    public function up(): void
    {
        Schema::create('account_passkeys', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id')->index();
            $table->string('nama', 100);
            // ID kredensial (base64) dan kunci publik (PEM); kunci privatnya tidak pernah keluar dari perangkat
            $table->string('credential_id', 700)->unique();
            $table->text('public_key');
            $table->unsignedBigInteger('sign_count')->default(0);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_passkeys');
    }
};
