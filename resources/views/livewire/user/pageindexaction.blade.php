<div class="max-w-5xl mx-auto px-4 lg:px-0">

    <header class="border-b-[3px] border-black pb-8">
        <h1 class="text-3xl sm:text-4xl font-bold leading-tight text-black">{{ app()->getLocale() === 'id' ? 'Aksi' : 'Action' }}</h1>
        <p class="mt-4 max-w-3xl leading-relaxed text-black/70">
            {{ app()->getLocale() === 'id'
                ? 'Kampanye, surat terbuka, dan advokasi untuk menghentikan pendanaan dan ketergantungan pada batu bara.'
                : 'Campaigns, open letters, and advocacy to end coal financing and dependence.' }}
        </p>
    </header>

    <div class="mt-10 grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($actions as $item)
            <a wire:key="aksi-{{ $item->id }}" href="{{ url(app()->getLocale() . '/action/' . $item->id . '/' . $item->slug) }}" class="group flex flex-col">
                {{-- Kebanyakan gambarnya logo lembaga, jadi ditampilkan utuh di bingkai berukuran sama --}}
                <div class="relative aspect-[16/10] w-full overflow-hidden border border-black/15 bg-white">
                    @if ($item->flyer)
                        <img src="{{ asset('storage/' . $item->flyer) }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-contain p-5">
                    @endif
                </div>

                <div class="mt-4 text-xs text-black/60">{{ $item->tanggal }}</div>
                <h2 class="mt-1 text-lg font-bold leading-snug text-black group-hover:underline underline-offset-4">{{ $item->judul ?? '-' }}</h2>
                @if ($item->ringkasan)
                    <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-black/70">{{ $item->ringkasan }}</p>
                @endif
                <span class="mt-4 text-xs font-semibold uppercase tracking-wider text-black">{{ app()->getLocale() === 'id' ? 'Baca' : 'Read' }} →</span>
            </a>
        @empty
            <p class="text-gray-500">{{ app()->getLocale() === 'id' ? 'Belum ada aksi.' : 'No actions yet.' }}</p>
        @endforelse
    </div>

    @if ($lastPage > 1)
        <div class="mt-14 flex justify-center">
            @include('components.pagination')
        </div>
    @endif

</div>
