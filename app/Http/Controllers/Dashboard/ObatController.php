<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Obat;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::all();
        return view('dashboard.obat.index', compact('obats'));
    }

    public function create()
    {
        return view('dashboard.obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'kategori' => 'required|string|max:50',
        ]);

        Obat::create($validated);

        return redirect()->route('dashboard.obat.index')
            ->with('success', 'Data Obat berhasil disimpan.');
    }

    public function edit(Obat $obat)
    {
        return view('dashboard.obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'kategori' => 'required|string|max:50',
        ]);

        $obat->update($validated);

        return redirect()->route('dashboard.obat.index')
            ->with('success', 'Data Obat berhasil diupdate.');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();
        return redirect()->route('dashboard.obat.index')
            ->with('success', 'Data Obat berhasil dihapus.');
    }
}
