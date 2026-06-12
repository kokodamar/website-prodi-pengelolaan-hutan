<?php

namespace App\Http\Controllers;

use App\Models\Alasan;
use App\Models\AlasanBanner;
use App\Models\Berita;
use App\Models\Dosen;
use App\Models\OutputLulusan;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        $alasan = Alasan::all();
        $alasanBanner = AlasanBanner::all();
        $outputLulusans = OutputLulusan::all();
        $beritas = Berita::orderBy('created_at', 'desc')->limit(3)->get();
        return view('index', compact('outputLulusans', 'alasan', 'alasanBanner', 'beritas'));
    }

    public function visimisi()
    {
        $alasan = Alasan::all();
        $alasanBanner = AlasanBanner::all();
        return view('visimisi', compact('alasan', 'alasanBanner'));
    }

    public function sejarah()
    {
        return view('sejarah');
    }

    public function beritaDetail($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita_detail', compact('berita'));
    }

    public function beritaLainnya()
    {
        $beritas = Berita::all();
        return view('berita_lainnya', compact('beritas'));
    }

    public function outputLulusanDetail($id)
    {
        $outputLulusan = OutputLulusan::findOrFail($id);
        return view('output_lulusan_detail', compact('outputLulusan'));
    }

    public function dosen()
    {
        $dosens = Dosen::all();
        return view('dosen.index', compact('dosens'));
    }

    public function detail($id)
    {
        // Ambil data dosen berdasarkan ID
        $dosen = Dosen::with(['riwayatPendidikan', 'publikasi'])->findOrFail($id);

        // Kirim data dosen ke view 'dosen.detail'
        return view('dosen.detail', compact('dosen'));
    }

    public function tanahdanair()
    {
        return view('fasilitas.tanahdanair');
    }

    public function silvikultur()
    {
        return view('fasilitas.silvikultur');
    }

    public function perencanaan()
    {
        return view('fasilitas.perencanaan');
    }

    public function Dendrologi()
    {
        return view('fasilitas.Dendrologi');
    }
     public function sosialdanekologi()
    {
        return view('fasilitas.sosialdanekologi');
    }
     public function konservasi()
    {
        return view('fasilitas.konservasi');
    }
    public function akreditasi()
    {
        return view('akreditasi');
    }

    public function strukturOrganisasi()
    {
        $struktur = StrukturOrganisasi::orderBy('id', 'DESC')->get();
        return view('organisasi.strukturOrganisasi', compact('struktur'));
    }

    public function fasilitasIndex()
    {
        return view('fasilitas.index');
    }
}

