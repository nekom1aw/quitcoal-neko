@php
    $lokal = app()->getLocale();
    $kartu = 'rounded-xl border border-gray-200 bg-white shadow-sm';
    $isi = fn ($v) => trim((string) $v) !== '';
    $uang = fn ($mata, $nilai) => trim(trim((string) $mata) . ' ' . trim((string) $nilai));
    $nama = trim((string) $pltu->nama_pltu) ?: '(tanpa nama)';
    $kapasitas = trim((string) $pltu->kapasitas);
    $adaKoordinat = $pltu->latitude !== null && $pltu->longitude !== null;

    // Data yang dipakai situs (peta dan ringkasan halaman Check PLTU)
    $kurang = array_keys(array_filter([
        'koordinat' => !$adaKoordinat,
        'kapasitas' => $kapasitas === '',
        'provinsi' => !$isi($pltu->level_3),
    ]));

    // Kelompok data: [judul, [label => nilai]]
    $kelompok = [
        ['Identitas dan teknis', [
            'Jenis PLTU' => $pltu->jenis_pltu ? ucwords($pltu->jenis_pltu) : null,
            'Status' => $pltu->status,
            'Unit' => $pltu->unit,
            'Kapasitas' => $kapasitas,
            'Teknologi pembangkit' => $pltu->teknologi_pembangkit,
            'Combustion technology' => $pltu->combustion_technology,
            'Konsumsi batu bara / tahun' => $pltu->konsumsi_batubara_tahun,
            'Tahun pembangunan' => $pltu->tahun_pembangunan,
            'Mulai beroperasi' => $pltu->beroperasi,
            'Tahun berakhir' => $pltu->berakhir,
            'Umur pembangkit (tahun)' => $pltu->plant_age_years,
        ]],
        ['Investasi dan pinjaman', [
            'Nilai investasi' => $uang($pltu->mata_uang_nilai_investasi, $pltu->nilai_investasi),
            'Program pemerintah' => $pltu->program_pemerintah,
            'Lembaga pemberi pinjaman' => $pltu->lembaga_pemberi_pinjaman,
            'Pinjaman' => $pltu->pinjaman,
            'Nilai pinjaman' => $uang($pltu->mata_uang_nilai_pinjaman, $pltu->nilai_pinjaman),
        ]],
        ['Pengelolaan', [
            'Pengelolaan 1' => $pltu->pengelolaan_1,
            'Pengelolaan 2' => $pltu->pengelolaan_2,
            'Pengelola' => $pltu->pengelola,
            'Kontraktor konstruksi' => $pltu->kontraktor_konstruksi,
        ]],
        ['Bahan bakar dan captive', [
            'Coal type' => $pltu->coal_type,
            'Coal source' => $pltu->coal_source,
            'Alternate fuel' => $pltu->alternate_fuel,
            'Captive' => $pltu->captive,
            'Captive industry use' => $pltu->captive_industry_use,
            'Captive residential use' => $pltu->captive_residential_use,
        ]],
    ];
    $lokasi = [
        'Pulau' => $pltu->level_2,
        'Provinsi' => $pltu->level_3,
        'Kota / Kabupaten' => $pltu->level_4,
        'Kecamatan' => $pltu->level_5,
        'Desa' => $pltu->level_6,
    ];
    $narasi = ['overview' => 'Overview', 'corporate' => 'Corporate', 'environment' => 'Environment', 'spotlight' => 'Spotlight'];
    $adaTeks = fn ($html) => trim(strip_tags((string) $html, '<img><iframe>')) !== '';
@endphp

<div class="mx-auto max-w-6xl py-12" x-data="{ hanyaTerisi: false }">

    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800 ring-1 ring-green-200" data-berhasil
            x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)" x-transition.opacity>
            <x-cms.ikon nama="centang" class="h-5 w-5 text-green-600" /> {{ session('success') }}
        </div>
    @endif

    {{-- Kepala halaman --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('cms.data.check-pltu.index', ['locale' => $lokal]) }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-900">
                <x-cms.ikon nama="kembali" /> Check PLTU
            </a>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900">{{ $nama }}</h1>
            <p class="mt-2 flex flex-wrap items-center gap-1.5 text-xs">
                @if ($pltu->jenis_pltu) <span class="rounded-full bg-blue-50 px-2 py-0.5 font-medium text-blue-700">{{ ucfirst($pltu->jenis_pltu) }}</span> @endif
                @if ($isi($pltu->status)) <span class="rounded-full bg-gray-100 px-2 py-0.5 font-medium text-gray-600">{{ $pltu->status }}</span> @endif
                @if ($kapasitas !== '') <span class="rounded-full bg-gray-100 px-2 py-0.5 font-medium text-gray-600">{{ $kapasitas }}{{ is_numeric(str_replace([',', '.'], '', $kapasitas)) ? ' MW' : '' }}</span> @endif
                @if ($kurang)
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 font-medium text-amber-700" title="Data ini dipakai peta dan ringkasan halaman Check PLTU">
                        <x-cms.ikon nama="peringatan" class="h-3 w-3" /> Belum ada: {{ implode(', ', $kurang) }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 font-medium text-green-700"><x-cms.ikon nama="centang" class="h-3 w-3" /> Lengkap</span>
                @endif
                <span class="text-gray-400">ID {{ $pltu->id }}</span>
            </p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('data.profil-pltu.index', ['locale' => $lokal, 'id' => $pltu->id]) }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50">
                Lihat di situs <x-cms.ikon nama="tautan" class="h-3.5 w-3.5 text-gray-400" />
            </a>
            <a href="{{ route('cms.data.check-pltu.edit', ['locale' => $lokal, 'id' => $pltu->id]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700">
                <x-cms.ikon nama="pensil" /> Ubah profil
            </a>
        </div>
    </div>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">

        {{-- Data --}}
        <div class="space-y-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Data PLTU</h2>
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" x-model="hanyaTerisi" class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-600/30">
                    Hanya yang sudah diisi
                </label>
            </div>

            @foreach ($kelompok as [$judul, $baris])
                @php $terisi = collect($baris)->filter($isi)->count(); @endphp
                <section class="{{ $kartu }}" data-kelompok x-show="!hanyaTerisi || {{ $terisi }} > 0">
                    <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-3">
                        <h3 class="text-sm font-semibold text-gray-900">{{ $judul }}</h3>
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium tabular-nums {{ $terisi === count($baris) ? 'bg-green-50 text-green-700' : ($terisi ? 'bg-gray-100 text-gray-600' : 'bg-amber-50 text-amber-700') }}">{{ $terisi }}/{{ count($baris) }} terisi</span>
                    </div>
                    <dl class="grid gap-x-8 px-5 py-2 sm:grid-cols-2">
                        @foreach ($baris as $label => $nilai)
                            <div class="flex items-baseline justify-between gap-4 border-b border-gray-50 py-2.5" @if (!$isi($nilai)) x-show="!hanyaTerisi" @endif>
                                <dt class="shrink-0 text-sm text-gray-500">{{ $label }}</dt>
                                <dd class="min-w-0 break-words text-right text-sm {{ $isi($nilai) ? 'font-medium text-gray-900' : 'text-gray-300' }}">{{ $isi($nilai) ? $nilai : '–' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endforeach

            @if (collect($kelompok)->sum(fn ($k) => collect($k[1])->filter($isi)->count()) === 0)
                <p x-show="hanyaTerisi" x-cloak class="{{ $kartu }} px-5 py-8 text-center text-sm text-gray-500" data-kosong>
                    Belum ada data teknis yang diisi untuk PLTU ini. Klik <b>Ubah profil</b> untuk mengisinya.
                </p>
            @endif

            @if ($isi($pltu->reference))
                <section class="{{ $kartu }} p-5">
                    <h3 class="text-sm font-semibold text-gray-900">Referensi</h3>
                    <p class="mt-2 whitespace-pre-line break-words text-sm leading-relaxed text-gray-700">{{ $pltu->reference }}</p>
                </section>
            @endif

            {{-- Narasi profil --}}
            <section class="{{ $kartu }}" x-data="{ tab: 'overview', bahasa: 'id' }" data-narasi>
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-3">
                    <div class="inline-flex flex-wrap rounded-lg bg-gray-100 p-1">
                        @foreach ($narasi as $kunci => $label)
                            @php $ada = $adaTeks($pltu->{$kunci . '_id'}) || $adaTeks($pltu->{$kunci . '_en'}); @endphp
                            <button type="button" @click="tab = '{{ $kunci }}'"
                                class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium transition"
                                :class="tab === '{{ $kunci }}' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-800'">
                                {{ $label }}
                                <span class="h-1.5 w-1.5 rounded-full {{ $ada ? 'bg-green-500' : 'bg-gray-300' }}" title="{{ $ada ? 'Sudah diisi' : 'Belum diisi' }}"></span>
                            </button>
                        @endforeach
                    </div>
                    <div class="inline-flex rounded-lg bg-gray-100 p-1 text-xs font-semibold">
                        @foreach (['id' => 'ID', 'en' => 'EN'] as $kode => $teks)
                            <button type="button" @click="bahasa = '{{ $kode }}'" class="rounded-md px-2.5 py-1 transition"
                                :class="bahasa === '{{ $kode }}' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-800'">{{ $teks }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="p-5">
                    @foreach ($narasi as $kunci => $label)
                        @foreach (['id', 'en'] as $kode)
                            @php $html = $pltu->{$kunci . '_' . $kode}; @endphp
                            <div x-show="tab === '{{ $kunci }}' && bahasa === '{{ $kode }}'" @if (!($kunci === 'overview' && $kode === 'id')) x-cloak @endif>
                                @if ($adaTeks($html))
                                    <div class="prose prose-sm max-w-none prose-img:rounded-lg">{!! $html !!}</div>
                                @else
                                    <p class="py-6 text-center text-sm text-gray-400">
                                        {{ $label }} versi {{ $kode === 'id' ? 'Indonesia' : 'English' }} belum diisi.
                                        @if ($kode === 'en' && $adaTeks($pltu->{$kunci . '_id'})) Di situs, halaman English memakai versi Indonesia. @endif
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Samping: gambar dan lokasi --}}
        <div class="space-y-6">
            <section class="{{ $kartu }} overflow-hidden">
                @if ($isi($pltu->image))
                    <img src="{{ str_starts_with($pltu->image, 'http') ? $pltu->image : asset('storage/' . $pltu->image) }}" alt="{{ $nama }}" class="aspect-video w-full object-cover">
                @else
                    <div class="flex aspect-video w-full flex-col items-center justify-center gap-2 bg-gray-50 text-gray-400">
                        <x-cms.ikon nama="grafik" class="h-7 w-7" />
                        <span class="text-xs">Belum ada gambar</span>
                    </div>
                @endif
            </section>

            <section class="{{ $kartu }}" data-lokasi>
                <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-3">
                    <h3 class="text-sm font-semibold text-gray-900">Lokasi</h3>
                    @if ($adaKoordinat)
                        <a href="https://www.openstreetmap.org/?mlat={{ $pltu->latitude }}&mlon={{ $pltu->longitude }}#map=14/{{ $pltu->latitude }}/{{ $pltu->longitude }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1 text-xs font-medium text-green-700 hover:underline">Buka peta <x-cms.ikon nama="tautan" class="h-3 w-3" /></a>
                    @endif
                </div>

                @if ($adaKoordinat)
                    {{-- Peta kecil: titik PLTU di atas OpenStreetMap --}}
                    <div wire:ignore class="relative z-0 h-56 w-full" data-peta
                        x-data x-init="
                            const peta = L.map($el, { scrollWheelZoom: false, attributionControl: true }).setView([{{ (float) $pltu->latitude }}, {{ (float) $pltu->longitude }}], 11);
                            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(peta);
                            L.circleMarker([{{ (float) $pltu->latitude }}, {{ (float) $pltu->longitude }}], { radius: 8, color: '#ffffff', weight: 2, fillColor: '#16a34a', fillOpacity: 1 }).addTo(peta);
                            setTimeout(() => peta.invalidateSize(), 200);
                        "></div>
                @else
                    <div class="m-5 mb-0 flex items-start gap-3 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200">
                        <x-cms.ikon nama="peringatan" class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" />
                        <p>Koordinat belum diisi, jadi PLTU ini belum muncul di peta situs. Isi lewat <b>Ubah profil</b>.</p>
                    </div>
                @endif

                <dl class="px-5 py-2">
                    @foreach ($lokasi as $label => $nilai)
                        <div class="flex items-baseline justify-between gap-4 border-b border-gray-50 py-2.5 last:border-b-0">
                            <dt class="shrink-0 text-sm text-gray-500">{{ $label }}</dt>
                            <dd class="min-w-0 break-words text-right text-sm {{ $isi($nilai) ? 'font-medium text-gray-900' : 'text-gray-300' }}">{{ $isi($nilai) ? $nilai : '–' }}</dd>
                        </div>
                    @endforeach
                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-sm text-gray-500">Koordinat</dt>
                        <dd class="text-right text-sm tabular-nums {{ $adaKoordinat ? 'font-medium text-gray-900' : 'text-gray-300' }}">{{ $adaKoordinat ? rtrim(rtrim((string) $pltu->latitude, '0'), '.') . ', ' . rtrim(rtrim((string) $pltu->longitude, '0'), '.') : '–' }}</dd>
                    </div>
                </dl>
            </section>
        </div>
    </div>
</div>
