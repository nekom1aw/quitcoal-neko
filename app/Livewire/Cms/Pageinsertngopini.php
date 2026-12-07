<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Pageinsertngopini extends Component
{
    use WithFileUploads;

    public $flayer_id;
    public $flayer_en;

    public $judul_id;
    public $judul_en;

    public $deskripsi_id;
    public $deskripsi_en;

    public $isi_id;
    public $isi_en;

    // Tanggal acara. Disimpan di created_at, yang sejak awal dipakai situs sebagai tanggal Ngopini
    // (ditampilkan di beranda/daftar dan menentukan urutan).
    public $tanggal;

    public function mount()
    {
        $this->tanggal = now('Asia/Jakarta')->toDateString();
    }

    public function updatedFlayerEn()
    {
        if (!$this->flayer_en && $this->flayer_id) {
            $this->flayer_en = $this->flayer_id;
        }
    }

    public function store()
    {
        $this->validate([
            'judul_id' => 'required|string|max:255',
            'judul_en' => 'nullable|string|max:255',
            'deskripsi_id' => 'nullable|string',
            'deskripsi_en' => 'nullable|string',
            'isi_id' => 'nullable|string',
            'isi_en' => 'nullable|string',
            'flayer_id' => 'required|image|max:2048',
            'flayer_en' => 'nullable|image|max:2048',
            'tanggal' => 'required|date',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'judul_id.required' => 'Judul (Bahasa Indonesia) wajib diisi.',
            'judul_id.max' => 'Judul (Bahasa Indonesia) maksimal 255 karakter.',
            'judul_en.max' => 'Judul (English) maksimal 255 karakter.',
            'flayer_id.required' => 'Flyer (ID) wajib diunggah.',
            'flayer_id.image' => 'Flyer (ID) harus berupa JPG, PNG, GIF, atau WebP.',
            'flayer_id.max' => 'Ukuran flyer (ID) maksimal 2 MB.',
            'flayer_en.image' => 'Flyer (EN) harus berupa JPG, PNG, GIF, atau WebP.',
            'flayer_en.max' => 'Ukuran flyer (EN) maksimal 2 MB.',
        ]);

        $judulEn = $this->judul_en ?: $this->judul_id;
        $slug = Str::slug($this->judul_id);

        $exists = DB::table('ngopini')->where('slug', $slug)->exists();
        if ($exists) {
            $slug .= '-' . time();
        }

        $flayerIdPath = $this->flayer_id->store('ngopini', 'public');
        $flayerEnPath = $this->flayer_en ? $this->flayer_en->store('ngopini', 'public') : $flayerIdPath;

        DB::table('ngopini')->insert([
            'flayer_id' => $flayerIdPath,
            'flayer_en' => $flayerEnPath,
            'judul_id' => $this->judul_id,
            'judul_en' => $judulEn,
            'deskripsi_id' => $this->deskripsi_id,
            'deskripsi_en' => $this->deskripsi_en,
            'isi_id' => $this->isi_id,
            'isi_en' => $this->isi_en,
            'slug' => $slug,
            'created_at' => \Illuminate\Support\Carbon::parse($this->tanggal . ' ' . now()->format('H:i:s')),
            'updated_at' => now(),
        ]);

        return redirect()->route('cms.ngopini.index', ['locale' => app()->getLocale()]);
    }

    public function render()
    {
        return view('livewire.cms.pageinsertngopini');
    }
}
