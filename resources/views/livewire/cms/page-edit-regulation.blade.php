<div>
    @include('livewire.cms.bagian.form-konten', [
        'aksi' => 'save',
        'judulHalaman' => 'Ubah regulasi',
        'kembali' => ['Regulation', route('cms.background.regulation.index', ['locale' => app()->getLocale()])],
        'kolom' => [
            ['model' => 'title', 'label' => 'Nama regulasi', 'jenis' => 'teks', 'wajib' => true, 'petunjuk' => 'Contoh: UU 23/2014 Pemerintah Daerah'],
            ['model' => 'deskripsi', 'label' => 'Sinopsis', 'jenis' => 'editor', 'petunjuk' => 'Ringkasan isi regulasi yang tampil di bawah namanya.'],
        ],
        'samping' => [
            ['jenis' => 'tanggal', 'model' => 'tanggal', 'label' => 'Tanggal'],
        ],
    ])
</div>
