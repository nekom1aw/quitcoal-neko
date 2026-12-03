@extends('layouts.user')
@section('title', $artikel->judul . ' | QuitCoal')
@section('content')
    <article class="mx-auto max-w-3xl px-6 py-10 sm:px-10">
        <header class="border-b-[3px] border-black pb-8">
            <div class="text-black text-xs mb-3">
                {{ $artikel->kategori ?: (app()->getLocale() === 'id' ? 'Artikel' : 'Article') }}
                @if ($artikel->tanggalTeks) <span class="mx-1 text-black/40">|</span> {{ $artikel->tanggalTeks }} @endif
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold leading-tight text-black">{{ $artikel->judul }}</h1>
            @if ($artikel->deskripsi)
                <p class="mt-4 text-lg leading-relaxed text-black/70">{{ $artikel->deskripsi }}</p>
            @endif
        </header>

        @if ($artikel->gambar)
            <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="" class="mt-8 w-full">
        @endif

        <x-user.konten class="mt-8">
            {!! $artikel->isi !!}
        </x-user.konten>
    </article>
@endsection
