<div class="grid min-h-screen lg:grid-cols-2">

    {{-- Sisi merek (hanya di layar lebar) --}}
    <div class="relative hidden overflow-hidden bg-neutral-950 text-white lg:flex lg:flex-col lg:justify-between lg:p-12">
        <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-green-600/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-24 h-[28rem] w-[28rem] rounded-full bg-green-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.08)_1px,transparent_1px)] bg-size-[22px_22px]"></div>

        <div class="relative flex items-center gap-3">
            {{-- Di panel gelap logo dipakai versi putihnya --}}
            <img src="{{ asset('img/logos/logo.png') }}" alt="Auriga" class="h-10 w-auto brightness-0 invert">
            <span class="h-7 w-px bg-white/20" aria-hidden="true"></span>
            <span class="text-lg font-semibold">QuitCoal</span>
            <span class="rounded bg-white/10 px-1.5 py-0.5 text-[10px] font-medium uppercase tracking-wider text-white/70">CMS</span>
        </div>

        <div class="relative">
            <div class="h-[3px] w-16 bg-green-500"></div>
            <h1 class="mt-6 max-w-md text-4xl font-bold leading-tight">Dari #QuitCoal ke #GoingRenewable</h1>
            <p class="mt-4 max-w-md leading-relaxed text-white/70">
                Menghadirkan energi bersih, terbarukan, dan berkeadilan di Indonesia.
            </p>
        </div>

        <p class="relative text-xs text-white/40">&copy; {{ date('Y') }} Auriga Nusantara</p>
    </div>

    {{-- Form masuk --}}
    <div class="flex items-center justify-center bg-gray-50 px-5 py-12">
        <div class="w-full max-w-sm">

            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <img src="{{ asset('img/logos/logo.png') }}" alt="Auriga" class="h-10 w-auto">
                <span class="h-7 w-px bg-gray-300" aria-hidden="true"></span>
                <span class="text-lg font-semibold text-gray-900">QuitCoal</span>
                <span class="rounded bg-gray-200 px-1.5 py-0.5 text-[10px] font-medium uppercase tracking-wider text-gray-600">CMS</span>
            </div>

            <h2 class="text-2xl font-semibold text-gray-900">Masuk ke CMS</h2>
            <p class="mt-1 text-sm text-gray-500">Kelola konten situs QuitCoal.</p>

            <div class="mt-8 flex flex-col">
            <form wire:submit.prevent="login" class="space-y-5" x-data="{ lihat: false }">

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <div class="relative mt-1.5">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        <input id="email" type="email" wire:model.defer="email" placeholder="nama@auriga.or.id" autocomplete="username" autofocus
                            class="w-full rounded-lg border bg-white py-2.5 pl-9 pr-3 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20 {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300' }}">
                    </div>
                    @error('email')
                        <p class="mt-1.5 flex items-start gap-1.5 text-sm text-red-600">
                            <x-cms.ikon nama="peringatan" class="mt-0.5 h-4 w-4" /> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="relative mt-1.5">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <input id="password" type="password" :type="lihat ? 'text' : 'password'" wire:model.defer="password" placeholder="Password" autocomplete="current-password"
                            class="w-full rounded-lg border bg-white py-2.5 pl-9 pr-10 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20 {{ $errors->has('password') ? 'border-red-400' : 'border-gray-300' }}">
                        <button type="button" @click="lihat = !lihat" :title="lihat ? 'Sembunyikan password' : 'Tampilkan password'"
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-1 text-gray-400 hover:text-gray-700">
                            <x-cms.ikon nama="mata" class="h-4 w-4" />
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 flex items-start gap-1.5 text-sm text-red-600">
                            <x-cms.ikon nama="peringatan" class="mt-0.5 h-4 w-4" /> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled" wire:target="login"
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-green-600 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-green-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 disabled:opacity-60">
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span wire:loading wire:target="login">Memeriksa...</span>
                </button>

            </form>

            {{-- Login biometrik (passkey): hanya tampil kalau browser dan alamatnya mendukung --}}
            {{-- Face unlock lewat kamera. Di browser yang sudah diaktifkan (menu Keamanan) kamera langsung menyala
                 saat halaman dibuka; di browser lain tombolnya tetap ada dan menjelaskan cara mengaktifkannya. --}}
            <div x-data="{
                    dukung: false, aktif: false, terkunci: false, info: false, diminta: false,
                    sibuk: false, berhasil: false, pesan: '', galat: '', dibatalkan: false,
                    urutan: [], langkah: 0, aksi: '', sisa: null,
                    async init() {
                        this.dukung = !!window.WajahQC && WajahQC.dukung();
                        if (!this.dukung) return;
                        this.diminta = WajahQC.diminta(); if (this.diminta) this.info = true;
                        // Server yang memastikan browser ini masih aktif (cookie perangkat): penanda di browser
                        // bisa hilang, dan pendaftarannya bisa sudah dihapus atau terkunci
                        try {
                            const hasil = await WajahQC.periksa(@js(route('wajah.cek')));
                            this.aktif = !!hasil.aktif; this.terkunci = !!hasil.terkunci;
                            if (this.terkunci) this.info = true;
                        } catch (e) {
                            this.aktif = WajahQC.aktif();
                        }
                        if (this.aktif) this.$nextTick(() => this.mulai());
                    },
                    async mulai() {
                        if (this.sibuk) return;
                        this.sibuk = true; this.galat = ''; this.dibatalkan = false;
                        this.urutan = []; this.langkah = 0; this.aksi = ''; this.sisa = null;
                        try {
                            const hasil = await WajahQC.masuk({ tantangan: @js(route('wajah.tantangan')), masuk: @js(route('wajah.masuk')) }, this.$refs.video, {
                                status: (kode, n) => {
                                    this.pesan = WajahQC.tulisan(kode, n, 1);
                                    // aksi-kiri / aksi-kanan / aksi-mulut: perintah yang sedang diminta
                                    this.aksi = kode.startsWith('aksi-') ? kode.slice(5) : '';
                                    if (kode === 'bagus') this.langkah = n;
                                },
                                urutan: (daftar, sisa) => { this.urutan = daftar; this.sisa = sisa; },
                                batal: () => this.dibatalkan,
                            });
                            this.berhasil = true; this.pesan = 'Berhasil, membuka CMS...';
                            location.href = hasil.url;
                        } catch (e) {
                            this.pesan = ''; this.aksi = '';
                            this.sibuk = false;
                            // Terkunci atau pendaftarannya sudah dihapus: kembali ke tombol biasa beserta penjelasannya
                            if (e.kode === 'terkunci' || e.kode === 'belum_terdaftar') {
                                this.terkunci = e.kode === 'terkunci'; this.aktif = false; this.info = true;
                            } else if (e.name !== 'AbortError') {
                                this.galat = WajahQC.pesanGalat(e);
                            }
                        }
                    },
                    batal() { this.dibatalkan = true; },
                }" x-show="dukung" x-cloak wire:ignore :class="aktif ? 'order-first' : 'order-last'">

                <div x-show="aktif" data-wajah>
                    <div class="rounded-xl border border-gray-200 bg-white p-5 text-center shadow-xs">
                        <div class="relative mx-auto h-52 w-52">
                            <div class="h-full w-full overflow-hidden rounded-full bg-gray-900 ring-4 transition-colors"
                                :class="berhasil ? 'ring-green-500' : galat ? 'ring-red-300' : aksi ? 'ring-green-500' : sibuk ? 'ring-green-200' : 'ring-gray-200'">
                                <video x-ref="video" playsinline muted class="h-full w-full -scale-x-100 object-cover" :class="sibuk || berhasil ? '' : 'opacity-0'"></video>
                            </div>
                            <svg x-show="!sibuk && !berhasil" class="absolute inset-0 m-auto h-16 w-16 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            {{-- Panah arah saat diminta menoleh (tampilan kamera seperti cermin: kiri Anda = kiri layar) --}}
                            <span x-show="aksi === 'kiri'" x-cloak class="absolute -left-4 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-green-600 text-white shadow-lg" data-panah="kiri">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                            </span>
                            <span x-show="aksi === 'kanan'" x-cloak class="absolute -right-4 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-green-600 text-white shadow-lg" data-panah="kanan">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                            </span>
                        </div>

                        {{-- Kemajuan urutan perintah --}}
                        <div x-show="urutan.length && sibuk" x-cloak class="mt-4 flex items-center justify-center gap-1.5" aria-hidden="true" data-wajah-langkah>
                            <template x-for="(a, i) in urutan" :key="i">
                                <span class="h-1.5 w-8 rounded-full transition-colors" :class="langkah > i ? 'bg-green-500' : 'bg-gray-200'"></span>
                            </template>
                        </div>

                        <p x-show="pesan" class="mt-3 font-medium text-gray-900" :class="aksi ? 'text-lg' : 'text-sm'" x-text="pesan" data-wajah-pesan></p>
                        <p x-show="sibuk && urutan.length && sisa !== null && sisa <= 1" x-cloak class="mt-1 text-xs text-amber-700"
                            x-text="sisa === 0 ? 'Ini percobaan terakhir sebelum face unlock dikunci.' : 'Sisa ' + sisa + ' percobaan lagi setelah ini.'"></p>
                        <p x-show="galat" x-cloak class="mt-3 text-sm text-red-600" x-text="galat" data-wajah-galat></p>
                        <button type="button" x-show="!sibuk && !berhasil" @click="mulai()" data-wajah-mulai
                            class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-green-600 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-green-700"
                            x-text="galat ? 'Coba lagi dengan wajah' : 'Masuk dengan wajah'"></button>
                        <button type="button" x-show="sibuk && !berhasil" x-cloak @click="batal()"
                            class="mt-3 text-xs font-medium text-gray-500 underline underline-offset-2 hover:text-gray-800">Batal, pakai cara lain</button>
                    </div>
                    <div class="my-6 flex items-center gap-3 text-xs text-gray-400">
                        <span class="h-px flex-1 bg-gray-200"></span> atau <span class="h-px flex-1 bg-gray-200"></span>
                    </div>
                </div>

                {{-- Belum aktif di browser ini: tombol tetap ada supaya jelas kenapa kamera tidak menyala --}}
                <div x-show="!aktif" x-cloak class="mt-3" data-wajah-belum>
                    <button type="button" @click="info = !info" :aria-expanded="info"
                        class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white py-2.5 text-sm font-medium text-gray-800 shadow-xs transition hover:bg-gray-50">
                        <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Masuk dengan wajah
                    </button>
                    <div x-show="info" x-cloak x-transition.opacity class="mt-2 rounded-lg bg-gray-100 px-3 py-3 text-xs leading-relaxed text-gray-600" data-wajah-info>
                        <p x-show="terkunci" class="font-medium text-red-700">Face unlock di jendela browser ini terkunci karena terlalu sering gagal.</p>
                        <p x-show="!terkunci" class="font-medium text-gray-800">Face unlock belum aktif di jendela browser ini.</p>
                        <p class="mt-1">Wajah hanya bisa dipakai di browser tempat ia diaktifkan. Kalau Anda sudah mengaktifkannya di jendela lain, jendela ini dihitung browser berbeda.</p>

                        <div x-show="!diminta" class="mt-2.5">
                            <button type="button" data-wajah-aktifkan
                                @click="WajahQC.minta(); diminta = true; document.querySelector('#email')?.focus()"
                                class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-green-700"
                                x-text="terkunci ? 'Pindai ulang wajah di sini' : 'Aktifkan di jendela ini'"></button>
                        </div>
                        <p x-show="diminta" x-cloak class="mt-2.5 rounded-md bg-green-50 px-2.5 py-2 font-medium text-green-800 ring-1 ring-green-200" data-wajah-diminta>
                            Sekarang masuk sekali dengan password atau sidik jari di atas. Setelah itu Anda langsung diarahkan untuk memindai wajah.
                        </p>
                        <p class="mt-2 text-gray-500">Jendela penyamaran (incognito) tidak bisa mengingatnya: begitu ditutup, harus diaktifkan lagi.</p>
                    </div>
                </div>
            </div>

            {{-- Di perangkat yang sudah pernah didaftarkan (utama): tombol ini pindah ke atas dan halaman
                 langsung meminta wajah/sidik jari tanpa perlu diklik --}}
            <div x-data="{
                    dukung: false, sibuk: false, galat: '', utama: false, metode: 'sidik jari / Face ID',
                    init() {
                        this.dukung = window.PasskeyQC ? PasskeyQC.dukung() : false;
                        if (!this.dukung) return;
                        this.metode = PasskeyQC.metode();
                        this.utama = PasskeyQC.terdaftar();
                        // Kalau face unlock aktif, kamera yang menyala lebih dulu; sidik jari tinggal diklik
                        if (this.utama && !(window.WajahQC && WajahQC.dukung() && WajahQC.aktif())) this.masuk(true);
                    },
                    async masuk(otomatis = false) {
                        this.sibuk = true; this.galat = '';
                        try {
                            const hasil = await PasskeyQC.masuk(@js(route('passkey.opsi')), @js(route('passkey.masuk')));
                            PasskeyQC.tandai(true);
                            location.href = hasil.url;
                        } catch (e) {
                            // Server tidak mengenali perangkat ini lagi (mis. sudah dihapus dari daftar)
                            if (e.status === 422) { PasskeyQC.tandai(false); this.utama = false; }
                            // Permintaan otomatis yang dibatalkan tidak perlu dianggap galat
                            if (!otomatis || e.status) this.galat = PasskeyQC.pesanGalat(e);
                            this.sibuk = false;
                        }
                    },
                }" x-show="dukung" x-cloak wire:ignore :class="utama && 'order-first'">
                <div x-show="!utama" class="my-6 flex items-center gap-3 text-xs text-gray-400">
                    <span class="h-px flex-1 bg-gray-200"></span> atau <span class="h-px flex-1 bg-gray-200"></span>
                </div>
                <button type="button" @click="masuk()" :disabled="sibuk" data-passkey-masuk
                    class="flex w-full items-center justify-center gap-2 rounded-lg py-2.5 text-sm font-medium transition disabled:opacity-60"
                    :class="utama ? 'bg-green-600 py-3! text-white shadow-sm hover:bg-green-700' : 'border border-gray-300 bg-white text-gray-800 shadow-xs hover:bg-gray-50'">
                    <svg class="h-5 w-5" :class="utama ? 'text-white' : 'text-green-600'" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0 1 19.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 0 0 4.5 10.5a7.464 7.464 0 0 1-1.15 3.993m1.989 3.559A11.209 11.209 0 0 0 8.25 10.5a3.75 3.75 0 1 1 7.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 0 1-3.6 9.75m6.633-4.596a18.666 18.666 0 0 1-2.485 5.33" />
                    </svg>
                    <span x-text="sibuk ? 'Menunggu ' + metode + '...' : 'Masuk dengan ' + metode"></span>
                </button>
                <p x-show="utama && !galat" x-cloak class="mt-2 text-center text-xs text-gray-500">Perangkat ini sudah terdaftar, cukup dengan wajah atau sidik jari.</p>
                <p x-show="galat" x-cloak class="mt-2 flex items-start gap-1.5 text-sm text-red-600">
                    <x-cms.ikon nama="peringatan" class="mt-0.5 h-4 w-4" /> <span x-text="galat"></span>
                </p>
                <div x-show="utama" x-cloak class="my-6 flex items-center gap-3 text-xs text-gray-400">
                    <span class="h-px flex-1 bg-gray-200"></span> atau pakai password <span class="h-px flex-1 bg-gray-200"></span>
                </div>
            </div>
            </div>

            {{-- Dibuka lewat alamat IP (mis. 127.0.0.1): passkey tidak bisa dipakai, arahkan ke localhost --}}
            <div x-data="{ lewatIp: /^[0-9.]+$/.test(location.hostname), urlLocalhost: location.href.replace(location.hostname, 'localhost') }"
                x-show="lewatIp" x-cloak wire:ignore data-petunjuk-biometrik
                class="mt-6 flex items-start gap-2 rounded-lg bg-gray-100 px-3 py-2.5 text-xs leading-relaxed text-gray-600">
                <x-cms.ikon nama="info" class="mt-0.5 h-4 w-4 text-gray-400" />
                <p>
                    Login dengan sidik jari / Face ID tidak tersedia di alamat IP.
                    Buka lewat <a :href="urlLocalhost" class="font-medium text-green-700 underline underline-offset-2" x-text="urlLocalhost.replace(/^https?:\/\//, '')"></a>.
                </p>
            </div>

            <a href="/" class="mt-8 inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-900">
                <x-cms.ikon nama="kembali" /> Kembali ke situs
            </a>
        </div>
    </div>

</div>
