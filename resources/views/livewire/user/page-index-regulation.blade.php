{{-- Daftar regulasi (Background → Regulation), meniru situs QuitCoal lama: judul "Sinopsis regulasi terkait"
     huruf kapital, lalu tiap regulasi sebagai butir bertitik hitam dengan nomor regulasi merah (mis. "UU 23/2014"),
     nama regulasi, dan ringkasannya 14px. Versi English yang kosong memakai versi Indonesia. --}}
<div class="mx-auto max-w-3xl px-5 pt-10 -mb-10">
    @php
        $en = app()->getLocale() === 'en';
        $teks = fn ($v) => trim(html_entity_decode(strip_tags((string) $v), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    @endphp

    <h1 class="font-['Roboto_Condensed','Arial_Narrow',sans-serif] text-[26px] font-bold uppercase leading-tight text-black">
        {{ $en ? 'Synopsis of related regulations' : 'Sinopsis regulasi terkait' }}
    </h1>

    @if ($regulations->isNotEmpty())
        <ul class="mt-8 space-y-7">
            @foreach ($regulations as $item)
                @php
                    $judul = $teks(($en ? $item->title_en : null) ?: $item->title_id);
                    // "UU 23/2014 Pemerintah Daerah" → nomor regulasi (merah) + nama regulasi
                    $nomor = null;
                    $nama = $judul;
                    if (preg_match('/^\s*((?:UU|PP|Perppu|Perpres|Keppres|Inpres|Permen(?:\s+[A-Z]{2,6})?|Kepmen(?:\s+[A-Z]{2,6})?|Perda)\s*(?:No(?:mor)?\.?\s*)?\d+[A-Z]?\s*\/\s*\d{4})\s*(.*)$/iu', $judul, $m)) {
                        $nomor = $m[1];
                        $nama = $m[2];
                    }
                    $isiEn = $en ? (string) ($item->deskripsi_en ?? '') : '';
                    $isi = trim(strip_tags($isiEn)) !== '' ? $isiEn : $item->deskripsi_id;
                @endphp

                <li class="flex gap-5">
                    <span class="mt-[3px] h-4 w-4 shrink-0 rounded-full bg-black" aria-hidden="true"></span>
                    <div class="min-w-0 flex-1 text-[14px] leading-[1.6] text-[#38363b]">
                        <h2 class="text-[15px] font-normal leading-snug text-black">
                            @if ($nomor)
                                <span class="text-red-600">{{ $nomor }}</span>
                            @endif
                            {{ $nama }}
                        </h2>

                        @if (!empty($item->image))
                            <img src="{{ $item->image }}" alt="" class="mt-3 w-full max-w-xl border">
                        @endif

                        <div class="mt-1 [&_a]:text-green-700 [&_a]:underline [&_li]:ml-5 [&_ol]:list-decimal [&_p]:mb-3 [&_p:last-child]:mb-0 [&_strong]:font-semibold [&_table]:w-full [&_ul]:list-disc">
                            {!! \App\Support\RapikanHtml::rapikan($isi) !!}
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="mt-8 text-gray-500">{{ $en ? 'No regulations available yet.' : 'Data regulasi belum tersedia.' }}</p>
    @endif
</div>
