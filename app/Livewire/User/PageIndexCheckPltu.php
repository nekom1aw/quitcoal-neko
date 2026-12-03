<?php

namespace App\Livewire\User;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PageIndexCheckPltu extends Component
{
    // Angka dari isian CMS (teks bebas) -> float. "1.320,5" dan "1320.5" sama-sama terbaca;
    // "2 x 315 MW" dihitung 630. Hanya angka pertama yang dipakai, sisanya dianggap keterangan.
    private function angka($nilai): ?float
    {
        $teks = (string) $nilai;
        if (preg_match('/(\d+)\s*[x×]\s*(\d[\d.,]*)/iu', $teks, $m)) {
            $satuan = $this->angka($m[2]);

            return $satuan === null ? null : (int) $m[1] * $satuan;
        }
        if (!preg_match('/\d[\d.,]*/', $teks, $m)) {
            return null;
        }

        $s = rtrim($m[0], '.,');
        if (str_contains($s, ',') && str_contains($s, '.')) {
            // Pemisah yang muncul terakhir adalah desimal
            $s = strrpos($s, ',') > strrpos($s, '.')
                ? str_replace(',', '.', str_replace('.', '', $s))
                : str_replace(',', '', $s);
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $s)) {
            // "1.320" dengan kelompok tiga angka: titik sebagai pemisah ribuan (penulisan Indonesia)
            $s = str_replace('.', '', $s);
        } else {
            $s = str_replace(',', '.', $s);
        }

        return is_numeric($s) ? (float) $s : null;
    }

    // 320000000000000 -> "320 T", 1500000000 -> "1,5 M"
    private function ringkas(float $n): string
    {
        foreach ([[1e12, 'T'], [1e9, 'M'], [1e6, 'jt']] as [$batas, $satuan]) {
            if ($n >= $batas) {
                return rtrim(rtrim(number_format($n / $batas, 1, ',', '.'), '0'), ',') . ' ' . $satuan;
            }
        }

        return number_format($n, 0, ',', '.');
    }

    // Ringkasan dihitung dari data Profil PLTU di CMS, bukan angka tetap
    private function ringkasan(): array
    {
        $pltu = DB::table('profil_pltu')->get(['kapasitas', 'nilai_investasi', 'mata_uang_nilai_investasi', 'level_3']);

        $kapasitas = $pltu->map(fn ($p) => $this->angka($p->kapasitas))->filter(fn ($v) => $v !== null);

        // Investasi dijumlahkan per mata uang; nilai dalam mata uang berbeda tidak dicampur
        $investasi = $pltu
            ->map(fn ($p) => [strtoupper(trim((string) $p->mata_uang_nilai_investasi)) ?: 'IDR', $this->angka($p->nilai_investasi)])
            ->filter(fn ($v) => $v[1] !== null && $v[1] > 0)
            ->groupBy(fn ($v) => in_array($v[0], ['RP', 'RUPIAH']) ? 'IDR' : ($v[0] === 'US$' ? 'USD' : $v[0]))
            ->map(fn ($g, $mataUang) => (['IDR' => 'Rp', 'USD' => 'US$'][$mataUang] ?? $mataUang) . ' ' . $this->ringkas($g->sum(fn ($v) => $v[1])))
            ->values();

        return [
            'jumlah' => $pltu->count(),
            'provinsi' => $pltu->pluck('level_3')->map(fn ($v) => trim((string) $v))->filter()->unique()->count(),
            'kapasitas' => $kapasitas->isEmpty() ? null : number_format($kapasitas->sum(), 0, ',', '.') . ' MW',
            'kapasitasTerisi' => $kapasitas->count(),
            'investasi' => $investasi->isEmpty() ? null : $investasi->implode(' + '),
        ];
    }

    public function render()
    {
        return view('livewire.user.page-index-check-pltu', ['ringkasan' => $this->ringkasan()]);
    }
}
