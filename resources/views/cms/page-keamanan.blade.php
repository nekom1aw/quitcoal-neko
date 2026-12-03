@extends('layouts.admin')
@section('content')
    @php
        $lokal = app()->getLocale();
        $tombol = 'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-medium shadow-sm disabled:opacity-60';
    @endphp

    <div class="mx-auto max-w-3xl py-12"
        x-data="{
            dukung: false,
            sibuk: false,
            pesan: '',
            galat: '',
            nama: '',
            init() {
                this.dukung = PasskeyQC.dukung();
                // Tebakan nama perangkat supaya mudah dikenali di daftar
                const ua = navigator.userAgent;
                this.nama = /iPhone/.test(ua) ? 'iPhone' : /iPad/.test(ua) ? 'iPad' : /Android/.test(ua) ? 'Ponsel Android'
                    : /Mac/.test(ua) ? 'Mac' : /Windows/.test(ua) ? 'PC Windows' : 'Perangkat';
            },
            async daftar() {
                this.sibuk = true; this.galat = ''; this.pesan = '';
                try {
                    await PasskeyQC.daftar(@js(route('cms.passkey.opsi', ['locale' => $lokal])), @js(route('cms.passkey.daftar', ['locale' => $lokal])), this.nama);
                    location.reload();
                } catch (e) {
                    this.galat = PasskeyQC.pesanGalat(e);
                    this.sibuk = false;
                }
            },
            async hapus(id) {
                this.galat = '';
                try {
                    await PasskeyQC.kirim(@js(url($lokal . '/cms/passkey')) + '/' + id, null, 'DELETE');
                    location.reload();
                } catch (e) {
                    this.galat = PasskeyQC.pesanGalat(e);
                }
            },
        }">

        <h1 class="text-2xl font-semibold text-gray-900">Keamanan</h1>
        <p class="mt-1 text-sm text-gray-500">Akun: {{ $akun->nama ?? '-' }} ({{ $akun->email ?? '-' }})</p>

        <div class="mt-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Login biometrik (passkey)</h2>
            <p class="mt-1 text-sm leading-relaxed text-gray-500">
                Daftarkan perangkat ini supaya bisa masuk ke CMS dengan sidik jari, Face ID, atau PIN perangkat, tanpa mengetik password.
                Sidik jari dan wajah tidak pernah dikirim ke server; yang disimpan hanya kunci publik perangkat.
            </p>

            <template x-if="!dukung">
                <div class="mt-4 flex items-start gap-3 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200">
                    <x-cms.ikon nama="info" class="mt-0.5 h-5 w-5 text-amber-500" />
                    <p>Browser atau alamat ini belum mendukung passkey. Passkey butuh HTTPS; saat pengembangan buka lewat <b>http://localhost:8001</b>, bukan 127.0.0.1.</p>
                </div>
            </template>

            <div x-show="dukung" x-cloak class="mt-5 flex flex-wrap items-end gap-3">
                <label class="min-w-52 flex-1 text-xs font-medium text-gray-600">Nama perangkat
                    <input type="text" x-model="nama" maxlength="100"
                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20">
                </label>
                <button type="button" @click="daftar()" :disabled="sibuk || !nama.trim()" class="{{ $tombol }} bg-green-600 text-white hover:bg-green-700">
                    <x-cms.ikon nama="tambah" />
                    <span x-text="sibuk ? 'Menunggu perangkat...' : 'Daftarkan perangkat ini'"></span>
                </button>
            </div>

            <p x-show="galat" x-cloak class="mt-3 flex items-start gap-1.5 text-sm text-red-600">
                <x-cms.ikon nama="peringatan" class="mt-0.5 h-4 w-4" /> <span x-text="galat"></span>
            </p>

            <h3 class="mt-8 text-xs font-semibold uppercase tracking-wide text-gray-500">Perangkat terdaftar</h3>
            <div class="mt-2 divide-y divide-gray-100 rounded-lg border border-gray-200">
                @forelse ($passkey as $p)
                    <div class="flex items-center gap-4 px-4 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-900">{{ $p->nama }}</p>
                            <p class="text-xs text-gray-500">
                                Didaftarkan {{ \Illuminate\Support\Carbon::parse($p->created_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H.i') }} WIB
                                · {{ $p->last_used_at ? 'terakhir dipakai ' . \Illuminate\Support\Carbon::parse($p->last_used_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H.i') . ' WIB' : 'belum pernah dipakai' }}
                            </p>
                        </div>
                        <button type="button" @click="if (confirm('Hapus perangkat ini? Perangkat itu tidak bisa lagi dipakai untuk masuk.')) hapus({{ $p->id }})"
                            class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                            <x-cms.ikon nama="hapus" class="h-3.5 w-3.5" /> Hapus
                        </button>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-sm text-gray-500">Belum ada perangkat terdaftar.</p>
                @endforelse
            </div>

            <p class="mt-4 text-xs text-gray-400">Password tetap bisa dipakai untuk masuk. Kalau perangkat hilang, hapus dari daftar ini.</p>
        </div>
    </div>
@endsection

@push('scripts')
    @include('components.cms.passkey-js')
@endpush
