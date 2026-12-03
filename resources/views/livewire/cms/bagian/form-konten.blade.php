{{-- Form tambah/ubah konten dua bahasa, dipakai bersama oleh Agenda, Ngopini, Coal Crowd, Regulation,
     Cases, dan Resource. Tiap halaman hanya menyebut kolomnya:

     $aksi         nama method Livewire untuk menyimpan
     $judulHalaman judul halaman, $kembali = [label, url] tautan ke daftarnya
     (halaman tunggal tanpa daftar: $atas = label kecil di atas judul, $keterangan = kalimat di bawahnya,
     $tautanPublik = url "Lihat di situs")
     $kolom        kolom per bahasa: ['model' => 'title', 'label' => 'Judul', 'jenis' => 'teks'|'area'|'editor',
                   'wajib' => bool, 'petunjuk' => '...'] -> properti title_id / title_en
     $kolomUmum    kolom satu bahasa di bawahnya (bentuk sama, 'model' nama properti utuh)
     $samping      blok di kolom kanan: jenis 'status' | 'tanggal' | 'teks' | 'gambar' | 'pdf' --}}
@php
    $bahasa = ['id' => 'Bahasa Indonesia', 'en' => 'English'];
    $kolomUmum = $kolomUmum ?? [];
    $samping = $samping ?? [];
    $kembali = $kembali ?? null;
    $atas = $atas ?? null;
    $keterangan = $keterangan ?? null;
    $tautanPublik = $tautanPublik ?? null;
    $input = 'w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20';
    $label = 'block text-sm font-medium text-gray-700';
    $kartu = 'rounded-xl border border-gray-200 bg-white shadow-sm';
    $galat = 'mt-1.5 text-sm text-red-600';
    $tombolSamping = 'inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50';

@endphp

<form wire:submit.prevent="{{ $aksi }}" class="mx-auto {{ $samping ? 'max-w-6xl' : 'max-w-4xl' }} py-12" x-data="{ lang: 'id' }"
    @keydown.window.ctrl.s.prevent="$wire.{{ $aksi }}()" @keydown.window.meta.s.prevent="$wire.{{ $aksi }}()">

    {{-- Judul dan aksi --}}
    <div class="flex flex-wrap items-end justify-between gap-4 sm:flex-nowrap">
        <div class="min-w-0 flex-1">
            @if ($kembali)
                <a href="{{ $kembali[1] }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-900">
                    <x-cms.ikon nama="kembali" /> {{ $kembali[0] }}
                </a>
            @elseif ($atas)
                <p class="text-xs font-semibold uppercase tracking-wider text-green-700">{{ $atas }}</p>
            @endif
            <h1 class="{{ $kembali ? 'mt-2' : 'mt-1' }} text-2xl font-semibold text-gray-900">{{ $judulHalaman }}</h1>
            @if ($keterangan) <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ $keterangan }}</p> @endif
        </div>

        <div class="flex shrink-0 items-center gap-2">
        @if ($tautanPublik)
            <a href="{{ $tautanPublik }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50">
                Lihat di situs <x-cms.ikon nama="tautan" class="h-3.5 w-3.5 text-gray-400" />
            </a>
        @endif
        <button type="submit" wire:loading.attr="disabled" wire:target="{{ $aksi }}" title="Simpan (Ctrl+S)"
            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 disabled:opacity-60">
            <x-cms.ikon nama="centang" />
            <span wire:loading.remove wire:target="{{ $aksi }}">Simpan</span>
            <span wire:loading wire:target="{{ $aksi }}">Menyimpan...</span>
            <kbd class="hidden xl:inline rounded bg-green-700/60 px-1.5 py-0.5 text-[10px] font-normal text-green-50">Ctrl S</kbd>
        </button>
        </div>
    </div>

    @if (session()->has('success'))
        <div wire:key="berhasil-{{ uniqid() }}" class="mt-6 flex items-center gap-3 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800 ring-1 ring-green-200"
            x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)" x-transition.opacity>
            <x-cms.ikon nama="centang" class="h-5 w-5 text-green-600" /> {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mt-6 flex items-center gap-3 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
            <x-cms.ikon nama="peringatan" class="h-5 w-5 text-red-500" /> {{ session('error') }}
        </div>
    @endif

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

    <div class="mt-6 grid items-start gap-6 {{ $samping ? 'lg:grid-cols-[minmax(0,1fr)_300px]' : '' }}">

        <div class="space-y-6">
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
                        @foreach ($kolom as $k)
                            @include('livewire.cms.bagian.form-konten-isian', ['k' => $k, 'model' => $k['model'] . '_' . $kode, 'kode' => $kode])
                        @endforeach
                    </div>
                @endforeach
            </div>

            {{-- Kolom yang sama untuk kedua bahasa --}}
            @if ($kolomUmum)
                <div class="{{ $kartu }} space-y-6 p-5">
                    @foreach ($kolomUmum as $k)
                        @include('livewire.cms.bagian.form-konten-isian', ['k' => $k, 'model' => $k['model'], 'kode' => null])
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Samping --}}
        @if ($samping)
        <div class="space-y-6">
            @foreach ($samping as $b)
                @php $m = $b['model']; @endphp
                <div class="{{ $kartu }} p-5">
                    <h2 class="text-sm font-semibold text-gray-900">
                        {{ $b['label'] }} @if (!empty($b['wajib'])) <span class="text-red-500">*</span> @endif
                    </h2>
                    @if (!empty($b['petunjuk'])) <p class="mt-0.5 text-xs text-gray-500">{{ $b['petunjuk'] }}</p> @endif

                    @if ($b['jenis'] === 'status')
                        <div class="mt-3 grid grid-cols-2 gap-1 rounded-lg bg-gray-100 p-1">
                            @foreach ($b['pilihan'] ?? ['Y' => 'Aktif', 'N' => 'Nonaktif'] as $nilai => $teks)
                                <label class="cursor-pointer rounded-md py-1.5 text-center text-sm font-medium text-gray-500 transition has-checked:bg-white has-checked:text-gray-900 has-checked:shadow-sm">
                                    <input type="radio" wire:model="{{ $m }}" value="{{ $nilai }}" class="sr-only"> {{ $teks }}
                                </label>
                            @endforeach
                        </div>
                    @elseif ($b['jenis'] === 'tanggal')
                        <input type="date" wire:model="{{ $m }}" class="{{ $input }} mt-3">
                    @elseif ($b['jenis'] === 'teks')
                        <input type="text" wire:model="{{ $m }}" placeholder="{{ $b['placeholder'] ?? '' }}" class="{{ $input }} mt-3">
                    @elseif (in_array($b['jenis'], ['gambar', 'pdf']))
                        @php
                            $baru = $this->{$m};
                            $lama = $b['lama'] ?? null;
                            $adalahGambar = $b['jenis'] === 'gambar';
                            $pratinjau = $adalahGambar
                                ? ($baru && $baru->isPreviewable() ? $baru->temporaryUrl() : ($lama ? asset('storage/' . $lama) : null))
                                : null;
                        @endphp
                        <input id="unggah_{{ $m }}" type="file" accept="{{ $adalahGambar ? 'image/*' : 'application/pdf' }}" wire:model="{{ $m }}" class="sr-only">

                        @if ($pratinjau)
                            <div class="mt-4 flex aspect-video items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-white">
                                <img src="{{ $pratinjau }}" alt="{{ $b['label'] }}" class="max-h-full max-w-full object-contain">
                            </div>
                        @elseif (!$adalahGambar && ($baru || $lama))
                            <div class="mt-4 flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm">
                                <span class="rounded bg-red-100 px-1.5 py-0.5 text-[10px] font-semibold text-red-700">PDF</span>
                                @if ($baru)
                                    <span class="min-w-0 flex-1 truncate text-gray-700">{{ $baru->getClientOriginalName() }}</span>
                                @else
                                    <a href="{{ asset('storage/' . $lama) }}" target="_blank" class="min-w-0 flex-1 truncate text-green-700 hover:underline">{{ basename($lama) }}</a>
                                @endif
                            </div>
                        @endif

                        @if ($baru) <p class="mt-2 text-xs text-amber-700">Berkas baru, tersimpan setelah klik Simpan.</p> @endif

                        @if ($pratinjau || (!$adalahGambar && ($baru || $lama)))
                            <label for="unggah_{{ $m }}" class="{{ $tombolSamping }} mt-3"><x-cms.ikon nama="unggah" /> Ganti {{ $adalahGambar ? 'gambar' : 'PDF' }}</label>
                        @else
                            <label for="unggah_{{ $m }}"
                                class="mt-4 flex cursor-pointer flex-col items-center rounded-lg border-2 border-dashed border-gray-200 px-4 py-7 text-center transition hover:border-green-400 hover:bg-green-50/40">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-500"><x-cms.ikon nama="unggah" class="h-5 w-5" /></span>
                                <span class="mt-2 text-sm font-medium text-gray-700">Pilih {{ $adalahGambar ? 'gambar' : 'PDF' }}</span>
                            </label>
                        @endif
                        <p wire:loading wire:target="{{ $m }}" class="mt-2 text-xs text-gray-500">Mengunggah...</p>
                    @endif

                    @error($m) <p class="{{ $galat }}">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
        @endif
    </div>
</form>
