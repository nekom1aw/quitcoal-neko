{{-- Form tambah/ubah Action, dipakai Pageinsertaction (aksi "store") dan Pageeditaction (aksi "update").
     $flyerLama: path gambar tersimpan per bahasa saat mengubah (kosong saat menambah). --}}
@php
    $bahasa = ['id' => 'Bahasa Indonesia', 'en' => 'English'];
    $flyerLama = $flyerLama ?? ['id' => null, 'en' => null];
    $input = 'w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20';
    $label = 'flex items-baseline justify-between gap-3 text-sm font-medium text-gray-700';
    $kartu = 'rounded-xl border border-gray-200 bg-white shadow-sm';
    $galat = 'mt-1.5 text-sm text-red-600';
@endphp

<form wire:submit.prevent="{{ $aksi }}" class="mx-auto max-w-6xl py-12" x-data="{ lang: 'id' }"
    @keydown.window.ctrl.s.prevent="$wire.{{ $aksi }}()" @keydown.window.meta.s.prevent="$wire.{{ $aksi }}()">

    {{-- Judul dan aksi --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('cms.action.index', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-900">
                <x-cms.ikon nama="kembali" /> Action
            </a>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900">{{ $judulHalaman }}</h1>
        </div>

        <button type="submit" wire:loading.attr="disabled" wire:target="{{ $aksi }}" title="Simpan (Ctrl+S)"
            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 disabled:opacity-60">
            <x-cms.ikon nama="centang" />
            <span wire:loading.remove wire:target="{{ $aksi }}">Simpan</span>
            <span wire:loading wire:target="{{ $aksi }}">Menyimpan...</span>
            <kbd class="hidden xl:inline rounded bg-green-700/60 px-1.5 py-0.5 text-[10px] font-normal text-green-50">Ctrl S</kbd>
        </button>
    </div>

    @if ($errors->any())
        <div class="mt-6 flex gap-3 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
            <x-cms.ikon nama="peringatan" class="mt-0.5 h-5 w-5 text-red-500" />
            <div>
                <p class="font-medium">Belum tersimpan. Periksa dulu:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $pesanGalat)
                        <li>{{ $pesanGalat }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">

        {{-- Isi per bahasa --}}
        <div class="{{ $kartu }}">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-3">
                <div class="inline-flex items-center rounded-lg bg-gray-100 p-1">
                    @foreach ($bahasa as $kode => $nama)
                        <button type="button" @click="lang = '{{ $kode }}'"
                            class="inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium transition"
                            :class="lang === '{{ $kode }}' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-800'">
                            <span class="rounded bg-gray-200/80 px-1 text-[10px] font-semibold uppercase text-gray-600">{{ $kode }}</span>
                            {{ $nama }}
                        </button>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400">Kedua bahasa disimpan sekaligus.</p>
            </div>

            @foreach ($bahasa as $kode => $nama)
                <div x-show="lang === '{{ $kode }}'" @if ($kode !== 'id') x-cloak @endif class="space-y-6 p-5">
                    @if ($kode === 'en')
                        <p class="rounded-lg bg-gray-50 px-4 py-3 text-sm text-gray-600 ring-1 ring-gray-200">
                            Kolom English boleh dikosongkan. Selama kosong, halaman English memakai versi Bahasa Indonesia.
                        </p>
                    @endif

                    <div>
                        <label for="judul_{{ $kode }}" class="{{ $label }}">
                            <span>Judul @if ($kode === 'id')<span class="text-red-500">*</span>@endif</span>
                        </label>
                        <input id="judul_{{ $kode }}" type="text" wire:model="judul_{{ $kode }}"
                            placeholder="{{ $kode === 'id' ? 'Contoh: Bersihkan Indonesia - Komitmen BNI' : 'Kosongkan untuk memakai judul Indonesia' }}"
                            class="{{ $input }} mt-1.5 text-base! font-medium @error('judul_' . $kode) border-red-400! @enderror">
                        @error('judul_' . $kode) <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="deskripsi_{{ $kode }}" class="{{ $label }}">
                            <span>Ringkasan <span class="font-normal text-gray-400">(tampil di kartu daftar Aksi)</span></span>
                        </label>
                        <textarea id="deskripsi_{{ $kode }}" rows="3" wire:model="deskripsi_{{ $kode }}"
                            placeholder="{{ $kode === 'id' ? 'Dua-tiga kalimat yang menjelaskan aksi ini.' : 'Two or three sentences describing this action.' }}"
                            class="{{ $input }} mt-1.5 resize-y"></textarea>
                        @error('deskripsi_' . $kode) <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <p class="{{ $label }}">Isi</p>
                        <p class="mt-0.5 text-xs text-gray-400">
                            Gunakan tombol <b class="font-medium text-gray-500">+ Tambah Image</b> / <b class="font-medium text-gray-500">+ Tambah Video</b> untuk media
                            dan <b class="font-medium text-gray-500">+ Tambah Grafik</b> untuk grafik dari Data & Grafik.
                        </p>
                        <div class="mt-2">
                            <x-tinymce id="isi_{{ $kode }}_editor" model="isi_{{ $kode }}" />
                        </div>
                        @error('isi_' . $kode) <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Samping --}}
        <div class="space-y-6">

            <div class="{{ $kartu }} p-5">
                <h2 class="text-sm font-semibold text-gray-900">Status</h2>
                <div class="mt-3 grid grid-cols-2 gap-1 rounded-lg bg-gray-100 p-1">
                    @foreach (['Y' => 'Aktif', 'N' => 'Nonaktif'] as $nilai => $teks)
                        <label class="cursor-pointer rounded-md py-1.5 text-center text-sm font-medium text-gray-500 transition has-checked:bg-white has-checked:text-gray-900 has-checked:shadow-sm">
                            <input type="radio" wire:model="status" value="{{ $nilai }}" class="sr-only"> {{ $teks }}
                        </label>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-gray-400">Hanya aksi berstatus Aktif yang tampil di situs.</p>
                @error('status') <p class="{{ $galat }}">{{ $message }}</p> @enderror
            </div>

            @foreach ($bahasa as $kode => $nama)
                @php
                    $baru = $this->{'flayer_' . $kode};
                    // isPreviewable: hanya berkas gambar yang punya pratinjau sementara
                    $pratinjau = $baru && $baru->isPreviewable()
                        ? $baru->temporaryUrl()
                        : ($flyerLama[$kode] ? asset('storage/' . $flyerLama[$kode]) : null);
                @endphp
                <div class="{{ $kartu }} p-5">
                    <h2 class="text-sm font-semibold text-gray-900">
                        Gambar ({{ strtoupper($kode) }})
                        @if ($kode === 'id' && !$flyerLama['id']) <span class="text-red-500">*</span> @endif
                    </h2>
                    <p class="mt-0.5 text-xs text-gray-500">
                        {{ $kode === 'id' ? 'Logo atau flyer aksi. JPG/PNG/WebP, maks. 2 MB.' : 'Opsional. Kalau kosong, memakai gambar Indonesia.' }}
                    </p>

                    <input id="unggah_flayer_{{ $kode }}" type="file" accept="image/*" wire:model="flayer_{{ $kode }}" class="sr-only">

                    @if ($pratinjau)
                        <div class="mt-4 flex aspect-video items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-white">
                            <img src="{{ $pratinjau }}" alt="Gambar aksi ({{ strtoupper($kode) }})" class="max-h-full max-w-full object-contain">
                        </div>
                        @if ($baru) <p class="mt-2 text-xs text-amber-700">Gambar baru, tersimpan setelah klik Simpan.</p> @endif
                        <label for="unggah_flayer_{{ $kode }}"
                            class="mt-3 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50">
                            <x-cms.ikon nama="unggah" /> Ganti gambar
                        </label>
                    @else
                        <label for="unggah_flayer_{{ $kode }}"
                            class="mt-4 flex cursor-pointer flex-col items-center rounded-lg border-2 border-dashed border-gray-200 px-4 py-7 text-center transition hover:border-green-400 hover:bg-green-50/40">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-500"><x-cms.ikon nama="unggah" class="h-5 w-5" /></span>
                            <span class="mt-2 text-sm font-medium text-gray-700">Pilih gambar</span>
                        </label>
                    @endif

                    <p wire:loading wire:target="flayer_{{ $kode }}" class="mt-2 text-xs text-gray-500">Mengunggah...</p>
                    @error('flayer_' . $kode) <p class="{{ $galat }}">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
    </div>
</form>
