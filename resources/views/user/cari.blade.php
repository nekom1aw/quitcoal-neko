@extends('layouts.user')
@section('content')
    @php
        $en = app()->getLocale() === 'en';
        // Kata kunci disorot: teks mentah dipecah di setiap kata kunci, lalu tiap potongan di-escape sendiri
        // (jadi kata kunci tidak pernah cocok di dalam entitas HTML seperti &amp;)
        $sorot = function (string $teks) use ($kata) {
            if (!$kata) {
                return e($teks);
            }
            $pola = '/(' . implode('|', array_map(fn ($k) => preg_quote($k, '/'), $kata)) . ')/iu';
            $hasil = '';
            foreach (preg_split($pola, $teks, -1, PREG_SPLIT_DELIM_CAPTURE) as $i => $potong) {
                $hasil .= $i % 2 ? '<mark class="bg-red-100 text-black">' . e($potong) . '</mark>' : e($potong);
            }

            return $hasil;
        };
    @endphp

    <div class="mx-auto max-w-3xl px-5 pt-10 -mb-10">
        <h1 class="text-3xl font-bold leading-tight text-black sm:text-4xl">{{ $en ? 'Search' : 'Cari' }}</h1>

        <form action="{{ route('cari') }}" method="get" role="search" class="mt-6 flex border-[3px] border-black bg-white">
            <label for="cari_q" class="sr-only">{{ $en ? 'Search keywords' : 'Kata kunci' }}</label>
            <input id="cari_q" name="q" type="search" value="{{ $q }}" maxlength="100" autocomplete="off"
                placeholder="{{ $en ? 'Search Ngopini, articles, regulations, PLTU…' : 'Cari Ngopini, artikel, regulasi, PLTU…' }}"
                class="min-w-0 flex-1 px-4 py-3 text-base focus:outline-none" @if ($q === '') autofocus @endif>
            <button type="submit" class="flex items-center gap-2 bg-black px-5 text-sm font-semibold text-white transition hover:bg-red-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
                    <path d="M20 20l-3.5-3.5" stroke-width="2" stroke-linecap="round"></path>
                </svg>
                <span class="hidden sm:inline">{{ $en ? 'Search' : 'Cari' }}</span>
            </button>
        </form>

        @if ($terlaluPendek)
            <p class="mt-8 text-sm text-black/60">{{ $en ? 'Type at least 2 letters.' : 'Ketik minimal 2 huruf.' }}</p>
        @elseif ($q !== '')
            <p class="mt-6 text-sm text-black/60" data-jumlah-hasil>
                @if ($total)
                    {{ $en ? "Found {$total} results for" : "Ditemukan {$total} hasil untuk" }} <strong class="text-black">"{{ $q }}"</strong>
                @else
                    {{ $en ? 'No results for' : 'Tidak ada hasil untuk' }} <strong class="text-black">"{{ $q }}"</strong>.
                    {{ $en ? 'Try other or fewer keywords.' : 'Coba kata kunci lain atau lebih sedikit.' }}
                @endif
            </p>

            @foreach ($kelompok as $k)
                <section class="mt-10">
                    <div class="flex items-center gap-4">
                        <h2 class="text-xs uppercase tracking-[0.2em] text-black/60">{{ $k['judul'] }}</h2>
                        <span class="text-xs text-black/40">{{ count($k['hasil']) }}{{ $k['lebih'] ? '+' : '' }}</span>
                        <div class="h-px flex-1 bg-black/15"></div>
                    </div>
                    <ul class="mt-2 divide-y divide-black/10">
                        @foreach ($k['hasil'] as $h)
                            <li>
                                <a href="{{ $h['url'] }}" class="group block py-4" data-hasil-cari>
                                    @if (!empty($h['label']))
                                        <div class="text-[11px] uppercase tracking-wider text-black/50">{{ $h['label'] }}</div>
                                    @endif
                                    <h3 class="text-lg font-semibold leading-snug text-black group-hover:text-red-600">{!! $sorot((string) $h['judul']) !!}</h3>
                                    @if ($h['cuplikan'] !== '')
                                        <p class="mt-1 text-sm leading-relaxed text-black/70">{!! $sorot($h['cuplikan']) !!}</p>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    @if ($k['lebih'])
                        <p class="mt-2 text-xs text-black/50">{{ $en ? 'Showing the first ' . count($k['hasil']) . ' results. Add keywords to narrow the search.' : 'Menampilkan ' . count($k['hasil']) . ' hasil pertama. Tambah kata kunci untuk mempersempit.' }}</p>
                    @endif
                </section>
            @endforeach
        @endif
    </div>
@endsection
