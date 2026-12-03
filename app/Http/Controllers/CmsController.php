<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CmsController extends Controller
{
    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->to('/');
    }
    public function mapInput()
    {
        return view('cms.map-input');
    }
    public function index()
    {
        return view('cms.pageindex');
    }

    // login
    public function login()
    {
        return view('cms.pagelogin');
    }
    //about
    public function About()
    {
        return view('cms.page-about');
    }

    //account
    public function accountIndex()
    {
        return view('cms.page-account');
    }

    //Ngopini
    public function ngopiniIndex()
    {
        return view("cms.pageindexngopini");
    }

    public function ngopiniInsert()
    {
        return view("cms.pageinsertngopini");
    }
    public function ngopiniEdit($locale, $id)
    {
        return view("cms.pageeditngopini", compact('id'));
    }

    // Keamanan akun: passkey (login biometrik) milik akun yang sedang login
    public function keamanan()
    {
        $akun = \Illuminate\Support\Facades\DB::table('accounts')->where('id', session('account_id'))->first();
        $passkey = \Illuminate\Support\Facades\DB::table('account_passkeys')
            ->where('account_id', session('account_id'))->orderByDesc('id')->get(['id', 'nama', 'created_at', 'last_used_at']);

        $wajah = \Illuminate\Support\Facades\DB::table('account_faces')
            ->where('account_id', session('account_id'))->orderByDesc('id')->get(['id', 'nama', 'gagal', 'created_at', 'last_used_at']);

        return view('cms.page-keamanan', compact('akun', 'passkey', 'wajah'));
    }

    //Artikel
    public function artikelIndex()
    {
        return view('cms.page-index-artikel');
    }

    public function artikelInsert()
    {
        return view('cms.page-form-artikel');
    }

    public function artikelEdit($locale, $id)
    {
        return view('cms.page-form-artikel', compact('id'));
    }

    //Data & Grafik
    public function grafikIndex()
    {
        return view("cms.page-index-grafik");
    }

    // Tanpa ?template=...: galeri pilihan jenis grafik; dengan template: editor berisi contoh datanya
    public function grafikInsert()
    {
        $contoh = \App\Livewire\Cms\PageFormGrafik::contoh();
        $template = request()->query('template');
        if (!is_string($template) || !array_key_exists($template, $contoh)) {
            return view("cms.page-galeri-grafik", compact('contoh'));
        }

        return view("cms.page-form-grafik", compact('template'));
    }

    public function grafikEdit($locale, $id)
    {
        return view("cms.page-form-grafik", compact('id'));
    }

    // Dibuka di jendela TinyMCE; hanya grafik terbit yang bisa di-embed
    public function grafikPilih()
    {
        $daftar = \Illuminate\Support\Facades\DB::table('grafik')
            ->where('terbit', true)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        foreach ($daftar as $item) {
            $pengaturan = \App\Livewire\Cms\PageFormGrafik::bersihkanPengaturan(json_decode($item->pengaturan, true));
            $item->spek = [
                'jenis' => $item->jenis,
                'data' => json_decode($item->data, true),
                'pengaturan' => $pengaturan,
            ];
            $item->tinggiEmbed = $pengaturan['tinggi'] + 170;
        }

        return view('cms.page-pilih-grafik', [
            'daftar' => $daftar,
            'pilihanJenis' => \App\Livewire\Cms\PageFormGrafik::JENIS,
        ]);
    }

    //Aktivitas
    public function activityIndex()
    {
        return view("cms.pageindexaktivitas");
    }

    public function activityInsert()
    {
        return view("cms.pageinsertaktivitas");
    }
    public function activityEdit($locale, $id)
    {
        return view("cms.pageeditaktivitas", compact('id'));
    }

    //background
    //background -> coalcrowd
    public function coalcrowdIndex()
    {
        return view('cms.page-index-coalcrowd');
    }
    public function coalcrowdInsert()
    {
        return view('cms.page-insert-coalcrowd');
    }
    public function coalcrowdEdit($locale, $id)
    {

        return view('cms.page-edit-coalcrowd', compact('id'));
    }

    //background -> coalpermit
    public function coalpermitIndex()
    {
        return view('cms.page-index-coal-permit');
    }

    //background -> regulation
    public function regulationIndex()
    {
        return view('cms.page-index-regulation');
    }
    public function regulationInsert()
    {
        return view('cms.page-insert-regulation');
    }
    public function regulationEdit($locale, $id)
    {

        return view('cms.page-edit-regulation', compact('id'));
    }

    //background -> benchmark price
    public function benchmarkpriceIndex()
    {
        return view('cms.page-index-benchmark-price');
    }

    //background -> coal production
    public function coalproductionIndex()
    {
        return view('cms.page-index-coal-production');
    }

    //background -> coal consumption
    public function coalconsumptionIndex()
    {
        return view('cms.page-index-coal-consumption');
    }
    //background -> mining and deforestation
    public function mininganddeforestationIndex()
    {
        return view('cms.page-index-mining-and-deforestation');
    }

    //coal-ruption -> cases 
    public function casesIndex()
    {
        return view('cms.page-index-cases');
    }
    public function casesInsert()
    {
        return view('cms.page-insert-cases');
    }
    public function casesEdit($locale, $id)
    {

        return view('cms.page-edit-cases', compact('id'));
    }

    //action
    public function actionIndex()
    {
        return view('cms.pageindexaction');
    }
    public function actionInsert()
    {
        return view('cms.pageinsertaction');
    }
    public function actionEdit($locale, $id)
    {

        return view('cms.pageeditaction', compact('id'));
    }
    public function actionPreview($locale, $id)
    {

        return view('cms.pageriviewaction', compact('id'));
    }

    //data -> resource
    public function resourceIndex()
    {
        return view('cms.pageindexresource');
    }
    public function resourceInsert()
    {
        return view('cms.pageinsertresource');
    }
    public function resourceEdit($locale, $id)
    {

        return view('cms.pageeditresource', compact('id'));
    }

    //data Check-pltu
    public function checkpltuIndex()
    {
        return view('cms.page-index-check-pltu');
    }
    public function checkpltuDetail($locale, $id)
    {
        return view('cms.page-detail-check-pltu', compact('id'));
    }


    public function checkpltuInsert()
    {
        return view('cms.page-insert-check-pltu');
    }

    public function checkpltuEdit($locale, $id)
    {
        return view('cms.pageeditcheckpltu', compact('id'));
    }

    public function detailpltuInsert()
    {
        return view('cms.pageinsertdetailpltu');
    }


}
