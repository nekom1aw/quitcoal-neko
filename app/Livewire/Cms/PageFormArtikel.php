<?php

namespace App\Livewire\Cms;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

// Form tambah/ubah artikel di CMS
class PageFormArtikel extends Component
{
    use WithFileUploads;

    #[Locked]
    public $artikelId;

    public $kategori = '';
    public $judul_id = '';
    public $judul_en = '';
    public $deskripsi_id = '';
    public $deskripsi_en = '';
    public $isi_id = '';
    public $isi_en = '';
    public $tanggal;
    public $terbit = false;
    public $beranda = false;

    public $gambar;      // path tersimpan di disk public
    public $gambarBaru;  // unggahan baru, dipindah ke storage saat disimpan

    public function mount($id = null)
    {
        $this->tanggal = now()->toDateString();
        if (!$id) {
            return;
        }

        $a = DB::table('artikel')->where('id', $id)->first();
        abort_unless($a, 404);

        $this->artikelId = $a->id;
        foreach (['kategori', 'judul_id', 'judul_en', 'deskripsi_id', 'deskripsi_en', 'isi_id', 'isi_en', 'tanggal', 'gambar'] as $k) {
            $this->$k = $a->$k ?? '';
        }
        $this->terbit = (bool) $a->terbit;
        $this->beranda = (bool) $a->beranda;
    }

    public function updatedGambarBaru()
    {
        try {
            $this->validateOnly('gambarBaru', ['gambarBaru' => 'nullable|image|max:5120'], [
                'gambarBaru.image' => 'File gambar harus berupa JPG, PNG, GIF, atau WebP.',
                'gambarBaru.max' => 'Ukuran gambar maksimal 5 MB.',
            ]);
        } catch (ValidationException $e) {
            $this->reset('gambarBaru');
            throw $e;
        }
    }

    public function hapusGambar()
    {
        $this->reset('gambarBaru');
        $this->gambar = '';
    }

    public function save()
    {
        $this->validate([
            'kategori' => 'nullable|string|max:60',
            'judul_id' => 'required|string|max:255',
            'judul_en' => 'nullable|string|max:255',
            'deskripsi_id' => 'nullable|string|max:500',
            'deskripsi_en' => 'nullable|string|max:500',
            'isi_id' => 'nullable|string',
            'isi_en' => 'nullable|string',
            'tanggal' => 'nullable|date',
            'gambarBaru' => 'nullable|image|max:5120',
        ], [
            'judul_id.required' => 'Judul (Bahasa Indonesia) wajib diisi.',
            'judul_id.max' => 'Judul (Bahasa Indonesia) maksimal 255 karakter.',
            'judul_en.max' => 'Judul (English) maksimal 255 karakter.',
            'deskripsi_id.max' => 'Ringkasan (Bahasa Indonesia) maksimal 500 karakter.',
            'deskripsi_en.max' => 'Ringkasan (English) maksimal 500 karakter.',
            'tanggal.date' => 'Tanggal tidak valid.',
        ]);

        if ($this->gambarBaru) {
            $this->gambar = $this->gambarBaru->store('artikel', 'public');
            $this->reset('gambarBaru');
        }

        $baris = [
            'kategori' => trim((string) $this->kategori) ?: null,
            'judul_id' => $this->judul_id,
            'judul_en' => $this->judul_en ?: null,
            'deskripsi_id' => $this->deskripsi_id ?: null,
            'deskripsi_en' => $this->deskripsi_en ?: null,
            'isi_id' => $this->isi_id,
            'isi_en' => $this->isi_en,
            'gambar' => $this->gambar ?: null,
            'tanggal' => $this->tanggal ?: null,
            'terbit' => (bool) $this->terbit,
            'beranda' => (bool) $this->beranda,
            'updated_at' => now(),
        ];

        if ($this->artikelId) {
            DB::table('artikel')->where('id', $this->artikelId)->update($baris);
        } else {
            // Slug dibuat sekali saat artikel dibuat supaya alamatnya tidak berubah-ubah
            $slug = Str::slug($this->judul_id) ?: 'artikel';
            if (DB::table('artikel')->where('slug', $slug)->exists()) {
                $slug .= '-' . time();
            }
            $id = DB::table('artikel')->insertGetId($baris + ['slug' => $slug, 'created_at' => now()]);

            // Lanjut di halaman ubah, supaya alamat dan tautan "Lihat di situs" sesuai artikel barunya
            return redirect()->route('cms.artikel.edit', ['locale' => app()->getLocale(), 'id' => $id]);
        }

        $this->dispatch('artikel-tersimpan');
    }

    public function render()
    {
        return view('livewire.cms.page-form-artikel', [
            'slug' => $this->artikelId ? DB::table('artikel')->where('id', $this->artikelId)->value('slug') : null,
        ]);
    }
}
