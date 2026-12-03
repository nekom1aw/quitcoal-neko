<div>
    @include('livewire.cms.bagian.form-konten', [
        'aksi' => 'save',
        'judulHalaman' => 'Ubah berita Coal Crowd',
        'kembali' => ['Coal Crowd', route('cms.background.coalcrowd.index', ['locale' => app()->getLocale()])],
        'kolom' => [
            ['model' => 'title', 'label' => 'Judul berita', 'jenis' => 'teks', 'wajib' => true],
            ['model' => 'deskripsi', 'label' => 'Ringkasan', 'jenis' => 'editor'],
        ],
        'kolomUmum' => [
            ['model' => 'sumber', 'label' => 'Sumber', 'jenis' => 'editor', 'petunjuk' => 'Tulis nama medianya (mis. kompas.id), blok, lalu beri tautan ke artikel aslinya.'],
        ],
        'samping' => [
            ['jenis' => 'status', 'model' => 'status', 'label' => 'Status', 'pilihan' => ['Y' => 'Terbit', 'N' => 'Draf'], 'petunjuk' => 'Hanya berita Terbit yang tampil di situs dan di kolom Berita beranda.'],
            ['jenis' => 'tanggal', 'model' => 'tanggal', 'label' => 'Tanggal berita', 'wajib' => true],
        ],
    ])
</div>
