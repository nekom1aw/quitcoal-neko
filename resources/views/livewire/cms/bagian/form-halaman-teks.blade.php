{{-- Form halaman teks tunggal di menu Background (Coal Permit, Benchmark Price, Coal Production,
     Coal Consumption, Mining and Deforestation). Butuh $judulHalaman dan $rutePublik. --}}
@php
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    // Waktu tersimpan mengikuti zona aplikasi; ditampilkan dalam WIB
    $waktu = $diperbarui ? \Illuminate\Support\Carbon::parse($diperbarui, config('app.timezone'))->timezone('Asia/Jakarta') : null;
    $keterangan = 'Halaman teks di menu Latar Belakang situs.'
        . ($waktu ? ' Terakhir disimpan ' . $waktu->format('j') . ' ' . $bulan[$waktu->month] . ' ' . $waktu->format('Y, H.i') . ' WIB.' : ' Belum pernah disimpan.');
@endphp

@include('livewire.cms.bagian.form-konten', [
    'aksi' => 'save',
    'judulHalaman' => $judulHalaman,
    'atas' => 'Background',
    'keterangan' => $keterangan,
    'tautanPublik' => route($rutePublik, ['locale' => app()->getLocale()]),
    'kolom' => [
        ['model' => 'title', 'label' => 'Judul', 'jenis' => 'teks', 'wajib' => true],
        ['model' => 'description', 'label' => 'Isi halaman', 'jenis' => 'editor', 'tinggi' => 620,
            'petunjuk' => 'Teks, gambar, dan grafik (tombol "+ Tambah Grafik") yang tampil di halaman ini.'],
    ],
])
