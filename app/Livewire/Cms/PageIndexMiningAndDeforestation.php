<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class PageIndexMiningandDeforestation extends Component
{
    public $id;
    public $title_id;
    public $title_en;
    public $description_id;
    public $description_en;
    public $image;
    public $tanggal;
    public $diperbarui;

    public function mount()
    {
        $data = DB::table('background')
            ->where('type', 'mining-and-deforestation')
            ->first();

        if (!$data) {
            $this->id = DB::table('background')->insertGetId([
                'type' => 'mining-and-deforestation',
                'status' => 'N',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return;
        }

        $this->id = $data->id;
        $this->title_id = $data->title_id;
        $this->title_en = $data->title_en;
        $this->description_id = $data->deskripsi_id;
        $this->description_en = $data->deskripsi_en;
        $this->image = $data->image;
        $this->tanggal = $data->tanggal;
        $this->diperbarui = $data->updated_at;
    }

    public function save()
    {
        if (!$this->id) {
            return;
        }

        $this->validate(
            ['title_id' => 'required|string|max:255', 'title_en' => 'nullable|string|max:255'],
            [
                'title_id.required' => 'Judul (Bahasa Indonesia) wajib diisi.',
                'title_id.max' => 'Judul (Bahasa Indonesia) maksimal 255 karakter.',
                'title_en.max' => 'Judul (English) maksimal 255 karakter.',
            ]
        );

        $lama = DB::table('background')
            ->where('id', $this->id)
            ->where('type', 'mining-and-deforestation')
            ->first();

        if (!$lama) {
            return;
        }

        $payload = [
            'title_id' => $this->title_id,
            'title_en' => $this->title_en ?: $this->title_id,
            'deskripsi_id' => $this->description_id,
            'deskripsi_en' => $this->description_en,
            'image' => $this->image,
            'tanggal' => $this->tanggal,
        ];

        $changed = false;

        foreach ($payload as $key => $value) {
            $old = $lama->$key ?? null;
            $new = $value === '' ? null : $value;

            if ($old != $new) {
                $changed = true;
                break;
            }
        }

        if (!$changed) {
            session()->flash('success', 'Tidak ada perubahan, isi halaman sudah sama dengan yang tersimpan.');
            return;
        }

        DB::table('background')
            ->where('id', $this->id)
            ->where('type', 'mining-and-deforestation')
            ->update($payload + [
                'updated_at' => now(),
            ]);

        $this->diperbarui = now()->toDateTimeString();

        session()->flash('success', 'Halaman berhasil disimpan.');
    }



    public function render()
    {
        return view('livewire.cms.page-index-mining-and-deforestation');
    }
}
