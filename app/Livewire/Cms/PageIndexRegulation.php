<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageIndexRegulation extends Component
{
    public string $type = 'regulation';
    public $search = '';

    public int $page = 1;
    public int $perPage = 10;
    public int $total = 0;

    protected $queryString = ['search', 'page'];

    public function updatingSearch()
    {
        $this->page = 1;
    }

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

    public function delete($id)
    {
        if (DB::table('background')->where('type', $this->type)->where('id', $id)->delete()) {
            $this->dispatch('kabar', pesan: 'Regulasi dihapus.');
        }
    }

    public function getDescriptionPreviewProperty()
    {
        return function ($item) {
            $text = app()->getLocale() === 'en'
                ? ($item->deskripsi_en ?? '')
                : ($item->deskripsi_id ?? '');

            return Str::limit(strip_tags($text), 120);
        };
    }

    public function getTitlePreviewProperty()
    {
        return function ($item) {
            $text = app()->getLocale() === 'en'
                ? ($item->title_en ?? '')
                : ($item->title_id ?? '');

            return Str::limit(strip_tags($text), 120);
        };
    }

    public function render()
    {
        $query = DB::table('background')
            ->where('type', $this->type)
            ->when($this->search, function ($q) {
                $q->where(function ($qq) {
                    $qq->where('title_id', 'like', "%{$this->search}%")
                       ->orWhere('title_en', 'like', "%{$this->search}%")
                       ->orWhere('deskripsi_id', 'like', "%{$this->search}%")
                       ->orWhere('deskripsi_en', 'like', "%{$this->search}%");
                });
            });

        $this->total = $query->count();
        // Setelah menghapus, halaman aktif bisa melewati halaman terakhir
        $this->page = max(1, min($this->page, $this->lastPage()));

        // Urutan sama dengan halaman publik: yang terakhir ditambahkan di atas
        $coalcrowds = $query
            ->orderByDesc('id')
            ->offset(($this->page - 1) * $this->perPage)
            ->limit($this->perPage)
            ->get();

        return view('livewire.cms.page-index-regulation', [
            'regulations' => $coalcrowds,
            'total' => $this->total,
            'jumlahSemua' => DB::table('background')->where('type', $this->type)->count(),
            'awal' => $this->total ? ($this->page - 1) * $this->perPage + 1 : 0,
            'akhir' => min($this->total, $this->page * $this->perPage),
            'page' => $this->page,
            'lastPage' => $this->lastPage(),
        ]);
    }
}
