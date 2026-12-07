{{-- Halaman teks satu kolom (Coal Permit, Benchmark Price, Coal Production, dst.): kolom baca selebar
     768px di tengah, teks isi 14px. Isi English yang kosong memakai versi Indonesia.
     -mb-10 membuat jarak isi → footer (88px) sama dengan jarak menu → judul. --}}
@props(['background', 'kosong' => 'Data belum tersedia.'])

@php
    $en = app()->getLocale() === 'en';
    $judul = $background ? (($en ? $background->title_en : null) ?: $background->title_id) : null;
    $isiEn = $background && $en ? (string) ($background->deskripsi_en ?? '') : '';
    $isi = $background ? (trim(strip_tags($isiEn, '<img><iframe><video>')) !== '' ? $isiEn : $background->deskripsi_id) : null;
@endphp

<div class="mx-auto max-w-3xl px-5 pt-10 -mb-10">
    @if ($background)
        <header class="border-b-[3px] border-black pb-6">
            <h1 class="text-3xl sm:text-4xl font-bold leading-tight text-black">{{ $judul }}</h1>
        </header>

        @if (!empty($background->image))
            <img src="{{ $background->image }}" alt="" class="mt-8 w-full">
        @endif

        <x-user.konten class="mt-8" :kecil="true">
            {!! \App\Support\RapikanHtml::rapikan($isi) !!}
        </x-user.konten>
    @else
        <div class="text-gray-500">{{ $kosong }}</div>
    @endif
</div>
