<div>
    @include('livewire.cms.bagian.form-konten', [
        'aksi' => 'update',
        'judulHalaman' => 'Ubah agenda',
        'kembali' => ['Agenda', route('cms.activity.index', ['locale' => app()->getLocale()])],
        'kolom' => [
            ['model' => 'title', 'label' => 'Judul', 'jenis' => 'teks', 'wajib' => true],
            ['model' => 'description', 'label' => 'Deskripsi singkat', 'jenis' => 'editor'],
            ['model' => 'content', 'label' => 'Isi', 'jenis' => 'editor'],
        ],
        'samping' => [
            ['jenis' => 'status', 'model' => 'status', 'label' => 'Status', 'petunjuk' => 'Hanya agenda berstatus Aktif yang tampil di situs.'],
            ['jenis' => 'tanggal', 'model' => 'activity_date', 'label' => 'Tanggal kegiatan'],
            ['jenis' => 'gambar', 'model' => 'image', 'label' => 'Gambar', 'lama' => $oldImage, 'petunjuk' => 'Opsional. JPG/PNG/WebP, maks. 2 MB.'],
        ],
    ])
</div>
