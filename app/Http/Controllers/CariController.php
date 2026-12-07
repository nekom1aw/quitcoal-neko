<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Pencarian situs publik (tombol "Cari" di menu atas). Mencari di Ngopini, Artikel, Aksi, halaman Latar Belakang
 * (teks, Regulation, Coal Crowd), Sumber Daya, Profil PLTU, Agenda, dan About. Setiap kata kunci harus muncul
 * (di judul, ringkasan, atau isi); hanya konten yang sudah terbit yang ikut dicari. Pencocokan awal memakai LIKE di
 * database, lalu disaring lagi di teks polos (tanpa tag HTML) supaya kata seperti "span" atau "nbsp" dari kode HTML
 * tidak ikut cocok.
 */
class CariController extends Controller
{
    private const MAKS_PER_KELOMPOK = 20;
    private const MAKS_CALON = 200;

    public function index(Request $request)
    {
        $mentah = $request->query('q', '');
        $q = trim(Str::limit(preg_replace('/\s+/u', ' ', is_string($mentah) ? $mentah : ''), 100, ''));
        $kata = array_values(array_filter(explode(' ', $q), fn ($k) => mb_strlen($k) >= 2));
        $en = app()->getLocale() === 'en';

        $kelompok = [];
        if ($kata) {
            $kelompok = array_values(array_filter([
                $this->ngopini($kata, $en),
                $this->artikel($kata, $en),
                $this->aksi($kata, $en),
                $this->latarBelakang($kata, $en),
                $this->sumberDaya($kata, $en),
                $this->pltu($kata, $en),
                $this->agenda($kata, $en),
                $this->tentang($kata, $en),
            ], fn ($k) => $k['hasil'] !== []));
        }

        return view('user.cari', [
            'q' => $q,
            'kata' => $kata,
            'kelompok' => $kelompok,
            'total' => array_sum(array_map(fn ($k) => count($k['hasil']), $kelompok)),
            'terlaluPendek' => $q !== '' && !$kata,
        ]);
    }

    /** Saring kasar di database: setiap kata harus ada (LIKE) di salah satu kolom. Hasilnya dicek ulang oleh saring(). */
    private function cocok($query, array $kata, array $kolom)
    {
        foreach ($kata as $k) {
            $pola = '%' . addcslashes($k, '%_\\') . '%';
            $query->where(function ($w) use ($kolom, $pola) {
                foreach ($kolom as $c) {
                    $w->orWhere($c, 'like', $pola);
                }
            });
        }

        return $query->limit(self::MAKS_CALON);
    }

    /** Hanya baris yang setiap katanya muncul di teks polos (tanpa tag HTML) salah satu kolom. */
    private function saring($baris, array $kata, array $kolom)
    {
        return $baris->filter(function ($r) use ($kata, $kolom) {
            $teks = $this->polos(implode(' ', array_map(fn ($c) => (string) ($r->$c ?? ''), $kolom)));
            foreach ($kata as $k) {
                if (mb_stripos($teks, $k) === false) {
                    return false;
                }
            }

            return true;
        })->values();
    }

    /** Teks polos: tag HTML jadi spasi, entitas diurai, spasi dirapikan. */
    private function polos($html): string
    {
        $t = html_entity_decode(preg_replace('/<[^>]*>/', ' ', (string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $t)));
    }

    private function pilih($en, $id, $enTeks)
    {
        return ($en && trim(strip_tags((string) $enTeks)) !== '') ? $enTeks : $id;
    }

    /**
     * Potongan teks polos di sekitar kata kunci pertama yang ditemukan. Dari beberapa teks (mis. ringkasan lalu isi)
     * dipakai yang pertama memuat kata kunci; kalau tidak ada, teks pertama yang tidak kosong.
     */
    private function cuplikan(array $kata, ...$teks): string
    {
        $calon = array_values(array_filter(array_map(fn ($t) => $this->polos($t), $teks), fn ($t) => $t !== ''));
        $polos = $calon[0] ?? '';
        foreach ($calon as $t) {
            foreach ($kata as $k) {
                if (mb_stripos($t, $k) !== false) {
                    $polos = $t;
                    break 2;
                }
            }
        }
        $pos = null;
        foreach ($kata as $k) {
            $p = mb_stripos($polos, $k);
            if ($p !== false && ($pos === null || $p < $pos)) {
                $pos = $p;
            }
        }
        if ($pos === null || $pos < 120) {
            return Str::limit($polos, 220);
        }

        // Mulai dari awal kalimat yang memuat kata kunci (tanpa "…" di depan). Kalau kalimatnya terlalu panjang,
        // mulai dari awal kata sekitar 60 huruf sebelum kata kunci, supaya tidak ada kata yang terpotong.
        $sebelum = mb_substr($polos, 0, $pos);
        $awal = 0;
        if (preg_match('/^.*[.!?]["\')\]]?\s+/su', $sebelum, $m)) {
            $awal = mb_strlen($m[0]);
        }
        if ($pos - $awal > 140) {
            $awal = $pos - 60;
            $spasi = mb_strpos($polos, ' ', $awal);
            $awal = ($spasi !== false && $spasi < $pos) ? $spasi + 1 : $awal;
        }

        return Str::limit(mb_substr($polos, $awal), 220);
    }

    /** Maksimal MAKS_PER_KELOMPOK hasil per kelompok; 'lebih' menandai ada hasil lain yang tidak ditampilkan. */
    private function kelompok(string $judul, array $hasil): array
    {
        return [
            'judul' => $judul,
            'hasil' => array_slice($hasil, 0, self::MAKS_PER_KELOMPOK),
            'lebih' => count($hasil) > self::MAKS_PER_KELOMPOK,
        ];
    }

    private function ngopini(array $kata, bool $en): array
    {
        $baris = $this->cocok(DB::table('ngopini'), $kata, $kolom = ['judul_id', 'judul_en', 'deskripsi_id', 'deskripsi_en', 'isi_id', 'isi_en'])
            ->orderByDesc('created_at')->get();
        $baris = $this->saring($baris, $kata, $kolom);

        return $this->kelompok('Ngopini-Minerba', $baris->filter(fn ($r) => (string) $r->slug !== '')->map(fn ($r) => [
            'judul' => $this->pilih($en, $r->judul_id, $r->judul_en),
            'cuplikan' => $this->cuplikan($kata, $this->pilih($en, $r->deskripsi_id, $r->deskripsi_en), $this->pilih($en, $r->isi_id, $r->isi_en)),
            'url' => route('ngopini.detail', ['slug' => $r->slug]),
        ])->all());
    }

    private function artikel(array $kata, bool $en): array
    {
        $baris = $this->cocok(DB::table('artikel')->where('terbit', true), $kata, $kolom = ['judul_id', 'judul_en', 'deskripsi_id', 'deskripsi_en', 'isi_id', 'isi_en'])
            ->orderByDesc('tanggal')->get();
        $baris = $this->saring($baris, $kata, $kolom);

        return $this->kelompok($en ? 'Articles' : 'Artikel', $baris->map(fn ($r) => [
            'judul' => $this->pilih($en, $r->judul_id, $r->judul_en),
            'cuplikan' => $this->cuplikan($kata, $this->pilih($en, $r->deskripsi_id, $r->deskripsi_en), $this->pilih($en, $r->isi_id, $r->isi_en)),
            'url' => route('artikel.detail', ['slug' => $r->slug]),
        ])->all());
    }

    private function aksi(array $kata, bool $en): array
    {
        $baris = $this->cocok(DB::table('action')->where('status', 'Y'), $kata, $kolom = ['judul_id', 'judul_en', 'deskripsi_id', 'deskripsi_en', 'isi_id', 'isi_en'])
            ->orderByDesc('created_at')->get();
        $baris = $this->saring($baris, $kata, $kolom);

        return $this->kelompok(__('Aksi'), $baris->map(fn ($r) => [
            'judul' => $this->pilih($en, $r->judul_id, $r->judul_en),
            'cuplikan' => $this->cuplikan($kata, $this->pilih($en, $r->deskripsi_id, $r->deskripsi_en), $this->pilih($en, $r->isi_id, $r->isi_en)),
            'url' => route('action.detail', ['id' => $r->id, 'slug' => $r->slug ?: 'aksi']),
        ])->all());
    }

    private function latarBelakang(array $kata, bool $en): array
    {
        $halaman = [
            'coal-permit' => __('Izin Batubara'),
            'benchmark-price' => __('Harga Patokan'),
            'coal-production' => __('Produksi Batubara'),
            'coal-consumption' => __('Konsumsi Batubara'),
            'mining-and-deforestation' => __('Pertambangan dan Deforestasi'),
            'regulation' => __('Peraturan'),
            'coalcrowd' => __('Kelompok Batubara'),
        ];
        $rute = ['regulation' => 'background.regulation', 'coalcrowd' => 'background.coal-crowd'];

        $baris = $this->cocok(
            DB::table('background')->whereIn('type', array_keys($halaman))
                ->where(fn ($w) => $w->where('type', '!=', 'coalcrowd')->orWhere('status', 'Y')),
            $kata,
            $kolom = ['title_id', 'title_en', 'deskripsi_id', 'deskripsi_en']
        )->orderBy('id')->get();
        $baris = $this->saring($baris, $kata, $kolom);

        return $this->kelompok(__('Latar Belakang'), $baris->map(function ($r) use ($en, $kata, $halaman, $rute) {
            $judul = $this->polos($this->pilih($en, $r->title_id, $r->title_en));

            return [
                'judul' => $judul,
                'label' => $halaman[$r->type],
                'cuplikan' => $this->cuplikan($kata, $this->pilih($en, $r->deskripsi_id, $r->deskripsi_en)),
                'url' => route($rute[$r->type] ?? 'background.' . $r->type),
            ];
        })->all());
    }

    private function sumberDaya(array $kata, bool $en): array
    {
        $baris = $this->cocok(DB::table('resources'), $kata, $kolom = ['title_id', 'title_en', 'deskripsi_id', 'deskripsi_en'])
            ->orderByDesc('id')->get();
        $baris = $this->saring($baris, $kata, $kolom);

        return $this->kelompok(__('Sumber Daya'), $baris->map(fn ($r) => [
            'judul' => $this->pilih($en, $r->title_id, $r->title_en),
            'cuplikan' => $this->cuplikan($kata, $this->pilih($en, $r->deskripsi_id, $r->deskripsi_en)),
            'url' => ($r->file_id || $r->file_en)
                ? route('data.resource.baca', ['id' => $r->id])
                : route('data.resource.index'),
        ])->all());
    }

    private function pltu(array $kata, bool $en): array
    {
        $baris = $this->cocok(DB::table('profil_pltu'), $kata, $kolom = ['nama_pltu', 'level_2', 'level_3', 'level_4', 'pengelola', 'overview_id', 'overview_en'])
            ->orderBy('nama_pltu')->get();
        $baris = $this->saring($baris, $kata, $kolom);

        return $this->kelompok('Profil PLTU', $baris->map(fn ($r) => [
            'judul' => $r->nama_pltu,
            'label' => collect([$r->level_3, $r->level_2])->filter()->implode(', '),
            'cuplikan' => $this->cuplikan($kata, $this->pilih($en, $r->overview_id, $r->overview_en)),
            'url' => route('data.profil-pltu.index', ['id' => $r->id]),
        ])->all());
    }

    private function agenda(array $kata, bool $en): array
    {
        $baris = $this->cocok(DB::table('activity')->where('status', 'Y'), $kata, $kolom = ['title_id', 'title_en', 'description_id', 'description_en', 'content_id', 'content_en'])
            ->orderByDesc('activity_date')->get();
        $baris = $this->saring($baris, $kata, $kolom);

        return $this->kelompok('Agenda', $baris->map(fn ($r) => [
            'judul' => $this->pilih($en, $r->title_id, $r->title_en),
            'cuplikan' => $this->cuplikan($kata, $this->pilih($en, $r->description_id, $r->description_en), $this->pilih($en, $r->content_id, $r->content_en)),
            'url' => route('activity.index'),
        ])->all());
    }

    private function tentang(array $kata, bool $en): array
    {
        $baris = $this->cocok(DB::table('about'), $kata, $kolom = ['title_id', 'title_en', 'description_id', 'description_en', 'content_id', 'content_en'])->get();
        $baris = $this->saring($baris, $kata, $kolom);

        return $this->kelompok(__('Tentang'), $baris->map(fn ($r) => [
            'judul' => $this->polos($this->pilih($en, $r->title_id, $r->title_en)),
            'cuplikan' => $this->cuplikan($kata, $this->pilih($en, $r->description_id, $r->description_en), $this->pilih($en, $r->content_id, $r->content_en)),
            'url' => route('about'),
        ])->all());
    }
}
