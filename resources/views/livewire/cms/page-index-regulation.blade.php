@php
    $lokal = app()->getLocale();
    // Kolom English yang kosong memakai versi Indonesia
    $teks = fn ($item, $kolom) => ($lokal === 'en' ? ($item->{$kolom . '_en'} ?? null) : null) ?: ($item->{$kolom . '_id'} ?? '');
    $polos = fn ($nilai) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $nilai), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
@endphp

<div class="mx-auto flex min-h-screen max-w-6xl flex-col py-12"
    x-data="{ kabar: '', jeda: null }"
    @kabar.window="kabar = $event.detail.pesan; clearTimeout(jeda); jeda = setTimeout(() => kabar = '', 2800)">

    {{-- Kepala halaman --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-green-700">Background</p>
            <h1 class="mt-1 text-2xl font-semibold text-gray-900">Regulation</h1>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                Daftar peraturan (UU, PP, dan lainnya) beserta sinopsisnya. Semuanya tampil di halaman Regulation situs, yang terakhir ditambahkan paling atas.
            </p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('background.regulation', ['locale' => $lokal]) }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50">
                Lihat di situs <x-cms.ikon nama="tautan" class="h-3.5 w-3.5 text-gray-400" />
            </a>
            <a href="{{ route('cms.background.regulation.insert', ['locale' => $lokal]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700">
                <x-cms.ikon nama="tambah" /> Tambah regulasi
            </a>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        {{-- Jumlah dan pencarian --}}
        <div class="flex flex-col gap-3 border-b border-gray-200 bg-gray-50/60 p-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="px-2 text-sm text-gray-600">
                <span class="font-semibold text-gray-900">{{ $jumlahSemua }}</span> regulasi
            </p>

            <div class="relative sm:w-80">
                <x-cms.ikon nama="cari" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau sinopsis..."
                    class="w-full rounded-lg border border-gray-300 bg-white py-2 pl-9 pr-8 text-sm shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20">
                @if ($search)
                    <button type="button" wire:click="$set('search', '')" aria-label="Hapus pencarian"
                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                        <x-cms.ikon nama="silang" class="h-3.5 w-3.5" />
                    </button>
                @endif
            </div>
        </div>

        {{-- Daftar regulasi --}}
        <div wire:loading.delay.class="opacity-50" class="transition-opacity">
            @forelse ($regulations as $item)
                @php
                    $judul = $polos($teks($item, 'title')) ?: '(tanpa nama)';
                    $sinopsis = \Illuminate\Support\Str::limit($polos($teks($item, 'deskripsi')), 220);
                    $urlUbah = route('cms.background.regulation.edit', ['locale' => $lokal, 'id' => $item->id]);
                    // "PP 1/2017 Tentang ..." -> jenis PP, nomor 1/2017, untuk kotak penanda di kiri
                    $cocok = preg_match('/^\s*(UU|PP|Perppu|Perpres|Keppres|Inpres|Permen(?:\s+[A-Z]{2,6})?|Kepmen(?:\s+[A-Z]{2,6})?|Perda)\s*(?:No(?:mor)?\.?\s*)?(\d+[A-Z]?)\s*\/\s*(\d{4})/iu', $judul, $bagian);
                @endphp
                <div wire:key="regulasi-{{ $item->id }}" x-data="{ hapus: false, ubah: false }"
                    class="flex flex-col gap-3 border-b border-gray-100 p-4 transition-colors last:border-b-0 hover:bg-gray-50/70 sm:flex-row sm:items-start sm:gap-5 sm:p-5">

                    {{-- Jenis dan nomor regulasi --}}
                    <div class="hidden w-16 shrink-0 flex-col items-center rounded-lg border border-gray-200 bg-white py-2 text-center sm:flex">
                        @if ($cocok)
                            <span class="{{ mb_strlen($bagian[1]) > 7 ? 'text-[11px] leading-tight' : 'text-sm leading-none' }} px-1 font-semibold uppercase text-green-700">{{ $bagian[1] }}</span>
                            <span class="mt-1.5 text-[11px] font-medium leading-tight tabular-nums text-gray-600">{{ $bagian[2] }}/{{ $bagian[3] }}</span>
                        @else
                            <x-cms.ikon nama="teks" class="my-1.5 h-5 w-5 text-gray-400" />
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <a href="{{ $urlUbah }}" @click.prevent="ubah = true" class="font-medium leading-snug text-gray-900 hover:text-green-700">{{ $judul }}</a>
                        <p class="mt-1 line-clamp-2 text-sm leading-relaxed {{ $sinopsis ? 'text-gray-500' : 'text-gray-400' }}">{{ $sinopsis ?: 'Belum ada sinopsis.' }}</p>
                    </div>

                    {{-- Aksi --}}
                    <div class="flex shrink-0 items-center gap-1">
                        <a href="{{ $urlUbah }}" @click.prevent="ubah = true" title="Ubah" aria-label="Ubah regulasi"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-900">
                            <x-cms.ikon nama="pensil" class="h-4 w-4" />
                        </a>
                        <button type="button" @click="hapus = true" title="Hapus" aria-label="Hapus regulasi"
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
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">Ubah regulasi ini?</h3>
                            <p class="mt-1 text-sm text-gray-500">Anda akan membuka form ubah untuk "{{ $judul }}". Perubahan baru tersimpan setelah menekan Simpan di form itu.</p>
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
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">Hapus regulasi?</h3>
                            <p class="mt-1 text-sm text-gray-500">"{{ $judul }}" akan dihapus permanen dan tidak bisa dikembalikan.</p>
                            <div class="mt-5 flex justify-end gap-2">
                                <button type="button" @click="hapus = false" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                                <button type="button" wire:click="delete({{ $item->id }})" @click="hapus = false" class="rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Ya, hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                        <x-cms.ikon nama="{{ $search ? 'cari' : 'teks' }}" class="h-5 w-5" />
                    </div>
                    <p class="mt-3 text-sm font-medium text-gray-900">
                        {{ $search ? 'Tidak ada regulasi yang cocok dengan "' . $search . '"' : 'Belum ada regulasi' }}
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $search ? 'Coba kata kunci lain atau hapus pencarian.' : 'Klik "Tambah regulasi" untuk membuat yang pertama.' }}
                    </p>
                </div>
            @endforelse
        </div>

        @if ($total > 0)
            <div class="border-t border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs text-gray-500 sm:px-5">
                Menampilkan <span class="font-medium text-gray-700">{{ $awal }}–{{ $akhir }}</span> dari <span class="font-medium text-gray-700">{{ $total }}</span> regulasi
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
