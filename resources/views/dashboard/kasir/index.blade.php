@extends('layouts.dashboard')
@section('title','Kasir')
@section('topbar_title','Transaksi & Harga Jual')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/kasir" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
        Dashboard
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/></svg>
        Catat Transaksi
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.169.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/></svg>
        Harga Jual Obat
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        Cari Ketersediaan Obat
    </a>
</div>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Modul Apotek — Kasir</div>
    <h1 class="page-title">Transaksi & Harga Jual</h1>
    <p class="page-sub">Apotek Sehat Mandiri · Shift: 08.00 – 16.00</p>
</div>

<div class="stats-grid stagger">
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top"><span class="stat-card-label">Transaksi Hari Ini</span><div class="stat-card-icon" style="--icon-bg:#f0fdf4">🧾</div></div>
        <div class="stat-card-val">142</div>
        <div class="stat-card-trend trend-up">↑ +12% dari kemarin</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--blue-500)">
        <div class="stat-card-top"><span class="stat-card-label">Total Pendapatan</span><div class="stat-card-icon" style="--icon-bg:#eff6ff">💵</div></div>
        <div class="stat-card-val">4.2jt</div>
        <div class="stat-card-trend trend-up">↑ Hari ini</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--amber-500)">
        <div class="stat-card-top"><span class="stat-card-label">Transaksi Pending</span><div class="stat-card-icon" style="--icon-bg:#fffbeb">⏳</div></div>
        <div class="stat-card-val">3</div>
        <div class="stat-card-trend trend-flat">Menunggu konfirmasi</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--teal-500)">
        <div class="stat-card-top"><span class="stat-card-label">Item Terjual</span><div class="stat-card-icon" style="--icon-bg:#f0fdfa">📦</div></div>
        <div class="stat-card-val">387</div>
        <div class="stat-card-trend trend-up">↑ Hari ini</div>
    </div>
</div>

<div class="content-grid wide">
    <!-- Form transaksi baru -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">➕</span>Transaksi Baru</div>
            <span class="badge badge-green">Kasir Aktif</span>
        </div>
        <div class="card-body">
            <div style="display:flex;gap:10px;margin-bottom:16px">
                <input type="text" placeholder="Cari nama obat atau kode..." style="flex:1;padding:10px 14px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);outline:none">
                <button style="padding:10px 18px;border-radius:var(--r-md);background:var(--green-600);color:var(--white);border:none;font-size:.85rem;font-weight:600;cursor:pointer">Cari</button>
            </div>
            <!-- Keranjang -->
            <div style="border:1.5px solid var(--slate-200);border-radius:var(--r-md);overflow:hidden;margin-bottom:14px">
                <div style="padding:10px 14px;background:var(--slate-50);font-size:.75rem;font-weight:700;color:var(--slate-400);text-transform:uppercase;letter-spacing:.04em">Keranjang Belanja</div>
                <table class="data-table">
                    <thead><tr><th>Obat</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody>
                        @foreach([['Paracetamol 500mg','3','Rp 1.875','Rp 5.625'],['Vitamin C 1000mg','1','Rp 3.200','Rp 3.200'],['Antasida Doen','2','Rp 2.100','Rp 4.200']] as $item)
                        <tr>
                            <td><strong>{{ $item[0] }}</strong></td>
                            <td><input type="number" value="{{ $item[1] }}" style="width:55px;padding:4px 8px;border-radius:6px;border:1px solid var(--slate-200);font-size:.82rem;text-align:center"></td>
                            <td style="color:var(--slate-400)">{{ $item[2] }}</td>
                            <td style="font-weight:700;color:var(--green-700)">{{ $item[3] }}</td>
                            <td><button style="color:var(--red-400);background:none;border:none;font-size:1rem;cursor:pointer">✕</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Total & bayar -->
            <div style="background:var(--slate-50);border-radius:var(--r-md);padding:14px;margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:.85rem;color:var(--slate-600)">
                    <span>Subtotal</span><span>Rp 13.025</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:.85rem;color:var(--slate-600)">
                    <span>PPN 11%</span><span>Rp 1.433</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:1rem;font-weight:700;color:var(--slate-900);padding-top:8px;border-top:1px solid var(--slate-200);margin-top:8px">
                    <span>Total</span><span style="color:var(--green-700)">Rp 14.458</span>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                <button style="padding:12px;border-radius:var(--r-md);background:var(--green-600);color:var(--white);border:none;font-size:.9rem;font-weight:700;cursor:pointer">💳 Bayar</button>
                <button style="padding:12px;border-radius:var(--r-md);background:var(--white);color:var(--red-500);border:1.5px solid var(--red-200);font-size:.9rem;font-weight:600;cursor:pointer">🗑 Batal</button>
            </div>
        </div>
    </div>

    <!-- Riwayat & cari obat -->
    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">🔍</span>Cari Ketersediaan Obat</div>
            </div>
            <div class="card-body">
                <input type="text" placeholder="Nama obat..." style="width:100%;padding:10px 14px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);outline:none;margin-bottom:12px">
                <div style="display:flex;flex-direction:column;gap:8px">
                    @foreach([['Paracetamol 500mg','142 strip','Rp 1.875','ada'],['Amoxicillin 250mg','8 box','Rp 12.000','menipis'],['Ibuprofen 400mg','0','—','habis']] as $o)
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;background:var(--slate-50);border-radius:var(--r-md);border:1px solid var(--slate-200)">
                        <div>
                            <div style="font-size:.85rem;font-weight:600;color:var(--slate-800)">{{ $o[0] }}</div>
                            <div style="font-size:.75rem;color:var(--slate-400)">Stok: {{ $o[1] }} · {{ $o[2] }}</div>
                        </div>
                        <span class="badge {{ $o[3]==='ada' ? 'badge-green' : ($o[3]==='menipis' ? 'badge-amber' : 'badge-red') }}">{{ ucfirst($o[3]) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">🕐</span>Transaksi Terakhir</div>
            </div>
            <div style="overflow-x:auto">
                <table class="data-table">
                    <thead><tr><th>No.</th><th>Total</th><th>Waktu</th></tr></thead>
                    <tbody>
                        @foreach([['T-8841','Rp 45.200','13:41'],['T-8840','Rp 12.500','13:28'],['T-8839','Rp 78.000','13:05'],['T-8838','Rp 9.800','12:51']] as $t)
                        <tr>
                            <td><strong style="color:var(--blue-600)">{{ $t[0] }}</strong></td>
                            <td style="font-weight:600">{{ $t[1] }}</td>
                            <td><span class="badge badge-slate">{{ $t[2] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection