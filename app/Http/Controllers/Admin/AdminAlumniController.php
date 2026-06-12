<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alumni;
use Illuminate\Support\Facades\Storage;

class AdminAlumniController extends Controller
{
    public function index()
    {
        $alumnis = Alumni::all();
        return view('admin.alumni.index', compact('alumnis'));
    }

    public function create()
    {
        return view('admin.alumni.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
                'tahun_lulus' => 'required|integer|min:1900|max:' . (date('Y') + 10),
                'pekerjaan' => 'nullable|string|max:255',
                'alamat' => 'nullable|string|max:1000',
                'kontak' => 'nullable|string|max:255',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            ]);

            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('images', 'public');
            }

            Alumni::create([
                'nama' => $request->nama,
                'tahun_lulus' => $request->tahun_lulus,
                'pekerjaan' => $request->pekerjaan,
                'alamat' => $request->alamat,
                'kontak' => $request->kontak,
                'foto' => $fotoPath,
            ]);

            return redirect()->route('admin.alumni.index')->with('success', 'Alumni berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->route('admin.alumni.index')->with('failed', 'Terjadi kesalahan, penambahan gagal!');
        }
    }

    public function edit($id)
    {
        $alumni = Alumni::findOrFail($id);
        return view('admin.alumni.edit', compact('alumni'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
                'tahun_lulus' => 'required|integer|min:1900|max:' . (date('Y') + 10),
                'pekerjaan' => 'nullable|string|max:255',
                'alamat' => 'nullable|string|max:1000',
                'kontak' => 'nullable|string|max:255',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            ]);

            $alumni = Alumni::findOrFail($id);

            if ($request->hasFile('foto')) {
                if ($alumni->foto && Storage::exists($alumni->foto)) {
                    Storage::delete($alumni->foto);
                }
                $fotoPath = $request->file('foto')->store('images', 'public');
                $alumni->foto = $fotoPath;
            }

            $alumni->nama = $request->nama;
            $alumni->tahun_lulus = $request->tahun_lulus;
            $alumni->pekerjaan = $request->pekerjaan;
            $alumni->alamat = $request->alamat;
            $alumni->kontak = $request->kontak;
            $alumni->save();

            return redirect()->route('admin.alumni.index')->with('success', 'Alumni berhasil diubah!');
        } catch (\Exception $e) {
            return redirect()->route('admin.alumni.index')->with('failed', 'Terjadi kesalahan, perubahan gagal!');
        }
    }

    public function destroy($id)
    {
        try {
            $alumni = Alumni::findOrFail($id);

            if ($alumni->foto && Storage::exists($alumni->foto)) {
                Storage::delete($alumni->foto);
            }

            $alumni->delete();

            return redirect()->route('admin.alumni.index')->with('success', 'Alumni berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.alumni.index')->with('failed', 'Terjadi kesalahan, data gagal dihapus!');
        }
    }
}
