<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

// Face unlock CMS lewat kamera, untuk perangkat tanpa Face ID / Windows Hello (mis. Mac).
//
// Browser yang menghitung ciri wajah (128 angka) dari kamera; server membandingkannya dengan ciri yang
// disimpan saat pendaftaran. Karena ciri wajah bukan rahasia (bisa dihitung dari foto siapa pun),
// wajah saja tidak dianggap cukup: face unlock hanya berlaku di browser yang didaftarkan, yang
// menyimpan token acak di cookie. Jadi syarat masuk = cookie perangkat + wajah yang cocok.
// Ini lebih lemah daripada passkey (Touch ID / Face ID) dan password; lihat batasan di halaman Keamanan.
class WajahController extends Controller
{
    private const COOKIE = 'qc_wajah';
    // Jarak Euclidean maksimum antara dua ciri wajah yang dianggap orang yang sama (umumnya 0,6;
    // di sini lebih ketat supaya orang lain yang mirip tidak lolos)
    private const AMBANG = 0.5;
    private const MAKS_GAGAL = 5;
    private const MAKS_PER_AKUN = 5;
    // Bukti orang hidup: urutan perintah acak yang harus diikuti di depan kamera
    private const GERAKAN = ['kiri', 'kanan', 'mulut'];
    private const JUMLAH_PERINTAH = 3;
    private const SESI_TANTANGAN = 'wajah_tantangan';
    private const UMUR_TANTANGAN = 90; // detik

    // Ciri wajah yang sah: tepat 128 angka berhingga
    private function ciri($nilai): ?array
    {
        if (!is_array($nilai) || count($nilai) !== 128) {
            return null;
        }
        $hasil = [];
        foreach ($nilai as $v) {
            if (!is_int($v) && !is_float($v) || !is_finite((float) $v) || abs($v) > 4) {
                return null;
            }
            $hasil[] = round((float) $v, 6);
        }

        return $hasil;
    }

    private function jarak(array $a, array $b): float
    {
        $jumlah = 0.0;
        foreach ($a as $i => $v) {
            $jumlah += ($v - $b[$i]) ** 2;
        }

        return sqrt($jumlah);
    }

    // Baris pendaftaran milik browser ini, dicari lewat cookie "id|token"
    private function perangkat(Request $request): ?object
    {
        $bagian = explode('|', (string) $request->cookie(self::COOKIE), 2);
        if (count($bagian) !== 2 || !ctype_digit($bagian[0]) || $bagian[1] === '') {
            return null;
        }
        $baris = DB::table('account_faces')->where('id', (int) $bagian[0])->first();

        return $baris && hash_equals($baris->token_hash, hash('sha256', $bagian[1])) ? $baris : null;
    }

    private function cookie(string $nilai, int $menit)
    {
        // HttpOnly: tidak bisa dibaca JavaScript; SameSite strict: tidak ikut terkirim dari situs lain
        return cookie(self::COOKIE, $nilai, $menit, '/', null, request()->isSecure(), true, false, 'strict');
    }

    // ---- Daftar (admin yang sudah login) ----

    public function daftar(Request $request)
    {
        $akunId = session('account_id');
        abort_unless($akunId && DB::table('accounts')->where('id', $akunId)->exists(), 403);

        $sampel = array_map(fn ($s) => $this->ciri($s), (array) $request->input('sampel'));
        if (count($sampel) < 3 || count($sampel) > 5 || in_array(null, $sampel, true)) {
            return response()->json(['pesan' => 'Data wajah tidak lengkap. Ulangi pemindaian.'], 422);
        }
        // Semua sampel harus dari wajah yang sama
        foreach ($sampel as $i => $a) {
            foreach (array_slice($sampel, $i + 1) as $b) {
                if ($this->jarak($a, $b) > self::AMBANG) {
                    return response()->json(['pesan' => 'Wajah pada pemindaian tidak konsisten. Ulangi dengan satu orang di depan kamera.'], 422);
                }
            }
        }

        // Mendaftar ulang di browser yang sama menggantikan pendaftaran lamanya
        $lama = $this->perangkat($request);
        if ($lama && (int) $lama->account_id === (int) $akunId) {
            DB::table('account_faces')->where('id', $lama->id)->delete();
        }
        if (DB::table('account_faces')->where('account_id', $akunId)->count() >= self::MAKS_PER_AKUN) {
            return response()->json(['pesan' => 'Maksimal ' . self::MAKS_PER_AKUN . ' perangkat per akun. Hapus yang tidak dipakai dulu.'], 422);
        }

        $token = bin2hex(random_bytes(32));
        $id = DB::table('account_faces')->insertGetId([
            'account_id' => $akunId,
            'nama' => mb_substr(trim((string) $request->input('nama')) ?: 'Perangkat', 0, 100),
            'token_hash' => hash('sha256', $token),
            'descriptors' => Crypt::encryptString(json_encode($sampel)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['ok' => true])->cookie($this->cookie($id . '|' . $token, 60 * 24 * 365));
    }

    public function hapus(Request $request, string $locale, $id)
    {
        $id = (int) $id;
        $perangkatIni = $this->perangkat($request);
        $milikBrowserIni = $perangkatIni && (int) $perangkatIni->id === $id;
        $terhapus = DB::table('account_faces')->where('id', $id)->where('account_id', session('account_id'))->delete();
        abort_unless($terhapus, 404);

        $respons = response()->json(['ok' => true, 'perangkatIni' => $milikBrowserIni]);

        return $milikBrowserIni ? $respons->cookie($this->cookie('', -1)) : $respons;
    }

    // ---- Login ----

    // Apakah browser ini membawa cookie face unlock yang masih berlaku. Dipakai halaman login untuk
    // memutuskan menyalakan kamera, juga saat penanda di browser (localStorage) hilang.
    public function cek(Request $request)
    {
        $perangkat = $this->perangkat($request);
        $terkunci = $perangkat && $perangkat->gagal >= self::MAKS_GAGAL;

        return response()->json(['aktif' => $perangkat && !$terkunci, 'terkunci' => (bool) $terkunci]);
    }

    // Langkah 1: browser mengirim ciri wajah dari depan. Kalau cocok, server membalas urutan perintah acak.
    // Tiap urutan yang dikeluarkan dihitung sebagai satu percobaan (berhasil atau tidak, selesai atau
    // ditinggal), supaya video rekaman tidak bisa dicoba berulang-ulang sampai kebetulan urutannya pas.
    public function tantangan(Request $request)
    {
        $kunciBatas = 'wajah-ip|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunciBatas, 10)) {
            return response()->json(['pesan' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($kunciBatas) . ' detik.'], 429);
        }

        $perangkat = $this->perangkat($request);
        if (!$perangkat) {
            RateLimiter::hit($kunciBatas, 60);

            return response()->json(['pesan' => 'Face unlock belum diaktifkan di browser ini. Masuk dengan password, lalu aktifkan di menu Keamanan.', 'kode' => 'belum_terdaftar'], 422)
                ->cookie($this->cookie('', -1));
        }
        if ($perangkat->gagal >= self::MAKS_GAGAL) {
            return $this->terkunci();
        }

        $ciri = $this->ciri($request->input('deskriptor'));
        if (!$ciri) {
            RateLimiter::hit($kunciBatas, 60);

            return response()->json(['pesan' => 'Data wajah tidak lengkap. Coba lagi.'], 422);
        }

        // Dihitung sekarang; dikembalikan ke nol hanya kalau login benar-benar berhasil
        DB::table('account_faces')->where('id', $perangkat->id)->increment('gagal');
        $sisa = self::MAKS_GAGAL - $perangkat->gagal - 1;

        if (!$this->cocok($perangkat, $ciri)) {
            RateLimiter::hit($kunciBatas, 60);

            return response()->json(['pesan' => 'Wajah tidak cocok.' . ($sisa > 0 ? " Sisa {$sisa} kali percobaan." : ' Face unlock dikunci, masuk dengan password.'), 'kode' => 'tidak_cocok'], 422);
        }

        $urutan = [];
        for ($i = 0; $i < self::JUMLAH_PERINTAH; $i++) {
            $urutan[] = self::GERAKAN[random_int(0, count(self::GERAKAN) - 1)];
        }
        $kunci = bin2hex(random_bytes(16));
        session([self::SESI_TANTANGAN => ['kunci' => $kunci, 'perangkat' => (int) $perangkat->id, 'waktu' => time()]]);

        return response()->json(['kunci' => $kunci, 'urutan' => $urutan, 'sisa' => $sisa]);
    }

    private function terkunci()
    {
        return response()->json(['pesan' => 'Face unlock di perangkat ini dikunci karena terlalu sering gagal. Masuk dengan password, lalu aktifkan ulang di menu Keamanan.', 'kode' => 'terkunci'], 423);
    }

    private function cocok(object $perangkat, array $ciri): bool
    {
        $tersimpan = json_decode(Crypt::decryptString($perangkat->descriptors), true) ?: [];

        return min(array_map(fn ($s) => $this->jarak($s, $ciri), $tersimpan) ?: [INF]) <= self::AMBANG;
    }

    // Langkah 2: setelah semua perintah diikuti. Hanya berlaku untuk urutan yang baru saja dikeluarkan
    // untuk sesi dan browser ini, satu kali pakai.
    public function masuk(Request $request)
    {
        $kunciBatas = 'wajah-ip|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunciBatas, 10)) {
            return response()->json(['pesan' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($kunciBatas) . ' detik.'], 429);
        }

        $perangkat = $this->perangkat($request);
        if (!$perangkat) {
            RateLimiter::hit($kunciBatas, 60);

            return response()->json(['pesan' => 'Face unlock belum diaktifkan di browser ini. Masuk dengan password, lalu aktifkan di menu Keamanan.', 'kode' => 'belum_terdaftar'], 422)
                ->cookie($this->cookie('', -1));
        }

        $tantangan = session()->pull(self::SESI_TANTANGAN);
        $kunci = (string) $request->input('kunci');
        if (!is_array($tantangan) || $kunci === '' || !hash_equals((string) $tantangan['kunci'], $kunci)
            || (int) $tantangan['perangkat'] !== (int) $perangkat->id || time() - (int) $tantangan['waktu'] > self::UMUR_TANTANGAN) {
            RateLimiter::hit($kunciBatas, 60);

            return response()->json(['pesan' => 'Sesi pemindaian habis. Coba lagi.', 'kode' => 'sesi_habis'], 422);
        }

        $ciri = $this->ciri($request->input('deskriptor'));
        if (!$ciri || !$this->cocok($perangkat, $ciri)) {
            RateLimiter::hit($kunciBatas, 60);

            return response()->json(['pesan' => 'Wajah tidak cocok. Coba lagi.', 'kode' => 'tidak_cocok'], 422);
        }

        $akun = DB::table('accounts')->where('id', $perangkat->account_id)->first();
        if (!$akun || $akun->status !== 'Y') {
            return response()->json(['pesan' => 'Akun ini tidak aktif. Hubungi admin.'], 422);
        }

        DB::table('account_faces')->where('id', $perangkat->id)->update(['gagal' => 0, 'last_used_at' => now(), 'updated_at' => now()]);
        RateLimiter::clear($kunciBatas);

        // Sama seperti login password (lihat Livewire\Cms\Pagelogin)
        session()->regenerate();
        session(['account_id' => $akun->id, 'account_role' => $akun->role]);

        return response()->json(['ok' => true, 'url' => '/' . app()->getLocale() . '/cms']);
    }
}
