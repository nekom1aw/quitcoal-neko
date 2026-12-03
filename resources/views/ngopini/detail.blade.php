@extends('layouts.user')
@section('title', $ngopini->judul . ' | QuitCoal')
@section('content')
    <article class="mx-auto max-w-3xl px-6 py-10 sm:px-10">
        <header class="border-b-[3px] border-black pb-8">
            <div class="text-black text-xs mb-3">
                <a href="{{ route('ngopini.index', ['locale' => app()->getLocale()]) }}" class="hover:underline underline-offset-4">Ngopini-Minerba</a>
                <span class="mx-1 text-black/40">|</span> {{ $ngopini->tanggal }}
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold leading-tight text-black">{{ $ngopini->judul }}</h1>
        </header>

        @if ($ngopini->flayer)
            <img src="{{ asset('storage/' . $ngopini->flayer) }}" alt="" class="mt-8 w-full">
        @endif

        <x-user.konten class="mt-8">
            {!! $ngopini->isi !!}
        </x-user.konten>

        @if ($lain->isNotEmpty())
            <section class="mt-16">
                <h2 class="text-sm font-bold text-black">{{ app()->getLocale() === 'id' ? 'NGOPINI LAINNYA' : 'MORE NGOPINI' }}</h2>
                <div class="mt-3 h-[3px] w-full bg-black"></div>
                <div class="divide-y divide-black/15">
                    @foreach ($lain as $n)
                        <a href="{{ route('ngopini.detail', ['locale' => app()->getLocale(), 'slug' => $n->slug]) }}" class="group flex gap-4 py-5">
                            <div class="aspect-[4/3] w-28 shrink-0 overflow-hidden bg-gray-100 sm:w-36">
                                @if ($n->flayer) <img src="{{ asset('storage/' . $n->flayer) }}" alt="" loading="lazy" class="h-full w-full object-cover object-top"> @endif
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs text-black/60">{{ $n->tanggal }}</div>
                                <h3 class="mt-1 font-semibold leading-snug text-black group-hover:underline underline-offset-4">{{ $n->judul }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
