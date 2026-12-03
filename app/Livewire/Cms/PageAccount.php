<?php

namespace App\Livewire\Cms;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PageAccount extends Component
{
    public $search = '';
    public $page = 1;
    public $perPage = 10;

    public $showModal = false;
    public $modalType = 'create'; // create | edit

    public $accountId;
    public $nama;
    public $email;
    public $password;
    public $role = 'admin';
    public $status = 'Y';

    public function updatedSearch()
    {
        $this->page = 1;
    }

    public function nextPage()
    {
        $this->page++;
    }

    public function prevPage()
    {
        if ($this->page > 1) {
            $this->page--;
        }
    }

    public function resetForm()
    {
        $this->accountId = null;
        $this->nama = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'admin';
        $this->status = 'Y';
        $this->resetErrorBag();
    }

    public function tutup()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function create()
    {
        $this->resetForm();
        $this->modalType = 'create';
        $this->showModal = true;
    }

    public function edit($id)
    {
        $data = DB::table('accounts')->where('id', $id)->first();
        if (!$data) {
            return;
        }

        $this->resetForm();
        $this->accountId = $data->id;
        $this->nama = $data->nama;
        $this->email = $data->email;
        $this->role = $data->role;
        $this->status = $data->status;

        $this->modalType = 'edit';
        $this->showModal = true;
    }

    // Nama lama, masih dipakai tautan/riwayat yang membuka detail
    public function view($id)
    {
        $this->edit($id);
    }

    private function akunSaya(): int
    {
        return (int) session('account_id');
    }

    // Akun yang bisa membuka CMS: role admin dan berstatus aktif. Minimal harus selalu ada satu,
    // kalau tidak, tidak ada lagi yang bisa masuk untuk memperbaikinya.
    private function adminAktifLain(int $selainId): int
    {
        return DB::table('accounts')->where('role', 'admin')->where('status', 'Y')->where('id', '!=', $selainId)->count();
    }

    private function kabar(string $pesan, bool $galat = false): void
    {
        $this->dispatch('kabar', pesan: $pesan, galat: $galat);
    }

    public function save()
    {
        $ubah = $this->modalType === 'edit';

        // Email dipakai untuk login, jadi tidak boleh kembar. Password minimal 8 karakter.
        $this->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:accounts,email' . ($ubah ? ',' . (int) $this->accountId : ''),
            'password' => ($ubah ? 'nullable' : 'required') . '|string|min:8|max:255',
            'role' => 'required|in:admin,super_admin',
            'status' => 'required|in:Y,N',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        if (!$ubah) {
            DB::table('accounts')->insert([
                'nama' => trim($this->nama),
                'email' => trim($this->email),
                'password' => Hash::make($this->password),
                'password_text' => null,
                'role' => $this->role,
                'status' => $this->status,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->kabar('Akun ditambahkan.');
        } else {
            $lama = DB::table('accounts')->where('id', $this->accountId)->first();
            if (!$lama) {
                $this->tutup();

                return;
            }

            $id = (int) $lama->id;
            $tetapBisaMasuk = $this->role === 'admin' && $this->status === 'Y';
            // Akun sendiri tidak boleh dikunci dari form ini, dan admin aktif terakhir tidak boleh hilang
            if ($id === $this->akunSaya() && !$tetapBisaMasuk) {
                $this->addError('status', 'Role dan status akun Anda sendiri tidak bisa diubah dari sini, supaya Anda tidak terkunci dari CMS.');

                return;
            }
            if ($lama->role === 'admin' && $lama->status === 'Y' && !$tetapBisaMasuk && $this->adminAktifLain($id) === 0) {
                $this->addError('status', 'Ini satu-satunya admin aktif. Harus ada minimal satu akun Admin yang aktif.');

                return;
            }

            $updateData = [
                'nama' => trim($this->nama),
                'email' => trim($this->email),
                'role' => $this->role,
                'status' => $this->status,
                'updated_at' => now(),
            ];

            if (!empty($this->password)) {
                $updateData['password'] = Hash::make($this->password);
                $updateData['password_text'] = null;
            }

            DB::table('accounts')->where('id', $id)->update($updateData);
            $this->kabar('Perubahan akun disimpan.');
        }

        $this->tutup();
    }

    public function ubahStatus($id)
    {
        $akun = DB::table('accounts')->where('id', $id)->first();
        if (!$akun) {
            return;
        }
        $aktifkan = $akun->status !== 'Y';

        if (!$aktifkan) {
            if ((int) $akun->id === $this->akunSaya()) {
                return $this->kabar('Akun yang sedang Anda pakai tidak bisa dinonaktifkan.', true);
            }
            if ($akun->role === 'admin' && $this->adminAktifLain((int) $akun->id) === 0) {
                return $this->kabar('Harus ada minimal satu akun Admin yang aktif.', true);
            }
        }

        DB::table('accounts')->where('id', $akun->id)->update(['status' => $aktifkan ? 'Y' : 'N', 'updated_at' => now()]);
        $this->kabar($aktifkan ? 'Akun diaktifkan, bisa masuk lagi.' : 'Akun dinonaktifkan, tidak bisa masuk.');
    }

    public function delete($id)
    {
        $akun = DB::table('accounts')->where('id', $id)->first();
        if (!$akun) {
            return;
        }
        if ((int) $akun->id === $this->akunSaya()) {
            return $this->kabar('Akun yang sedang Anda pakai tidak bisa dihapus.', true);
        }
        if ($akun->role === 'admin' && $akun->status === 'Y' && $this->adminAktifLain((int) $akun->id) === 0) {
            return $this->kabar('Harus ada minimal satu akun Admin yang aktif.', true);
        }

        DB::transaction(function () use ($akun) {
            // Kunci login biometrik dan face unlock milik akun ikut dihapus
            DB::table('account_passkeys')->where('account_id', $akun->id)->delete();
            DB::table('account_faces')->where('account_id', $akun->id)->delete();
            DB::table('accounts')->where('id', $akun->id)->delete();
        });
        $this->kabar('Akun dihapus.');
    }

    public function render()
    {
        $query = DB::table('accounts')
            ->when($this->search, function ($q) {
                $q->where(function ($qq) {
                    $qq->where('nama', 'like', '%' . $this->search . '%')
                       ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            });

        $total = $query->count();
        $lastPage = max(1, (int) ceil($total / $this->perPage));
        $this->page = max(1, min((int) $this->page, $lastPage));

        $accounts = $query
            ->orderByDesc('id')
            ->offset(($this->page - 1) * $this->perPage)
            ->limit($this->perPage)
            ->get(['id', 'nama', 'email', 'role', 'status', 'created_at']);

        $ids = $accounts->pluck('id');

        return view('livewire.cms.page-account', [
            'accounts' => $accounts,
            'lastPage' => $lastPage,
            'total' => $total,
            'awal' => $total ? ($this->page - 1) * $this->perPage + 1 : 0,
            'akhir' => min($total, $this->page * $this->perPage),
            'jumlahSemua' => DB::table('accounts')->count(),
            'jumlahAktif' => DB::table('accounts')->where('status', 'Y')->count(),
            'sayaId' => $this->akunSaya(),
            // Cara masuk selain password yang sudah dipasang tiap akun
            'passkey' => DB::table('account_passkeys')->whereIn('account_id', $ids)->groupBy('account_id')->pluck(DB::raw('count(*)'), 'account_id'),
            'wajah' => DB::table('account_faces')->whereIn('account_id', $ids)->groupBy('account_id')->pluck(DB::raw('count(*)'), 'account_id'),
        ]);
    }
}
