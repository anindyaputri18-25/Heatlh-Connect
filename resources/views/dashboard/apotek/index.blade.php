@extends('layouts.dashboard')

@section('title', 'Admin Apotek')
@section('topbar_title', 'Dashboard Apotek')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/apotek" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
        Dashboard
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Stok & Obat</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
        CRUD Stok Obat
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg>
        Stok Vaksin
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
        Alert Stok Menipis
        <span class="nav-badge">5</span>
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Manajemen</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
        Manajemen Staf
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
        Notifikasi WA
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Laporan</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        Laporan Inventaris
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z"/></svg>
        Log Aktivitas
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
        Analisis BPS
    </a>
</div>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Modul Apotek</div>
    <h1 class="page-title">Dashboard Admin Apotek</h1>
    <p class="page-sub">Apotek Sehat Mandiri · Jl. Sudirman No.12, Jakarta</p>
</div>

<div class="alert alert-warning fade-in" style="margin-bottom:20px">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/></svg>
    <span><strong>5 item stok menipis</strong> perlu segera direstok. <a href="#" style="color:var(--amber-500);font-weight:600;text-decoration:underline">Lihat detail →</a></span>
</div>

<div class="stats-grid stagger">
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top"><span class="stat-card-label">Total Item Stok</span><div class="stat-card-icon" style="--icon-bg:#f0fdf4">💊</div></div>
        <div class="stat-card-val">1.284</div>
        <div class="stat-card-trend trend-up">↑ +18 item bulan ini</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--red-500)">
        <div class="stat-card-top"><span class="stat-card-label">Stok Menipis</span><div class="stat-card-icon" style="--icon-bg:#fef2f2">⚠️</div></div>
        <div class="stat-card-val">5</div>
        <div class="stat-card-trend trend-down">Perlu restock segera</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--blue-500)">
        <div class="stat-card-top"><span class="stat-card-label">Transaksi Hari Ini</span><div class="stat-card-icon" style="--icon-bg:#eff6ff">🧾</div></div>
        <div class="stat-card-val">142</div>
        <div class="stat-card-trend trend-up">↑ +12% dari kemarin</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--amber-500)">
        <div class="stat-card-top"><span class="stat-card-label">Jumlah Staf</span><div class="stat-card-icon" style="--icon-bg:#fffbeb">👥</div></div>
        <div class="stat-card-val">8</div>
        <div class="stat-card-trend trend-flat">→ 7 aktif hari ini</div>
    </div>
</div>

<div class="content-grid wide">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">⚠️</span>Stok Menipis — Perlu Restock</div>
            <button class="card-action">Lihat Semua</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Nama Obat</th><th>Kategori</th><th>Sisa Stok</th><th>Min. Stok</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @php $items = [
                        ['Paracetamol 500mg','Analgesik','12 strip','50 strip','kritis'],
                        ['Amoxicillin 250mg','Antibiotik','8 box','30 box','kritis'],
                        ['Antasida Doen','Antasida','23 strip','40 strip','menipis'],
                        ['Vitamin C 1000mg','Vitamin','31 tab','60 tab','menipis'],
                        ['CTM 4mg','Antihistamin','18 strip','40 strip','menipis'],
                    ]; @endphp
                    @foreach($items as $item)
                    <tr>
                        <td><strong>{{ $item[0] }}</strong></td>
                        <td><span class="badge badge-slate">{{ $item[1] }}</span></td>
                        <td style="font-weight:700;color:var(--red-500)">{{ $item[2] }}</td>
                        <td style="color:var(--slate-400)">{{ $item[3] }}</td>
                        <td><span class="badge {{ $item[4]==='kritis' ? 'badge-red' : 'badge-amber' }}">{{ ucfirst($item[4]) }}</span></td>
                        <td><button style="font-size:.75rem;padding:4px 10px;border-radius:6px;border:1px solid var(--blue-200);background:var(--blue-50);color:var(--blue-700);font-weight:600">Restock</button></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">⚡</span>Aksi Cepat</div>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="#" class="quick-btn"><span class="quick-btn-icon">➕</span>Tambah Obat</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">📦</span>Restock</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">👤</span>Tambah Staf</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">📊</span>Laporan</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">🔔</span>Notif WA</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">📋</span>Log</a>
            </div>
        </div>
        <div class="card-header" style="border-top:1px solid var(--slate-100)">
            <div class="card-title"><span class="card-title-icon">📈</span>Transaksi 7 Hari</div>
        </div>
        <div class="card-body">
            <div class="chart-placeholder" style="height:130px">
                @foreach([55,72,61,88,95,79,88] as $h)
                <div class="chart-bar" style="height:{{ $h }}%;background:linear-gradient(to top,var(--blue-500),var(--teal-400))"></div>
                @endforeach
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:6px;font-size:.72rem;color:var(--slate-400)">
                @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)<span>{{ $d }}</span>@endforeach
            </div>
        </div>
    </div>
</div>

<div class="content-grid" style="margin-top:20px">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">👥</span>Daftar Staf Apotek</div>
            <button class="card-action">Kelola</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Nama</th><th>Role</th><th>Status</th></tr></thead>
                <tbody>
                    @php $staf = [
                        ['Ahmad Fauzi','Apoteker','Aktif'],
                        ['Dewi Lestari','Kasir','Aktif'],
                        ['Rudi Hartono','Manager','Aktif'],
                        ['Sari Indah','Kasir','Cuti'],
                    ]; @endphp
                    @foreach($staf as $s)
                    <tr>
                        <td><strong>{{ $s[0] }}</strong></td>
                        <td><span class="badge badge-blue">{{ $s[1] }}</span></td>
                        <td><span class="badge {{ $s[2]==='Aktif' ? 'badge-green' : 'badge-slate' }}">{{ $s[2] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">⚡</span>Log Aktivitas Terbaru</div>
            <button class="card-action">Lihat Semua</button>
        </div>
        <div class="card-body" style="padding:0 22px">
            <div class="activity-list">
                @php $logs = [
                    ['💊','Ahmad Fauzi meracik resep #R-2041','10 menit lalu'],
                    ['📦','Restock Paracetamol 500mg (100 strip)','1 jam lalu'],
                    ['🧾','Transaksi #T-8821 selesai — Rp 45.000','2 jam lalu'],
                    ['🔔','Notif WA terkirim ke 12 pelanggan','3 jam lalu'],
                ]; @endphp
                @foreach($logs as $l)
                <div class="activity-item">
                    <div class="activity-dot" style="background:var(--slate-100)">{{ $l[0] }}</div>
                    <div class="activity-body">
                        <div class="activity-text">{{ $l[1] }}</div>
                        <div class="activity-time">{{ $l[2] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection