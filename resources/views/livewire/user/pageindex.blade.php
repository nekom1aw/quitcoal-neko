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
                        <a href="{{ $rute('activity.index') }}" class="text-xs font-semibold text-black hover:underline">{{ $lokal('Lihat lebih banyak', 'See more') }} &raquo;</a>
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
                        <a href="{{ $rute('background.coal-crowd') }}" class="text-xs font-semibold text-black hover:underline">{{ $lokal('Lihat lebih banyak', 'See more') }} &raquo;</a>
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

    {{-- Ngopini-Minerba di latar abu-abu muda #f2f2f2, meniru situs QuitCoal lama: Ngopini terbaru besar di kiri
         (gambar, tanggal berhias garis, judul serif, ringkasan, rata tengah), dua sebelumnya di kolom sempit kanan.
         -mb-44 menghapus jarak putih ke footer (pb-12 halaman ini + pb-32 dari <main> di layout). --}}
    @if ($ngopini->isNotEmpty())
        @php
            $utama = $ngopini->first();
            // Ngopini tanpa slug (judul tanpa huruf Latin) diarahkan ke daftar Ngopini supaya beranda tidak error
            $tautan = fn ($n) => (string) $n->slug !== ''
                ? route('ngopini.detail', ['locale' => app()->getLocale(), 'slug' => $n->slug])
                : route('ngopini.index', ['locale' => app()->getLocale()]);
            $ringkas = fn ($n) => trim(html_entity_decode(strip_tags((string) $lokal($n->deskripsi_id, trim(strip_tags((string) $n->deskripsi_en)) !== '' ? $n->deskripsi_en : null)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        @endphp
        <div class="relative left-1/2 -translate-x-1/2 -mb-44 w-screen bg-[#f2f2f2] py-14 text-black lg:py-20">
            <div class="mx-auto max-w-5xl px-4 lg:px-0">

                <div class="flex flex-wrap items-end justify-between gap-4 border-b-[3px] border-black pb-6">
                    <div>
                        <div class="text-xs uppercase tracking-[0.2em] text-black/60">{{ $lokal('Diskusi', 'Discussion') }}</div>
                        <h2 class="mt-2 text-3xl font-bold leading-none sm:text-4xl">Ngopini-Minerba</h2>
                    </div>
                    <a href="{{ $rute('ngopini.index') }}"
                        class="inline-flex items-center gap-2 border border-black px-4 py-2 text-xs font-semibold uppercase tracking-wider transition hover:bg-black hover:text-white">
                        {{ $lokal('Semua Ngopini', 'All Ngopini') }} <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-10">
                    {{-- Terbaru: gambar besar, lalu tanggal berhias garis, judul serif, dan ringkasan, semuanya rata tengah --}}
                    <a href="{{ $tautan($utama) }}" class="group block lg:col-span-9">
                        <div class="aspect-video overflow-hidden bg-black/5">
                            <img src="{{ asset('storage/' . $utama->flayer_id) }}" alt=""
                                class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-[1.03]">
                        </div>
                        <div class="mt-8 flex items-center justify-center gap-3 text-black/70" aria-hidden="false">
                            <span class="hidden h-px w-16 bg-black/40 sm:block sm:w-32"></span>
                            <span class="hidden text-black/40 sm:inline" aria-hidden="true">///</span>
                            <span class="px-2 text-base text-black sm:text-xl">{{ $utama->tanggal }}</span>
                            <span class="hidden text-black/40 sm:inline" aria-hidden="true">///</span>
                            <span class="hidden h-px w-16 bg-black/40 sm:block sm:w-32"></span>
                        </div>
                        <h3 class="mx-auto mt-6 max-w-3xl text-center font-['Noto_Serif',Georgia,serif] text-[24px] leading-tight text-black group-hover:underline underline-offset-[6px] decoration-1 sm:text-[32px]">
                            {{ $lokal($utama->judul_id, $utama->judul_en) }}
                        </h3>
                        <p class="mx-auto mt-5 max-w-3xl text-center line-clamp-2 text-[14px] leading-relaxed text-black/75">{{ $ringkas($utama) }}</p>
                    </a>

                    {{-- Sebelumnya: kolom sempit di kanan, gambar utuh lalu judul serif dan ringkasan --}}
                    @if ($ngopini->count() > 1)
                        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:col-span-3 lg:grid-cols-1 lg:content-start">
                            @foreach ($ngopini->skip(1) as $n)
                                <a href="{{ $tautan($n) }}" class="group block">
                                    <div class="overflow-hidden bg-black/5">
                                        <img src="{{ asset('storage/' . $n->flayer_id) }}" alt="" loading="lazy"
                                            class="h-auto w-full transition duration-500 group-hover:scale-[1.03]">
                                    </div>
                                    <h3 class="mt-4 font-['Noto_Serif',Georgia,serif] text-[18px] leading-snug text-black group-hover:underline underline-offset-4 decoration-1">
                                        {{ $lokal($n->judul_id, $n->judul_en) }}
                                    </h3>
                                    <p class="mt-3 line-clamp-4 text-[12px] leading-relaxed text-black/75">{{ $ringkas($n) }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    @endif
</div>
