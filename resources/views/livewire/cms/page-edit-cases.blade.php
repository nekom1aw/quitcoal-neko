<div>
    @include('livewire.cms.bagian.form-konten', [
        'aksi' => 'update',
        'judulHalaman' => 'Ubah kasus',
        'kembali' => ['Cases', route('cms.coal-ruption.cases.index', ['locale' => app()->getLocale()])],
        'kolom' => [
            ['model' => 'title', 'label' => 'Judul kasus', 'jenis' => 'teks', 'wajib' => true],
            ['model' => 'deskripsi', 'label' => 'Uraian', 'jenis' => 'editor'],
        ],
        'samping' => [
            ['jenis' => 'status', 'model' => 'status', 'label' => 'Status'],
            ['jenis' => 'tanggal', 'model' => 'tanggal', 'label' => 'Tanggal'],
        ],
    ])
</div>
