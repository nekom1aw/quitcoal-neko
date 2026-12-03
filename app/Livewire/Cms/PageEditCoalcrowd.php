<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class PageEditCoalcrowd extends Component
{
    public $id;
    public $isEdit = false;

    public $title_id;
    public $title_en;
    public $deskripsi_id;
    public $deskripsi_en;
    public $sumber;
    public $tanggal;
    public $status;

    public function mount($id)
    {
        $this->id = $id;

        $data = DB::table('background')
            ->where('id', $id)
            ->where('type', 'coalcrowd')
            ->first();

        abort_if(!$data, 404);

        $this->title_id      = $data->title_id;
        $this->title_en      = $data->title_en;
        $this->deskripsi_id  = $data->deskripsi_id;
        $this->deskripsi_en  = $data->deskripsi_en;
        $this->sumber        = $data->sumber;
        $this->tanggal       = $data->tanggal;
        $this->status        = $data->status;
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

        DB::table('background')
            ->where('id', $this->id)
            ->where('type', 'coalcrowd')
            ->update([
                'title_id'     => $this->title_id,
                'title_en'     => $this->title_en,
                'deskripsi_id' => $this->deskripsi_id,
                'deskripsi_en' => $this->deskripsi_en,
                'sumber'       => $this->sumber,
                'tanggal'      => $this->tanggal,
                'status'       => $this->status,
                'updated_at'   => now(),
            ]);

        $this->isEdit = false;
        session()->flash('success', 'Data berhasil disimpan');
    }

    public function render()
    {
        return view('livewire.cms.page-edit-coalcrowd');
    }
}
