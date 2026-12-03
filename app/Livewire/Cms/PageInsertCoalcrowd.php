<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class PageInsertCoalcrowd extends Component
{
    public $title_id;
    public $title_en;
    public $deskripsi_id;
    public $deskripsi_en;
    public $sumber;
    public $tanggal;

    // Y = terbit (tampil di situs), N = draf
    public $status = 'Y';

    // public $image;

    public function save()
    {
        $this->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'status' => 'required|in:Y,N',
        ], [
            'title_id.required' => 'Judul (Bahasa Indonesia) wajib diisi.',
            'title_id.max' => 'Judul (Bahasa Indonesia) terlalu panjang.',
            'title_en.max' => 'Judul (English) terlalu panjang.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'status.in' => 'Status tidak valid.',
        ]);

        DB::table('background')->insert([
            'title_id' => $this->title_id,
            'title_en' => $this->title_en,

            'deskripsi_id' => $this->deskripsi_id,
            'deskripsi_en' => $this->deskripsi_en,

            'image' => null,
            'image_slug' => null,

            'tanggal' => $this->tanggal,
            'sumber' => $this->sumber,

            'status' => $this->status,
            'type' => 'coalcrowd',

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route(
            'cms.background.coalcrowd.index',
            app()->getLocale()
        );
    }

    public function render()
    {
        return view('livewire.cms.page-insert-coalcrowd');
    }
}
