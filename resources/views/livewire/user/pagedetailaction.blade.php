<div>

    {{-- Susunan: judul di tengah, gambar 16:9 selebar maks. 1200px, lalu isi di kolom baca --}}
    <header class="mx-auto max-w-[720px] px-5 pt-6 text-center sm:pt-10">
        <h1 class="text-3xl font-bold leading-[1.28] text-black sm:text-[40px]">{{ $item['title'] }}</h1>
    </header>

    @if (!empty($item['flyer']))
        <figure class="mx-auto max-w-[1200px] px-5 pt-8 sm:px-8 sm:pt-10 lg:px-12">
            <div class="aspect-video overflow-hidden bg-gray-100">
                <img src="{{ asset('storage/' . $item['flyer']) }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover">
            </div>
        </figure>
    @endif

    <div class="mx-auto max-w-2xl px-5 pt-10 pb-14 sm:pt-14">
        <x-user.konten>
            {!! \App\Support\RapikanHtml::rapikan($item['content']) !!}
        </x-user.konten>
    </div>

</div>
