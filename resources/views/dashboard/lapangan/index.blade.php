@extends('layouts.dashboard')
@section('title','Petugas Lapangan')
@section('topbar_title','Input Data Penyakit Wilayah')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/lapangan" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
        Dashboard
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Input Data</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
        Input Laporan Penyakit
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
        Tandai Lokasi Kasus
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
        Upload Data CSV
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Riwayat Input Saya
    </a>
</div>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Modul Surveilans — Petugas Lapangan</div>
    <h1 class="page-title">Input Data Penyakit per Wilayah</h1>
    <p class="page-sub">Kec. Mlati, Kab. Sleman · {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</p>
</div>

<div class="stats-grid stagger" style="grid-template-columns:repeat(auto-fill,minmax(180px,1fr))">
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top"><span class="stat-card-label">Laporan Hari Ini</span><div class="stat-card-icon" style="--icon-bg:#f0fdf4">📝</div></div>
        <div class="stat-card-val">3</div>
        <div class="stat-card-trend trend-up">↑ Sudah diinput</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--blue-500)">
        <div class="stat-card-top"><span class="stat-card-label">Total Laporan Bulan Ini</span><div class="stat-card-icon" style="--icon-bg:#eff6ff">📊</div></div>
        <div class="stat-card-val">47</div>
        <div class="stat-card-trend trend-up">↑ Aktif melapor</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--red-500)">
        <div class="stat-card-top"><span class="stat-card-label">Kasus Terbaru</span><div class="stat-card-icon" style="--icon-bg:#fef2f2">🦠</div></div>
        <div class="stat-card-val">DBD</div>
        <div class="stat-card-trend trend-down">Diinput 2 jam lalu</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--teal-500)">
        <div class="stat-card-top"><span class="stat-card-label">Wilayah Tugas</span><div class="stat-card-icon" style="--icon-bg:#f0fdfa">📍</div></div>
        <div class="stat-card-val">Sleman</div>
        <div class="stat-card-trend trend-flat">→ 3 Kecamatan</div>
    </div>
</div>

<div class="content-grid wide">
    <!-- Form input laporan -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📝</span>Input Laporan Penyakit Baru</div>
            <span class="badge badge-green">Form Aktif</span>
        </div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <!-- Tanggal -->
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Tanggal Laporan</label>
                    <input type="date" value="{{ date('Y-m-d') }}" style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                </div>
                <!-- Jenis penyakit -->
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Jenis Penyakit</label>
                    <select style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                        <option>— Pilih penyakit —</option>
                        <option>DBD (Demam Berdarah Dengue)</option>
                        <option>ISPA</option><option>Diare</option>
                        <option>Malaria</option><option>Tuberkulosis</option>
                        <option>Demam Tifoid</option><option>Lainnya</option>
                    </select>
                </div>
                <!-- Kecamatan -->
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Kecamatan</label>
                    <select style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                        <option>Kec. Mlati</option>
                        <option>Kec. Gamping</option>
                        <option>Kec. Depok</option>
                    </select>
                </div>
                <!-- Desa/Kelurahan -->
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Desa/Kelurahan</label>
                    <input type="text" placeholder="Nama desa/kelurahan..." style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                </div>
                <!-- Jumlah kasus -->
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Jumlah Kasus Baru</label>
                    <input type="number" value="0" min="0" style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                </div>
                <!-- Kasus sembuh -->
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Kasus Sembuh</label>
                    <input type="number" value="0" min="0" style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                </div>
                <!-- Kasus meninggal -->
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Kasus Meninggal</label>
                    <input type="number" value="0" min="0" style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                </div>
                <!-- Tingkat keparahan -->
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Tingkat Keparahan</label>
                    <select style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                        <option>Rendah</option>
                        <option selected>Sedang</option>
                        <option>Tinggi</option>
                        <option>KLB</option>
                    </select>
                </div>
            </div>
            <!-- Tandai lokasi -->
            <div style="margin-top:14px">
                <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Tandai Lokasi Kasus</label>
                <div style="height:140px;background:linear-gradient(135deg,#e0f2f1,#b2dfdb);border-radius:var(--r-md);display:flex;align-items:center;justify-content:center;flex-direction:column;gap:6px;cursor:pointer;border:1.5px dashed var(--teal-400)">
                    <div style="font-size:1.5rem">📍</div>
                    <div style="font-size:.82rem;font-weight:600;color:var(--teal-700)">Klik untuk tandai lokasi di peta</div>
                    <div style="font-size:.72rem;color:var(--teal-600)">OpenStreetMap terintegrasi</div>
                </div>
            </div>
            <!-- Keterangan -->
            <div style="margin-top:14px">
                <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Keterangan Tambahan</label>
                <textarea rows="3" placeholder="Catatan kondisi lapangan, sumber penularan, tindakan yang sudah dilakukan..." style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.83rem;font-family:var(--font-body);color:var(--slate-700);outline:none;resize:vertical"></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px">
                <button style="padding:12px;border-radius:var(--r-md);background:var(--green-600);color:var(--white);border:none;font-size:.9rem;font-weight:700;cursor:pointer">
                    ✅ Simpan Laporan
                </button>
                <button style="padding:12px;border-radius:var(--r-md);background:var(--white);color:var(--slate-600);border:1.5px solid var(--slate-200);font-size:.9rem;font-weight:600;cursor:pointer">
                    🗑 Reset Form
                </button>
            </div>
        </div>
    </div>

    <!-- Panel kanan -->
    <div style="display:flex;flex-direction:column;gap:20px">
        <!-- Upload CSV -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">📁</span>Upload Data CSV</div>
            </div>
            <div class="card-body">
                <div style="padding:20px;background:var(--slate-50);border-radius:var(--r-md);border:1.5px dashed var(--slate-300);text-align:center;cursor:pointer;margin-bottom:12px">
                    <div style="font-size:1.8rem;margin-bottom:6px">📤</div>
                    <div style="font-size:.85rem;font-weight:600;color:var(--slate-600)">Upload File CSV</div>
                    <div style="font-size:.75rem;color:var(--slate-400);margin-top:4px">Format: nama_penyakit, kecamatan, jumlah_kasus, tanggal</div>
                </div>
                <button style="width:100%;padding:9px;border-radius:var(--r-md);background:var(--blue-50);color:var(--blue-700);border:1.5px solid var(--blue-200);font-size:.83rem;font-weight:600;cursor:pointer">
                    📥 Download Template CSV
                </button>
            </div>
        </div>

        <!-- Riwayat input -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">📖</span>Riwayat Input Saya</div>
                <button class="card-action">Lihat Semua</button>
            </div>
            <div style="overflow-x:auto">
                <table class="data-table">
                    <thead><tr><th>Tanggal</th><th>Penyakit</th><th>Kasus</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach([
                            [date('d/m'),'-2 days','DBD','8','terverif'],
                            [date('d/m',strtotime('-1 day')),'','ISPA','14','terverif'],
                            [date('d/m'),'','DBD','5','pending'],
                            [date('d/m'),'','Diare','3','pending'],
                        ] as $r)
                        <tr>
                            <td style="color:var(--slate-400)">{{ $r[0] }}</td>
                            <td><strong>{{ $r[2] }}</strong></td>
                            <td style="font-weight:700;color:var(--slate-800)">{{ $r[3] }}</td>
                            <td><span class="badge {{ $r[4]==='terverif' ? 'badge-green' : 'badge-amber' }}">{{ $r[4]==='terverif' ? '✓ Terverifikasi' : '⏳ Pending' }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Target harian -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">🎯</span>Target Laporan Harian</div>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:12px">
                    @foreach([['Laporan penyakit harian',3,5],['Kunjungan lapangan',2,3],['Upload CSV mingguan',1,1]]) as $t)
                    <div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:5px;font-size:.82rem">
                            <span style="color:var(--slate-600)">{{ $t[0] }}</span>
                            <span style="font-weight:700;color:{{ $t[1] >= $t[2] ? 'var(--green-600)' : 'var(--slate-600)' }}">{{ $t[1] }}/{{ $t[2] }}</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width:{{ min(100, ($t[1]/$t[2])*100) }}%;background:{{ $t[1] >= $t[2] ? 'var(--green-500)' : 'var(--amber-500)' }}"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div style="margin-top:14px;padding:12px;background:var(--green-50);border:1px solid var(--green-200);border-radius:var(--r-md);text-align:center">
                    <div style="font-size:.8rem;color:var(--green-700);font-weight:500">Kinerja bulan ini</div>
                    <div style="font-family:var(--font-display);font-size:1.6rem;color:var(--green-800);margin:4px 0">47 laporan</div>
                    <div style="font-size:.75rem;color:var(--green-600)">Target: 50 laporan/bulan</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
