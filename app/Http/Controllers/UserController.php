<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //

    //Index
    public function Index()
    {
        return view("user.pageindex");
    }

    //PageAbout
    public function About()
    {
        return view("user.page-about");
    }

    //Activity
    public function activityIndex()
    {
        return view("user.pageindexactivity");
    }

   


    //Background -> Coal Crowd
    public function coalcrowdIndex()
    {
        return view("user.page-index-coal-crowd");
    }
    //Background -> Coal Permit
    public function coalpermitIndex()
    {
        return view("user.page-index-coal-permit");
    }

    //Background ->Regulation
    public function regulationIndex()
    {
        return view("user.page-index-regulation");
    }

    //Background -> Benchmark Price
    public function benchmarkpriceIndex()
    {
        return view("user.page-index-benchmark-price");
    }
    //Background -> Coal Production
    public function coalproductionIndex()
    {
        return view("user.page-index-coal-production");
    }
    //Background -> Coal Consumption
    public function coalconsumptionIndex()
    {
        return view("user.page-index-coal-consumption");
    }
    //Background -> Mining and Deforestation
    public function mininganddeforestationIndex()
    {
        return view("user.page-index-mining-and-deforestation");
    }

    //Action
    // Ngopini; kolom English yang kosong memakai versi Indonesia
    private function ngopiniUntukTampil($n)
    {
        $en = app()->getLocale() === 'en';
        $n->judul = ($en ? $n->judul_en : null) ?: $n->judul_id;
        $n->deskripsi = trim(strip_tags((string) (($en ? $n->deskripsi_en : null) ?: $n->deskripsi_id)));
        $isiEn = $en ? (string) ($n->isi_en ?? '') : '';
        $n->isi = trim(strip_tags($isiEn, '<img><iframe><video>')) !== '' ? $isiEn : $n->isi_id;
        $n->flayer = ($en ? $n->flayer_en : null) ?: $n->flayer_id;
        $n->tanggal = \Illuminate\Support\Carbon::parse($n->created_at)->locale(app()->getLocale())->translatedFormat('j F Y');

        return $n;
    }

    public function ngopiniIndex()
    {
        $daftar = \Illuminate\Support\Facades\DB::table('ngopini')->orderByDesc('created_at')->orderByDesc('id')->get()
            ->map(fn ($n) => $this->ngopiniUntukTampil($n));

        return view('ngopini.index', compact('daftar'));
    }

    public function ngopiniDetail($locale, $slug)
    {
        $ngopini = \Illuminate\Support\Facades\DB::table('ngopini')->where('slug', $slug)->first();
        abort_unless($ngopini, 404);

        $lain = \Illuminate\Support\Facades\DB::table('ngopini')->where('id', '!=', $ngopini->id)
            ->orderByDesc('created_at')->limit(3)->get()->map(fn ($n) => $this->ngopiniUntukTampil($n));

        return view('ngopini.detail', ['ngopini' => $this->ngopiniUntukTampil($ngopini), 'lain' => $lain]);
    }

    // Artikel terbit; kolom English yang kosong memakai versi Indonesia
    private function artikelUntukTampil($a)
    {
        $en = app()->getLocale() === 'en';
        $a->judul = ($en ? $a->judul_en : null) ?: $a->judul_id;
        $a->deskripsi = ($en ? $a->deskripsi_en : null) ?: $a->deskripsi_id;
        $isiEn = $en ? (string) ($a->isi_en ?? '') : '';
        $a->isi = trim(strip_tags($isiEn, '<img><iframe><video>')) !== '' ? $isiEn : $a->isi_id;
        $a->tanggalTeks = $a->tanggal
            ? \Illuminate\Support\Carbon::parse($a->tanggal)->locale(app()->getLocale())->translatedFormat('j F Y')
            : null;

        return $a;
    }

    public function artikelIndex()
    {
        $daftar = \Illuminate\Support\Facades\DB::table('artikel')->where('terbit', true)
            ->orderByDesc('tanggal')->orderByDesc('id')->get()
            ->map(fn ($a) => $this->artikelUntukTampil($a));

        return view('artikel.index', compact('daftar'));
    }

    public function artikelDetail($locale, $slug)
    {
        $artikel = \Illuminate\Support\Facades\DB::table('artikel')->where('slug', $slug)->where('terbit', true)->first();
        abort_unless($artikel, 404);

        return view('artikel.detail', ['artikel' => $this->artikelUntukTampil($artikel)]);
    }

    // Data -> Resource: laporan dan dokumen yang bisa diunduh
    public function resourceIndex()
    {
        $en = app()->getLocale() === 'en';
        $daftar = \Illuminate\Support\Facades\DB::table('resources')->orderByDesc('id')->get()->map(fn ($r) => (object) [
            'id' => $r->id,
            'judul' => ($en ? $r->title_en : null) ?: $r->title_id,
            'deskripsi' => ($en ? $r->deskripsi_en : null) ?: $r->deskripsi_id,
            'file' => ($en ? $r->file_en : null) ?: $r->file_id,
            'sampul' => $r->sampul,
        ]);

        return view('user.page-index-resource', compact('daftar'));
    }

    // Baca laporan langsung di browser dengan pembaca berbentuk buku (dFlip)
    public function resourceBaca($locale, $id)
    {
        $r = \Illuminate\Support\Facades\DB::table('resources')->where('id', $id)->first();
        $en = app()->getLocale() === 'en';
        $file = $r ? (($en ? $r->file_en : null) ?: $r->file_id) : null;
        abort_unless($file, 404);

        return view('user.page-baca-resource', [
            'judul' => ($en ? $r->title_en : null) ?: $r->title_id,
            'urlPdf' => asset('storage/' . $file),
        ]);
    }

    public function actionIndex()
    {
        return view("user.pageindexaction");
    }

    public function actionDetail($locale, $id, $slug)
    {
        return view('user.pagedetailaction', compact('locale', 'id', 'slug'));
    }

    //Data -> Check PLTU
    public function checkpltuIndex()
    {
        return view("user.page-index-check-pltu");
    }

    //Data -> Profil PLTU
    public function profilpltuIndex()
    {
        return view("user.page-profil-pltu-index");
    }
}
