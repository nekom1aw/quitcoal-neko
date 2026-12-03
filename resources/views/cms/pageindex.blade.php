@extends('layouts.admin')
@section('content')
    @php
        $lokal = app()->getLocale();
        $urlWajah = route('cms.keamanan', ['locale' => $lokal]) . '#wajah';
    @endphp

    {{-- Tawaran login wajah/sidik jari: hanya di perangkat yang punya biometrik dan belum didaftarkan --}}
    <div class="mx-auto -mb-4 max-w-6xl pt-12" x-cloak x-show="tampil" data-tawaran-biometrik
        x-data="{
            tampil: false, sibuk: false, galat: '', berhasil: false, metode: '',
            async init() {
                if (!window.PasskeyQC || !PasskeyQC.dukung() || PasskeyQC.terdaftar() || PasskeyQC.ditolak()) return;
                if (!(await PasskeyQC.adaBiometrik())) return;
                this.metode = PasskeyQC.metode();
                this.tampil = true;
            },
            async aktifkan() {
                this.sibuk = true; this.galat = '';
                try {
                    await PasskeyQC.daftar(@js(route('cms.passkey.opsi', ['locale' => $lokal])), @js(route('cms.passkey.daftar', ['locale' => $lokal])), PasskeyQC.namaPerangkat());
                    PasskeyQC.tandai(true);
                    this.berhasil = true;
                } catch (e) {
                    // Perangkat ini ternyata sudah terdaftar: cukup ditandai
                    if (e.name === 'InvalidStateError') { PasskeyQC.tandai(true); this.berhasil = true; }
                    else this.galat = PasskeyQC.pesanGalat(e);
                }
                this.sibuk = false;
            },
            nanti() { PasskeyQC.tolak(); this.tampil = false; },
        }">
        <div class="flex flex-wrap items-center gap-4 rounded-xl border border-green-200 bg-green-50 px-5 py-4">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-green-600 ring-1 ring-green-200">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0 1 19.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 0 0 4.5 10.5a7.464 7.464 0 0 1-1.15 3.993m1.989 3.559A11.209 11.209 0 0 0 8.25 10.5a3.75 3.75 0 1 1 7.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 0 1-3.6 9.75m6.633-4.596a18.666 18.666 0 0 1-2.485 5.33" />
                </svg>
            </span>

            <div class="min-w-0 flex-1" x-show="!berhasil">
                <p class="text-sm font-semibold text-gray-900">Masuk lebih cepat dengan <span x-text="metode"></span></p>
                <p class="mt-0.5 text-sm text-gray-600">Aktifkan di perangkat ini, lalu login berikutnya cukup dengan wajah atau sidik jari, tanpa mengetik password.</p>
                <p x-show="galat" x-cloak class="mt-1 text-sm text-red-600" x-text="galat"></p>
            </div>
            <div class="flex shrink-0 items-center gap-2" x-show="!berhasil">
                <button type="button" @click="nanti()" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-600 hover:bg-green-100">Nanti saja</button>
                <button type="button" @click="aktifkan()" :disabled="sibuk" data-aktifkan-biometrik
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 disabled:opacity-60"
                    x-text="sibuk ? 'Menunggu perangkat...' : 'Aktifkan'"></button>
            </div>

            <div class="min-w-0 flex-1" x-show="berhasil" x-cloak>
                <p class="text-sm font-semibold text-gray-900">Sudah aktif di perangkat ini</p>
                <p class="mt-0.5 text-sm text-gray-600">
                    Login berikutnya, halaman masuk langsung meminta wajah atau sidik jari.
                    Perangkat terdaftar bisa dilihat dan dihapus di
                    <a href="{{ route('cms.keamanan', ['locale' => $lokal]) }}" class="font-medium text-green-700 underline underline-offset-2">Keamanan</a>.
                </p>
            </div>
            <button type="button" x-show="berhasil" x-cloak @click="tampil = false" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-600 hover:bg-green-100">Tutup</button>
        </div>
    </div>

    {{-- Tawaran face unlock lewat kamera: di browser yang punya kamera dan belum mengaktifkannya --}}
    <div class="mx-auto -mb-4 max-w-6xl pt-12" x-cloak x-show="tampil" data-tawaran-wajah
        x-data="{
            tampil: false,
            async init() {
                if (!window.WajahQC || !WajahQC.dukung()) return;
                // Datang dari tombol Aktifkan di halaman login: langsung ke pemindaian wajah
                if (WajahQC.diminta()) { location.replace(@js($urlWajah)); return; }
                if (WajahQC.aktif() || WajahQC.ditunda()) return;
                try { if ((await WajahQC.periksa(@js(route('wajah.cek')))).aktif) return; } catch (e) { return; }
                this.tampil = true;
            },
            nanti() { WajahQC.tunda(); this.tampil = false; },
        }">
        <div class="flex flex-wrap items-center gap-4 rounded-xl border border-gray-200 bg-white px-5 py-4 shadow-sm">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-50 text-green-600">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-gray-900">Face unlock belum aktif di browser ini</p>
                <p class="mt-0.5 text-sm text-gray-600">Aktifkan supaya halaman login di browser ini langsung mengenali wajah Anda lewat kamera.</p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <button type="button" @click="nanti()" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100">Nanti saja</button>
                <a href="{{ route('cms.keamanan', ['locale' => $lokal]) }}#wajah" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700">Aktifkan</a>
            </div>
        </div>
    </div>

    <livewire:cms.pageindex />
@endsection

@push('scripts')
    @include('components.cms.passkey-js')
    @include('components.cms.wajah-js')
@endpush
