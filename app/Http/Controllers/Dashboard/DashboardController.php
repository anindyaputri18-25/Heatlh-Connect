<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
    }

    private function authorizeRole(string|array $roles): void
    {
        $roles = (array) $roles;
        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Akses tidak diizinkan.');
        }
    }

    public function superAdmin()
    {
        $this->authorizeRole('super_admin');
        return view('dashboard.superadmin.index');
    }

    public function adminApotek()
    {
        $this->authorizeRole(['super_admin', 'admin_apotek']);
        return view('dashboard.apotek.index');
    }

    public function apoteker()
    {
        $this->authorizeRole(['super_admin', 'admin_apotek', 'apoteker']);
        return view('dashboard.apoteker.index');
    }

    public function manager()
    {
        $this->authorizeRole(['super_admin', 'admin_apotek', 'manager_apotek']);
        return view('dashboard.manager.index');
    }

    public function kasir()
    {
        $this->authorizeRole(['super_admin', 'admin_apotek', 'kasir']);
        return view('dashboard.kasir.index');
    }

    public function adminKlinik()
    {
        $this->authorizeRole(['super_admin', 'admin_klinik']);
        return view('dashboard.klinik.index');
    }

    public function dokter()
    {
        $this->authorizeRole(['super_admin', 'admin_klinik', 'dokter']);
        return view('dashboard.dokter.index');
    }

    public function petugasKlinik()
    {
        $this->authorizeRole(['super_admin', 'admin_klinik', 'petugas_klinik']);
        return view('dashboard.petugas.index');
    }

    public function epidemiolog()
    {
        $this->authorizeRole(['super_admin', 'epidemiolog']);
        return view('dashboard.epidemiolog.index');
    }

    public function petugasLapangan()
    {
        $this->authorizeRole(['super_admin', 'epidemiolog', 'petugas_lapangan']);
        return view('dashboard.lapangan.index');
    }
}
