<?php
// app/Http/Controllers/Admin/StrukturOrganisasiController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StrukturOrganisasiController extends Controller
{
    public function index()
    {
        $data = StrukturOrganisasi::orderBy('id', 'DESC')->get();
        return view('admin.organisasi.index', compact('data'));
    }

    public function create()
    {
        return view('admin.organisasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jabatan' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('struktur_organisasi', 'public');
        }

        StrukturOrganisasi::create($data);

        return redirect()->route('admin.organisasi.organisasi.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = StrukturOrganisasi::findOrFail($id);
        return view('admin.organisasi.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jabatan' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $item = StrukturOrganisasi::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                Storage::disk('public')->delete($item->foto);
            }
            $data['foto'] = $request->file('foto')->store('struktur_organisasi', 'public');
        }

        $item->update($data);

        return redirect()->route('admin.organisasi.organisasi.index')->with('success', 'Data berhasil diupdate.');
    }

    public function destroy($id)
    {
        $item = StrukturOrganisasi::findOrFail($id);
        if ($item->foto && Storage::disk('public')->exists($item->foto)) {
            Storage::disk('public')->delete($item->foto);
        }
        $item->delete();

        return redirect()->route('admin.organisasi.organisasi.index')->with('success', 'Data berhasil dihapus.');
    }
}
