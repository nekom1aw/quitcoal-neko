<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Pageindexaction extends Component
{
    public int $page = 1;
    public int $perPage = 6;
    public int $total = 0;

    protected $queryString = ['page'];

    public function lastPage(): int
    {
        return max(1, (int) ceil($this->total / $this->perPage));
    }

    public function goToPage($page)
    {
        $this->page = max(1, min((int) $page, $this->lastPage()));
    }

    public function prevPage()
    {
        $this->goToPage($this->page - 1);
    }

    public function nextPage()
    {
        $this->goToPage($this->page + 1);
    }

    public function render()
    {
        // Kolom English yang kosong memakai versi Indonesia
        $en = app()->getLocale() === 'en';
        $pilih = fn (string $kolom) => $en
            ? "coalesce(nullif({$kolom}_en, ''), {$kolom}_id)"
            : "{$kolom}_id";

        // Hanya aksi berstatus terbit (Y)
        $query = DB::table('action')->where('status', 'Y');

        $this->total = $query->count();

        $actions = $query
            ->select(
                'id',
                'slug',
                'created_at',
                DB::raw($pilih('judul') . ' as judul'),
                DB::raw($pilih('deskripsi') . ' as deskripsi'),
                DB::raw($pilih('flayer') . ' as flyer')
            )
            ->orderBy('id', 'desc')
            ->offset(($this->page - 1) * $this->perPage)
            ->limit($this->perPage)
            ->get()
            ->map(function ($item) {
                $item->tanggal = \Illuminate\Support\Carbon::parse($item->created_at)->locale(app()->getLocale())->translatedFormat('j F Y');
                // Ringkasan tanpa tag; tanggal di awal kalimat dibuang karena sudah tampil sebagai label
                $teks = trim(html_entity_decode(strip_tags((string) $item->deskripsi)));
                $item->ringkasan = preg_replace('/^\d{1,2}\s+\p{L}+\s+\d{4}\s*/u', '', $teks);

                return $item;
            });

        return view('livewire.user.pageindexaction', [
            'actions' => $actions,
            'page' => $this->page,
            'lastPage' => $this->lastPage(),
        ]);
    }
}
