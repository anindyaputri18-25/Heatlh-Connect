@extends('layouts.dashboard')
@section('title','Admin Klinik')
@section('topbar_title','Manajemen Klinik & Vaksinasi')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/klinik" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
        Dashboard
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Pasien & Vaksinasi</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
        Input Data Pasien
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
        CRUD Jadwal Vaksinasi
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3"/></svg>
        Manajemen Stok Vaksin
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
        Kirim Reminder WA
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/></svg>
        Keluhan Vaksin
        <span class="nav-badge">2</span>
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Laporan & Staf</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        Laporan Imunisasi
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
        Manajemen Staf Klinik
    </a>
</div>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Modul Klinik & Imunisasi</div>
    <h1 class="page-title">Dashboard Admin Klinik</h1>
    <p class="page-sub">Klinik Bunda Sehat · {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</p>
</div>

<div class="alert alert-info fade-in" style="margin-bottom:20px">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
    <span>Reminder WA terjadwal untuk <strong>28 pasien</strong> besok pagi. <a href="#" style="color:var(--blue-600);font-weight:600;text-decoration:underline">Cek jadwal →</a></span>
</div>

<div class="stats-grid stagger">
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top"><span class="stat-card-label">Vaksinasi Hari Ini</span><div class="stat-card-icon" style="--icon-bg:#f0fdf4">💉</div></div>
        <div class="stat-card-val">34</div>
        <div class="stat-card-trend trend-up">↑ +6 dari target</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--blue-500)">
        <div class="stat-card-top"><span class="stat-card-label">Pasien Terdaftar</span><div class="stat-card-icon" style="--icon-bg:#eff6ff">👶</div></div>
        <div class="stat-card-val">1.241</div>
        <div class="stat-card-trend trend-up">↑ +14 bulan ini</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--amber-500)">
        <div class="stat-card-top"><span class="stat-card-label">Jadwal Besok</span><div class="stat-card-icon" style="--icon-bg:#fffbeb">📅</div></div>
        <div class="stat-card-val">28</div>
        <div class="stat-card-trend trend-flat">Reminder WA siap kirim</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--red-500)">
        <div class="stat-card-top"><span class="stat-card-label">Keluhan Vaksin</span><div class="stat-card-icon" style="--icon-bg:#fef2f2">⚠️</div></div>
        <div class="stat-card-val">2</div>
        <div class="stat-card-trend trend-down">Perlu ditindaklanjuti</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--teal-500)">
        <div class="stat-card-top"><span class="stat-card-label">Stok Vaksin</span><div class="stat-card-icon" style="--icon-bg:#f0fdfa">🧪</div></div>
        <div class="stat-card-val">89%</div>
        <div class="stat-card-trend trend-up">↑ Aman</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--purple-500)">
        <div class="stat-card-top"><span class="stat-card-label">Jumlah Staf</span><div class="stat-card-icon" style="--icon-bg:#fdf4ff">👥</div></div>
        <div class="stat-card-val">12</div>
        <div class="stat-card-trend trend-flat">→ Semua aktif</div>
    </div>
</div>

<div class="content-grid wide">
    <!-- Jadwal vaksinasi hari ini -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📅</span>Jadwal Vaksinasi Hari Ini</div>
            <div style="display:flex;gap:8px">
                <button class="card-action">Tambah</button>
                <button class="card-action">Print</button>
            </div>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Waktu</th><th>Nama Anak</th><th>Usia</th><th>Jenis Vaksin</th><th>Dokter</th><th>Status</th></tr></thead>
                <tbody>
                    @php $jadwal = [
                        ['08:00','Arya Pratama','6 bln','DPT-HB-Hib 3','dr. Sari','Selesai'],
                        ['08:30','Bella Nanda','9 bln','Polio 4','dr. Sari','Selesai'],
                        ['09:00','Candra Putra','12 bln','Campak','dr. Hendra','Proses'],
                        ['09:30','Dina Safira','18 bln','DPT Ulangan','dr. Hendra','Menunggu'],
                        ['10:00','Evan Kusuma','2 thn','Varisela','dr. Sari','Menunggu'],
                        ['10:30','Fira Amalia','5 thn','DT','dr. Rina','Menunggu'],
                    ]; @endphp
                    @foreach($jadwal as $j)
                    <tr>
                        <td><strong>{{ $j[0] }}</strong></td>
                        <td>{{ $j[1] }}</td>
                        <td style="color:var(--slate-400)">{{ $j[2] }}</td>
                        <td><span class="badge badge-blue">{{ $j[3] }}</span></td>
                        <td style="color:var(--slate-400)">{{ $j[4] }}</td>
                        <td><span class="badge {{ $j[5]==='Selesai' ? 'badge-green' : ($j[5]==='Proses' ? 'badge-blue' : 'badge-slate') }}">{{ $j[5] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Panel kanan -->
    <div style="display:flex;flex-direction:column;gap:20px">
        <!-- Stok vaksin -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">🧪</span>Stok Vaksin</div>
                <button class="card-action">Kelola</button>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:10px">
                    @foreach([['BCG','142 dosis',88,'green'],['DPT-HB-Hib','89 dosis',74,'green'],['Polio','210 dosis',95,'green'],['Campak','34 dosis',28,'red'],['Hep B','56 dosis',46,'amber']] as $v)
                    <div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:4px;font-size:.8rem">
                            <span style="font-weight:500;color:var(--slate-700)">{{ $v[0] }}</span>
                            <span style="color:var(--slate-400)">{{ $v[1] }}</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width:{{ $v[2] }}%;background:{{ $v[3]==='green' ? 'var(--green-500)' : ($v[3]==='red' ? 'var(--red-500)' : 'var(--amber-500)') }}"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Keluhan vaksin -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">⚠️</span>Keluhan Vaksin</div>
                <span class="badge badge-red">2 baru</span>
            </div>
            <div class="card-body" style="padding:0 22px">
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-dot" style="background:#fef2f2">😢</div>
                        <div class="activity-body">
                            <div class="activity-text"><strong>Arya Pratama</strong> — demam pasca DPT (38.5°C)</div>
                            <div class="activity-time">2 jam lalu · Belum ditindaklanjuti</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-dot" style="background:#fef2f2">😢</div>
                        <div class="activity-body">
                            <div class="activity-text"><strong>Bella Nanda</strong> — bengkak di area suntik</div>
                            <div class="activity-time">5 jam lalu · Dipantau dr. Sari</div>
                        </div>
                    </div>
                </div>
                <button style="width:100%;margin-top:12px;padding:9px;border-radius:var(--r-md);background:var(--red-50);color:var(--red-700);border:1.5px solid var(--red-200);font-size:.83rem;font-weight:600;cursor:pointer">
                    Tindaklanjuti Keluhan →
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Aksi cepat -->
<div class="card" style="margin-top:20px">
    <div class="card-header">
        <div class="card-title"><span class="card-title-icon">⚡</span>Aksi Cepat</div>
    </div>
    <div class="card-body">
        <div class="quick-actions">
            <a href="#" class="quick-btn"><span class="quick-btn-icon">👶</span>Daftar Pasien</a>
            <a href="#" class="quick-btn"><span class="quick-btn-icon">📅</span>Jadwal Baru</a>
            <a href="#" class="quick-btn"><span class="quick-btn-icon">🔔</span>Kirim Reminder</a>
            <a href="#" class="quick-btn"><span class="quick-btn-icon">🧪</span>Update Stok</a>
            <a href="#" class="quick-btn"><span class="quick-btn-icon">📊</span>Laporan</a>
            <a href="#" class="quick-btn"><span class="quick-btn-icon">👥</span>Kelola Staf</a>
        </div>
    </div>
</div>
@endsection