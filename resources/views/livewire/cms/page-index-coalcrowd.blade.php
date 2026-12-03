@php
    $lokal = app()->getLocale();
    // Kolom English yang kosong memakai versi Indonesia
    $teks = fn ($item, $kolom) => ($lokal === 'en' ? ($item->{$kolom . '_en'} ?? null) : null) ?: ($item->{$kolom . '_id'} ?? '');
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $tab = [
        ['semua', 'Semua', $jumlahSemua],
        ['terbit', 'Terbit', $jumlahTerbit],
        ['draf', 'Draf', $jumlahDraf],
    ];
@endphp

<div class="mx-auto flex min-h-screen max-w-6xl flex-col py-12"
    x-data="{ kabar: '', jeda: null }"
    @kabar.window="kabar = $event.detail.pesan; clearTimeout(jeda); jeda = setTimeout(() => kabar = '', 2800)">

    {{-- Kepala halaman --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-green-700">Background</p>
            <h1 class="mt-1 text-2xl font-semibold text-gray-900">Coal Crowd</h1>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                Kumpulan berita dari media lain. Yang berstatus Terbit tampil di halaman Coal Crowd dan di kolom Berita beranda.
            </p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('background.coal-crowd', ['locale' => $lokal]) }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50">
                Lihat di situs <x-cms.ikon nama="tautan" class="h-3.5 w-3.5 text-gray-400" />
            </a>
            <a href="{{ route('cms.background.coalcrowd.insert', ['locale' => $lokal]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700">
                <x-cms.ikon nama="tambah" /> Tambah berita
            </a>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        {{-- Saringan status dan pencarian --}}
        <div class="flex flex-col gap-3 border-b border-gray-200 bg-gray-50/60 p-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="inline-flex self-start rounded-lg bg-gray-200/70 p-1" role="tablist" aria-label="Saring status">
                @foreach ($tab as [$kunci, $label, $jumlah])
                    @php $aktif = $saring === $kunci; @endphp
                    <button type="button" role="tab" aria-selected="{{ $aktif ? 'true' : 'false' }}" wire:click="saringStatus('{{ $kunci }}')"
                        class="inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium transition {{ $aktif ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                        {{ $label }}
                        <span class="rounded-full px-1.5 text-xs tabular-nums {{ $aktif ? 'bg-green-50 text-green-700' : 'bg-gray-300/60 text-gray-600' }}">{{ $jumlah }}</span>
                    </button>
                @endforeach
            </div>

            <div class="relative sm:w-80">
                <x-cms.ikon nama="cari" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari judul, deskripsi, atau sumber..."
                    class="w-full rounded-lg border border-gray-300 bg-white py-2 pl-9 pr-8 text-sm shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20">
                @if ($search)
                    <button type="button" wire:click="$set('search', '')" aria-label="Hapus pencarian"
                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                        <x-cms.ikon nama="silang" class="h-3.5 w-3.5" />
                    </button>
                @endif
            </div>
        </div>

        {{-- Daftar berita --}}
        <div wire:loading.delay.class="opacity-50" class="transition-opacity">
            @forelse ($coalcrowds as $item)
                @php
                    preg_match('/href="([^"]+)"/', (string) $item->sumber, $tautan);
                    $namaSumber = trim(strip_tags((string) $item->sumber));
                    $urlUbah = route('cms.background.coalcrowd.edit', ['locale' => $lokal, 'id' => $item->id]);
                    $terbit = $item->status === 'Y';
                    $tgl = $item->tanggal ? \Illuminate\Support\Carbon::parse($item->tanggal) : null;
                    $judul = strip_tags($teks($item, 'title')) ?: '(tanpa judul)';
                @endphp
                <div wire:key="coalcrowd-{{ $item->id }}" x-data="{ hapus: false, status: false, ubah: false }"
                    class="flex flex-col gap-3 border-b border-gray-100 p-4 transition-colors last:border-b-0 hover:bg-gray-50/70 sm:flex-row sm:items-start sm:gap-5 sm:p-5">

                    {{-- Tanggal berita --}}
                    <div class="hidden w-14 shrink-0 flex-col items-center rounded-lg border border-gray-200 bg-white py-2 text-center sm:flex {{ $terbit ? '' : 'opacity-60' }}">
                        <span class="text-lg font-semibold leading-none tabular-nums text-gray-900">{{ $tgl ? $tgl->format('d') : '–' }}</span>
                        <span class="mt-1 text-[10px] font-medium uppercase leading-tight tracking-wide text-gray-500">
                            {{ $tgl ? $bulan[$tgl->month] . ' ' . $tgl->year : 'tanpa tgl' }}
                        </span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <a href="{{ $urlUbah }}" @click.prevent="ubah = true" class="font-medium leading-snug hover:text-green-700 {{ $terbit ? 'text-gray-900' : 'text-gray-500' }}">{{ $judul }}</a>
                        <p class="mt-1 line-clamp-2 text-sm leading-relaxed text-gray-500">{{ \Illuminate\Support\Str::limit(trim(strip_tags($teks($item, 'deskripsi'))), 200) ?: 'Belum ada deskripsi.' }}</p>

                        <p class="mt-2.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-gray-500">
                            <span class="sm:hidden">{{ $tgl ? $tgl->format('d/m/Y') : 'tanpa tanggal' }}</span>
                            @if ($namaSumber)
                                <span class="text-gray-300 sm:hidden">·</span>
                                @if (!empty($tautan[1]))
                                    <a href="{{ $tautan[1] }}" target="_blank" rel="noopener" title="Buka berita aslinya"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white py-0.5 pl-0.5 pr-2 font-medium text-gray-700 hover:border-green-600/40 hover:text-green-700">
                                        <span class="flex h-4 w-4 items-center justify-center rounded-full bg-gray-100 text-[9px] font-semibold uppercase text-gray-600">{{ mb_substr($namaSumber, 0, 1) }}</span>
                                        {{ $namaSumber }} <x-cms.ikon nama="tautan" class="h-3 w-3 text-gray-400" />
                                    </a>
                                @else
                                    <span class="rounded-full border border-gray-200 bg-white px-2 py-0.5 font-medium text-gray-700">{{ $namaSumber }}</span>
                                @endif
                            @else
                                <span class="text-gray-400 max-sm:hidden">Sumber belum diisi</span>
                            @endif
                        </p>
                    </div>

                    {{-- Status dan aksi --}}
                    <div class="flex shrink-0 items-center gap-1">
                        <button type="button" role="switch" aria-checked="{{ $terbit ? 'true' : 'false' }}"
                            @click="status = true" wire:loading.attr="disabled" wire:target="ubahStatus({{ $item->id }})"
                            title="{{ $terbit ? 'Klik untuk menarik dari situs' : 'Klik untuk menerbitkan ke situs' }}"
                            class="inline-flex items-center gap-2 rounded-md px-2 py-1.5 text-xs font-medium hover:bg-gray-100 disabled:opacity-60">
                            <span class="relative inline-flex h-5 w-9 shrink-0 rounded-full transition-colors {{ $terbit ? 'bg-green-600' : 'bg-gray-300' }}">
                                <span class="absolute left-0.5 top-0.5 h-4 w-4 rounded-full bg-white shadow-sm transition-transform {{ $terbit ? 'translate-x-4' : '' }}"></span>
                            </span>
                            <span class="w-9 text-left {{ $terbit ? 'text-green-700' : 'text-gray-500' }}">{{ $terbit ? 'Terbit' : 'Draf' }}</span>
                        </button>

                        <span class="mx-1 h-5 w-px bg-gray-200" aria-hidden="true"></span>

                        <a href="{{ $urlUbah }}" @click.prevent="ubah = true" title="Ubah" aria-label="Ubah berita"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-900">
                            <x-cms.ikon nama="pensil" class="h-4 w-4" />
                        </a>
                        <button type="button" @click="hapus = true" title="Hapus" aria-label="Hapus berita"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-400 hover:bg-red-50 hover:text-red-600">
                            <x-cms.ikon nama="hapus" class="h-4 w-4" />
                        </button>
                    </div>

                    {{-- Konfirmasi sebelum menerbitkan atau menarik berita --}}
                    <div x-show="status" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 p-4 backdrop-blur-[2px]">
                        <div @click.outside="status = false" @keydown.escape.window="status = false" role="dialog" aria-modal="true" class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full {{ $terbit ? 'bg-amber-50 text-amber-600' : 'bg-green-50 text-green-600' }}">
                                <x-cms.ikon nama="{{ $terbit ? 'peringatan' : 'centang' }}" class="h-5 w-5" />
                            </div>
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">{{ $terbit ? 'Tarik berita dari situs?' : 'Terbitkan berita ke situs?' }}</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                "{{ $judul }}"
                                {{ $terbit
                                    ? 'tidak akan tampil lagi di halaman Coal Crowd dan beranda. Beritanya tetap tersimpan sebagai draf.'
                                    : 'akan tampil di halaman Coal Crowd dan di kolom Berita beranda.' }}
                            </p>
                            <div class="mt-5 flex justify-end gap-2">
                                <button type="button" @click="status = false" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                                <button type="button" data-yakin-status wire:click="ubahStatus({{ $item->id }})" @click="status = false"
                                    class="rounded-lg px-3 py-1.5 text-sm font-medium text-white {{ $terbit ? 'bg-amber-600 hover:bg-amber-700' : 'bg-green-600 hover:bg-green-700' }}">
                                    {{ $terbit ? 'Ya, tarik' : 'Ya, terbitkan' }}
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Konfirmasi sebelum membuka form ubah --}}
                    <div x-show="ubah" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 p-4 backdrop-blur-[2px]">
                        <div @click.outside="ubah = false" @keydown.escape.window="ubah = false" role="dialog" aria-modal="true" class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                                <x-cms.ikon nama="pensil" class="h-5 w-5" />
                            </div>
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">Ubah berita ini?</h3>
                            <p class="mt-1 text-sm text-gray-500">Anda akan membuka form ubah untuk "{{ $judul }}". Perubahan baru tersimpan setelah menekan Simpan di form itu.</p>
                            <div class="mt-5 flex justify-end gap-2">
                                <button type="button" @click="ubah = false" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                                <a href="{{ $urlUbah }}" class="rounded-lg bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Ya, ubah</a>
                            </div>
                        </div>
                    </div>

                    <div x-show="hapus" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 p-4 backdrop-blur-[2px]">
                        <div @click.outside="hapus = false" @keydown.escape.window="hapus = false" role="dialog" aria-modal="true" class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-50 text-red-600">
                                <x-cms.ikon nama="hapus" class="h-5 w-5" />
                            </div>
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">Hapus berita?</h3>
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
                        @if ($search)
                            Tidak ada berita yang cocok dengan "{{ $search }}"
                        @elseif ($saring === 'draf')
                            Tidak ada draf
                        @elseif ($saring === 'terbit')
                            Belum ada berita yang terbit
                        @else
                            Belum ada berita
                        @endif
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        @if ($search)
                            Coba kata kunci lain atau hapus pencarian.
                        @elseif ($saring === 'draf')
                            Semua berita sudah terbit di situs.
                        @else
                            Klik "Tambah berita" untuk membuat yang pertama.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>

        @if ($total > 0)
            <div class="border-t border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs text-gray-500 sm:px-5">
                Menampilkan <span class="font-medium text-gray-700">{{ $awal }}–{{ $akhir }}</span> dari <span class="font-medium text-gray-700">{{ $total }}</span> berita
            </div>
        @endif
    </div>

    <div class="mt-auto pt-8">
        @include('components.pagination', ['page' => $page, 'lastPage' => $lastPage])
    </div>

    {{-- Kabar singkat setelah menerbitkan, menarik, atau menghapus --}}
    <div x-show="kabar" x-transition.opacity.duration.200ms x-cloak role="status" aria-live="polite"
        class="fixed bottom-6 left-1/2 z-50 flex -translate-x-1/2 items-center gap-2 rounded-full bg-gray-900 px-4 py-2 text-sm font-medium text-white shadow-lg">
        <x-cms.ikon nama="centang" class="h-4 w-4 text-green-400" /> <span x-text="kabar"></span>
    </div>

</div>
