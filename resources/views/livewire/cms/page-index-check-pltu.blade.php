@php
    $lokal = app()->getLocale();
    $tab = [
        ['semua', 'Semua', $jumlahSemua],
        ['belum', 'Belum lengkap', $jumlahBelum],
        ['lengkap', 'Lengkap', $jumlahLengkap],
    ];
    $adaSaringan = $jenisPltu !== '' || trim($search) !== '' || $saring !== 'semua';
@endphp

<div class="mx-auto flex min-h-screen max-w-6xl flex-col py-12"
    x-data="{ kabar: '', jeda: null }"
    @kabar.window="kabar = $event.detail.pesan; clearTimeout(jeda); jeda = setTimeout(() => kabar = '', 2800)">

    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800 ring-1 ring-green-200"
            x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)" x-transition.opacity>
            <x-cms.ikon nama="centang" class="h-5 w-5 text-green-600" /> {{ session('success') }}
        </div>
    @endif

    {{-- Kepala halaman --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-green-700">Data</p>
            <h1 class="mt-1 text-2xl font-semibold text-gray-900">Check PLTU</h1>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                Profil tiap PLTU yang tampil di halaman Check PLTU. Koordinat menentukan titiknya di peta;
                kapasitas dan provinsi ikut dihitung di ringkasan halaman itu.
            </p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('data.check-pltu.index', ['locale' => $lokal]) }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50">
                Lihat di situs <x-cms.ikon nama="tautan" class="h-3.5 w-3.5 text-gray-400" />
            </a>
            <a href="{{ route('cms.data.check-pltu.insert', ['locale' => $lokal]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700">
                <x-cms.ikon nama="tambah" /> Tambah profil PLTU
            </a>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        {{-- Saringan kelengkapan, jenis, dan pencarian --}}
        <div class="flex flex-col gap-3 border-b border-gray-200 bg-gray-50/60 p-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="inline-flex self-start rounded-lg bg-gray-200/70 p-1" role="tablist" aria-label="Saring kelengkapan data">
                @foreach ($tab as [$kunci, $label, $jumlah])
                    @php $aktif = $saring === $kunci; @endphp
                    <button type="button" role="tab" aria-selected="{{ $aktif ? 'true' : 'false' }}" wire:click="saringKelengkapan('{{ $kunci }}')"
                        class="inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium transition {{ $aktif ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        {{ $label }}
                        <span class="rounded-full px-1.5 text-xs tabular-nums {{ $aktif ? ($kunci === 'belum' ? 'bg-amber-50 text-amber-700' : 'bg-green-50 text-green-700') : 'bg-gray-300/60 text-gray-600' }}">{{ $jumlah }}</span>
                    </button>
                @endforeach
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <select wire:model.live="jenisPltu" aria-label="Saring jenis PLTU"
                    class="rounded-lg border border-gray-300 bg-white py-2 pl-3 pr-8 text-sm text-gray-700 shadow-xs focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20">
                    <option value="">Semua jenis</option>
                    <option value="captive">Captive</option>
                    <option value="non captive">Non captive</option>
                </select>

                <div class="relative sm:w-72">
                    <x-cms.ikon nama="cari" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama, provinsi, atau kabupaten..." aria-label="Cari PLTU"
                        class="w-full rounded-lg border border-gray-300 bg-white py-2 pl-9 pr-8 text-sm shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20">
                    @if ($search)
                        <button type="button" wire:click="$set('search', '')" aria-label="Hapus pencarian"
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                            <x-cms.ikon nama="silang" class="h-3.5 w-3.5" />
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Daftar PLTU --}}
        <div wire:loading.delay.class="opacity-50" class="transition-opacity">
            @forelse ($profilPltu as $row)
                @php
                    $nama = trim((string) $row->nama_pltu) ?: '(tanpa nama)';
                    $urlDetail = route('cms.data.check-pltu.detail', ['locale' => $lokal, 'id' => $row->id]);
                    $urlUbah = route('cms.data.check-pltu.edit', ['locale' => $lokal, 'id' => $row->id]);
                    $urlPublik = route('data.profil-pltu.index', ['locale' => $lokal, 'id' => $row->id]);
                    $lokasi = collect([$row->level_6, $row->level_4, $row->level_3])->map(fn ($v) => trim((string) $v))->filter()->implode(', ');
                    $kapasitas = trim((string) $row->kapasitas);
                    // Yang belum diisi dari tiga data yang dipakai situs
                    $kurang = array_keys(array_filter([
                        'koordinat' => $row->latitude === null || $row->longitude === null,
                        'kapasitas' => $kapasitas === '',
                        'provinsi' => trim((string) $row->level_3) === '',
                    ]));
                @endphp
                <div wire:key="pltu-{{ $row->id }}" x-data="{ hapus: false, ubah: false }" data-pltu="{{ $row->id }}"
                    class="flex flex-col gap-3 border-b border-gray-100 p-4 transition-colors last:border-b-0 hover:bg-gray-50/70 sm:flex-row sm:items-center sm:gap-5 sm:p-5">

                    <a href="{{ $urlDetail }}" class="hidden h-14 w-20 shrink-0 overflow-hidden rounded-md bg-gray-100 sm:block" tabindex="-1" aria-hidden="true">
                        @if ($row->image)
                            <img src="{{ str_starts_with($row->image, 'http') ? $row->image : asset('storage/' . $row->image) }}" alt="" loading="lazy" class="h-full w-full object-cover">
                        @else
                            <span class="flex h-full w-full items-center justify-center text-gray-300"><x-cms.ikon nama="grafik" class="h-5 w-5" /></span>
                        @endif
                    </a>

                    <div class="min-w-0 flex-1">
                        <a href="{{ $urlDetail }}" class="font-medium leading-snug text-gray-900 hover:text-green-700">{{ $nama }}</a>
                        <p class="mt-0.5 truncate text-sm {{ $lokasi ? 'text-gray-500' : 'text-gray-400' }}">
                            {{ $lokasi ?: 'Lokasi belum diisi' }}@if ($lokasi && $row->level_2) <span class="text-gray-300">·</span> {{ $row->level_2 }}@endif
                        </p>

                        <p class="mt-2 flex flex-wrap items-center gap-x-1.5 gap-y-1 text-xs">
                            @if ($row->jenis_pltu) <span class="rounded-full bg-blue-50 px-2 py-0.5 font-medium text-blue-700">{{ ucfirst($row->jenis_pltu) }}</span> @endif
                            @if ($row->status) <span class="rounded-full bg-gray-100 px-2 py-0.5 font-medium text-gray-600">{{ $row->status }}</span> @endif
                            @if ($kapasitas !== '') <span class="rounded-full bg-gray-100 px-2 py-0.5 font-medium text-gray-600">{{ $kapasitas }}{{ is_numeric(str_replace([',', '.'], '', $kapasitas)) ? ' MW' : '' }}</span> @endif
                            @if ($kurang)
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 font-medium text-amber-700" title="Data ini dipakai peta dan ringkasan halaman Check PLTU">
                                    <x-cms.ikon nama="peringatan" class="h-3 w-3" /> Belum ada: {{ implode(', ', $kurang) }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 font-medium text-green-700">
                                    <x-cms.ikon nama="centang" class="h-3 w-3" /> Lengkap
                                </span>
                            @endif
                        </p>
                    </div>

                    {{-- Aksi --}}
                    <div class="flex shrink-0 items-center gap-1">
                        <a href="{{ $urlPublik }}" target="_blank" rel="noopener" title="Lihat profil di situs" aria-label="Lihat profil di situs"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-900">
                            <x-cms.ikon nama="tautan" class="h-4 w-4" />
                        </a>
                        <a href="{{ $urlUbah }}" @click.prevent="ubah = true" title="Ubah" aria-label="Ubah profil PLTU"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-900">
                            <x-cms.ikon nama="pensil" class="h-4 w-4" />
                        </a>
                        <button type="button" @click="hapus = true" title="Hapus" aria-label="Hapus profil PLTU"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-400 hover:bg-red-50 hover:text-red-600">
                            <x-cms.ikon nama="hapus" class="h-4 w-4" />
                        </button>
                    </div>

                    {{-- Konfirmasi sebelum membuka form ubah --}}
                    <div x-show="ubah" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 p-4 backdrop-blur-[2px]">
                        <div @click.outside="ubah = false" @keydown.escape.window="ubah = false" role="dialog" aria-modal="true" class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                                <x-cms.ikon nama="pensil" class="h-5 w-5" />
                            </div>
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">Ubah profil PLTU ini?</h3>
                            <p class="mt-1 text-sm text-gray-500">Anda akan membuka form ubah untuk "{{ $nama }}". Perubahan baru tersimpan setelah menekan Simpan di form itu.</p>
                            <div class="mt-5 flex justify-end gap-2">
                                <button type="button" @click="ubah = false" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                                <a href="{{ $urlUbah }}" class="rounded-lg bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Ya, ubah</a>
                            </div>
                        </div>
                    </div>

                    {{-- Konfirmasi hapus --}}
                    <div x-show="hapus" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 p-4 backdrop-blur-[2px]">
                        <div @click.outside="hapus = false" @keydown.escape.window="hapus = false" role="dialog" aria-modal="true" class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-50 text-red-600">
                                <x-cms.ikon nama="hapus" class="h-5 w-5" />
                            </div>
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">Hapus profil PLTU?</h3>
                            <p class="mt-1 text-sm text-gray-500">"{{ $nama }}" beserta seluruh isi profilnya akan dihapus permanen dan tidak bisa dikembalikan.</p>
                            <div class="mt-5 flex justify-end gap-2">
                                <button type="button" @click="hapus = false" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                                <button type="button" wire:click="delete({{ $row->id }})" @click="hapus = false" class="rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Ya, hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                        <x-cms.ikon nama="{{ $adaSaringan ? 'cari' : 'grafik' }}" class="h-5 w-5" />
                    </div>
                    <p class="mt-3 text-sm font-medium text-gray-900">
                        @if (!$adaSaringan)
                            Belum ada profil PLTU
                        @elseif ($saring === 'lengkap' && $jenisPltu === '' && trim($search) === '')
                            Belum ada profil yang lengkap
                        @else
                            Tidak ada PLTU yang cocok dengan pencarian atau saringan
                        @endif
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        @if (!$adaSaringan)
                            Klik "Tambah profil PLTU" untuk membuat yang pertama.
                        @elseif ($saring === 'lengkap' && $jenisPltu === '' && trim($search) === '')
                            Profil disebut lengkap kalau koordinat, kapasitas, dan provinsinya sudah diisi.
                        @else
                            Coba kata kunci lain, atau ubah saringan jenis dan kelengkapannya.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>

        @if ($total > 0)
            <div class="border-t border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs text-gray-500 sm:px-5">
                Menampilkan <span class="font-medium text-gray-700">{{ $awal }}–{{ $akhir }}</span> dari <span class="font-medium text-gray-700">{{ $total }}</span> PLTU
            </div>
        @endif
    </div>

    <div class="mt-auto pt-8">
        @include('components.pagination', ['page' => $page, 'lastPage' => $lastPage])
    </div>

    {{-- Kabar singkat setelah menghapus --}}
    <div x-show="kabar" x-transition.opacity.duration.200ms x-cloak role="status" aria-live="polite"
        class="fixed bottom-6 left-1/2 z-50 flex -translate-x-1/2 items-center gap-2 rounded-full bg-gray-900 px-4 py-2 text-sm font-medium text-white shadow-lg">
        <x-cms.ikon nama="centang" class="h-4 w-4 text-green-400" /> <span x-text="kabar"></span>
    </div>

</div>
