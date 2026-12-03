<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Pagedetailaction extends Component
{
    public $id;
    public $locale;

    public $item = [];

    public function mount($id, $locale)
    {
        $this->id = $id;
        $this->locale = $locale;

        $data = DB::table('action')->where('id', $id)->first();
        if (!$data)
            abort(404);

        // Kolom English yang kosong memakai versi Indonesia
        $en = $locale == 'en';
        $isiEn = $en ? (string) ($data->isi_en ?? '') : '';

        $this->item = [
            'title' => ($en ? $data->judul_en : null) ?: ($data->judul_id ?? '-'),
            'description' => ($en ? $data->deskripsi_en : null) ?: ($data->deskripsi_id ?? '-'),
            'content' => trim(strip_tags($isiEn, '<img><iframe><video>')) !== '' ? $isiEn : ($data->isi_id ?? '-'),
            'flyer' => ($en ? $data->flayer_en : null) ?: $data->flayer_id,
            'tanggal' => \Illuminate\Support\Carbon::parse($data->created_at)->locale($locale)->translatedFormat('j F Y'),
        ];
    }

    public function render()
    {
        return view('livewire.user.pagedetailaction');
    }
}
