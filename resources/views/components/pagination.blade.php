{{-- Pagination bersama (publik dan CMS). Butuh $page dan $lastPage; berpindah halaman lewat properti
     publik `page` di komponen Livewire, jadi tidak bergantung pada method goToPage/nextPage/prevPage.
     Gaya mengikuti situs: tanpa kotak, halaman aktif bergaris bawah hitam tebal (seperti judul bagian). --}}
@if ($lastPage > 1)
    @php
        // Halaman pertama, terakhir, dan satu di kiri-kanan halaman aktif; sisanya disingkat "…"
        $nomor = collect(range(1, $lastPage))
            ->filter(fn ($i) => $i === 1 || $i === $lastPage || abs($i - $page) <= 1)
            ->values();
        $en = app()->getLocale() === 'en';
        $arah = 'text-xs font-semibold uppercase tracking-wider transition';
        $angka = 'inline-flex h-9 min-w-8 items-center justify-center border-b-[3px] px-1 text-sm transition';
    @endphp

    <nav class="flex w-full flex-wrap items-center justify-center gap-x-6 gap-y-2" aria-label="Pagination">
        @if ($page > 1)
            <button type="button" wire:click="$set('page', {{ $page - 1 }})" class="{{ $arah }} text-black hover:underline underline-offset-4">
                ← {{ $en ? 'Previous' : 'Sebelumnya' }}
            </button>
        @else
            <span class="{{ $arah }} text-black/25" aria-hidden="true">← {{ $en ? 'Previous' : 'Sebelumnya' }}</span>
        @endif

        <div class="flex items-center gap-1">
            @foreach ($nomor as $k => $i)
                @if ($k > 0 && $i - $nomor[$k - 1] > 1)
                    <span class="px-1 text-sm text-black/40" aria-hidden="true">…</span>
                @endif

                @if ($i == $page)
                    <span class="{{ $angka }} border-black font-bold text-black" aria-current="page">{{ $i }}</span>
                @else
                    <button type="button" wire:click="$set('page', {{ $i }})" aria-label="{{ $en ? 'Page' : 'Halaman' }} {{ $i }}"
                        class="{{ $angka }} border-transparent text-black/50 hover:border-black/30 hover:text-black">{{ $i }}</button>
                @endif
            @endforeach
        </div>

        @if ($page < $lastPage)
            <button type="button" wire:click="$set('page', {{ $page + 1 }})" class="{{ $arah }} text-black hover:underline underline-offset-4">
                {{ $en ? 'Next' : 'Berikutnya' }} →
            </button>
        @else
            <span class="{{ $arah }} text-black/25" aria-hidden="true">{{ $en ? 'Next' : 'Berikutnya' }} →</span>
        @endif
    </nav>
@endif
