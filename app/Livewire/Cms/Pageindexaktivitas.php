<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Pageindexaktivitas extends Component
{
    public $search = '';
    // Saringan: semua | aktif | nonaktif
    public string $saring = 'semua';
    public $page = 1;
    public $perPage = 10;

    protected $queryString = ['search' => ['except' => ''], 'page' => ['except' => 1], 'saring' => ['except' => 'semua']];

    public function updatedSearch()
    {
        $this->page = 1;
    }

    public function saringStatus(string $status)
    {
        $this->saring = in_array($status, ['aktif', 'nonaktif'], true) ? $status : 'semua';
        $this->page = 1;
    }

    public function nextPage()
    {
        $this->page++;
    }

    public function prevPage()
    {
        if ($this->page > 1) {
            $this->page--;
        }
    }

    // Aktif (Y) tampil di kalender Agenda situs; Nonaktif (N) hanya terlihat di CMS
    public function ubahStatus($id)
    {
        $item = DB::table('activity')->where('id', $id)->first();
        if ($item) {
            $aktif = $item->status !== 'Y';
            DB::table('activity')->where('id', $id)->update(['status' => $aktif ? 'Y' : 'N', 'updated_at' => now()]);
            $this->dispatch('kabar', pesan: $aktif ? 'Agenda ditampilkan di situs.' : 'Agenda disembunyikan dari situs.');
        }
    }

    public function delete($id)
    {
        if (DB::table('activity')->where('id', $id)->delete()) {
            $this->dispatch('kabar', pesan: 'Agenda dihapus.');
        }
    }

    public function render()
    {
        $query = DB::table('activity')
            ->when($this->search, function ($q) {
                $q->where(function ($qq) {
                    $qq->where('title_id', 'like', '%' . $this->search . '%')
                       ->orWhere('title_en', 'like', '%' . $this->search . '%')
                       ->orWhere('description_id', 'like', '%' . $this->search . '%')
                       ->orWhere('description_en', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->saring === 'aktif', fn ($q) => $q->where('status', 'Y'))
            ->when($this->saring === 'nonaktif', fn ($q) => $q->where('status', '!=', 'Y'));

        $total = $query->count();
        $lastPage = max(1, (int) ceil($total / $this->perPage));
        $this->page = max(1, min((int) $this->page, $lastPage));

        // Tanggal kegiatan terbaru di atas; yang belum bertanggal di bawah
        $activitys = $query
            ->select('id', 'title_id', 'title_en', 'description_id', 'description_en', 'image', 'activity_date', 'status')
            ->orderByRaw('activity_date is null')
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->offset(($this->page - 1) * $this->perPage)
            ->limit($this->perPage)
            ->get();

        $jumlahSemua = DB::table('activity')->count();
        $jumlahAktif = DB::table('activity')->where('status', 'Y')->count();

        return view('livewire.cms.pageindexaktivitas', [
            'activitys' => $activitys,
            'lastPage' => $lastPage,
            'total' => $total,
            'awal' => $total ? ($this->page - 1) * $this->perPage + 1 : 0,
            'akhir' => min($total, $this->page * $this->perPage),
            'jumlahSemua' => $jumlahSemua,
            'jumlahAktif' => $jumlahAktif,
            'jumlahNonaktif' => $jumlahSemua - $jumlahAktif,
        ]);
    }
}
