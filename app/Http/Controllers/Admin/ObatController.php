<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::orderBy('nama_obat')->get();

        return view('admin.obat.index', compact('obats'));
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:255', Rule::unique('obat', 'nama_obat')],
            'kemasan' => 'required|string|max:100',
            'stok' => 'required|integer|min:0|max:4294967295',
            'harga' => 'required|integer|min:0',
        ], [
            'nama_obat.unique' => 'Nama obat tersebut sudah terdaftar.',
        ]);

        Obat::create($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $obat = Obat::findOrFail($id);

        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, string $id)
    {
        $obat = Obat::findOrFail($id);
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:255', Rule::unique('obat', 'nama_obat')->ignore($obat->id)],
            'kemasan' => 'required|string|max:100',
            'stok' => 'required|integer|min:0|max:4294967295',
            'harga' => 'required|integer|min:0',
        ], [
            'nama_obat.unique' => 'Nama obat tersebut sudah terdaftar.',
        ]);

        $obat->update($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $obat = Obat::findOrFail($id);

        if ($obat->detailPeriksas()->exists()) {
            return back()->with('error', 'Obat ini sudah tercatat pada riwayat pemeriksaan sehingga tidak dapat dihapus.');
        }

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }
}
