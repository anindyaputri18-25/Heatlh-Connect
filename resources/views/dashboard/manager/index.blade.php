@extends('layouts.dashboard')
@section('title','Manager Apotek')
@section('topbar_title','Laporan & Analisis')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/manager" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
        Dashboard
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Analisis</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
        Analisis Penjualan
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V13.5zm0 2.25h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.616 4.5 4.674V6.75h15V4.674c0-1.058-.806-1.973-1.907-2.101A48.424 48.424 0 0012 2.25z"/></svg>
        Kalkulator Margin
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
        Analisis BPS
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Laporan</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        Laporan Inventaris
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
        Export CSV & Print
    </a>
</div>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Modul Apotek — Manager</div>
    <h1 class="page-title">Laporan, Analisis & Margin</h1>
    <p class="page-sub">Apotek Sehat Mandiri · Periode: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM YYYY') }}</p>
</div>

<div class="stats-grid stagger">
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top"><span class="stat-card-label">Pendapatan Bulan Ini</span><div class="stat-card-icon" style="--icon-bg:#f0fdf4">💰</div></div>
        <div class="stat-card-val">48.2jt</div>
        <div class="stat-card-trend trend-up">↑ +11.4% dari bulan lalu</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--blue-500)">
        <div class="stat-card-top"><span class="stat-card-label">Rata-rata Margin</span><div class="stat-card-icon" style="--icon-bg:#eff6ff">📊</div></div>
        <div class="stat-card-val">23.6%</div>
        <div class="stat-card-trend trend-up">↑ +1.2% dari target</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--amber-500)">
        <div class="stat-card-top"><span class="stat-card-label">Total Transaksi</span><div class="stat-card-icon" style="--icon-bg:#fffbeb">🧾</div></div>
        <div class="stat-card-val">3.841</div>
        <div class="stat-card-trend trend-up">↑ +8.7% dari bulan lalu</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--teal-500)">
        <div class="stat-card-top"><span class="stat-card-label">Nilai Inventaris</span><div class="stat-card-icon" style="--icon-bg:#f0fdfa">📦</div></div>
        <div class="stat-card-val">124jt</div>
        <div class="stat-card-trend trend-flat">→ Sesuai target</div>
    </div>
</div>

<div class="content-grid wide">
    <!-- Grafik penjualan -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📈</span>Tren Penjualan 6 Bulan</div>
            <div style="display:flex;gap:8px">
                <button class="card-action">Export CSV</button>
                <button class="card-action">Print</button>
            </div>
        </div>
        <div class="card-body">
            <div class="chart-placeholder" style="height:200px">
                @foreach([55,68,72,61,79,88] as $h)
                <div class="chart-bar" style="height:{{ $h }}%;background:linear-gradient(to top,var(--green-600),var(--teal-400))"></div>
                @endforeach
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:.75rem;color:var(--slate-400)">
                @foreach(['Jan','Feb','Mar','Apr','Mei','Jun'] as $m)<span>{{ $m }}</span>@endforeach
            </div>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:16px">
                @php $summary = [
                    ['Pendapatan','Rp 48.2jt','green'],
                    ['HPP','Rp 36.8jt','amber'],
                    ['Laba Bersih','Rp 11.4jt','blue'],
                ]; @endphp
                @foreach($summary as $s)
                <div style="text-align:center;padding:12px;background:var(--slate-50);border-radius:var(--r-md)">
                    <div style="font-size:.72rem;color:var(--slate-400);font-weight:500;text-transform:uppercase;letter-spacing:.04em">{{ $s[0] }}</div>
                    <div style="font-family:var(--font-display);font-size:1.1rem;color:var(--slate-800);margin-top:4px">{{ $s[1] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Kalkulator margin -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">🧮</span>Kalkulator Margin Harga</div>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:14px">
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Nama Obat</label>
                    <input type="text" value="Paracetamol 500mg" style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                </div>
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Harga Beli (HPP)</label>
                    <input type="number" value="1500" style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                </div>
                <div>
                    <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Target Margin (%)</label>
                    <input type="number" value="25" style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                </div>
                <!-- Hasil kalkulasi -->
                <div style="background:var(--green-50);border:1.5px solid var(--green-200);border-radius:var(--r-md);padding:14px">
                    <div style="font-size:.75rem;font-weight:700;color:var(--green-700);text-transform:uppercase;letter-spacing:.04em;margin-bottom:10px">Hasil Kalkulasi</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                        <div style="font-size:.82rem;color:var(--slate-600)">Harga Jual</div>
                        <div style="font-size:.9rem;font-weight:700;color:var(--green-700);text-align:right">Rp 1.875</div>
                        <div style="font-size:.82rem;color:var(--slate-600)">Margin</div>
                        <div style="font-size:.9rem;font-weight:700;color:var(--green-700);text-align:right">Rp 375 (25%)</div>
                        <div style="font-size:.82rem;color:var(--slate-600)">PPN 11%</div>
                        <div style="font-size:.9rem;font-weight:700;color:var(--slate-700);text-align:right">Rp 206</div>
                        <div style="font-size:.82rem;color:var(--slate-600);font-weight:600;padding-top:6px;border-top:1px solid var(--green-200)">Harga Final</div>
                        <div style="font-size:1rem;font-weight:800;color:var(--green-800);text-align:right;padding-top:6px;border-top:1px solid var(--green-200)">Rp 2.081</div>
                    </div>
                </div>
                <button style="padding:10px;border-radius:var(--r-md);background:var(--green-600);color:var(--white);border:none;font-size:.85rem;font-weight:600;cursor:pointer">
                    💾 Simpan Harga Jual
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Top obat & analisis BPS -->
<div class="content-grid" style="margin-top:20px">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">🏆</span>Top 5 Obat Terlaris</div>
            <button class="card-action">Laporan Penuh</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>#</th><th>Nama Obat</th><th>Terjual</th><th>Pendapatan</th><th>Margin</th></tr></thead>
                <tbody>
                    @php $top = [
                        ['Paracetamol 500mg','1.241 strip','Rp 9.2jt','28%'],
                        ['Amoxicillin 250mg','892 box','Rp 7.8jt','24%'],
                        ['Vitamin C 1000mg','743 tab','Rp 4.1jt','31%'],
                        ['Antasida Doen','612 strip','Rp 2.9jt','22%'],
                        ['CTM 4mg','488 strip','Rp 1.8jt','26%'],
                    ]; @endphp
                    @foreach($top as $i => $t)
                    <tr>
                        <td><strong style="color:{{ $i===0 ? 'var(--amber-500)' : 'var(--slate-400)' }}">{{ $i+1 }}</strong></td>
                        <td><strong>{{ $t[0] }}</strong></td>
                        <td>{{ $t[1] }}</td>
                        <td style="font-weight:600;color:var(--green-700)">{{ $t[2] }}</td>
                        <td><span class="badge badge-green">{{ $t[3] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📊</span>Analisis BPS Wilayah</div>
            <button class="card-action">Import Data</button>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:12px">
                @php $bps = [
                    ['Kec. Menteng','Penduduk: 82.400','Rasio apotek: 1:8.240','amber'],
                    ['Kec. Gambir','Penduduk: 61.200','Rasio apotek: 1:6.120','green'],
                    ['Kec. Senen','Penduduk: 74.800','Rasio apotek: 1:9.350','red'],
                ]; @endphp
                @foreach($bps as $b)
                <div style="padding:12px;background:var(--slate-50);border-radius:var(--r-md);border:1px solid var(--slate-200)">
                    <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                        <strong style="font-size:.85rem;color:var(--slate-800)">{{ $b[0] }}</strong>
                        <span class="badge badge-{{ $b[3] }}">{{ $b[3]==='green' ? 'Optimal' : ($b[3]==='amber' ? 'Sedang' : 'Kurang') }}</span>
                    </div>
                    <div style="font-size:.77rem;color:var(--slate-400)">{{ $b[1] }} · {{ $b[2] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection