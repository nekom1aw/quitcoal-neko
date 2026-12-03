{{-- Tipografi isi tulisan dari editor CMS, dipakai bersama supaya semua halaman baca seragam:
     teks 16px, jarak antarparagraf satu baris, subjudul 24px tebal (h1 di dalam isi diperlakukan
     seperti h2, karena konten lama memakainya sebagai subjudul). --}}
<div {{ $attributes->class([
    'prose prose-neutral max-w-none text-[16px] leading-[1.75] text-black/80',
    'prose-p:my-[1em] prose-p:tracking-[0.02em]',
    'prose-headings:text-black prose-strong:text-black prose-a:text-green-700',
    'prose-h1:mt-10 prose-h1:mb-4 prose-h1:text-[24px] prose-h1:font-bold prose-h1:leading-snug',
    'prose-h2:mt-10 prose-h2:mb-4 prose-h2:text-[24px] prose-h2:font-bold prose-h2:leading-snug',
    'prose-h3:mt-6 prose-h3:mb-3 prose-h3:text-[21px] prose-h3:font-semibold',
    'prose-li:my-1 prose-img:mx-auto prose-figcaption:text-center',
    '[&_iframe]:w-full [&_iframe]:max-w-full [&_table]:w-full',
]) }}>
    {{ $slot }}
</div>
