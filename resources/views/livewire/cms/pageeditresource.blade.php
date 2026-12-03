<div>
    @include('livewire.cms.bagian.form-konten', [
        'aksi' => 'update',
        'judulHalaman' => 'Ubah laporan',
        'kembali' => ['Resource', route('cms.data.resource.index', ['locale' => app()->getLocale()])],
        'kolom' => [
            ['model' => 'title', 'label' => 'Judul laporan', 'jenis' => 'teks', 'wajib' => true],
            ['model' => 'deskripsi', 'label' => 'Ringkasan', 'jenis' => 'editor'],
        ],
        'samping' => [
            ['jenis' => 'gambar', 'model' => 'sampul', 'label' => 'Sampul', 'lama' => $old_sampul, 'petunjuk' => 'Tampil di kiri pada halaman Resource. Maks. 2 MB.'],
            ['jenis' => 'pdf', 'model' => 'file_id', 'label' => 'Berkas PDF (ID)', 'lama' => $old_file_id, 'petunjuk' => 'Maks. 10 MB.'],
            ['jenis' => 'teks', 'model' => 'file_name_id', 'label' => 'Nama berkas (ID)', 'placeholder' => 'Kosongkan untuk memakai judul', 'petunjuk' => 'Nama berkas saat diunduh. Hanya dipakai kalau mengunggah PDF baru.'],
            ['jenis' => 'pdf', 'model' => 'file_en', 'label' => 'Berkas PDF (EN)', 'lama' => $old_file_en, 'petunjuk' => 'Opsional.'],
            ['jenis' => 'teks', 'model' => 'file_name_en', 'label' => 'Nama berkas (EN)', 'placeholder' => 'Kosongkan untuk memakai judul'],
        ],
    ])
</div>
