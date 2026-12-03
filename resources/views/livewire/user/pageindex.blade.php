@php
    $en = app()->getLocale() === 'en';
    $lokal = fn ($id, $enTeks = null) => $en && $enTeks ? $enTeks : $id;
    $rute = fn ($nama) => route($nama, ['locale' => app()->getLocale()]);

    $agenda = [
        ['17-Nov-22', 'PSN: Deforestasi Terencana dan Potret Lingkungan', 'https://www.youtube.com/watch?v=KjpfGOLLnmg&list=PLI0Sqmh7XoFDR0eLLjKHk58QikeJP1mt9&index=2'],
        ['29-Jun-22', 'PN Dari Tambang: Eksploitasi atau Perspektif Jangka Panjang?', 'https://www.youtube.com/watch?v=s1v5kcmZBKk&list=PLI0Sqmh7XoFDR0eLLjKHk58QikeJP1mt9&index=3'],
    ];
@endphp

<div class="w-full space-y-12 mx-auto py-12">

    <div class="mx-auto px-4 sm:px-6 lg:px-0 max-w-5xl">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            {{-- Sorotan: artikel bertanda "Tampil di beranda" di CMS --}}
            <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-12 content-start">
                @foreach ($sorotan as $s)
                    <article>
                        @if ($s['url']) <a href="{{ $s['url'] }}" class="group block"> @else <div> @endif
                            <div class="aspect-[16/10] w-full overflow-hidden bg-gray-100">
                                @if ($s['gambar'])
                                    <img src="{{ asset('storage/' . $s['gambar']) }}" alt="" loading="lazy"
                                        class="h-full w-full object-cover">
                                @endif
                            </div>
                            <div class="mt-4 text-xs text-black">{{ $s['label'] }}</div>
                            <h2 class="mt-1 text-lg font-bold leading-snug text-black group-hover:underline underline-offset-4">{{ $s['judul'] }}</h2>
                            <p class="mt-3 text-sm leading-relaxed text-black/70">{{ $s['teks'] }}</p>
                        @if ($s['url']) </a> @else </div> @endif
                    </article>
                @endforeach
            </div>

            {{-- Agenda dan Berita --}}
            <aside class="space-y-10">
                <section>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-black font-bold text-sm">AGENDA</h2>
                        <a href="{{ $rute('activity.index') }}" class="text-xs font-semibold text-black hover:underline">See more >></a>
                    </div>
                    <div class="h-[3px] bg-black w-full mb-4"></div>

                    <div class="space-y-4">
                        @foreach ($agenda as [$tanggal, $judul, $url])
                            <a href="{{ $url }}" target="_blank" rel="noopener" class="group block border-b border-black/20 pb-3">
                                <div class="text-xs text-black/60 mb-1">{{ $tanggal }} || #Ngopini</div>
                                <div class="text-sm font-semibold leading-snug text-black group-hover:underline underline-offset-4">{{ $judul }}</div>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-black font-bold text-sm">{{ $lokal('BERITA', 'NEWS') }}</h2>
                        <a href="{{ $rute('background.coal-crowd') }}" class="text-xs font-semibold text-black hover:underline">See more >></a>
                    </div>
                    <div class="h-[3px] bg-black w-full mb-4"></div>

                    <div class="space-y-4">
                        @forelse ($berita as $b)
                            @php
                                preg_match('/href="([^"]+)"/', (string) $b->sumber, $tautan);
                                $namaSumber = trim(strip_tags((string) $b->sumber));
                            @endphp
                            <a @if (!empty($tautan[1])) href="{{ $tautan[1] }}" target="_blank" rel="noopener" @endif class="group block border-b border-black/20 pb-3">
                                <div class="text-sm font-semibold leading-snug text-black group-hover:underline underline-offset-4">{{ strip_tags($lokal($b->title_id, $b->title_en)) }}</div>
                                @if ($namaSumber)
                                    <div class="mt-1 text-xs text-black/60">{{ $lokal('Sumber', 'Source') }}: <span class="text-red-700">{{ $namaSumber }}</span></div>
                                @endif
                            </a>
                        @empty
                            <p class="text-sm text-black/50">{{ $lokal('Belum ada berita.', 'No news yet.') }}</p>
                        @endforelse
                    </div>
                </section>
            </aside>

        </div>
    </div>

    {{-- Ngopini-Minerba: satu Ngopini utama dan dua berikutnya sebagai daftar di samping --}}
    @if ($ngopini->isNotEmpty())
        @php $utama = $ngopini->first(); @endphp
        <div class="relative left-1/2 -translate-x-1/2 w-screen bg-black py-14 lg:py-20 text-white">
            <div class="max-w-5xl mx-auto px-4 lg:px-0">

                <div class="grid grid-cols-1 gap-4 border-b-[3px] border-white pb-6 lg:grid-cols-12 lg:items-end lg:gap-10">
                    <div class="lg:col-span-5">
                        <div class="text-xs uppercase tracking-[0.2em] text-white/60">{{ $lokal('Diskusi', 'Discussion') }}</div>
                        <h2 class="mt-2 text-3xl font-bold leading-none sm:text-4xl">Ngopini-Minerba</h2>
                    </div>
                    <p class="text-sm leading-relaxed text-white/70 lg:col-span-7">
                        {{ $lokal('Digagas Auriga Nusantara sebagai dialog antar-pemangku kepentingan perihal pertambangan dan energi. Mengundang kehadiran akademisi, praktisi, pemerintah, masyarakat sipil, dan media.', 'Initiated by Auriga Nusantara as a multi-stakeholder dialogue on mining and energy, bringing together academics, practitioners, government, civil society, and the media.') }}
                    </p>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12">
                    {{-- Utama --}}
                    <a href="{{ route('ngopini.detail', ['locale' => app()->getLocale(), 'slug' => $utama->slug]) }}" class="group block lg:col-span-7">
                        <div class="aspect-video w-full overflow-hidden bg-white/5">
                            <img src="{{ asset('storage/' . $utama->flayer_id) }}" alt="" class="h-full w-full object-cover object-top">
                        </div>
                        <div class="mt-5 flex items-center gap-3 text-xs text-white/60">
                            <span class="bg-white px-2 py-0.5 font-semibold uppercase tracking-wider text-black">{{ $lokal('Terbaru', 'Latest') }}</span>
                            <span>{{ $utama->tanggal }}</span>
                        </div>
                        <h3 class="mt-3 text-2xl font-bold leading-tight group-hover:underline underline-offset-4 sm:text-3xl">{{ $lokal($utama->judul_id, $utama->judul_en) }}</h3>
                        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-white/70">{{ strip_tags($utama->deskripsi_id) }}</p>
                    </a>

                    {{-- Berikutnya --}}
                    <div class="lg:col-span-5">
                        <div class="flex items-center justify-between">
                            <div class="text-xs uppercase tracking-[0.2em] text-white/60">{{ $lokal('Sebelumnya', 'Previously') }}</div>
                            <a href="{{ $rute('ngopini.index') }}" class="text-xs font-semibold text-white hover:underline underline-offset-4">{{ $lokal('Semua Ngopini', 'All Ngopini') }} →</a>
                        </div>
                        <div class="mt-4 divide-y divide-white/15 border-y border-white/15">
                            @foreach ($ngopini->skip(1) as $n)
                                <a href="{{ route('ngopini.detail', ['locale' => app()->getLocale(), 'slug' => $n->slug]) }}" class="group flex gap-4 py-5">
                                    <div class="aspect-[4/3] w-32 shrink-0 overflow-hidden bg-white/5 sm:w-40">
                                        <img src="{{ asset('storage/' . $n->flayer_id) }}" alt="" loading="lazy" class="h-full w-full object-cover object-top">
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[11px] text-white/60">{{ $n->tanggal }}</div>
                                        <h3 class="mt-1 text-base font-semibold leading-snug group-hover:underline underline-offset-4">{{ $lokal($n->judul_id, $n->judul_en) }}</h3>
                                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-white/60">{{ strip_tags($n->deskripsi_id) }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endif
</div>
