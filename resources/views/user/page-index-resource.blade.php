@extends('layouts.user')
@section('content')
    <div class="mx-auto max-w-4xl px-6 py-10 sm:px-10">

        <header class="border-b-[3px] border-black pb-8">
            <h1 class="text-3xl sm:text-4xl font-bold leading-tight text-black">
                {{ app()->getLocale() === 'id' ? 'Laporan & Sumber Daya' : 'Reports & Resources' }}
            </h1>
        </header>

        @forelse ($daftar as $item)
            <article class="flex flex-col gap-6 border-b border-black/20 py-8 sm:flex-row sm:gap-8">
                {{-- Sampul laporan; diklik membuka pembacanya --}}
                @if ($item->sampul)
                    <a @if ($item->file) href="{{ route('data.resource.baca', ['locale' => app()->getLocale(), 'id' => $item->id]) }}" @endif
                        class="block w-40 shrink-0 self-start border border-black/15 shadow-sm sm:w-44">
                        <img src="{{ asset('storage/' . $item->sampul) }}" alt="" loading="lazy" class="w-full">
                    </a>
                @endif

                <div class="min-w-0 flex-1">
                    <h2 class="text-xl font-bold leading-snug text-black">{{ $item->judul }}</h2>

                    @if ($item->deskripsi)
                        <div class="prose prose-neutral mt-3 max-w-none text-black/80 leading-relaxed">
                            {!! $item->deskripsi !!}
                        </div>
                    @endif

                    @if ($item->file)
                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('data.resource.baca', ['locale' => app()->getLocale(), 'id' => $item->id]) }}"
                                class="inline-flex items-center gap-2 border border-black bg-black px-4 py-2 text-sm font-semibold text-white transition hover:bg-white hover:text-black">
                                {{ app()->getLocale() === 'id' ? 'Baca' : 'Read' }} →
                            </a>
                            <a href="{{ asset('storage/' . $item->file) }}" download
                                class="inline-flex items-center gap-2 border border-black px-4 py-2 text-sm font-semibold text-black transition hover:bg-black hover:text-white">
                                {{ app()->getLocale() === 'id' ? 'Unduh PDF' : 'Download PDF' }} ↓
                            </a>
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <p class="py-10 text-gray-500">
                {{ app()->getLocale() === 'id' ? 'Belum ada laporan.' : 'No reports yet.' }}
            </p>
        @endforelse

    </div>
@endsection
