<div>
    @include('livewire.cms.bagian.form-konten', [
        'aksi' => 'store',
        'judulHalaman' => 'Laporan baru',
        'kembali' => ['Resource', route('cms.data.resource.index', ['locale' => app()->getLocale()])],
        'kolom' => [
            ['model' => 'title', 'label' => 'Judul laporan', 'jenis' => 'teks', 'wajib' => true],
            ['model' => 'deskripsi', 'label' => 'Ringkasan', 'jenis' => 'editor'],
        ],
        'samping' => [
            ['jenis' => 'gambar', 'model' => 'sampul', 'label' => 'Sampul', 'lama' => null, 'petunjuk' => 'Tampil di kiri pada halaman Resource. Maks. 2 MB.'],
            ['jenis' => 'pdf', 'model' => 'file_id', 'label' => 'Berkas PDF (ID)', 'lama' => null, 'petunjuk' => 'Maks. 10 MB.'],
            ['jenis' => 'teks', 'model' => 'file_name_id', 'label' => 'Nama berkas (ID)', 'placeholder' => 'Kosongkan untuk memakai judul', 'petunjuk' => 'Nama berkas saat diunduh. Hanya dipakai kalau mengunggah PDF baru.'],
            ['jenis' => 'pdf', 'model' => 'file_en', 'label' => 'Berkas PDF (EN)', 'lama' => null, 'petunjuk' => 'Opsional.'],
            ['jenis' => 'teks', 'model' => 'file_name_en', 'label' => 'Nama berkas (EN)', 'placeholder' => 'Kosongkan untuk memakai judul'],
        ],
    ])
</div>
