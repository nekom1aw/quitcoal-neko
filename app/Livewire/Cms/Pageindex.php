<?php

namespace App\Livewire\Cms;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

// Dashboard CMS: ringkasan isi situs, hal yang perlu ditindaklanjuti, dan konten yang terakhir diubah
class Pageindex extends Component
{
    private function url(string $rute, array $param = []): string
    {
        return route($rute, ['locale' => app()->getLocale()] + $param);
    }

    // Kartu jumlah konten; tiap kartu membuka daftarnya di CMS
    private function ringkasan(): array
    {
        $bg = fn (string $tipe) => DB::table('background')->where('type', $tipe);
        $kartu = fn ($nama, $ikon, $jumlah, $ket, $rute) => compact('nama', 'ikon', 'jumlah', 'ket') + ['url' => $this->url($rute)];

        $artikelDraf = DB::table('artikel')->where('terbit', false)->count();
        $grafikDraf = DB::table('grafik')->where('terbit', false)->count();
        $aksiNonaktif = DB::table('action')->where('status', '!=', 'Y')->count();
        $beritaDraf = $bg('coalcrowd')->where('status', '!=', 'Y')->count();

        return [
            $kartu('Artikel', 'teks', DB::table('artikel')->count(), $artikelDraf ? "{$artikelDraf} draf" : 'semua terbit', 'cms.artikel.index'),
            $kartu('Ngopini', 'bagikan', DB::table('ngopini')->count(), 'diskusi', 'cms.ngopini.index'),
            $kartu('Action', 'garis', DB::table('action')->count(), $aksiNonaktif ? "{$aksiNonaktif} nonaktif" : 'semua aktif', 'cms.action.index'),
            $kartu('Coal Crowd', 'legenda', $bg('coalcrowd')->count(), $beritaDraf ? "{$beritaDraf} draf" : 'semua terbit', 'cms.background.coalcrowd.index'),
            $kartu('Regulation', 'tabel', $bg('regulation')->count(), 'sinopsis regulasi', 'cms.background.regulation.index'),
            $kartu('Profil PLTU', 'sumbu', DB::table('profil_pltu')->count(), 'pembangkit', 'cms.data.check-pltu.index'),
            $kartu('Resource', 'unduh', DB::table('resources')->count(), 'laporan PDF', 'cms.data.resource.index'),
            $kartu('Data & Grafik', 'grafik', DB::table('grafik')->count(), $grafikDraf ? "{$grafikDraf} draf" : 'semua terbit', 'cms.grafik.index'),
        ];
    }

    // Hal yang membuat konten belum tampil atau belum lengkap di situs
    private function perhatian(): array
    {
        $daftar = [];
        $tambah = function (int $jumlah, string $teks, string $rute) use (&$daftar) {
            if ($jumlah > 0) {
                $daftar[] = ['jumlah' => $jumlah, 'teks' => $teks, 'url' => $this->url($rute)];
            }
        };

        $pltu = DB::table('profil_pltu');
        $tambah((clone $pltu)->where(fn ($q) => $q->whereNull('kapasitas')->orWhere('kapasitas', ''))->count(),
            'profil PLTU belum punya kapasitas, jadi tidak ikut dihitung di halaman Check PLTU', 'cms.data.check-pltu.index');
        $tambah((clone $pltu)->where(fn ($q) => $q->whereNull('latitude')->orWhereNull('longitude'))->count(),
            'profil PLTU belum punya koordinat, jadi tidak muncul di peta', 'cms.data.check-pltu.index');
        $tambah(DB::table('artikel')->where('terbit', false)->count(), 'artikel masih draf', 'cms.artikel.index');
        $tambah(DB::table('background')->where('type', 'coalcrowd')->where('status', '!=', 'Y')->count(), 'berita Coal Crowd masih draf', 'cms.background.coalcrowd.index');
        $tambah(DB::table('action')->where('status', '!=', 'Y')->count(), 'aksi berstatus nonaktif', 'cms.action.index');
        $tambah(DB::table('grafik')->where('terbit', false)->count(), 'grafik masih draf', 'cms.grafik.index');
        $tambah(DB::table('artikel')->where(fn ($q) => $q->whereNull('judul_en')->orWhere('judul_en', ''))->count(),
            'artikel belum punya versi English (memakai teks Indonesia)', 'cms.artikel.index');
        $tambah(DB::table('cases')->count() === 0 ? 1 : 0, 'menu Cases masih kosong', 'cms.coal-ruption.cases.index');
        $tambah(DB::table('account_passkeys')->where('account_id', session('account_id'))->exists() ? 0 : 1,
            'akun ini belum mendaftarkan login biometrik', 'cms.keamanan');

        return $daftar;
    }

    // Konten yang terakhir diubah, gabungan dari semua menu
    private function terbaru(): array
    {
        $sumber = [
            ['Artikel', 'artikel', 'judul_id', 'cms.artikel.edit', null],
            ['Ngopini', 'ngopini', 'judul_id', 'cms.ngopini.edit', null],
            ['Action', 'action', 'judul_id', 'cms.action.edit', null],
            ['Coal Crowd', 'background', 'title_id', 'cms.background.coalcrowd.edit', 'coalcrowd'],
            ['Regulation', 'background', 'title_id', 'cms.background.regulation.edit', 'regulation'],
            ['Profil PLTU', 'profil_pltu', 'nama_pltu', 'cms.data.check-pltu.edit', null],
            ['Resource', 'resources', 'title_id', 'cms.data.resource.edit', null],
            ['Grafik', 'grafik', 'judul', 'cms.grafik.edit', null],
        ];

        $semua = collect();
        foreach ($sumber as [$jenis, $tabel, $kolom, $rute, $tipe]) {
            $baris = DB::table($tabel)
                ->when($tipe, fn ($q) => $q->where('type', $tipe))
                ->whereNotNull('updated_at')
                ->orderByDesc('updated_at')
                ->limit(6)
                ->get(['id', "{$kolom} as judul", 'updated_at']);

            foreach ($baris as $b) {
                $semua->push([
                    'jenis' => $jenis,
                    'judul' => trim(strip_tags((string) $b->judul)) ?: '(tanpa judul)',
                    'waktu' => Carbon::parse($b->updated_at),
                    'url' => $this->url($rute, ['id' => $b->id]),
                ]);
            }
        }

        return $semua->sortByDesc('waktu')->take(8)->values()->map(function ($b) {
            $b['kapan'] = $b['waktu']->locale('id')->diffForHumans();
            $b['tanggal'] = $b['waktu']->setTimezone('Asia/Jakarta')->format('d/m/Y H.i') . ' WIB';

            return $b;
        })->all();
    }

    public function render()
    {
        return view('livewire.cms.pageindex', [
            'akun' => DB::table('accounts')->where('id', session('account_id'))->first(),
            'ringkasan' => $this->ringkasan(),
            'perhatian' => $this->perhatian(),
            'terbaru' => $this->terbaru(),
            'pintasan' => [
                ['Tulis artikel', $this->url('cms.artikel.insert')],
                ['Tambah aksi', $this->url('cms.action.insert')],
                ['Tambah berita Coal Crowd', $this->url('cms.background.coalcrowd.insert')],
                ['Tambah Ngopini', $this->url('cms.ngopini.insert')],
                ['Buat grafik', $this->url('cms.grafik.insert')],
                ['Ubah halaman About', $this->url('cms.about')],
            ],
        ]);
    }
}
