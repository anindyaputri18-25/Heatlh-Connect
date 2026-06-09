@extends('layouts.dashboard')
@section('title','Epidemiolog')
@section('topbar_title','Surveilans Penyakit Nasional')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/epidemiolog" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
        Dashboard
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Pantauan</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/></svg>
        Peta Interaktif
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
        Grafik Tren Penyakit
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0112 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m7.5-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125"/></svg>
        Tabel Laporan Wilayah
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Kelola Data</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/></svg>
        Kelola Wilayah & Penyakit
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
        Import & Ekspor CSV
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125"/></svg>
        Integrasi Data BPS
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
        AI Analisis Tren
    </a>
</div>
@endsection

@section('extra_styles')
<style>
.disease-dot {
    width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0;
}
.map-surv {
    height: 240px;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    border-radius: var(--r-lg); position: relative; overflow: hidden;
    display: flex; align-items: center; justify-content: center;
}
.map-surv-dots {
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(74,222,128,.4) 1px, transparent 1px);
    background-size: 20px 20px; opacity: .25;
}
</style>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Modul Surveilans — Epidemiolog</div>
    <h1 class="page-title">Pantau & Analisis Penyakit Wilayah</h1>
    <p class="page-sub">Cakupan nasional · Data diperbarui {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }} WIB</p>
</div>

<div class="alert alert-danger fade-in" style="margin-bottom:20px">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/></svg>
    <span><strong>Peningkatan kasus DBD</strong> terdeteksi di Kab. Sleman (+34% minggu ini). <a href="#" style="color:var(--red-600);font-weight:600;text-decoration:underline">Lihat detail →</a></span>
</div>

<div class="stats-grid stagger">
    <div class="stat-card" style="--card-accent:var(--red-500)">
        <div class="stat-card-top"><span class="stat-card-label">Kasus Aktif Nasional</span><div class="stat-card-icon" style="--icon-bg:#fef2f2">🦠</div></div>
        <div class="stat-card-val">3.291</div>
        <div class="stat-card-trend trend-down">↑ +4.1% dari minggu lalu</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--amber-500)">
        <div class="stat-card-top"><span class="stat-card-label">Wilayah KLB</span><div class="stat-card-icon" style="--icon-bg:#fffbeb">⚠️</div></div>
        <div class="stat-card-val">3</div>
        <div class="stat-card-trend trend-down">Sleman, Sidoarjo, Deli Serdang</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--blue-500)">
        <div class="stat-card-top"><span class="stat-card-label">Laporan Masuk Hari Ini</span><div class="stat-card-icon" style="--icon-bg:#eff6ff">📊</div></div>
        <div class="stat-card-val">142</div>
        <div class="stat-card-trend trend-up">↑ Dari 34 wilayah</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top"><span class="stat-card-label">Wilayah Terpantau</span><div class="stat-card-icon" style="--icon-bg:#f0fdf4">🗺️</div></div>
        <div class="stat-card-val">514</div>
        <div class="stat-card-trend trend-up">↑ Kab/Kota aktif</div>
    </div>
</div>

<div class="content-grid wide">
    <!-- Peta surveilans -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">🗺️</span>Peta Interaktif Persebaran Penyakit</div>
            <div style="display:flex;gap:8px">
                <select style="padding:5px 10px;border-radius:var(--r-sm);border:1px solid var(--slate-200);font-size:.78rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                    <option>Semua Penyakit</option>
                    <option>DBD</option><option>ISPA</option><option>Diare</option><option>Malaria</option>
                </select>
                <button class="card-action">Buka Penuh</button>
            </div>
        </div>
        <div class="card-body">
            <div class="map-surv">
                <div class="map-surv-dots"></div>
                <div style="position:relative;z-index:1;text-align:center;color:var(--white)">
                    <div style="font-size:2rem;margin-bottom:8px">🇮🇩</div>
                    <div style="font-weight:600">Peta Surveilans Nasional</div>
                    <div style="font-size:.78rem;opacity:.7;margin-top:4px">OpenStreetMap terintegrasi di sini</div>
                </div>
                <!-- Hotspot markers -->
                @foreach([['30%','28%','red','DBD Sleman'],['52%','48%','red','DBD Sidoarjo'],['22%','58%','amber','DBD Deli Serdang'],['65%','40%','green','Normal'],['78%','55%','green','Normal'],['40%','65%','amber','ISPA Bandung']] as $m)
                <div style="position:absolute;top:{{ $m[1] }};left:{{ $m[0] }};width:10px;height:10px;border-radius:50%;background:var(--{{ $m[2] }}-400);box-shadow:0 0 0 5px rgba({{ $m[2]==='red' ? '248,113,113' : ($m[2]==='amber' ? '251,191,36' : '74,222,128') }},.25);cursor:pointer" title="{{ $m[3] }}"></div>
                @endforeach
            </div>
            <!-- Legend -->
            <div style="display:flex;gap:20px;margin-top:12px;font-size:.75rem;color:var(--slate-500);flex-wrap:wrap">
                <span style="display:flex;align-items:center;gap:5px"><span style="width:10px;height:10px;border-radius:50%;background:var(--red-500);display:inline-block"></span>KLB / Tinggi</span>
                <span style="display:flex;align-items:center;gap:5px"><span style="width:10px;height:10px;border-radius:50%;background:var(--amber-500);display:inline-block"></span>Waspada</span>
                <span style="display:flex;align-items:center;gap:5px"><span style="width:10px;height:10px;border-radius:50%;background:var(--green-500);display:inline-block"></span>Normal</span>
            </div>
        </div>
    </div>

    <!-- AI analisis & tren -->
    <div style="display:flex;flex-direction:column;gap:20px">
        <!-- AI insight -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">🤖</span>AI Analisis Tren</div>
                <span class="badge badge-blue">Beta</span>
            </div>
            <div class="card-body">
                <div style="background:linear-gradient(135deg,#eff6ff,#f0fdf4);border-radius:var(--r-md);padding:14px;margin-bottom:14px;border:1px solid var(--blue-200)">
                    <div style="font-size:.78rem;font-weight:700;color:var(--blue-700);text-transform:uppercase;letter-spacing:.04em;margin-bottom:8px">Analisis Mingguan</div>
                    <p style="font-size:.83rem;color:var(--slate-700);line-height:1.65">Pola musiman menunjukkan peningkatan kasus <strong>DBD</strong> khas pada transisi musim hujan di wilayah Jawa bagian tengah. Prediksi: puncak kasus terjadi dalam <strong>2–3 minggu ke depan</strong>.</p>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px">
                    @foreach([['🔴','DBD Sleman — naik 34%','KLB'],['🟡','ISPA Bandung — naik 12%','Waspada'],['🟢','Diare Surabaya — turun 8%','Normal'],['🟡','Malaria Merauke — stabil','Monitor']] as $ins)
                    <div style="display:flex;align-items:center;gap:10px;padding:8px 12px;background:var(--slate-50);border-radius:var(--r-md);border:1px solid var(--slate-200)">
                        <span>{{ $ins[0] }}</span>
                        <span style="font-size:.82rem;color:var(--slate-700);flex:1">{{ $ins[1] }}</span>
                        <span class="badge {{ $ins[2]==='KLB' ? 'badge-red' : ($ins[2]==='Waspada' ? 'badge-amber' : ($ins[2]==='Monitor' ? 'badge-blue' : 'badge-green')) }}">{{ $ins[2] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Import/Export -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">📁</span>Import & Ekspor Data</div>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:10px">
                    <div style="padding:12px;background:var(--slate-50);border-radius:var(--r-md);border:1.5px dashed var(--slate-300);text-align:center;cursor:pointer">
                        <div style="font-size:1.4rem;margin-bottom:4px">📤</div>
                        <div style="font-size:.82rem;font-weight:600;color:var(--slate-600)">Upload laporan CSV</div>
                        <div style="font-size:.72rem;color:var(--slate-400)">Drag & drop atau klik untuk pilih file</div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                        <button style="padding:9px;border-radius:var(--r-md);background:var(--green-50);color:var(--green-700);border:1.5px solid var(--green-200);font-size:.8rem;font-weight:600;cursor:pointer">📥 Export CSV</button>
                        <button style="padding:9px;border-radius:var(--r-md);background:var(--blue-50);color:var(--blue-700);border:1.5px solid var(--blue-200);font-size:.8rem;font-weight:600;cursor:pointer">🔗 Sinkron BPS</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tren chart + Tabel laporan -->
<div class="content-grid" style="margin-top:20px">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📊</span>Tren Kasus 4 Minggu Terakhir</div>
            <select style="padding:5px 10px;border-radius:var(--r-sm);border:1px solid var(--slate-200);font-size:.78rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                <option>DBD</option><option>ISPA</option><option>Diare</option>
            </select>
        </div>
        <div class="card-body">
            <div class="chart-placeholder" style="height:160px">
                @foreach([38,52,61,48,55,72,68,79,85,91,88,83,76,82,88,94,89,97,104,98,103,112,108,116,122,118,128,135] as $h)
                <div class="chart-bar" style="height:{{ min(100, ($h/135)*100) }}%;background:linear-gradient(to top,var(--red-500),var(--amber-400))"></div>
                @endforeach
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:.72rem;color:var(--slate-400)">
                <span>Minggu 1</span><span>Minggu 2</span><span>Minggu 3</span><span>Minggu 4</span>
            </div>
            <div style="display:flex;gap:20px;margin-top:12px;font-size:.8rem">
                <div style="text-align:center;flex:1;padding:10px;background:var(--slate-50);border-radius:var(--r-md)">
                    <div style="color:var(--slate-400);font-size:.72rem;font-weight:500;text-transform:uppercase">Rata-rata/hari</div>
                    <div style="font-family:var(--font-display);font-size:1.2rem;color:var(--slate-800);margin-top:2px">47</div>
                </div>
                <div style="text-align:center;flex:1;padding:10px;background:var(--slate-50);border-radius:var(--r-md)">
                    <div style="color:var(--slate-400);font-size:.72rem;font-weight:500;text-transform:uppercase">Total 4 Minggu</div>
                    <div style="font-family:var(--font-display);font-size:1.2rem;color:var(--slate-800);margin-top:2px">3.291</div>
                </div>
                <div style="text-align:center;flex:1;padding:10px;background:var(--red-50);border-radius:var(--r-md)">
                    <div style="color:var(--red-400);font-size:.72rem;font-weight:500;text-transform:uppercase">Perubahan</div>
                    <div style="font-family:var(--font-display);font-size:1.2rem;color:var(--red-600);margin-top:2px">+18%</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📋</span>Laporan per Wilayah</div>
            <div style="display:flex;gap:8px">
                <button class="card-action">Export</button>
                <button class="card-action">Print</button>
            </div>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Kabupaten/Kota</th><th>DBD</th><th>ISPA</th><th>Diare</th><th>Status</th></tr></thead>
                <tbody>
                    @php $wilayah = [
                        ['Kab. Sleman','142','89','34','KLB'],
                        ['Kab. Sidoarjo','128','71','28','KLB'],
                        ['Kota Bandung','44','234','56','Waspada'],
                        ['Kota Surabaya','38','142','28','Normal'],
                        ['DKI Jakarta','91','312','67','Waspada'],
                        ['Kab. Deli Serdang','88','55','41','KLB'],
                    ]; @endphp
                    @foreach($wilayah as $w)
                    <tr>
                        <td><strong>{{ $w[0] }}</strong></td>
                        <td style="font-weight:600;color:var(--red-500)">{{ $w[1] }}</td>
                        <td style="color:var(--slate-600)">{{ $w[2] }}</td>
                        <td style="color:var(--slate-600)">{{ $w[3] }}</td>
                        <td><span class="badge {{ $w[4]==='KLB' ? 'badge-red' : ($w[4]==='Waspada' ? 'badge-amber' : 'badge-green') }}">{{ $w[4] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Kelola wilayah & penyakit -->
<div class="card" style="margin-top:20px">
    <div class="card-header">
        <div class="card-title"><span class="card-title-icon">⚙️</span>Kelola Wilayah & Jenis Penyakit</div>
        <button class="card-action">Tambah Baru</button>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
            <div>
                <div style="font-size:.75rem;font-weight:700;color:var(--slate-400);text-transform:uppercase;letter-spacing:.04em;margin-bottom:10px">Jenis Penyakit Terpantau</div>
                <div style="display:flex;flex-wrap:wrap;gap:8px">
                    @foreach(['DBD','ISPA','Diare','Malaria','Tuberkulosis','Demam Tifoid','Hepatitis A','Leptospirosis','Rabies','Kolera']) as $p)
                    <span style="padding:5px 12px;background:var(--slate-100);color:var(--slate-700);border-radius:var(--r-full);font-size:.78rem;font-weight:500;display:flex;align-items:center;gap:6px">
                        {{ $p }} <button style="background:none;border:none;color:var(--slate-400);cursor:pointer;font-size:.8rem;padding:0">✕</button>
                    </span>
                    @endforeach
                    <button style="padding:5px 12px;background:var(--green-50);color:var(--green-700);border:1.5px dashed var(--green-300);border-radius:var(--r-full);font-size:.78rem;font-weight:500;cursor:pointer">+ Tambah</button>
                </div>
            </div>
            <div>
                <div style="font-size:.75rem;font-weight:700;color:var(--slate-400);text-transform:uppercase;letter-spacing:.04em;margin-bottom:10px">Statistik Wilayah</div>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px">
                    @foreach([['34','Provinsi'],['514','Kab/Kota'],['7.266','Kecamatan']]) as $s)
                    <div style="text-align:center;padding:10px;background:var(--slate-50);border-radius:var(--r-md)">
                        <div style="font-family:var(--font-display);font-size:1.4rem;color:var(--slate-800)">{{ $s[0] }}</div>
                        <div style="font-size:.72rem;color:var(--slate-400);margin-top:2px">{{ $s[1] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection