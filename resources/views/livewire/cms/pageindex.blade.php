@php
    $kartu = 'rounded-xl border border-gray-200 bg-white shadow-sm';
    $jam = (int) now('Asia/Jakarta')->format('G');
    $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));
@endphp

<div class="mx-auto max-w-6xl py-12">

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ $salam }}{{ $akun ? ', ' . $akun->nama : '' }}</h1>
            <p class="mt-1 text-sm text-gray-500">Ringkasan isi situs QuitCoal per {{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}.</p>
        </div>
        <a href="{{ url(app()->getLocale()) }}" target="_blank"
            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50">
            <x-cms.ikon nama="tautan" /> Lihat situs
        </a>
    </div>

    {{-- Jumlah konten --}}
    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($ringkasan as $r)
            <a href="{{ $r['url'] }}" class="{{ $kartu }} group p-5 transition hover:border-green-500 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600 group-hover:text-green-700">{{ $r['nama'] }}</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-50 text-green-600">
                        <x-cms.ikon :nama="$r['ikon']" class="h-4 w-4" />
                    </span>
                </div>
                <div class="mt-3 text-3xl font-semibold tabular-nums text-gray-900">{{ number_format($r['jumlah'], 0, ',', '.') }}</div>
                <div class="mt-1 text-xs text-gray-500">{{ $r['ket'] }}</div>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">

        {{-- Terakhir diubah --}}
        <div class="{{ $kartu }}">
            <div class="border-b border-gray-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-gray-900">Terakhir diubah</h2>
            </div>
            @forelse ($terbaru as $t)
                <a href="{{ $t['url'] }}" class="flex items-center gap-4 border-b border-gray-100 px-5 py-3 last:border-b-0 hover:bg-gray-50">
                    <span class="w-24 shrink-0 rounded-full bg-gray-100 px-2 py-0.5 text-center text-[11px] font-medium text-gray-600">{{ $t['jenis'] }}</span>
                    <span class="min-w-0 flex-1 truncate text-sm font-medium text-gray-900">{{ $t['judul'] }}</span>
                    <span class="shrink-0 text-xs text-gray-400" title="{{ $t['tanggal'] }}">{{ $t['kapan'] }}</span>
                </a>
            @empty
                <p class="px-5 py-10 text-center text-sm text-gray-500">Belum ada konten.</p>
            @endforelse
        </div>

        <div class="space-y-6">
            {{-- Perlu perhatian --}}
            <div class="{{ $kartu }} p-5">
                <h2 class="text-sm font-semibold text-gray-900">Perlu perhatian</h2>
                @if ($perhatian)
                    <ul class="mt-3 space-y-1">
                        @foreach ($perhatian as $p)
                            <li>
                                <a href="{{ $p['url'] }}" class="-mx-2 flex items-start gap-3 rounded-lg px-2 py-2 text-sm text-gray-700 hover:bg-amber-50">
                                    <span class="mt-0.5 min-w-7 rounded-full bg-amber-100 px-1.5 py-0.5 text-center text-[11px] font-semibold tabular-nums text-amber-800">{{ $p['jumlah'] }}</span>
                                    <span class="leading-snug">{{ $p['teks'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 flex items-center gap-2 text-sm text-green-700">
                        <x-cms.ikon nama="centang" /> Tidak ada yang perlu ditindaklanjuti.
                    </p>
                @endif
            </div>

            {{-- Pintasan --}}
            <div class="{{ $kartu }} p-5">
                <h2 class="text-sm font-semibold text-gray-900">Pintasan</h2>
                <div class="mt-3 grid gap-2">
                    @foreach ($pintasan as [$teks, $url])
                        <a href="{{ $url }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700 hover:border-green-500 hover:text-green-700">
                            <x-cms.ikon nama="tambah" class="h-4 w-4 text-green-600" /> {{ $teks }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
