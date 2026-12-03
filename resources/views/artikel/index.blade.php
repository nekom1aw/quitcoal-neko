@extends('layouts.user')
@section('content')
    <div class="mx-auto max-w-5xl px-4 py-10">
        <header class="border-b-[3px] border-black pb-8">
            <h1 class="text-3xl sm:text-4xl font-bold leading-tight text-black">{{ app()->getLocale() === 'id' ? 'Artikel' : 'Articles' }}</h1>
        </header>

        <div class="mt-10 grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($daftar as $a)
                <a href="{{ route('artikel.detail', ['locale' => app()->getLocale(), 'slug' => $a->slug]) }}" class="group block">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-gray-100">
                        @if ($a->gambar)
                            <img src="{{ asset('storage/' . $a->gambar) }}" alt="" loading="lazy" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div class="mt-4 text-xs text-black">{{ $a->kategori }}</div>
                    <h2 class="mt-1 text-lg font-bold leading-snug text-black group-hover:underline underline-offset-4">{{ $a->judul }}</h2>
                    @if ($a->deskripsi) <p class="mt-3 text-sm leading-relaxed text-black/70">{{ $a->deskripsi }}</p> @endif
                </a>
            @empty
                <p class="text-gray-500">{{ app()->getLocale() === 'id' ? 'Belum ada artikel.' : 'No articles yet.' }}</p>
            @endforelse
        </div>
    </div>
@endsection
