@extends('layouts.dashboard')
@section('title','Apoteker')
@section('topbar_title','Racikan & Stok Obat')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/apoteker" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
        Dashboard
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Pekerjaan Utama</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg>
        Racikan Obat
        <span class="nav-badge">4</span>
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        Resep Masuk
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
        Lihat & Update Stok
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/></svg>
        Alert Stok Menipis
        <span class="nav-badge">5</span>
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
        Balas Tanya Obat WA
        <span class="nav-badge">2</span>
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
        Riwayat Racikan
    </a>
</div>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Modul Apotek — Apoteker</div>
    <h1 class="page-title">Racikan, Verifikasi & Stok</h1>
    <p class="page-sub">Apotek Sehat Mandiri · {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</p>
</div>

<div class="stats-grid stagger">
    <div class="stat-card" style="--card-accent:var(--amber-500)">
        <div class="stat-card-top"><span class="stat-card-label">Antrian Racikan</span><div class="stat-card-icon" style="--icon-bg:#fffbeb">⚗️</div></div>
        <div class="stat-card-val">4</div>
        <div class="stat-card-trend trend-down">Perlu segera diproses</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top"><span class="stat-card-label">Racikan Selesai Hari Ini</span><div class="stat-card-icon" style="--icon-bg:#f0fdf4">✅</div></div>
        <div class="stat-card-val">17</div>
        <div class="stat-card-trend trend-up">↑ +3 dari kemarin</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--red-500)">
        <div class="stat-card-top"><span class="stat-card-label">Stok Menipis</span><div class="stat-card-icon" style="--icon-bg:#fef2f2">⚠️</div></div>
        <div class="stat-card-val">5</div>
        <div class="stat-card-trend trend-down">Laporkan ke admin</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--teal-500)">
        <div class="stat-card-top"><span class="stat-card-label">Pesan WA Masuk</span><div class="stat-card-icon" style="--icon-bg:#f0fdfa">💬</div></div>
        <div class="stat-card-val">2</div>
        <div class="stat-card-trend trend-flat">Belum dibalas</div>
    </div>
</div>

<div class="content-grid wide">
    <!-- Antrian Racikan -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">⚗️</span>Antrian Racikan Obat</div>
            <button class="card-action">Lihat Semua</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>No. Resep</th><th>Pasien</th><th>Dokter</th><th>Isi Racikan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @php $resep = [
                        ['R-2045','Andi Wijaya','dr. Sari','Pulveres — 3 komponen','antri'],
                        ['R-2044','Budi Kurnia','dr. Hendra','Kapsul — 2 komponen','proses'],
                        ['R-2043','Citra Dewi','dr. Sari','Sirup — 4 komponen','antri'],
                        ['R-2042','Deni Saputra','dr. Rina','Salep — 2 komponen','antri'],
                    ]; @endphp
                    @foreach($resep as $r)
                    <tr>
                        <td><strong style="color:var(--blue-600)">{{ $r[0] }}</strong></td>
                        <td>{{ $r[1] }}</td>
                        <td style="color:var(--slate-400)">{{ $r[2] }}</td>
                        <td style="font-size:.8rem;color:var(--slate-500)">{{ $r[3] }}</td>
                        <td><span class="badge {{ $r[4]==='proses' ? 'badge-blue' : 'badge-amber' }}">{{ ucfirst($r[4]) }}</span></td>
                        <td>
                            <button style="font-size:.75rem;padding:4px 10px;border-radius:6px;border:1px solid var(--green-200);background:var(--green-50);color:var(--green-700);font-weight:600">
                                {{ $r[4]==='proses' ? 'Selesai' : 'Proses' }}
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Panel kanan -->
    <div style="display:flex;flex-direction:column;gap:20px">
        <!-- Kalkulator racikan -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">🧮</span>Kalkulator Racikan</div>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:12px">
                    <div>
                        <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:5px">Nama Obat</label>
                        <select style="width:100%;padding:9px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                            <option>Paracetamol 500mg</option>
                            <option>Amoxicillin 250mg</option>
                            <option>Ibuprofen 400mg</option>
                        </select>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                        <div>
                            <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:5px">Jumlah Pakai</label>
                            <input type="number" value="3" style="width:100%;padding:9px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                        </div>
                        <div>
                            <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:5px">Satuan</label>
                            <select style="width:100%;padding:9px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                                <option>Tablet</option><option>mg</option><option>ml</option>
                            </select>
                        </div>
                    </div>
                    <button style="padding:10px;border-radius:var(--r-md);background:var(--green-600);color:var(--white);border:none;font-size:.85rem;font-weight:600;cursor:pointer">
                        ➕ Tambah Komponen
                    </button>
                    <div style="background:var(--slate-50);border-radius:var(--r-md);padding:12px;border:1px solid var(--slate-200)">
                        <div style="font-size:.75rem;font-weight:700;color:var(--slate-500);text-transform:uppercase;margin-bottom:8px">Komponen Racikan</div>
                        <div style="font-size:.82rem;color:var(--slate-600);display:flex;flex-direction:column;gap:6px">
                            <div style="display:flex;justify-content:space-between"><span>Paracetamol 500mg</span><span style="color:var(--red-500);font-weight:600">×3 tablet → kurangi 3</span></div>
                            <div style="display:flex;justify-content:space-between"><span>Amoxicillin 250mg</span><span style="color:var(--red-500);font-weight:600">×2 kapsul → kurangi 2</span></div>
                        </div>
                    </div>
                    <button style="padding:10px;border-radius:var(--r-md);background:var(--blue-600);color:var(--white);border:none;font-size:.85rem;font-weight:600;cursor:pointer">
                        ✅ Konfirmasi & Kurangi Stok
                    </button>
                </div>
            </div>
        </div>

        <!-- Pesan WA -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">💬</span>Tanya Obat via WA</div>
                <span class="badge badge-red">2 baru</span>
            </div>
            <div class="card-body" style="padding:0 22px">
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-dot" style="background:#dcfce7;font-size:1rem">📱</div>
                        <div class="activity-body">
                            <div class="activity-text"><strong>+62 812-xxxx-3421</strong>: "Apakah ada Metformin 500mg?"</div>
                            <div class="activity-time">5 menit lalu · Belum dibalas</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-dot" style="background:#dcfce7;font-size:1rem">📱</div>
                        <div class="activity-body">
                            <div class="activity-text"><strong>+62 877-xxxx-1109</strong>: "Stok Amlodipine 5mg ada?"</div>
                            <div class="activity-time">22 menit lalu · Belum dibalas</div>
                        </div>
                    </div>
                </div>
                <button style="width:100%;margin-top:12px;padding:9px;border-radius:var(--r-md);background:var(--green-50);color:var(--green-700);border:1.5px solid var(--green-200);font-size:.83rem;font-weight:600;cursor:pointer">
                    Buka WhatsApp Business →
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Stok alert & riwayat -->
<div class="content-grid" style="margin-top:20px">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">⚠️</span>Stok Menipis</div>
            <button class="card-action">Laporkan Admin</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Obat</th><th>Sisa</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach([['Paracetamol 500mg','12 strip','kritis'],['Amoxicillin','8 box','kritis'],['Antasida Doen','23 strip','menipis'],['Vitamin C','31 tab','menipis'],['CTM 4mg','18 strip','menipis']] as $s)
                    <tr>
                        <td><strong>{{ $s[0] }}</strong></td>
                        <td style="font-weight:700;color:var(--red-500)">{{ $s[1] }}</td>
                        <td><span class="badge {{ $s[2]==='kritis'?'badge-red':'badge-amber' }}">{{ ucfirst($s[2]) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📖</span>Riwayat Racikan Hari Ini</div>
            <button class="card-action">Lihat Semua</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>No. Resep</th><th>Pasien</th><th>Selesai</th></tr></thead>
                <tbody>
                    @foreach([['R-2041','Eko Prasetyo','08:32'],['R-2040','Fitri Nanda','09:15'],['R-2039','Galuh Putri','10:04'],['R-2038','Hendra Kusuma','11:22']] as $r)
                    <tr>
                        <td><strong style="color:var(--green-600)">{{ $r[0] }}</strong></td>
                        <td>{{ $r[1] }}</td>
                        <td><span class="badge badge-green">{{ $r[2] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection