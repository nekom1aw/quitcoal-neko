<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class PageDetailCheckPltu extends Component
{
    public $id;

    public function mount($id)
    {
        $this->id = $id;
        abort_unless(DB::table('profil_pltu')->where('id', $id)->exists(), 404);
    }

    public function render()
    {
        $pltu = DB::table('profil_pltu')
            ->where('id', $this->id)
            ->first();

        abort_unless($pltu, 404);

        return view('livewire.cms.page-detail-check-pltu', [
            'pltu' => $pltu,
        ]);
    }
}
