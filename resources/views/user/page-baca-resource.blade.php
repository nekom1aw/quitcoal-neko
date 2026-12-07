{{-- Pembaca laporan berbentuk buku (dFlip, sama dengan yang dipakai di Pinbuk). Halaman berdiri sendiri
     supaya bukunya mendapat seluruh tinggi layar. --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuitCoal</title>
    @include('components.favicon')
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="/dflip/css/dflip.min.css">
    <link rel="stylesheet" href="/dflip/css/themify-icons.min.css">
</head>

<body class="flex h-screen flex-col bg-neutral-900">
    <header class="flex shrink-0 items-center gap-4 bg-black px-4 py-3 text-white">
        <a href="{{ route('data.resource.index', ['locale' => app()->getLocale()]) }}"
            class="shrink-0 text-xs font-semibold uppercase tracking-wider hover:underline underline-offset-4">
            ← {{ app()->getLocale() === 'id' ? 'Kembali' : 'Back' }}
        </a>
        <h1 class="min-w-0 flex-1 truncate text-sm font-semibold">{{ $judul }}</h1>
        <a href="{{ $urlPdf }}" download
            class="shrink-0 border border-white px-3 py-1.5 text-xs font-semibold transition hover:bg-white hover:text-black">
            {{ app()->getLocale() === 'id' ? 'Unduh PDF' : 'Download PDF' }} ↓
        </a>
    </header>

    <div class="min-h-0 flex-1">
        <div class="_df_book h-full w-full overflow-hidden" id="df_laporan" data-option="dflipOptions"></div>
    </div>

    <script>
        window.dflipOptions = {
            source: @json($urlPdf),
            height: "100%",
            backgroundColor: "#171717",
            soundEnable: false,
        };
    </script>
    <script src="/dflip/js/libs/jquery.min.js"></script>
    <script src="/dflip/js/dflip.min.js"></script>
</body>

</html>
