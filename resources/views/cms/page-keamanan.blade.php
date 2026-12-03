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
                this.nama = PasskeyQC.namaPerangkat();
            },
            async daftar() {
                this.sibuk = true; this.galat = ''; this.pesan = '';
                try {
                    await PasskeyQC.daftar(@js(route('cms.passkey.opsi', ['locale' => $lokal])), @js(route('cms.passkey.daftar', ['locale' => $lokal])), this.nama);
                    PasskeyQC.tandai(true);
                    location.reload();
                } catch (e) {
                    if (e.name === 'InvalidStateError') PasskeyQC.tandai(true);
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
                Daftarkan perangkat ini supaya bisa masuk ke CMS dengan wajah (Face ID, Windows Hello), sidik jari, atau PIN perangkat, tanpa mengetik password.
                Setelah terdaftar, halaman login di perangkat ini langsung meminta wajah atau sidik jari.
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

        {{-- Face unlock lewat kamera --}}
        <div id="wajah" class="mt-6 scroll-mt-24 rounded-xl border border-gray-200 bg-white p-6 shadow-sm" data-wajah-kartu
            x-data="{
                dukung: false, aktif: false, sibuk: false, pesan: '', galat: '', sukses: '', dibatalkan: false, nama: '',
                buka: false, sampel: 0, selesai: false,
                init() {
                    this.dukung = !!window.WajahQC && WajahQC.dukung();
                    this.aktif = this.dukung && WajahQC.aktif();
                    this.nama = PasskeyQC.namaPerangkat();
                    // Datang dari tombol Aktifkan di halaman login
                    if (this.dukung && WajahQC.diminta()) {
                        WajahQC.selesaiMinta();
                        this.$nextTick(() => { this.$el.scrollIntoView({ block: 'start' }); this.daftar(); });
                    }
                },
                // Pemindaian berjalan di jendela pop-up dengan tampilan kamera besar
                async daftar() {
                    if (this.sibuk) return;
                    this.buka = true; this.sampel = 0; this.selesai = false;
                    this.sibuk = true; this.galat = ''; this.sukses = ''; this.dibatalkan = false;
                    try {
                        await WajahQC.daftar(@js(route('cms.wajah.daftar', ['locale' => $lokal])), this.$refs.video, this.nama, {
                            status: (kode, n) => { this.pesan = WajahQC.tulisan(kode, n, 3); if (kode === 'sampel') this.sampel = n; },
                            batal: () => this.dibatalkan,
                        });
                        this.selesai = true; this.pesan = ''; this.sibuk = false;
                        setTimeout(() => location.reload(), 1400);
                    } catch (e) {
                        this.pesan = ''; this.sibuk = false;
                        if (e.name === 'AbortError') this.buka = false;
                        else this.galat = WajahQC.pesanGalat(e);
                    }
                },
                // Saat masih memindai, menutup berarti membatalkan (kamera dimatikan dulu)
                tutup() {
                    if (this.sibuk) this.dibatalkan = true;
                    else if (!this.selesai) { this.buka = false; this.galat = ''; }
                },
                async hapusWajah(id) {
                    this.galat = '';
                    try {
                        const hasil = await PasskeyQC.kirim(@js(url($lokal . '/cms/wajah')) + '/' + id, null, 'DELETE');
                        if (hasil.perangkatIni) WajahQC.tandai(false);
                        location.reload();
                    } catch (e) {
                        this.galat = WajahQC.pesanGalat(e);
                    }
                },
            }">
            <h2 class="text-base font-semibold text-gray-900">Face unlock (kamera)</h2>
            <p class="mt-1 text-sm leading-relaxed text-gray-500">
                Untuk perangkat tanpa Face ID atau Windows Hello, misalnya Mac: masuk ke CMS dengan wajah lewat kamera.
                Setelah diaktifkan, halaman login di browser ini langsung menyalakan kamera dan mengenali wajah Anda.
                Yang disimpan hanya ciri wajah berupa angka (terenkripsi), bukan foto, dan gambar kamera tidak dikirim ke server.
            </p>

            <div class="mt-4 flex items-start gap-3 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200">
                <x-cms.ikon nama="info" class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" />
                <p>
                    Pengenalan wajah lewat kamera biasa tidak seaman Touch ID, Face ID, atau password.
                    Karena itu hanya berlaku di browser yang didaftarkan, meminta tiga gerakan acak (tengok kiri, tengok kanan, buka mulut) supaya foto dan video rekaman tidak bisa dipakai,
                    dan terkunci setelah 5 percobaan yang tidak berhasil. Jangan aktifkan di komputer yang dipakai bersama.
                </p>
            </div>

            <template x-if="!dukung">
                <p class="mt-4 text-sm text-gray-500">Kamera tidak tersedia di browser atau alamat ini (butuh HTTPS atau http://localhost).</p>
            </template>

            <div x-show="dukung" x-cloak class="mt-5 flex flex-wrap items-end gap-3">
                <label class="min-w-56 flex-1 text-xs font-medium text-gray-600">Nama perangkat
                    <input type="text" x-model="nama" maxlength="100" :disabled="sibuk"
                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20">
                </label>
                <button type="button" @click="daftar()" :disabled="sibuk || !nama.trim()" data-wajah-daftar class="{{ $tombol }} bg-green-600 text-white hover:bg-green-700">
                    <x-cms.ikon nama="tambah" />
                    <span x-text="aktif ? 'Pindai ulang wajah di browser ini' : 'Aktifkan face unlock di browser ini'"></span>
                </button>
            </div>
            <p x-show="dukung" x-cloak class="mt-2 text-xs text-gray-400">Kamera akan terbuka di jendela pop-up. Duduk di tempat terang dan lihat lurus ke kamera.</p>

            <p x-show="galat && !buka" x-cloak class="mt-3 flex items-start gap-1.5 text-sm text-red-600" data-wajah-galat>
                <x-cms.ikon nama="peringatan" class="mt-0.5 h-4 w-4" /> <span x-text="galat"></span>
            </p>

            {{-- Pop-up pemindaian wajah: tampilan kamera besar --}}
            <div x-show="buka" x-cloak x-transition.opacity @keydown.escape.window="buka && tutup()" data-wajah-modal
                class="fixed inset-0 z-[60] flex items-center justify-center overflow-y-auto bg-gray-900/70 p-4 backdrop-blur-sm">
                <div role="dialog" aria-modal="true" aria-label="Pindai wajah" class="my-auto w-full max-w-md rounded-2xl bg-white p-6 text-center shadow-2xl sm:p-8">
                    <h3 class="text-lg font-semibold text-gray-900" x-text="selesai ? 'Face unlock aktif' : (aktif ? 'Pindai ulang wajah' : 'Pindai wajah')"></h3>
                    <p class="mt-1 text-sm text-gray-500" x-show="!selesai">Lihat lurus ke kamera dan tahan sebentar sampai tiga pemindaian selesai.</p>
                    <p class="mt-1 text-sm text-gray-500" x-show="selesai" x-cloak>Login berikutnya di browser ini langsung mengenali wajah Anda.</p>

                    <div class="relative mx-auto mt-6 aspect-square w-72 max-w-full overflow-hidden rounded-full bg-gray-900 ring-8 transition-colors sm:w-80"
                        :class="selesai ? 'ring-green-500' : galat ? 'ring-red-300' : sibuk ? 'ring-green-200' : 'ring-gray-200'">
                        <video x-ref="video" playsinline muted class="h-full w-full -scale-x-100 object-cover" :class="sibuk ? '' : 'opacity-0'"></video>
                        <span x-show="selesai" x-cloak class="absolute inset-0 flex items-center justify-center bg-green-600 text-white">
                            <x-cms.ikon nama="centang" class="h-24 w-24" />
                        </span>
                        <svg x-show="!sibuk && !selesai" class="absolute inset-0 m-auto h-24 w-24 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>

                    {{-- Kemajuan tiga pemindaian --}}
                    <div class="mt-5 flex items-center justify-center gap-2" aria-hidden="true">
                        <template x-for="n in 3" :key="n">
                            <span class="h-1.5 w-10 rounded-full transition-colors" :class="selesai || sampel >= n ? 'bg-green-500' : 'bg-gray-200'"></span>
                        </template>
                    </div>

                    <p class="mt-4 min-h-6 text-base font-medium text-gray-900" x-text="pesan" x-show="!galat" data-wajah-pesan></p>
                    <p x-show="galat" x-cloak class="mt-4 text-sm text-red-600" x-text="galat" data-wajah-galat-modal></p>

                    <div class="mt-5 flex items-center justify-center gap-2" x-show="!selesai">
                        <button type="button" x-show="galat" x-cloak @click="daftar()" class="{{ $tombol }} bg-green-600 text-white hover:bg-green-700">Coba lagi</button>
                        <button type="button" @click="tutup()" data-wajah-batal
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                            x-text="sibuk ? 'Batal' : 'Tutup'"></button>
                    </div>
                </div>
            </div>

            <h3 class="mt-8 text-xs font-semibold uppercase tracking-wide text-gray-500">Browser dengan face unlock</h3>
            <div class="mt-2 divide-y divide-gray-100 rounded-lg border border-gray-200" data-wajah-daftar-perangkat>
                @forelse ($wajah as $w)
                    <div class="flex items-center gap-4 px-4 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-900">
                                {{ $w->nama }}
                                @if ($w->gagal >= 5) <span class="ml-1 rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700">Terkunci</span> @endif
                            </p>
                            <p class="text-xs text-gray-500">
                                Diaktifkan {{ \Illuminate\Support\Carbon::parse($w->created_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H.i') }} WIB
                                · {{ $w->last_used_at ? 'terakhir dipakai ' . \Illuminate\Support\Carbon::parse($w->last_used_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H.i') . ' WIB' : 'belum pernah dipakai' }}
                            </p>
                        </div>
                        <button type="button" @click="if (confirm('Hapus face unlock ini? Browser itu tidak bisa lagi masuk dengan wajah.')) hapusWajah({{ $w->id }})"
                            class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                            <x-cms.ikon nama="hapus" class="h-3.5 w-3.5" /> Hapus
                        </button>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-sm text-gray-500">Belum ada browser yang memakai face unlock.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('components.cms.passkey-js')
    @include('components.cms.wajah-js')
@endpush
