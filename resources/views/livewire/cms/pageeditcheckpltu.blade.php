@php
    $lokal = app()->getLocale();
    $input = 'w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20';
    $label = 'block text-sm font-medium text-gray-700';
    $kartu = 'rounded-xl border border-gray-200 bg-white shadow-sm';
    $galat = 'mt-1.5 text-sm text-red-600';
    $adaTeks = fn ($html) => trim(strip_tags((string) $html, '<img><iframe>')) !== '';
    $adaTitik = $latitude !== null && $latitude !== '' && $longitude !== null && $longitude !== '';

    // Bagian form di kolom kiri: [kunci, label, sudah terisi?]
    $menu = [
        ['profil', 'Profil', null],
        ['overview', 'Overview', $adaTeks($overview_id) || $adaTeks($overview_en)],
        ['corporate', 'Corporate', $adaTeks($corporate_id) || $adaTeks($corporate_en)],
        ['environment', 'Environment', $adaTeks($environment_id) || $adaTeks($environment_en)],
        ['spotlight', 'Spotlight', $adaTeks($spotlight_id) || $adaTeks($spotlight_en)],
        ['lokasi', 'Titik lokasi', $adaTitik],
    ];
    $narasi = [
        'overview' => ['Overview', 'Gambaran umum PLTU: lokasi, kapasitas, dan riwayat pembangunannya.'],
        'corporate' => ['Corporate', 'Perusahaan pemilik, pengelola, dan pendanaannya.'],
        'environment' => ['Environment', 'Dampak lingkungan dan sosial di sekitar PLTU.'],
        'spotlight' => ['Spotlight', 'Sorotan khusus: kasus, temuan, atau catatan penting.'],
    ];

    // Isian tab Profil per kelompok: [properti, label, jenis, opsi]
    $kelompok = [
        ['Identitas dan teknis', 'Data dasar pembangkit.', [
            ['nama_pltu', 'Nama PLTU', 'teks', ['wajib' => true, 'lebar' => true]],
            ['jenis_pltu', 'Jenis PLTU', 'pilih', ['opsi' => ['' => 'Belum ditentukan', 'captive' => 'Captive', 'non captive' => 'Non captive']]],
            ['status', 'Status', 'teks', ['contoh' => 'mis. Beroperasi']],
            ['unit', 'Unit', 'teks', ['contoh' => 'mis. 2 x 315 MW']],
            ['kapasitas', 'Kapasitas (MW)', 'teks', ['contoh' => 'mis. 660', 'petunjuk' => 'Dijumlahkan di ringkasan halaman Check PLTU.']],
            ['teknologi_pembangkit', 'Teknologi pembangkit', 'teks', []],
            ['combustion_technology', 'Combustion technology', 'teks', []],
            ['konsumsi_batubara_tahun', 'Konsumsi batu bara / tahun', 'teks', []],
            ['tahun_pembangunan', 'Tahun pembangunan', 'tahun', []],
            ['beroperasi', 'Mulai beroperasi', 'tahun', []],
            ['berakhir', 'Tahun berakhir', 'tahun', []],
            ['plant_age_years', 'Umur pembangkit (tahun)', 'angka', []],
        ]],
        ['Investasi dan pinjaman', 'Nilai investasi ikut dijumlahkan di ringkasan halaman Check PLTU.', [
            ['mata_uang_nilai_investasi', 'Mata uang investasi', 'uang', []],
            ['nilai_investasi', 'Nilai investasi', 'teks', []],
            ['program_pemerintah', 'Program pemerintah', 'teks', ['lebar' => true]],
            ['lembaga_pemberi_pinjaman', 'Lembaga pemberi pinjaman', 'teks', []],
            ['pinjaman', 'Pinjaman', 'teks', []],
            ['mata_uang_nilai_pinjaman', 'Mata uang pinjaman', 'uang', []],
            ['nilai_pinjaman', 'Nilai pinjaman', 'teks', []],
        ]],
        ['Pengelolaan', null, [
            ['pengelolaan_1', 'Pengelolaan 1', 'teks', []],
            ['pengelolaan_2', 'Pengelolaan 2', 'teks', []],
            ['pengelola', 'Pengelola', 'teks', []],
            ['kontraktor_konstruksi', 'Kontraktor konstruksi', 'teks', []],
        ]],
        ['Bahan bakar dan captive', null, [
            ['coal_type', 'Coal type', 'teks', []],
            ['coal_source', 'Coal source', 'teks', []],
            ['alternate_fuel', 'Alternate fuel', 'teks', []],
            ['captive', 'Captive', 'sakelar', ['teks' => 'Listriknya dipakai sendiri oleh industri (captive)']],
            ['captive_industry_use', 'Captive industry use', 'teks', []],
            ['captive_residential_use', 'Captive residential use', 'teks', []],
        ]],
    ];
    $urlDetail = route('cms.data.check-pltu.detail', ['locale' => $lokal, 'id' => $id_pltu]);
@endphp

<div class="mx-auto max-w-6xl py-12" x-data
    @keydown.window.ctrl.s.prevent="$wire.update()" @keydown.window.meta.s.prevent="$wire.update()">

    {{-- Judul dan aksi --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ $urlDetail }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-900">
                <x-cms.ikon nama="kembali" /> Detail PLTU
            </a>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900">Ubah profil PLTU</h1>
            <p class="mt-1 truncate text-sm text-gray-500">{{ trim((string) $nama_pltu) ?: '(tanpa nama)' }}</p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ $urlDetail }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50">Batal</a>
            <button type="button" wire:click="update" wire:loading.attr="disabled" wire:target="update" title="Simpan (Ctrl+S)" data-simpan
                class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 disabled:opacity-60">
                <x-cms.ikon nama="centang" />
                <span wire:loading.remove wire:target="update">Simpan</span>
                <span wire:loading wire:target="update">Menyimpan...</span>
                <kbd class="hidden rounded bg-green-700/60 px-1.5 py-0.5 text-[10px] font-normal text-green-50 xl:inline">Ctrl S</kbd>
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="mt-6 flex gap-3 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200" data-galat>
            <x-cms.ikon nama="peringatan" class="mt-0.5 h-5 w-5 text-red-500" />
            <div>
                <p class="font-medium">Belum tersimpan. Periksa dulu:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach (array_unique($errors->all()) as $pesanGalat)
                        <li>{{ $pesanGalat }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[210px_minmax(0,1fr)]">

        {{-- Bagian form --}}
        <nav class="{{ $kartu }} flex gap-1 overflow-x-auto p-2 lg:sticky lg:top-24 lg:flex-col" aria-label="Bagian form">
            @foreach ($menu as [$kunci, $namaMenu, $terisi])
                @php $aktif = $activeMenu === $kunci; @endphp
                <button type="button" data-menu="{{ $kunci }}"
                    @if ($kunci === 'lokasi') wire:click="setMenuLokasi" @else wire:click="$set('activeMenu', '{{ $kunci }}')" @endif
                    class="flex shrink-0 items-center justify-between gap-3 rounded-lg px-3 py-2 text-left text-sm font-medium transition {{ $aktif ? 'bg-green-50 text-green-800 ring-1 ring-green-200' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    {{ $namaMenu }}
                    @if ($terisi !== null)
                        <span class="h-2 w-2 shrink-0 rounded-full {{ $terisi ? 'bg-green-500' : ($kunci === 'lokasi' ? 'bg-amber-400' : 'bg-gray-300') }}"
                            title="{{ $terisi ? 'Sudah diisi' : 'Belum diisi' }}"></span>
                    @endif
                </button>
            @endforeach
            <p class="hidden px-3 pb-1 pt-2 text-xs leading-relaxed text-gray-400 lg:block">Semua bagian disimpan sekaligus saat menekan Simpan.</p>
        </nav>

        <div class="min-w-0 space-y-6">

            {{-- Profil --}}
            @if ($activeMenu === 'profil')
                @foreach ($kelompok as [$judul, $keterangan, $isian])
                    <section class="{{ $kartu }}">
                        <div class="border-b border-gray-100 px-5 py-3">
                            <h2 class="text-sm font-semibold text-gray-900">{{ $judul }}</h2>
                            @if ($keterangan) <p class="mt-0.5 text-xs text-gray-500">{{ $keterangan }}</p> @endif
                        </div>
                        <div class="grid gap-x-5 gap-y-5 p-5 sm:grid-cols-2">
                            @foreach ($isian as [$properti, $namaIsian, $jenis, $opsi])
                                <div class="{{ !empty($opsi['lebar']) ? 'sm:col-span-2' : '' }}">
                                    @if ($jenis === 'sakelar')
                                        <span class="{{ $label }}">{{ $namaIsian }}</span>
                                        <label class="mt-1.5 flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 px-3 py-2">
                                            <input type="checkbox" wire:model="{{ $properti }}" class="peer sr-only">
                                            <span class="relative h-5 w-9 shrink-0 rounded-full bg-gray-300 transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-4 after:w-4 after:rounded-full after:bg-white after:shadow-sm after:transition-transform peer-checked:bg-green-600 peer-checked:after:translate-x-4"></span>
                                            <span class="text-sm text-gray-700">{{ $opsi['teks'] }}</span>
                                        </label>
                                    @else
                                        <label for="pltu_{{ $properti }}" class="{{ $label }}">
                                            {{ $namaIsian }} @if (!empty($opsi['wajib'])) <span class="text-red-500">*</span> @endif
                                        </label>
                                        @if ($jenis === 'pilih')
                                            <select id="pltu_{{ $properti }}" wire:model="{{ $properti }}" class="{{ $input }} mt-1.5 @error($properti) border-red-400! @enderror">
                                                @foreach ($opsi['opsi'] as $nilai => $teks)
                                                    <option value="{{ $nilai }}">{{ $teks }}</option>
                                                @endforeach
                                            </select>
                                        @elseif ($jenis === 'tahun')
                                            <input id="pltu_{{ $properti }}" type="number" inputmode="numeric" min="1800" max="2200" step="1" placeholder="mis. 2015"
                                                wire:model="{{ $properti }}" class="{{ $input }} mt-1.5 @error($properti) border-red-400! @enderror">
                                        @elseif ($jenis === 'angka')
                                            <input id="pltu_{{ $properti }}" type="number" inputmode="numeric" min="0" step="1"
                                                wire:model="{{ $properti }}" class="{{ $input }} mt-1.5 @error($properti) border-red-400! @enderror">
                                        @elseif ($jenis === 'uang')
                                            <input id="pltu_{{ $properti }}" type="text" list="daftar_mata_uang" placeholder="mis. USD" autocomplete="off"
                                                wire:model="{{ $properti }}" class="{{ $input }} mt-1.5 @error($properti) border-red-400! @enderror">
                                        @else
                                            <input id="pltu_{{ $properti }}" type="text" placeholder="{{ $opsi['contoh'] ?? '' }}" autocomplete="off"
                                                wire:model="{{ $properti }}" class="{{ $input }} mt-1.5 @error($properti) border-red-400! @enderror">
                                        @endif
                                        @if (!empty($opsi['petunjuk'])) <p class="mt-1 text-xs text-gray-400">{{ $opsi['petunjuk'] }}</p> @endif
                                        @error($properti) <p class="{{ $galat }}">{{ $message }}</p> @enderror
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
                <datalist id="daftar_mata_uang"><option value="USD"><option value="IDR"><option value="CNY"><option value="JPY"><option value="EUR"></datalist>

                <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
                    <section class="{{ $kartu }} p-5">
                        <label for="pltu_reference" class="{{ $label }}">Referensi</label>
                        <p class="mt-0.5 text-xs text-gray-400">Sumber data profil ini, satu per baris.</p>
                        <textarea id="pltu_reference" rows="6" wire:model="reference" class="{{ $input }} mt-1.5 resize-y"></textarea>
                        @error('reference') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </section>

                    <section class="{{ $kartu }} p-5">
                        <h2 class="text-sm font-semibold text-gray-900">Gambar</h2>
                        <p class="mt-0.5 text-xs text-gray-500">JPG, PNG, atau WebP, maks. 2 MB.</p>
                        @php
                            $pratinjau = $image && $image->isPreviewable() ? $image->temporaryUrl()
                                : ($oldImage ? (str_starts_with($oldImage, 'http') ? $oldImage : asset('storage/' . $oldImage)) : null);
                        @endphp
                        <input id="pltu_image" type="file" accept="image/*" wire:model="image" class="sr-only">
                        @if ($pratinjau)
                            <div class="mt-4 aspect-video overflow-hidden rounded-lg border border-gray-200 bg-gray-50">
                                <img src="{{ $pratinjau }}" alt="Gambar PLTU" class="h-full w-full object-cover">
                            </div>
                            @if ($image) <p class="mt-2 text-xs text-amber-700">Gambar baru, tersimpan setelah klik Simpan.</p> @endif
                            <label for="pltu_image" class="mt-3 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50">
                                <x-cms.ikon nama="unggah" /> Ganti gambar
                            </label>
                        @else
                            <label for="pltu_image" class="mt-4 flex cursor-pointer flex-col items-center rounded-lg border-2 border-dashed border-gray-200 px-4 py-7 text-center transition hover:border-green-400 hover:bg-green-50/40">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-500"><x-cms.ikon nama="unggah" class="h-5 w-5" /></span>
                                <span class="mt-2 text-sm font-medium text-gray-700">Pilih gambar</span>
                            </label>
                        @endif
                        <p wire:loading wire:target="image" class="mt-2 text-xs text-gray-500">Mengunggah...</p>
                        @error('image') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </section>
                </div>
            @endif

            {{-- Overview, Corporate, Environment, Spotlight --}}
            @foreach ($narasi as $kunci => [$judul, $keterangan])
                @if ($activeMenu === $kunci)
                    <div wire:key="narasi-{{ $kunci }}" class="space-y-6">
                        <div>
                            <h2 class="text-base font-semibold text-gray-900">{{ $judul }}</h2>
                            <p class="mt-0.5 text-sm text-gray-500">{{ $keterangan }} Tampil sebagai tab "{{ $judul }}" di halaman profil PLTU.</p>
                        </div>
                        @foreach (['id' => 'Bahasa Indonesia', 'en' => 'English'] as $kode => $bahasa)
                            <section wire:key="narasi-{{ $kunci }}-{{ $kode }}" class="{{ $kartu }}">
                                <div class="flex items-center gap-2 border-b border-gray-100 px-5 py-3">
                                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-gray-600">{{ $kode }}</span>
                                    <h3 class="text-sm font-semibold text-gray-900">{{ $bahasa }}</h3>
                                    @if ($kode === 'en') <span class="text-xs text-gray-400">Kosongkan untuk memakai versi Indonesia di situs.</span> @endif
                                </div>
                                <div class="p-5">
                                    <x-tinymce id="{{ $kunci }}_{{ $kode }}_editor" model="{{ $kunci }}_{{ $kode }}" />
                                </div>
                            </section>
                        @endforeach
                    </div>
                @endif
            @endforeach

            {{-- Titik lokasi --}}
            @if ($activeMenu === 'lokasi')
                <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_280px]">
                    <section class="{{ $kartu }}">
                        <div class="border-b border-gray-100 px-5 py-3">
                            <h2 class="text-sm font-semibold text-gray-900">Titik lokasi</h2>
                            <p class="mt-0.5 text-xs text-gray-500">
                                <b>1.</b> Cari dan pilih desanya. <b>2.</b> Klik posisi PLTU di dalam batas desa (area biru) pada peta.
                            </p>
                        </div>

                        <div class="relative z-10 p-5 pb-3">
                            <label for="pltu_desa" class="{{ $label }}">Desa</label>
                            <div class="relative mt-1.5">
                                <x-cms.ikon nama="cari" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                                <input id="pltu_desa" type="text" wire:model.live.debounce.400ms="desa" placeholder="Ketik minimal 3 huruf nama desa..." autocomplete="off"
                                    class="{{ $input }} pl-9 pr-24">
                                <span wire:loading wire:target="desa" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">Mencari...</span>
                            </div>

                            @if (!empty($desaResults))
                                <ul class="absolute inset-x-5 z-20 mt-1 max-h-64 overflow-auto rounded-lg border border-gray-200 bg-white py-1 shadow-lg" data-hasil-desa>
                                    @foreach ($desaResults as $i => $d)
                                        <li>
                                            <button type="button" wire:click="pilihDesa({{ $i }})" class="block w-full px-3 py-2 text-left hover:bg-green-50">
                                                <span class="block text-sm font-medium text-gray-900">{{ $d['level_6'] ?? '-' }}</span>
                                                <span class="block text-xs text-gray-500">{{ collect([$d['level_5'], $d['level_4'], $d['level_3'], $d['level_2']])->filter()->implode(' · ') }}</span>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            @elseif (mb_strlen(trim((string) $desa)) >= 3 && trim((string) $desa) !== trim((string) $level_6))
                                <p wire:loading.remove wire:target="desa" class="mt-1.5 text-xs text-gray-500">Tidak ada desa dengan nama itu.</p>
                            @endif
                        </div>

                        {{-- z-0: lapisan peta tidak menimpa menu atas saat halaman digulir --}}
                        <div class="relative z-0 mx-5 mb-5 overflow-hidden rounded-lg border border-gray-200">
                            <x-cms.pltu-map-edit />
                        </div>
                    </section>

                    <section class="{{ $kartu }}" data-ringkas-lokasi>
                        <div class="border-b border-gray-100 px-5 py-3">
                            <h2 class="text-sm font-semibold text-gray-900">Lokasi terpilih</h2>
                        </div>
                        <dl class="px-5 py-2">
                            @foreach (['Pulau' => $level_2, 'Provinsi' => $level_3, 'Kab / Kota' => $level_4, 'Kecamatan' => $level_5, 'Desa' => $level_6] as $namaLevel => $nilai)
                                <div class="flex items-baseline justify-between gap-4 border-b border-gray-50 py-2.5">
                                    <dt class="shrink-0 text-sm text-gray-500">{{ $namaLevel }}</dt>
                                    <dd class="min-w-0 break-words text-right text-sm {{ trim((string) $nilai) !== '' ? 'font-medium text-gray-900' : 'text-gray-300' }}">{{ trim((string) $nilai) !== '' ? $nilai : '–' }}</dd>
                                </div>
                            @endforeach
                            <div class="flex items-baseline justify-between gap-4 py-2.5">
                                <dt class="shrink-0 text-sm text-gray-500">Koordinat</dt>
                                <dd class="text-right text-sm tabular-nums {{ $adaTitik ? 'font-medium text-gray-900' : 'text-gray-300' }}">
                                    {{ $adaTitik ? round((float) $latitude, 6) . ', ' . round((float) $longitude, 6) : '–' }}
                                </dd>
                            </div>
                        </dl>
                        @unless ($adaTitik)
                            <p class="mx-5 mb-5 rounded-lg bg-amber-50 px-3 py-2 text-xs leading-relaxed text-amber-800 ring-1 ring-amber-200">
                                Titik belum dipilih. Profil tetap bisa disimpan, tetapi PLTU ini belum muncul di peta situs.
                            </p>
                        @endunless
                        @error('latitude') <p class="{{ $galat }} mx-5 mb-5">{{ $message }}</p> @enderror
                    </section>
                </div>
            @endif
        </div>
    </div>
</div>
