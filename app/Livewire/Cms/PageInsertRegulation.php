<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class PageInsertRegulation extends Component
{
    public $title_id;
    public $title_en;
    public $deskripsi_id;
    public $deskripsi_en;
    public $tanggal;

    // public $image;

    public function save()
    {
        $this->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
        ], [
            'title_id.required' => 'Nama regulasi (Bahasa Indonesia) wajib diisi.',
            'title_id.max' => 'Nama regulasi (Bahasa Indonesia) maksimal 255 karakter.',
            'title_en.max' => 'Nama regulasi (English) maksimal 255 karakter.',
            'tanggal.date' => 'Tanggal tidak valid.',
        ]);

        DB::table('background')->insert([
            'title_id' => trim($this->title_id),
            'title_en' => trim((string) $this->title_en) ?: null,

            'deskripsi_id' => $this->deskripsi_id,
            'deskripsi_en' => $this->deskripsi_en,

            'image' => null,
            'image_slug' => null,

            'tanggal' => $this->tanggal,
            

            'status' => 'Y',
            'type' => 'regulation',

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route(
            'cms.background.regulation.index',
            app()->getLocale()
        );
    }

    public function render()
    {
        return view('livewire.cms.page-insert-regulation');
    }
}
