<?php

namespace App\Livewire\User;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Pageindex extends Component
{
    public function render()
    {
        // Berita: Coal Crowd terbit yang terbaru
        $berita = DB::table('background')
            ->where('type', 'coalcrowd')
            ->where('status', 'Y')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(4)
            ->get(['title_id', 'title_en', 'sumber']);

        // Ngopini terbaru: satu utama dan tiga di samping
        $ngopini = DB::table('ngopini')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get()
            ->map(function ($n) {
                $n->tanggal = Carbon::parse($n->created_at)->locale(app()->getLocale())->translatedFormat('j F Y');
                return $n;
            });

        // Sorotan: tiga artikel terbit bertanda "Tampil di beranda" (terbaru dulu; tanpa tanggal mengikuti urutan dibuat)
        $en = app()->getLocale() === 'en';
        $sorotan = DB::table('artikel')
            ->where('terbit', true)
            ->where('beranda', true)
            ->orderByDesc('tanggal')
            ->orderBy('id')
            ->limit(3)
            ->get()
            ->map(fn ($a) => [
                'label' => $a->kategori,
                'judul' => ($en ? $a->judul_en : null) ?: $a->judul_id,
                'teks' => ($en ? $a->deskripsi_en : null) ?: $a->deskripsi_id,
                'gambar' => $a->gambar,
                'url' => route('artikel.detail', ['locale' => app()->getLocale(), 'slug' => $a->slug]),
            ]);

        return view('livewire.user.pageindex', compact('berita', 'ngopini', 'sorotan'));
    }
}
