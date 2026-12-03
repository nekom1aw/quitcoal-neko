<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class PageIndexCheckPltu extends Component
{
    public $deleteId = null;
    public string $jenisPltu = '';
    public string $search = '';
    // Saringan kelengkapan: semua | belum | lengkap
    public string $saring = 'semua';
    public $page = 1;
    public $perPage = 15;

    protected $queryString = [
        'search' => ['except' => ''],
        'jenisPltu' => ['except' => '', 'as' => 'jenis'],
        'saring' => ['except' => 'semua'],
        'page' => ['except' => 1],
    ];

    public function updatedSearch()
    {
        $this->page = 1;
    }

    public function updatedJenisPltu()
    {
        $this->page = 1;
    }

    public function saringKelengkapan(string $nilai)
    {
        $this->saring = in_array($nilai, ['belum', 'lengkap'], true) ? $nilai : 'semua';
        $this->page = 1;
    }

    public function delete($id = null)
    {
        $id = $id ?? $this->deleteId;
        $this->deleteId = null;

        if ($id && DB::table('profil_pltu')->where('id', $id)->delete()) {
            $this->dispatch('kabar', pesan: 'Profil PLTU dihapus.');
        }
    }

    // Data yang dipakai situs: koordinat untuk titik di peta, kapasitas dan provinsi untuk ringkasan
    // di halaman Check PLTU. Profil disebut lengkap kalau ketiganya terisi.
    private function lengkap($q, bool $ya = true)
    {
        $syarat = "(latitude is not null and longitude is not null and coalesce(kapasitas, '') <> '' and coalesce(level_3, '') <> '')";

        return $q->whereRaw($ya ? $syarat : "not {$syarat}");
    }

    public function render()
    {
        $query = DB::table('profil_pltu')
            ->when(in_array($this->jenisPltu, ['captive', 'non captive'], true), function ($query) {
                $query->where('jenis_pltu', $this->jenisPltu);
            })
            ->when(trim($this->search) !== '', function ($query) {
                $kata = '%' . trim($this->search) . '%';
                $query->where(function ($q) use ($kata) {
                    $q->where('nama_pltu', 'like', $kata)->orWhere('level_3', 'like', $kata)->orWhere('level_4', 'like', $kata);
                });
            })
            ->when($this->saring === 'lengkap', fn ($q) => $this->lengkap($q))
            ->when($this->saring === 'belum', fn ($q) => $this->lengkap($q, false));

        $total = $query->count();
        $lastPage = max(1, (int) ceil($total / $this->perPage));
        $this->page = max(1, min((int) $this->page, $lastPage));

        $profilPltu = $query
            ->select('id', 'nama_pltu', 'jenis_pltu', 'status', 'kapasitas', 'image', 'level_2', 'level_3', 'level_4', 'level_6', 'latitude', 'longitude')
            ->orderByRaw('trim(nama_pltu)')
            ->orderBy('id')
            ->offset(($this->page - 1) * $this->perPage)
            ->limit($this->perPage)
            ->get();

        $jumlahSemua = DB::table('profil_pltu')->count();
        $jumlahLengkap = $this->lengkap(DB::table('profil_pltu'))->count();

        return view('livewire.cms.page-index-check-pltu', [
            'profilPltu' => $profilPltu,
            'lastPage' => $lastPage,
            'total' => $total,
            'awal' => $total ? ($this->page - 1) * $this->perPage + 1 : 0,
            'akhir' => min($total, $this->page * $this->perPage),
            'jumlahSemua' => $jumlahSemua,
            'jumlahLengkap' => $jumlahLengkap,
            'jumlahBelum' => $jumlahSemua - $jumlahLengkap,
        ]);
    }
}
