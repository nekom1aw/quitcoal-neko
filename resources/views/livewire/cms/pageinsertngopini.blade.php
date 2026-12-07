<div>
    @include('livewire.cms.bagian.form-konten', [
        'aksi' => 'store',
        'judulHalaman' => 'Ngopini baru',
        'kembali' => ['Ngopini', route('cms.ngopini.index', ['locale' => app()->getLocale()])],
        'kolom' => [
            ['model' => 'judul', 'label' => 'Judul', 'jenis' => 'teks', 'wajib' => true],
            ['model' => 'deskripsi', 'label' => 'Ringkasan', 'jenis' => 'editor', 'petunjuk' => 'Tampil di beranda dan daftar Ngopini.'],
            ['model' => 'isi', 'label' => 'Isi', 'jenis' => 'editor'],
        ],
        'samping' => [
            ['jenis' => 'tanggal', 'model' => 'tanggal', 'label' => 'Tanggal', 'wajib' => true, 'petunjuk' => 'Tanggal acara. Tampil di beranda dan daftar Ngopini, juga menentukan urutan.'],
            ['jenis' => 'gambar', 'model' => 'flayer_id', 'label' => 'Flyer (ID)', 'lama' => null, 'wajib' => true, 'petunjuk' => 'JPG/PNG/WebP, maks. 2 MB.'],
            ['jenis' => 'gambar', 'model' => 'flayer_en', 'label' => 'Flyer (EN)', 'lama' => null, 'petunjuk' => 'Opsional. Kalau kosong, memakai flyer Indonesia.'],
        ],
    ])
</div>
