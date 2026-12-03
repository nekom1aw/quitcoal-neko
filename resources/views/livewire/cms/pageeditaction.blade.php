<div>
    @include('livewire.cms.bagian.form-action', [
        'aksi' => 'update',
        'judulHalaman' => 'Ubah aksi',
        'flyerLama' => ['id' => $old_flayer_id, 'en' => $old_flayer_en],
    ])
</div>
