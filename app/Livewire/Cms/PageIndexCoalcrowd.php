<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageIndexCoalcrowd extends Component
{
    public string $type = 'coalcrowd';
    public $search = '';
    // Saringan status: semua | terbit | draf
    public string $saring = 'semua';

    public int $page = 1;
    public int $perPage = 10;
    public int $total = 0;

    protected $queryString = ['search', 'page', 'saring' => ['except' => 'semua']];

    public function updatingSearch()
    {
        $this->page = 1;
    }

    public function saringStatus(string $status)
    {
        $this->saring = in_array($status, ['terbit', 'draf'], true) ? $status : 'semua';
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

    // Terbit (Y) tampil di situs dan di beranda; Draf (N) hanya terlihat di CMS
    public function ubahStatus($id)
    {
        $item = DB::table('background')->where('type', $this->type)->where('id', $id)->first();
        if ($item) {
            $terbit = $item->status !== 'Y';
            DB::table('background')->where('id', $id)->update([
                'status' => $terbit ? 'Y' : 'N',
                'updated_at' => now(),
            ]);
            $this->dispatch('kabar', pesan: $terbit ? 'Berita diterbitkan ke situs.' : 'Berita ditarik dari situs.');
        }
    }

    public function delete($id)
    {
        if (DB::table('background')->where('type', $this->type)->where('id', $id)->delete()) {
            $this->dispatch('kabar', pesan: 'Berita dihapus.');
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

    public function render()
    {
        $query = DB::table('background')
            ->where('type', $this->type)
            ->when($this->search, function ($q) {
                $q->where(function ($qq) {
                    $qq->where('title_id', 'like', "%{$this->search}%")
                       ->orWhere('title_en', 'like', "%{$this->search}%")
                       ->orWhere('deskripsi_id', 'like', "%{$this->search}%")
                       ->orWhere('deskripsi_en', 'like', "%{$this->search}%")
                       ->orWhere('sumber', 'like', "%{$this->search}%");
                });
            })
            ->when($this->saring === 'terbit', fn ($q) => $q->where('status', 'Y'))
            ->when($this->saring === 'draf', fn ($q) => $q->where(fn ($qq) => $qq->where('status', '!=', 'Y')->orWhereNull('status')));

        $this->total = $query->count();
        // Setelah menghapus/menyaring, halaman aktif bisa melewati halaman terakhir
        $this->page = max(1, min($this->page, $this->lastPage()));

        $coalcrowds = $query
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->offset(($this->page - 1) * $this->perPage)
            ->limit($this->perPage)
            ->get();

        return view('livewire.cms.page-index-coalcrowd', [
            'coalcrowds' => $coalcrowds,
            'jumlahTerbit' => $jumlahTerbit = DB::table('background')->where('type', $this->type)->where('status', 'Y')->count(),
            'jumlahSemua' => $jumlahSemua = DB::table('background')->where('type', $this->type)->count(),
            'jumlahDraf' => $jumlahSemua - $jumlahTerbit,
            'total' => $this->total,
            'awal' => $this->total ? ($this->page - 1) * $this->perPage + 1 : 0,
            'akhir' => min($this->total, $this->page * $this->perPage),
            'page' => $this->page,
            'lastPage' => $this->lastPage(),
        ]);
    }
}
