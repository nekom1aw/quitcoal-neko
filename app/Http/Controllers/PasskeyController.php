<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use lbuchs\WebAuthn\WebAuthn;
use lbuchs\WebAuthn\WebAuthnException;

// Login biometrik CMS lewat passkey (WebAuthn). Perangkat menyimpan kunci privat dan membukanya dengan
// sidik jari/wajah/PIN; server hanya menyimpan kunci publik dan memeriksa tanda tangannya.
// Butuh HTTPS (atau http://localhost saat pengembangan); alamat IP seperti 127.0.0.1 tidak bisa.
class PasskeyController extends Controller
{
    private const SESI_TANTANGAN = 'passkey_tantangan';
    private const MAKS_PER_AKUN = 10;

    private function webAuthn(): WebAuthn
    {
        // Hanya format "none": identitas pabrikan perangkat tidak diminta, cukup kuncinya
        return new WebAuthn('QuitCoal CMS', request()->getHost(), ['none']);
    }

    private function simpanTantangan(WebAuthn $wa): void
    {
        session([self::SESI_TANTANGAN => base64_encode($wa->getChallenge()->getBinaryString())]);
    }

    // Tantangan sekali pakai: diambil dari sesi lalu langsung dihapus
    private function ambilTantangan(): ?string
    {
        $t = session()->pull(self::SESI_TANTANGAN);

        return $t ? base64_decode($t) : null;
    }

    private function biner(Request $request, string $kunci): string
    {
        $nilai = base64_decode((string) $request->input($kunci), true);
        abort_if($nilai === false || $nilai === '', 422, 'Data passkey tidak lengkap.');

        return $nilai;
    }

    // ---- Daftar passkey (admin yang sudah login) ----

    public function opsiDaftar()
    {
        $akun = DB::table('accounts')->where('id', session('account_id'))->first();
        abort_unless($akun, 403);

        $sudahAda = DB::table('account_passkeys')->where('account_id', $akun->id)->pluck('credential_id');
        if ($sudahAda->count() >= self::MAKS_PER_AKUN) {
            return response()->json(['pesan' => 'Maksimal ' . self::MAKS_PER_AKUN . ' perangkat per akun. Hapus yang tidak dipakai dulu.'], 422);
        }

        $wa = $this->webAuthn();
        // Kunci tersimpan di perangkat (resident key) dan wajib verifikasi pengguna (biometrik/PIN),
        // supaya bisa login tanpa mengetik email. Perangkat yang sudah terdaftar tidak didaftarkan ulang.
        $opsi = $wa->getCreateArgs(
            'akun-' . $akun->id,
            $akun->email,
            $akun->nama,
            120,
            true,
            true,
            null,
            $sudahAda->map(fn ($id) => base64_decode($id))->all()
        );
        $this->simpanTantangan($wa);

        return response()->json($opsi);
    }

    public function daftar(Request $request)
    {
        $akunId = session('account_id');
        $tantangan = $this->ambilTantangan();
        abort_unless($akunId && $tantangan, 422, 'Sesi pendaftaran habis. Coba lagi.');

        try {
            $data = $this->webAuthn()->processCreate(
                $this->biner($request, 'clientDataJSON'),
                $this->biner($request, 'attestationObject'),
                $tantangan,
                true,
                true,
                false
            );
        } catch (WebAuthnException $e) {
            return response()->json(['pesan' => 'Perangkat tidak bisa didaftarkan: ' . $e->getMessage()], 422);
        }

        $id = base64_encode($data->credentialId);
        if (DB::table('account_passkeys')->where('credential_id', $id)->exists()) {
            return response()->json(['pesan' => 'Perangkat ini sudah terdaftar.'], 422);
        }

        DB::table('account_passkeys')->insert([
            'account_id' => $akunId,
            'nama' => mb_substr(trim((string) $request->input('nama')) ?: 'Perangkat', 0, 100),
            'credential_id' => $id,
            'public_key' => $data->credentialPublicKey,
            'sign_count' => (int) ($data->signatureCounter ?? 0),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    public function hapus($locale, $id)
    {
        DB::table('account_passkeys')->where('id', $id)->where('account_id', session('account_id'))->delete();

        return response()->json(['ok' => true]);
    }

    // ---- Login ----

    public function opsiMasuk()
    {
        $wa = $this->webAuthn();
        // Tanpa daftar kredensial: perangkat menawarkan passkey yang tersimpan untuk situs ini
        $opsi = $wa->getGetArgs([], 120, true, true, true, true, true, true);
        $this->simpanTantangan($wa);

        return response()->json($opsi);
    }

    public function masuk(Request $request)
    {
        $kunciBatas = 'passkey-ip|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunciBatas, 10)) {
            return response()->json(['pesan' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($kunciBatas) . ' detik.'], 429);
        }
        $gagal = function (string $pesan) use ($kunciBatas) {
            RateLimiter::hit($kunciBatas, 60);

            return response()->json(['pesan' => $pesan], 422);
        };

        $tantangan = $this->ambilTantangan();
        if (!$tantangan) {
            return $gagal('Sesi login habis. Coba lagi.');
        }

        $passkey = DB::table('account_passkeys')->where('credential_id', base64_encode($this->biner($request, 'id')))->first();
        if (!$passkey) {
            return $gagal('Perangkat ini belum terdaftar di CMS.');
        }

        $wa = $this->webAuthn();
        try {
            $wa->processGet(
                $this->biner($request, 'clientDataJSON'),
                $this->biner($request, 'authenticatorData'),
                $this->biner($request, 'signature'),
                $passkey->public_key,
                $tantangan,
                // Banyak passkey (mis. iCloud Keychain) selalu melaporkan penghitung 0; hanya penghitung
                // yang benar-benar dipakai yang diperiksa terhadap penggandaan kunci
                $passkey->sign_count > 0 ? (int) $passkey->sign_count : null,
                true
            );
        } catch (WebAuthnException $e) {
            return $gagal('Verifikasi gagal. Coba lagi atau masuk dengan password.');
        }

        $akun = DB::table('accounts')->where('id', $passkey->account_id)->first();
        if (!$akun || $akun->status !== 'Y') {
            return $gagal('Akun ini tidak aktif. Hubungi admin.');
        }

        DB::table('account_passkeys')->where('id', $passkey->id)->update([
            'sign_count' => max((int) $passkey->sign_count, (int) ($wa->getSignatureCounter() ?? 0)),
            'last_used_at' => now(),
            'updated_at' => now(),
        ]);
        RateLimiter::clear($kunciBatas);

        // Sama seperti login password (lihat Livewire\Cms\Pagelogin)
        session()->regenerate();
        session(['account_id' => $akun->id, 'account_role' => $akun->role]);

        return response()->json(['ok' => true, 'url' => '/' . app()->getLocale() . '/cms']);
    }
}
