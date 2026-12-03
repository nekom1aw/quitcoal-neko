@php
    $input = 'w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20';
    $label = 'block text-sm font-medium text-gray-700';
    $galat = 'mt-1.5 text-sm text-red-600';
    // Warna lingkaran inisial, tetap untuk tiap akun
    $warna = ['bg-green-100 text-green-700', 'bg-blue-100 text-blue-700', 'bg-amber-100 text-amber-700', 'bg-purple-100 text-purple-700', 'bg-rose-100 text-rose-700', 'bg-teal-100 text-teal-700'];
    $inisial = fn ($nama) => mb_strtoupper(collect(preg_split('/\s+/u', trim((string) $nama)))->filter()->take(2)->map(fn ($k) => mb_substr($k, 0, 1))->implode('')) ?: '?';
    $ubahSendiri = $modalType === 'edit' && (int) $accountId === $sayaId;
@endphp

<div x-data="{ kabar: '', kabarGalat: false, jeda: null }"
    @kabar.window="kabar = $event.detail.pesan; kabarGalat = !!$event.detail.galat; clearTimeout(jeda); jeda = setTimeout(() => kabar = '', kabarGalat ? 4500 : 2800)">

    <div class="mx-auto flex min-h-screen max-w-6xl flex-col py-12">

        {{-- Kepala halaman --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-green-700">Pengaturan</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-900">Account</h1>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Orang yang bisa masuk ke CMS. Akun berstatus Nonaktif tidak bisa masuk, tetapi datanya tetap tersimpan.
                </p>
            </div>
            <button type="button" wire:click="create"
                class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700">
                <x-cms.ikon nama="tambah" /> Tambah akun
            </button>
        </div>

        <div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            {{-- Jumlah dan pencarian --}}
            <div class="flex flex-col gap-3 border-b border-gray-200 bg-gray-50/60 p-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="px-2 text-sm text-gray-600">
                    <span class="font-semibold text-gray-900">{{ $jumlahSemua }}</span> akun
                    <span class="text-gray-300">·</span> {{ $jumlahAktif }} aktif
                    @if ($jumlahSemua - $jumlahAktif > 0) <span class="text-gray-300">·</span> {{ $jumlahSemua - $jumlahAktif }} nonaktif @endif
                </p>

                <div class="relative sm:w-80">
                    <x-cms.ikon nama="cari" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email..."
                        class="w-full rounded-lg border border-gray-300 bg-white py-2 pl-9 pr-8 text-sm shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20">
                    @if ($search)
                        <button type="button" wire:click="$set('search', '')" aria-label="Hapus pencarian"
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                            <x-cms.ikon nama="silang" class="h-3.5 w-3.5" />
                        </button>
                    @endif
                </div>
            </div>

            {{-- Daftar akun --}}
            <div wire:loading.delay.class="opacity-50" wire:target="search, page, ubahStatus, delete" class="transition-opacity">
                @forelse ($accounts as $item)
                    @php
                        $aktif = $item->status === 'Y';
                        $saya = (int) $item->id === $sayaId;
                        $jmlPasskey = (int) ($passkey[$item->id] ?? 0);
                        $jmlWajah = (int) ($wajah[$item->id] ?? 0);
                    @endphp
                    <div wire:key="account-{{ $item->id }}" x-data="{ hapus: false, status: false }" data-akun="{{ $item->email }}"
                        class="flex flex-col gap-3 border-b border-gray-100 p-4 transition-colors last:border-b-0 hover:bg-gray-50/70 sm:flex-row sm:items-center sm:gap-4 sm:p-5">

                        <div class="flex min-w-0 flex-1 items-center gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-sm font-semibold {{ $aktif ? $warna[$item->id % count($warna)] : 'bg-gray-100 text-gray-400' }}">{{ $inisial($item->nama) }}</span>

                            <div class="min-w-0 flex-1">
                                <p class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                    <button type="button" wire:click="edit({{ $item->id }})" class="truncate text-left font-medium hover:text-green-700 {{ $aktif ? 'text-gray-900' : 'text-gray-500' }}">{{ $item->nama }}</button>
                                    @if ($saya) <span class="rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700 ring-1 ring-green-200">Anda</span> @endif
                                    @if ($item->role === 'super_admin')
                                        <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700" title="Saat ini hanya role Admin yang bisa membuka CMS">Super Admin</span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">Admin</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 truncate text-sm text-gray-500">{{ $item->email }}</p>
                                <p class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-gray-400">
                                    <span>Dibuat {{ $item->created_at ? \Illuminate\Support\Carbon::parse($item->created_at)->format('d/m/Y') : '-' }}</span>
                                    @if ($jmlPasskey) <span class="text-gray-300">·</span> <span class="text-gray-500" title="Perangkat untuk login sidik jari / Face ID">Sidik jari / Face ID: {{ $jmlPasskey }}</span> @endif
                                    @if ($jmlWajah) <span class="text-gray-300">·</span> <span class="text-gray-500" title="Browser dengan face unlock kamera">Face unlock: {{ $jmlWajah }}</span> @endif
                                </p>
                            </div>
                        </div>

                        {{-- Status dan aksi --}}
                        <div class="flex shrink-0 items-center gap-1">
                            <button type="button" role="switch" aria-checked="{{ $aktif ? 'true' : 'false' }}"
                                @if ($saya) disabled title="Akun yang sedang Anda pakai tidak bisa dinonaktifkan" @else @click="status = true" title="{{ $aktif ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}" @endif
                                class="inline-flex items-center gap-2 rounded-md px-2 py-1.5 text-xs font-medium hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:bg-transparent">
                                <span class="relative inline-flex h-5 w-9 shrink-0 rounded-full transition-colors {{ $aktif ? 'bg-green-600' : 'bg-gray-300' }}">
                                    <span class="absolute left-0.5 top-0.5 h-4 w-4 rounded-full bg-white shadow-sm transition-transform {{ $aktif ? 'translate-x-4' : '' }}"></span>
                                </span>
                                <span class="w-14 text-left {{ $aktif ? 'text-green-700' : 'text-gray-500' }}">{{ $aktif ? 'Aktif' : 'Nonaktif' }}</span>
                            </button>

                            <span class="mx-1 h-5 w-px bg-gray-200" aria-hidden="true"></span>

                            <button type="button" wire:click="edit({{ $item->id }})" title="Ubah" aria-label="Ubah akun"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-900">
                                <x-cms.ikon nama="pensil" class="h-4 w-4" />
                            </button>
                            <button type="button" aria-label="Hapus akun"
                                @if ($saya) disabled title="Akun yang sedang Anda pakai tidak bisa dihapus" @else @click="hapus = true" title="Hapus" @endif
                                class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-400 hover:bg-red-50 hover:text-red-600 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:text-gray-400">
                                <x-cms.ikon nama="hapus" class="h-4 w-4" />
                            </button>
                        </div>

                        @unless ($saya)
                            {{-- Konfirmasi aktif/nonaktif --}}
                            <div x-show="status" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 p-4 backdrop-blur-[2px]">
                                <div @click.outside="status = false" @keydown.escape.window="status = false" role="dialog" aria-modal="true" class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full {{ $aktif ? 'bg-amber-50 text-amber-600' : 'bg-green-50 text-green-600' }}">
                                        <x-cms.ikon nama="{{ $aktif ? 'peringatan' : 'centang' }}" class="h-5 w-5" />
                                    </div>
                                    <h3 class="mt-3 text-sm font-semibold text-gray-900">{{ $aktif ? 'Nonaktifkan akun ini?' : 'Aktifkan akun ini?' }}</h3>
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $item->nama }} ({{ $item->email }})
                                        {{ $aktif ? 'tidak akan bisa masuk ke CMS sampai diaktifkan lagi. Datanya tetap tersimpan.' : 'akan bisa masuk ke CMS lagi.' }}
                                    </p>
                                    <div class="mt-5 flex justify-end gap-2">
                                        <button type="button" @click="status = false" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                                        <button type="button" wire:click="ubahStatus({{ $item->id }})" @click="status = false"
                                            class="rounded-lg px-3 py-1.5 text-sm font-medium text-white {{ $aktif ? 'bg-amber-600 hover:bg-amber-700' : 'bg-green-600 hover:bg-green-700' }}">
                                            {{ $aktif ? 'Ya, nonaktifkan' : 'Ya, aktifkan' }}
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Konfirmasi hapus --}}
                            <div x-show="hapus" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 p-4 backdrop-blur-[2px]">
                                <div @click.outside="hapus = false" @keydown.escape.window="hapus = false" role="dialog" aria-modal="true" class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-50 text-red-600">
                                        <x-cms.ikon nama="hapus" class="h-5 w-5" />
                                    </div>
                                    <h3 class="mt-3 text-sm font-semibold text-gray-900">Hapus akun ini?</h3>
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $item->nama }} ({{ $item->email }}) akan dihapus permanen beserta login sidik jari dan face unlock-nya.
                                        Kalau hanya ingin mencegahnya masuk, cukup nonaktifkan.
                                    </p>
                                    <div class="mt-5 flex justify-end gap-2">
                                        <button type="button" @click="hapus = false" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                                        <button type="button" wire:click="delete({{ $item->id }})" @click="hapus = false" class="rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Ya, hapus</button>
                                    </div>
                                </div>
                            </div>
                        @endunless
                    </div>
                @empty
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                            <x-cms.ikon nama="cari" class="h-5 w-5" />
                        </div>
                        <p class="mt-3 text-sm font-medium text-gray-900">{{ $search ? 'Tidak ada akun yang cocok dengan "' . $search . '"' : 'Belum ada akun' }}</p>
                        <p class="mt-1 text-sm text-gray-500">{{ $search ? 'Coba nama atau email lain.' : 'Klik "Tambah akun" untuk membuat yang pertama.' }}</p>
                    </div>
                @endforelse
            </div>

            @if ($total > 0)
                <div class="border-t border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs text-gray-500 sm:px-5">
                    Menampilkan <span class="font-medium text-gray-700">{{ $awal }}–{{ $akhir }}</span> dari <span class="font-medium text-gray-700">{{ $total }}</span> akun
                </div>
            @endif
        </div>

        <div class="mt-auto pt-8">
            @include('components.pagination', ['page' => $page, 'lastPage' => $lastPage])
        </div>
    </div>

    {{-- Form tambah / ubah akun --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/40 p-4 backdrop-blur-[2px]"
            x-data="{ lihat: false }" @keydown.escape.window="$wire.tutup()" data-form-akun>
            <form wire:submit.prevent="save" @click.outside="$wire.tutup()" class="my-auto w-full max-w-lg rounded-xl bg-white shadow-xl" role="dialog" aria-modal="true">

                <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">{{ $modalType === 'create' ? 'Tambah akun' : 'Ubah akun' }}</h2>
                        <p class="mt-0.5 text-sm text-gray-500">{{ $modalType === 'create' ? 'Akun baru bisa langsung masuk dengan email dan password ini.' : 'Kosongkan password kalau tidak ingin menggantinya.' }}</p>
                    </div>
                    <button type="button" wire:click="tutup" aria-label="Tutup" class="rounded-md p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                        <x-cms.ikon nama="silang" class="h-4 w-4" />
                    </button>
                </div>

                <div class="space-y-5 px-6 py-5">
                    <div>
                        <label for="akun_nama" class="{{ $label }}">Nama <span class="text-red-500">*</span></label>
                        <input id="akun_nama" type="text" wire:model="nama" autocomplete="off" x-init="$nextTick(() => $el.focus())"
                            class="{{ $input }} mt-1.5 @error('nama') border-red-400! @enderror">
                        @error('nama') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="akun_email" class="{{ $label }}">Email <span class="text-red-500">*</span></label>
                        <input id="akun_email" type="email" wire:model="email" autocomplete="off" placeholder="nama@auriga.or.id"
                            class="{{ $input }} mt-1.5 @error('email') border-red-400! @enderror">
                        <p class="mt-1 text-xs text-gray-400">Dipakai untuk masuk ke CMS.</p>
                        @error('email') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="akun_password" class="{{ $label }}">
                            {{ $modalType === 'create' ? 'Password' : 'Password baru' }}
                            @if ($modalType === 'create') <span class="text-red-500">*</span> @else <span class="font-normal text-gray-400">(opsional)</span> @endif
                        </label>
                        <div class="relative mt-1.5">
                            <input id="akun_password" type="password" :type="lihat ? 'text' : 'password'" wire:model="password" autocomplete="new-password"
                                placeholder="{{ $modalType === 'create' ? 'Minimal 8 karakter' : 'Kosongkan jika tidak diganti' }}"
                                class="{{ $input }} pr-10 @error('password') border-red-400! @enderror">
                            <button type="button" @click="lihat = !lihat" :title="lihat ? 'Sembunyikan password' : 'Tampilkan password'"
                                class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-1 text-gray-400 hover:text-gray-700">
                                <x-cms.ikon nama="mata" class="h-4 w-4" />
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-400">Minimal 8 karakter. Password disimpan terenkripsi dan tidak bisa dilihat lagi setelah disimpan.</p>
                        @error('password') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>

                    <fieldset @disabled($ubahSendiri)>
                        <legend class="{{ $label }}">Role</legend>
                        <div class="mt-1.5 grid gap-2 sm:grid-cols-2">
                            @foreach (['admin' => ['Admin', 'Bisa membuka dan mengelola seluruh CMS.'], 'super_admin' => ['Super Admin', 'Saat ini belum bisa membuka CMS.']] as $nilai => [$nama_role, $ket])
                                <label class="cursor-pointer rounded-lg border border-gray-200 p-3 transition has-checked:border-green-600 has-checked:bg-green-50/60 has-checked:ring-1 has-checked:ring-green-600 has-disabled:cursor-not-allowed has-disabled:opacity-60">
                                    <input type="radio" wire:model="role" value="{{ $nilai }}" class="sr-only">
                                    <span class="block text-sm font-medium text-gray-900">{{ $nama_role }}</span>
                                    <span class="mt-0.5 block text-xs text-gray-500">{{ $ket }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset @disabled($ubahSendiri)>
                        <legend class="{{ $label }}">Status</legend>
                        <div class="mt-1.5 grid grid-cols-2 gap-1 rounded-lg bg-gray-100 p-1 has-disabled:opacity-60">
                            @foreach (['Y' => 'Aktif', 'N' => 'Nonaktif'] as $nilai => $teks)
                                <label class="cursor-pointer rounded-md py-1.5 text-center text-sm font-medium text-gray-500 transition has-checked:bg-white has-checked:text-gray-900 has-checked:shadow-sm has-disabled:cursor-not-allowed">
                                    <input type="radio" wire:model="status" value="{{ $nilai }}" class="sr-only"> {{ $teks }}
                                </label>
                            @endforeach
                        </div>
                        @if ($ubahSendiri)
                            <p class="mt-1.5 text-xs text-gray-400">Role dan status akun yang sedang Anda pakai tidak bisa diubah, supaya Anda tidak terkunci dari CMS.</p>
                        @endif
                        @error('status') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                        @error('role') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </fieldset>
                </div>

                <div class="flex justify-end gap-2 rounded-b-xl border-t border-gray-100 bg-gray-50/60 px-6 py-4">
                    <button type="button" wire:click="tutup" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 disabled:opacity-60">
                        <x-cms.ikon nama="centang" />
                        <span wire:loading.remove wire:target="save">{{ $modalType === 'create' ? 'Tambah akun' : 'Simpan' }}</span>
                        <span wire:loading wire:target="save">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Kabar singkat setelah menyimpan, mengubah status, atau menghapus --}}
    <div x-show="kabar" x-transition.opacity.duration.200ms x-cloak role="status" aria-live="polite"
        class="fixed bottom-6 left-1/2 z-[60] flex -translate-x-1/2 items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-white shadow-lg"
        :class="kabarGalat ? 'bg-red-600' : 'bg-gray-900'">
        <span x-show="!kabarGalat"><x-cms.ikon nama="centang" class="h-4 w-4 text-green-400" /></span>
        <span x-show="kabarGalat" x-cloak><x-cms.ikon nama="peringatan" class="h-4 w-4" /></span>
        <span x-text="kabar"></span>
    </div>

</div>
