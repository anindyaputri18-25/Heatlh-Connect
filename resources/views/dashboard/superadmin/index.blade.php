@extends('layouts.dashboard')

@section('title', 'Super Admin')
@section('topbar_title', 'Ringkasan Nasional')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/super-admin" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
        Ringkasan Nasional
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/></svg>
        Peta Semua Unit
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Manajemen</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z"/></svg>
        Multi-Apotek
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
        User Management
        <span class="nav-badge">3</span>
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
        Role & Akses
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Monitoring</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
        Analisis BPS & Tren
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        Laporan Terpadu
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12.75c1.148 0 2.278.08 3.383.237 1.037.146 1.866.966 1.866 2.013 0 3.728-2.35 6.75-5.25 6.75S6.75 18.728 6.75 15c0-1.046.83-1.867 1.866-2.013A24.204 24.204 0 0112 12.75zm0 0c2.883 0 5.647.508 8.207 1.44a23.91 23.91 0 01-1.152 6.06M12 12.75c-2.883 0-5.647.508-8.208 1.44.132 2.13.726 4.14 1.652 5.96M12 12.75a2.25 2.25 0 002.248-2.354M12 12.75a2.25 2.25 0 01-2.248-2.354M12 8.25c.995 0 1.971-.08 2.922-.236.403-.066.74-.358.795-.762a3.778 3.778 0 00-.399-2.25M12 8.25c-.995 0-1.971-.08-2.922-.236-.402-.066-.74-.358-.795-.762a3.734 3.734 0 01.4-2.253M12 8.25a2.25 2.25 0 00-2.248 2.146M12 8.25a2.25 2.25 0 012.248 2.146M8.683 5a6.032 6.032 0 01-1.155-1.002c.07-.63.27-1.222.574-1.747m.581 2.749A3.75 3.75 0 0115.318 5m0 0c.427-.283.815-.62 1.155-.999a4.471 4.471 0 00-.575-1.752M4.921 6a24.048 24.048 0 00-.392 3.314c1.668.546 3.416.914 5.223 1.082M19.08 6c.205 1.08.337 2.187.392 3.314a23.882 23.882 0 01-5.223 1.082"/></svg>
        Surveilans Penyakit
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z"/></svg>
        Log Aktivitas
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg>
        Stok Vaksin Nasional
    </a>
</div>
@endsection

@section('extra_styles')
<style>
.map-indo {
    height: 220px;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    border-radius: var(--r-lg);
    display: flex; align-items: center; justify-content: center;
    position: relative; overflow: hidden;
    color: var(--white); font-size: .85rem;
}
.map-indo::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 60% 40% at 50% 55%, rgba(74,222,128,.15) 0%, transparent 70%);
}
.map-dots {
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(74,222,128,.5) 1px, transparent 1px);
    background-size: 24px 24px;
    opacity: .3;
}
.kpi-ring {
    width: 100px; height: 100px;
    border-radius: 50%;
    background: conic-gradient(var(--green-500) 0% var(--pct, 72%), var(--slate-100) var(--pct, 72%) 100%);
    display: flex; align-items: center; justify-content: center;
    position: relative;
}
.kpi-ring::before {
    content: '';
    position: absolute; inset: 14px;
    border-radius: 50%;
    background: var(--white);
}
.kpi-ring-val {
    position: relative; z-index: 1;
    font-family: var(--font-display); font-size: 1.4rem; color: var(--slate-900);
}
</style>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Super Admin — Lintas Semua Unit</div>
    <h1 class="page-title">Ringkasan Nasional</h1>
    <p class="page-sub">Senin, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }} · Data diperbarui real-time</p>
</div>

<!-- Alert -->
<div class="alert alert-warning fade-in" style="margin-bottom:20px">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/></svg>
    <span><strong>3 pengguna baru</strong> menunggu verifikasi role. <a href="#" style="color:var(--amber-500);font-weight:600;text-decoration:underline">Tinjau sekarang →</a></span>
</div>

<!-- Stat Cards -->
<div class="stats-grid stagger">
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top">
            <span class="stat-card-label">Total Apotek Aktif</span>
            <div class="stat-card-icon" style="--icon-bg:#f0fdf4">🏪</div>
        </div>
        <div class="stat-card-val">2.418</div>
        <div class="stat-card-trend trend-up">↑ +12 apotek bulan ini</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--blue-500)">
        <div class="stat-card-top">
            <span class="stat-card-label">Vaksinasi Bulan Ini</span>
            <div class="stat-card-icon" style="--icon-bg:#eff6ff">💉</div>
        </div>
        <div class="stat-card-val">84.2rb</div>
        <div class="stat-card-trend trend-up">↑ +7.3% dari bulan lalu</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--red-500)">
        <div class="stat-card-top">
            <span class="stat-card-label">Kasus Penyakit Aktif</span>
            <div class="stat-card-icon" style="--icon-bg:#fef2f2">🦠</div>
        </div>
        <div class="stat-card-val">3.291</div>
        <div class="stat-card-trend trend-down">↑ +4.1% DBD minggu ini</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--amber-500)">
        <div class="stat-card-top">
            <span class="stat-card-label">Total Pengguna Staf</span>
            <div class="stat-card-icon" style="--icon-bg:#fffbeb">👥</div>
        </div>
        <div class="stat-card-val">1.847</div>
        <div class="stat-card-trend trend-flat">→ 3 pending verifikasi</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--teal-500)">
        <div class="stat-card-top">
            <span class="stat-card-label">Stok Vaksin Nasional</span>
            <div class="stat-card-icon" style="--icon-bg:#f0fdfa">🧪</div>
        </div>
        <div class="stat-card-val">94.7%</div>
        <div class="stat-card-trend trend-up">↑ Semua provinsi tercukupi</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--purple-500)">
        <div class="stat-card-top">
            <span class="stat-card-label">Provinsi Terpantau</span>
            <div class="stat-card-icon" style="--icon-bg:#fdf4ff">🗺️</div>
        </div>
        <div class="stat-card-val">34</div>
        <div class="stat-card-trend trend-up">↑ 514 Kab/Kota aktif</div>
    </div>
</div>

<!-- Row 1 -->
<div class="content-grid wide">
    <!-- Peta Indonesia -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">🗺️</span>Peta Semua Apotek & Klinik</div>
            <button class="card-action">Buka Penuh</button>
        </div>
        <div class="card-body">
            <div class="map-indo">
                <div class="map-dots"></div>
                <div style="position:relative;z-index:1;text-align:center">
                    <div style="font-size:2rem;margin-bottom:8px">🇮🇩</div>
                    <div style="font-weight:600;font-size:.9rem">Indonesia — 34 Provinsi</div>
                    <div style="font-size:.78rem;color:rgba(255,255,255,.6);margin-top:4px">2.418 apotek · 841 klinik terpantau</div>
                </div>
                <!-- Dot markers -->
                <div style="position:absolute;top:40%;left:25%;width:8px;height:8px;border-radius:50%;background:var(--green-400);box-shadow:0 0 0 4px rgba(74,222,128,.3)"></div>
                <div style="position:absolute;top:55%;left:45%;width:8px;height:8px;border-radius:50%;background:var(--green-400);box-shadow:0 0 0 4px rgba(74,222,128,.3)"></div>
                <div style="position:absolute;top:35%;left:65%;width:8px;height:8px;border-radius:50%;background:var(--amber-400);box-shadow:0 0 0 4px rgba(251,191,36,.3)"></div>
                <div style="position:absolute;top:60%;left:72%;width:8px;height:8px;border-radius:50%;background:var(--green-400);box-shadow:0 0 0 4px rgba(74,222,128,.3)"></div>
                <div style="position:absolute;top:45%;left:80%;width:8px;height:8px;border-radius:50%;background:var(--red-400);box-shadow:0 0 0 4px rgba(248,113,113,.3)"></div>
            </div>
            <div style="display:flex;gap:16px;margin-top:12px;font-size:.75rem;color:var(--slate-500)">
                <span style="display:flex;align-items:center;gap:5px"><span style="width:8px;height:8px;border-radius:50%;background:var(--green-500);display:inline-block"></span>Stok normal</span>
                <span style="display:flex;align-items:center;gap:5px"><span style="width:8px;height:8px;border-radius:50%;background:var(--amber-500);display:inline-block"></span>Stok menipis</span>
                <span style="display:flex;align-items:center;gap:5px"><span style="width:8px;height:8px;border-radius:50%;background:var(--red-500);display:inline-block"></span>Stok kritis</span>
            </div>
        </div>
    </div>

    <!-- Aktivitas terbaru -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">⚡</span>Log Aktivitas</div>
            <button class="card-action">Lihat Semua</button>
        </div>
        <div class="card-body" style="padding:0 22px">
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-dot" style="background:#f0fdf4">💊</div>
                    <div class="activity-body">
                        <div class="activity-text"><strong>Apotek Sehat Jaya</strong> memperbarui stok Paracetamol 500mg</div>
                        <div class="activity-time">2 menit lalu · Surabaya</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-dot" style="background:#eff6ff">👤</div>
                    <div class="activity-body">
                        <div class="activity-text"><strong>dr. Rima Kusuma</strong> mendaftar sebagai staf baru</div>
                        <div class="activity-time">14 menit lalu · Bandung</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-dot" style="background:#f0fdfa">💉</div>
                    <div class="activity-body">
                        <div class="activity-text"><strong>Klinik Bunda</strong> menyelesaikan 34 sesi vaksinasi</div>
                        <div class="activity-time">1 jam lalu · Jakarta</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-dot" style="background:#fef2f2">🦠</div>
                    <div class="activity-body">
                        <div class="activity-text"><strong>Alert DBD</strong> meningkat di Kab. Sleman, DIY</div>
                        <div class="activity-time">2 jam lalu · Sleman</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-dot" style="background:#fffbeb">📋</div>
                    <div class="activity-body">
                        <div class="activity-text"><strong>Laporan bulanan</strong> Apotek Kimia Farma diekspor</div>
                        <div class="activity-time">3 jam lalu · Makassar</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 2 -->
<div class="content-grid" style="margin-top:20px">
    <!-- Cakupan vaksinasi per provinsi -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">💉</span>Cakupan Vaksinasi Nasional</div>
            <button class="card-action">Detail</button>
        </div>
        <div class="card-body">
            @php
            $provinces = [
                ['name'=>'DKI Jakarta','pct'=>94,'color'=>'var(--green-500)'],
                ['name'=>'Jawa Barat','pct'=>88,'color'=>'var(--green-500)'],
                ['name'=>'Jawa Timur','pct'=>85,'color'=>'var(--green-500)'],
                ['name'=>'Sumatera Utara','pct'=>76,'color'=>'var(--amber-500)'],
                ['name'=>'Sulawesi Selatan','pct'=>71,'color'=>'var(--amber-500)'],
                ['name'=>'Papua','pct'=>52,'color'=>'var(--red-500)'],
            ];
            @endphp
            <div style="display:flex;flex-direction:column;gap:12px">
                @foreach($provinces as $p)
                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:5px;font-size:.8rem">
                        <span style="color:var(--slate-600);font-weight:500">{{ $p['name'] }}</span>
                        <span style="font-weight:700;color:var(--slate-800)">{{ $p['pct'] }}%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" style="width:{{ $p['pct'] }}%;background:{{ $p['color'] }}"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Tren penyakit -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📊</span>Tren Penyakit 7 Hari</div>
            <button class="card-action">Detail</button>
        </div>
        <div class="card-body">
            <div class="chart-placeholder">
                @foreach([45,62,55,78,91,83,76] as $h)
                <div class="chart-bar" style="height:{{ $h }}%"></div>
                @endforeach
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:.72rem;color:var(--slate-400)">
                @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)
                <span>{{ $d }}</span>
                @endforeach
            </div>
            <div style="display:flex;gap:16px;margin-top:14px;flex-wrap:wrap">
                <div style="display:flex;align-items:center;gap:6px;font-size:.78rem;color:var(--slate-600)">
                    <span style="width:10px;height:10px;border-radius:2px;background:var(--green-500);display:inline-block"></span>DBD
                    <span class="badge badge-red">↑ 12%</span>
                </div>
                <div style="display:flex;align-items:center;gap:6px;font-size:.78rem;color:var(--slate-600)">
                    <span style="width:10px;height:10px;border-radius:2px;background:var(--blue-500);display:inline-block"></span>ISPA
                    <span class="badge badge-green">↓ 3%</span>
                </div>
                <div style="display:flex;align-items:center;gap:6px;font-size:.78rem;color:var(--slate-600)">
                    <span style="width:10px;height:10px;border-radius:2px;background:var(--amber-500);display:inline-block"></span>Diare
                    <span class="badge badge-slate">→ stabil</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: User management & quick actions -->
<div class="content-grid" style="margin-top:20px">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">👥</span>Pengguna Menunggu Verifikasi</div>
            <button class="card-action">Kelola Semua</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Daftar</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <tr>
                        <td><strong>Siti Rahayu</strong></td>
                        <td style="color:var(--slate-400)">siti@klinik.id</td>
                        <td style="color:var(--slate-400)">Hari ini</td>
                        <td><span class="badge badge-amber">Pending</span></td>
                        <td><button style="font-size:.75rem;padding:4px 10px;border-radius:6px;border:1px solid var(--green-200);background:var(--green-50);color:var(--green-700);font-weight:600">Set Role</button></td>
                    </tr>
                    <tr>
                        <td><strong>Budi Santoso</strong></td>
                        <td style="color:var(--slate-400)">budi@apotek.id</td>
                        <td style="color:var(--slate-400)">Kemarin</td>
                        <td><span class="badge badge-amber">Pending</span></td>
                        <td><button style="font-size:.75rem;padding:4px 10px;border-radius:6px;border:1px solid var(--green-200);background:var(--green-50);color:var(--green-700);font-weight:600">Set Role</button></td>
                    </tr>
                    <tr>
                        <td><strong>dr. Rina Oktavia</strong></td>
                        <td style="color:var(--slate-400)">rina@klinik.id</td>
                        <td style="color:var(--slate-400)">2 hari lalu</td>
                        <td><span class="badge badge-amber">Pending</span></td>
                        <td><button style="font-size:.75rem;padding:4px 10px;border-radius:6px;border:1px solid var(--green-200);background:var(--green-50);color:var(--green-700);font-weight:600">Set Role</button></td>
                    </tr>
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
                <a href="#" class="quick-btn"><span class="quick-btn-icon">👤</span>Tambah User</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">🏪</span>Apotek Baru</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">📊</span>Laporan</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">🔐</span>Atur Role</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">📣</span>Broadcast</a>
                <a href="#" class="quick-btn"><span class="quick-btn-icon">⚙️</span>Pengaturan</a>
            </div>
        </div>
    </div>
</div>
@endsection