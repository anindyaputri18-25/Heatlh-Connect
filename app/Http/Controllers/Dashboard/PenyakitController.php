<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanPenyakit;

class PenyakitController extends Controller
{
    public function index()
    {
        $penyakits = LaporanPenyakit::all();
        return view('dashboard.penyakit.index', compact('penyakits'));
    }

    public function create()
    {
        return view('dashboard.penyakit.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penyakit' => 'required|string|max:255',
            'jumlah_kasus' => 'required|integer|min:0',
            'lokasi_wilayah' => 'required|string|max:255',
            'tanggal_lapor' => 'required|date',
        ]);

        LaporanPenyakit::create($validated);

        return redirect()->route('dashboard.penyakit.index')
            ->with('success', 'Laporan Penyakit berhasil disimpan.');
    }

    public function edit(LaporanPenyakit $penyakit)
    {
        return view('dashboard.penyakit.edit', compact('penyakit'));
    }

    public function update(Request $request, LaporanPenyakit $penyakit)
    {
        $validated = $request->validate([
            'nama_penyakit' => 'required|string|max:255',
            'jumlah_kasus' => 'required|integer|min:0',
            'lokasi_wilayah' => 'required|string|max:255',
            'tanggal_lapor' => 'required|date',
        ]);

        $penyakit->update($validated);

        return redirect()->route('dashboard.penyakit.index')
            ->with('success', 'Laporan Penyakit berhasil diupdate.');
    }

    public function destroy(LaporanPenyakit $penyakit)
    {
        $penyakit->delete();
        return redirect()->route('dashboard.penyakit.index')
            ->with('success', 'Laporan Penyakit berhasil dihapus.');
    }
}
