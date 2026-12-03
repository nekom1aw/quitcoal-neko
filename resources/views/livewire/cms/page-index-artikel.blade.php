<div class="mx-auto flex min-h-screen max-w-6xl flex-col py-12">

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Artikel</h1>
            <p class="mt-1 text-sm text-gray-500">Tulisan seperti Rekomendasi, Data, dan Webinar. Tiga artikel bertanda "Beranda" tampil sebagai sorotan di halaman depan.</p>
        </div>
        <a href="{{ route('cms.artikel.insert', ['locale' => app()->getLocale()]) }}"
            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700">
            <x-cms.ikon nama="tambah" /> Tulis artikel
        </a>
    </div>

    <div class="relative mt-6">
        <x-cms.ikon nama="cari" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari judul atau kategori..."
            class="w-full rounded-lg border border-gray-300 bg-white py-2 pl-9 pr-3 text-sm shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20">
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        @forelse ($daftar as $item)
            <div wire:key="artikel-{{ $item->id }}" class="flex items-center gap-4 border-b border-gray-100 p-4 last:border-b-0" x-data="{ hapus: false }">
                <div class="h-16 w-24 shrink-0 overflow-hidden rounded-md bg-gray-100">
                    @if ($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="" class="h-full w-full object-cover" loading="lazy">
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <a href="{{ route('cms.artikel.edit', ['locale' => app()->getLocale(), 'id' => $item->id]) }}" class="block truncate font-medium text-gray-900 hover:text-green-700">{{ $item->judul_id }}</a>
                    <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-gray-500">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 font-medium {{ $item->terbit ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $item->terbit ? 'bg-blue-500' : 'bg-gray-400' }}"></span>{{ $item->terbit ? 'Terbit' : 'Draf' }}
                        </span>
                        @if ($item->beranda)
                            <span class="rounded-full bg-green-50 px-2 py-0.5 font-medium text-green-700">Beranda</span>
                        @endif
                        @if ($item->kategori) <span>{{ $item->kategori }}</span> <span class="text-gray-300">·</span> @endif
                        <span>{{ $item->tanggal ? \Illuminate\Support\Carbon::parse($item->tanggal)->format('d/m/Y') : 'tanpa tanggal' }}</span>
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-1">
                    <a href="{{ route('cms.artikel.edit', ['locale' => app()->getLocale(), 'id' => $item->id]) }}"
                        class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900"><x-cms.ikon nama="pensil" class="h-3.5 w-3.5" /> Ubah</a>
                    @if ($item->terbit)
                        <a href="{{ route('artikel.detail', ['locale' => app()->getLocale(), 'slug' => $item->slug]) }}" target="_blank"
                            class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900"><x-cms.ikon nama="tautan" class="h-3.5 w-3.5" /> Lihat</a>
                    @endif
                    <button type="button" @click="hapus = true"
                        class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"><x-cms.ikon nama="hapus" class="h-3.5 w-3.5" /> Hapus</button>
                </div>

                <div x-show="hapus" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 p-4 backdrop-blur-[2px]">
                    <div @click.outside="hapus = false" @keydown.escape.window="hapus = false" class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">
                        <h3 class="text-sm font-semibold text-gray-900">Hapus artikel?</h3>
                        <p class="mt-1 text-sm text-gray-500">"{{ $item->judul_id }}" akan dihapus permanen.</p>
                        <div class="mt-5 flex justify-end gap-2">
                            <button type="button" @click="hapus = false" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                            <button type="button" wire:click="delete({{ $item->id }})" @click="hapus = false" class="rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Ya, hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="px-6 py-14 text-center text-sm text-gray-500">
                {{ $search ? 'Tidak ada artikel yang cocok dengan "' . $search . '".' : 'Belum ada artikel. Klik "Tulis artikel" untuk membuat yang pertama.' }}
            </div>
        @endforelse
    </div>

    <div class="mt-auto pt-8">
        @include('components.pagination', ['page' => $page, 'lastPage' => $lastPage])
    </div>
</div>
