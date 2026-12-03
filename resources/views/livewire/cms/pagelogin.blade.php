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

            <form wire:submit.prevent="login" class="mt-8 space-y-5" x-data="{ lihat: false }">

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
            <div x-data="{
                    dukung: false, sibuk: false, galat: '',
                    init() { this.dukung = window.PasskeyQC ? PasskeyQC.dukung() : false; },
                    async masuk() {
                        this.sibuk = true; this.galat = '';
                        try {
                            const hasil = await PasskeyQC.masuk(@js(route('passkey.opsi')), @js(route('passkey.masuk')));
                            location.href = hasil.url;
                        } catch (e) {
                            this.galat = PasskeyQC.pesanGalat(e);
                            this.sibuk = false;
                        }
                    },
                }" x-show="dukung" x-cloak wire:ignore>
                <div class="my-6 flex items-center gap-3 text-xs text-gray-400">
                    <span class="h-px flex-1 bg-gray-200"></span> atau <span class="h-px flex-1 bg-gray-200"></span>
                </div>
                <button type="button" @click="masuk()" :disabled="sibuk" data-passkey-masuk
                    class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white py-2.5 text-sm font-medium text-gray-800 shadow-xs transition hover:bg-gray-50 disabled:opacity-60">
                    <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0 1 19.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 0 0 4.5 10.5a7.464 7.464 0 0 1-1.15 3.993m1.989 3.559A11.209 11.209 0 0 0 8.25 10.5a3.75 3.75 0 1 1 7.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 0 1-3.6 9.75m6.633-4.596a18.666 18.666 0 0 1-2.485 5.33" />
                    </svg>
                    <span x-text="sibuk ? 'Menunggu perangkat...' : 'Masuk dengan sidik jari / Face ID'"></span>
                </button>
                <p x-show="galat" x-cloak class="mt-2 flex items-start gap-1.5 text-sm text-red-600">
                    <x-cms.ikon nama="peringatan" class="mt-0.5 h-4 w-4" /> <span x-text="galat"></span>
                </p>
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
