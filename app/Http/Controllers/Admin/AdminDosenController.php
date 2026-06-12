<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Publikasi;
use App\Models\RiwayatPendidikan;
use Illuminate\Http\Request;

class AdminDosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::with(['publikasi', 'riwayatPendidikan'])->get(); 
        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:30|unique:dosens',
            'email' => 'nullable|email|unique:dosens,email,' . $request->id,
            'bidang' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
            'publikasi_judul' => 'nullable|array',
            'publikasi_link' => 'nullable|array',
            'pendidikan_jenjang' => 'nullable|array',
            'pendidikan_institusi' => 'nullable|array',
            'pendidikan_gelar_akademik' => 'nullable|array',
            'pendidikan_tahun' => 'nullable|array',
        ]);

        // Save dosen data
        $dosen = new Dosen;
        $dosen->nama = $request->nama;
        $dosen->nip = $request->nip;
        $dosen->email = $request->email;
        $dosen->bidang = $request->bidang;

        // Save foto if available
        if ($request->hasFile('foto')) {
            $dosen->foto = $request->file('foto')->store('images/dosen', 'public');
        }

        $dosen->save();

        // Save publikasi data if available
        if (!empty($request->publikasi_judul) && !empty($request->publikasi_link)) {
            foreach ($request->publikasi_judul as $i => $judul) {
                if (!empty($judul) || !empty($request->publikasi_link[$i])) {
                    Publikasi::create([
                        'dosen_id' => $dosen->id,
                        'judul' => $judul,
                        'link' => $request->publikasi_link[$i] ?? null,
                    ]);
                }
            }
        }

        // Save riwayat pendidikan data if available
        if (!empty($request->pendidikan_jenjang) && !empty($request->pendidikan_institusi)) {
            foreach ($request->pendidikan_jenjang as $i => $jenjang) {
                if (!empty($jenjang) || !empty($request->pendidikan_institusi[$i])) {
                    RiwayatPendidikan::create([
                        'dosen_id' => $dosen->id,
                        'jenjang' => $jenjang,
                        'institusi' => $request->pendidikan_institusi[$i],
                        'gelar_akademik' => $request->pendidikan_gelar_akademik[$i] ?? null,
                        'tahun_lulus' => $request->pendidikan_tahun[$i],
                    ]);
                }
            }
        }

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil ditambahkan');
    }

    public function edit($id)
    {
        $dosen = Dosen::with(['publikasi', 'riwayatPendidikan'])->findOrFail($id);
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        // Validate input
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:30|unique:dosens,nip,' . $id,
            'email' => 'nullable|email|unique:dosens,email,' . $id,
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
            'publikasi_judul' => 'nullable|array',
            'publikasi_link' => 'nullable|array',
            'pendidikan_jenjang' => 'nullable|array',
            'pendidikan_institusi' => 'nullable|array',
            'pendidikan_tahun' => 'nullable|array',
        ]);

        // Find the dosen by ID
        $dosen = Dosen::findOrFail($id);
        $dosen->nama = $request->nama;
        $dosen->nip = $request->nip;
        $dosen->email = $request->email;
        $dosen->bidang = $request->bidang;

        // Save the new foto if available
        if ($request->hasFile('foto')) {
            if ($dosen->foto) {
                \Storage::delete($dosen->foto); // Delete old foto if exists
            }
            $dosen->foto = $request->file('foto')->store('images/dosen', 'public');
        }

        $dosen->save();

        // Delete old publikasi and save new ones
        $dosen->publikasi()->delete();
        if (!empty($request->publikasi_judul) && !empty($request->publikasi_link)) {
            foreach ($request->publikasi_judul as $i => $judul) {
                if (!empty($judul) || !empty($request->publikasi_link[$i])) {
                    Publikasi::create([
                        'dosen_id' => $dosen->id,
                        'judul' => $judul,
                        'link' => $request->publikasi_link[$i] ?? null,
                    ]);
                }
            }
        }

        // Delete old riwayat pendidikan and save new ones
        $dosen->riwayatPendidikan()->delete();
        if (!empty($request->pendidikan_jenjang) && !empty($request->pendidikan_institusi)) {
            foreach ($request->pendidikan_jenjang as $i => $jenjang) {
                if (!empty($jenjang) || !empty($request->pendidikan_institusi[$i])) {
                    RiwayatPendidikan::create([
                        'dosen_id' => $dosen->id,
                        'jenjang' => $jenjang,
                        'institusi' => $request->pendidikan_institusi[$i],
                        'gelar_akademik' => $request->pendidikan_gelar_akademik[$i] ?? null,
                        'tahun_lulus' => $request->pendidikan_tahun[$i],
                    ]);
                }
            }
        }

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil diperbarui');
    }

    public function destroy($id)
    {
        // Find dosen by ID
        $dosen = Dosen::findOrFail($id);
        
        // Delete foto if exists
        if ($dosen->foto) {
            \Storage::delete($dosen->foto);
        }

        // Delete publikasi and riwayat pendidikan
        $dosen->publikasi()->delete();
        $dosen->riwayatPendidikan()->delete();

        // Delete dosen data
        $dosen->delete();

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil dihapus');
    }
}
