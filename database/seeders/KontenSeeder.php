<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

// Konten awal situs (About, Artikel, Ngopini, Action, Background, Resource, Profil PLTU, Grafik) beserta
// gambar dan PDF-nya. Datanya ada di database/seeders/data/*.json dan database/seeders/berkas/.
//
//   php artisan migrate
//   php artisan storage:link
//   php artisan db:seed --class=KontenSeeder
//
// Aman dijalankan berulang: baris yang sudah ada (dicocokkan lewat slug/judul) dan berkas yang sudah
// ada tidak ditimpa, jadi perubahan dari CMS tidak hilang.
class KontenSeeder extends Seeder
{
    public function run(): void
    {
        $this->salinBerkas();

        // Dicocokkan lewat slug
        foreach (['artikel', 'ngopini', 'action', 'profil_pltu'] as $tabel) {
            $this->isi($tabel, fn ($r) => ['slug' => $r['slug']]);
        }
        // Coal Crowd, Regulation, dan halaman Background: satu tabel, dibedakan kolom type
        $this->isi('background', fn ($r) => ['type' => $r['type'], 'title_id' => $r['title_id']]);
        $this->isi('resources', fn ($r) => ['title_id' => $r['title_id']]);
        // Grafik memakai id aslinya, karena konten meng-embed /grafik/{id}
        $this->isi('grafik', fn ($r) => ['id' => $r['id']], pakaiId: true);

        $this->about();
    }

    private function data(string $tabel): array
    {
        return json_decode(File::get(database_path("seeders/data/{$tabel}.json")), true);
    }

    private function isi(string $tabel, callable $kunci, bool $pakaiId = false): void
    {
        $baru = 0;
        foreach ($this->data($tabel) as $baris) {
            if (DB::table($tabel)->where($kunci($baris))->exists()) {
                continue;
            }
            if (!$pakaiId) {
                unset($baris['id']);
            }
            DB::table($tabel)->insert($baris);
            $baru++;
        }
        $this->command?->info(str_pad($tabel, 12) . "{$baru} baris baru");
    }

    // Halaman About hanya satu baris: diisi kalau belum ada atau masih kosong
    private function about(): void
    {
        $baris = $this->data('about')[0] ?? null;
        if (!$baris) {
            return;
        }
        unset($baris['id']);

        $ada = DB::table('about')->first();
        if (!$ada) {
            DB::table('about')->insert($baris);
            $this->command?->info('about       diisi');
        } elseif (trim((string) $ada->title_id) === '' && trim(strip_tags((string) $ada->content_id)) === '') {
            DB::table('about')->where('id', $ada->id)->update($baris);
            $this->command?->info('about       diisi (sebelumnya kosong)');
        } else {
            $this->command?->info('about       sudah ada isinya, dilewati');
        }
    }

    private function salinBerkas(): void
    {
        $asal = database_path('seeders/berkas');
        $baru = 0;
        foreach (File::allFiles($asal) as $file) {
            $tujuan = $file->getRelativePathname();
            if (!Storage::disk('public')->exists($tujuan)) {
                Storage::disk('public')->put($tujuan, File::get($file->getPathname()));
                $baru++;
            }
        }
        $this->command?->info(str_pad('berkas', 12) . "{$baru} berkas baru disalin ke storage");
    }
}
