<div class="max-w-3xl mx-auto py-10 px-10">

    @forelse($regulations as $item)

        <div class="mb-10 border-b pb-10">

            {{-- Nama regulasi teks biasa; versi English yang kosong memakai versi Indonesia --}}
            <h2 class="text-2xl font-bold leading-snug mb-6">
                {{ trim(html_entity_decode(strip_tags((string) ((app()->getLocale() === 'en' ? $item->title_en : null) ?: $item->title_id)), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}
            </h2>

            @if(!empty($item->image))
                <div class="mb-6">
                    <img
                        src="{{ $item->image }}"
                        alt="Regulation image"
                        class="w-full max-w-xl border"
                    >
                </div>
            @endif

            <div class="prose max-w-none leading-snug">
                {!! (app()->getLocale() === 'en' ? $item->deskripsi_en : null) ?: $item->deskripsi_id !!}
            </div>

        </div>

    @empty
        <div class="text-gray-500">
            Data regulation belum tersedia.
        </div>
    @endforelse

</div>
