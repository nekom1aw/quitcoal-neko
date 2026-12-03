<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class PageEditRegulation extends Component
{
    public $id;
    public $isEdit = false;

    public $title_id;
    public $title_en;
    public $deskripsi_id;
    public $deskripsi_en;
    public $tanggal;
    public $status;

    public function mount($id)
    {
        $this->id = $id;

        $data = DB::table('background')
            ->where('id', $id)
            ->where('type', 'regulation')
            ->first();

        abort_if(!$data, 404);

        // Nama lama bisa masih terbungkus tag dari editor; di form ditampilkan sebagai teks biasa
        $this->title_id      = $this->teksPolos($data->title_id);
        $this->title_en      = $this->teksPolos($data->title_en);
        $this->deskripsi_id  = $data->deskripsi_id;
        $this->deskripsi_en  = $data->deskripsi_en;
        $this->tanggal       = $data->tanggal;
        $this->status        = $data->status;
    }

    private function teksPolos($nilai)
    {
        return $nilai === null ? null : trim(html_entity_decode(strip_tags((string) $nilai), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    public function enableEdit()
    {
        $this->isEdit = true;
    }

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

        DB::table('background')
            ->where('id', $this->id)
            ->where('type', 'regulation')
            ->update([
                'title_id'     => trim($this->title_id),
                'title_en'     => trim((string) $this->title_en) ?: null,
                'deskripsi_id' => $this->deskripsi_id,
                'deskripsi_en' => $this->deskripsi_en,
                'tanggal'      => $this->tanggal,
                'status'       => $this->status,
                'updated_at'   => now(),
            ]);

        $this->isEdit = false;
        session()->flash('success', 'Data berhasil disimpan');
    }

    public function render()
    {
        return view('livewire.cms.page-edit-regulation');
    }
}
