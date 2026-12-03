<?php

namespace App\Livewire\Cms;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

// Daftar artikel di CMS
class PageIndexArtikel extends Component
{
    public $search = '';
    public int $page = 1;
    public int $perPage = 10;

    public function updatedSearch()
    {
        $this->page = 1;
    }

    public function delete($id)
    {
        DB::table('artikel')->where('id', $id)->delete();
    }

    public function render()
    {
        $query = DB::table('artikel')->when($this->search, function ($q) {
            $q->where(fn ($w) => $w->where('judul_id', 'like', "%{$this->search}%")
                ->orWhere('judul_en', 'like', "%{$this->search}%")
                ->orWhere('kategori', 'like', "%{$this->search}%"));
        });

        $lastPage = max(1, (int) ceil($query->count() / $this->perPage));
        $this->page = min(max(1, $this->page), $lastPage);

        return view('livewire.cms.page-index-artikel', [
            'daftar' => $query->orderByDesc('tanggal')->orderByDesc('id')
                ->offset(($this->page - 1) * $this->perPage)->limit($this->perPage)->get(),
            'lastPage' => $lastPage,
        ]);
    }
}
