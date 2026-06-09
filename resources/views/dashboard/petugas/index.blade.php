@extends('layouts.dashboard')
@section('title','Petugas Klinik')
@section('topbar_title','Pendaftaran & Reminder')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/petugas" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
        Dashboard
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Pekerjaan</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Konfirmasi Pendaftaran
        <span class="nav-badge">6</span>
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
        Kirim Notif WA Manual
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5"/></svg>
        Jadwal Vaksinasi
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        Cari Data Pasien
    </a>
</div>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Modul Klinik — Petugas</div>
    <h1 class="page-title">Pendaftaran & Reminder Pasien</h1>
    <p class="page-sub">Klinik Bunda Sehat · Shift pagi 07.00–14.00</p>
</div>

<div class="alert alert-info fade-in" style="margin-bottom:20px">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
    <span><strong>6 pendaftaran online</strong> menunggu konfirmasi. <a href="#" style="color:var(--blue-600);font-weight:600;text-decoration:underline">Konfirmasi sekarang →</a></span>
</div>

<div class="stats-grid stagger">
    <div class="stat-card" style="--card-accent:var(--amber-500)">
        <div class="stat-card-top"><span class="stat-card-label">Pendaftaran Pending</span><div class="stat-card-icon" style="--icon-bg:#fffbeb">📋</div></div>
        <div class="stat-card-val">6</div>
        <div class="stat-card-trend trend-down">Perlu dikonfirmasi</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top"><span class="stat-card-label">Jadwal Hari Ini</span><div class="stat-card-icon" style="--icon-bg:#f0fdf4">📅</div></div>
        <div class="stat-card-val">34</div>
        <div class="stat-card-trend trend-flat">→ 12 sudah hadir</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--blue-500)">
        <div class="stat-card-top"><span class="stat-card-label">Reminder WA Terkirim</span><div class="stat-card-icon" style="--icon-bg:#eff6ff">📱</div></div>
        <div class="stat-card-val">28</div>
        <div class="stat-card-trend trend-up">↑ Hari ini</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--teal-500)">
        <div class="stat-card-top"><span class="stat-card-label">Total Pasien</span><div class="stat-card-icon" style="--icon-bg:#f0fdfa">👶</div></div>
        <div class="stat-card-val">1.241</div>
        <div class="stat-card-trend trend-up">↑ Terdaftar</div>
    </div>
</div>

<div class="content-grid wide">
    <!-- Pendaftaran pending -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📋</span>Pendaftaran Online Menunggu Konfirmasi</div>
            <button class="card-action">Konfirmasi Semua</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Nama Anak</th><th>Ortu/Wali</th><th>No. WA</th><th>Vaksin</th><th>Tanggal Diinginkan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @php $daftar = [
                        ['Hasan Ramadhan','Ibu Nur','0812-3421-xxxx','DPT-HB-Hib 3','10 Jun 2025'],
                        ['Intan Cahaya','Pak Roni','0877-9981-xxxx','Polio 3','10 Jun 2025'],
                        ['Joko Ananta','Ibu Siti','0821-5512-xxxx','Campak','11 Jun 2025'],
                        ['Kania Putri','Pak Dedi','0813-7743-xxxx','BCG','11 Jun 2025'],
                        ['Luthfi Akbar','Ibu Rani','0856-2214-xxxx','DT','12 Jun 2025'],
                        ['Maya Sari','Pak Heri','0878-4421-xxxx','Td','12 Jun 2025'],
                    ]; @endphp
                    @foreach($daftar as $d)
                    <tr>
                        <td><strong>{{ $d[0] }}</strong></td>
                        <td style="color:var(--slate-500)">{{ $d[1] }}</td>
                        <td style="color:var(--slate-400);font-size:.78rem">{{ $d[2] }}</td>
                        <td><span class="badge badge-blue">{{ $d[3] }}</span></td>
                        <td style="color:var(--slate-500)">{{ $d[4] }}</td>
                        <td style="display:flex;gap:6px">
                            <button style="font-size:.72rem;padding:4px 8px;border-radius:6px;border:1px solid var(--green-200);background:var(--green-50);color:var(--green-700);font-weight:600;cursor:pointer">✓ Konfirmasi</button>
                            <button style="font-size:.72rem;padding:4px 8px;border-radius:6px;border:1px solid var(--red-200);background:var(--red-50);color:var(--red-700);font-weight:600;cursor:pointer">✕ Tolak</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Panel kanan -->
    <div style="display:flex;flex-direction:column;gap:20px">
        <!-- Kirim WA manual -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">📱</span>Kirim Notifikasi WA Manual</div>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:12px">
                    <div>
                        <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Pilih Pasien</label>
                        <select style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none">
                            <option>— Pilih pasien —</option>
                            <option>Arya Pratama (0812-xxxx)</option>
                            <option>Bella Nanda (0877-xxxx)</option>
                            <option>Candra Putra (0821-xxxx)</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Template Pesan</label>
                        <select style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);color:var(--slate-700);outline:none" id="waTemplate">
                            <option>Reminder vaksin besok</option>
                            <option>Konfirmasi jadwal</option>
                            <option>Pesan custom</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:.75rem;font-weight:600;color:var(--slate-500);text-transform:uppercase;letter-spacing:.04em;display:block;margin-bottom:6px">Isi Pesan</label>
                        <textarea rows="4" style="width:100%;padding:10px 12px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.83rem;font-family:var(--font-body);color:var(--slate-700);outline:none;resize:vertical">Halo, mengingatkan jadwal vaksinasi anak Anda di Klinik Bunda Sehat besok pukul 09.00 WIB. Mohon hadir tepat waktu. Terima kasih. 🏥</textarea>
                    </div>
                    <button style="padding:10px;border-radius:var(--r-md);background:var(--green-600);color:var(--white);border:none;font-size:.85rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px">
                        📱 Kirim via WhatsApp
                    </button>
                </div>
            </div>
        </div>

        <!-- Jadwal hari ini ringkas -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">📅</span>Jadwal Vaksinasi Hari Ini</div>
                <button class="card-action">Lihat Semua</button>
            </div>
            <div style="overflow-x:auto">
                <table class="data-table">
                    <thead><tr><th>Waktu</th><th>Nama</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach([
                            ['08:00','Arya Pratama','Hadir'],
                            ['08:30','Bella Nanda','Hadir'],
                            ['09:00','Candra Putra','Hadir'],
                            ['09:30','Dina Safira','Hadir'],
                            ['10:00','Evan Kusuma','Belum'],
                            ['10:30','Fira Amalia','Belum'],
                        ] as $j)
                        <tr>
                            <td><strong>{{ $j[0] }}</strong></td>
                            <td>{{ $j[1] }}</td>
                            <td><span class="badge {{ $j[2]==='Hadir' ? 'badge-green' : 'badge-slate' }}">{{ $j[2] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Cari pasien -->
<div class="card" style="margin-top:20px">
    <div class="card-header">
        <div class="card-title"><span class="card-title-icon">🔍</span>Cari Data Pasien</div>
    </div>
    <div class="card-body">
        <div style="display:flex;gap:10px;margin-bottom:16px">
            <input type="text" placeholder="Cari nama anak, orang tua, atau nomor WA..." style="flex:1;padding:10px 14px;border-radius:var(--r-md);border:1.5px solid var(--slate-200);font-size:.85rem;font-family:var(--font-body);outline:none">
            <button style="padding:10px 20px;border-radius:var(--r-md);background:var(--green-600);color:var(--white);border:none;font-size:.85rem;font-weight:600;cursor:pointer">Cari</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Nama Anak</th><th>Tgl. Lahir</th><th>Ortu</th><th>No. WA</th><th>Vaksin Terakhir</th><th>Jadwal Berikutnya</th></tr></thead>
                <tbody>
                    @php $pasienList = [
                        ['Arya Pratama','15 Des 2024','Ibu Sari','0812-3421-xxxx','DPT-HB-Hib 3','MMR — Jul 2025'],
                        ['Bella Nanda','8 Sep 2024','Pak Roni','0877-9981-xxxx','Polio 4','Campak — Sep 2025'],
                        ['Candra Putra','10 Jun 2024','Ibu Siti','0821-5512-xxxx','Campak','MR — Des 2025'],
                    ]; @endphp
                    @foreach($pasienList as $p)
                    <tr>
                        <td><strong>{{ $p[0] }}</strong></td>
                        <td style="color:var(--slate-400)">{{ $p[1] }}</td>
                        <td>{{ $p[2] }}</td>
                        <td style="color:var(--slate-400);font-size:.78rem">{{ $p[3] }}</td>
                        <td><span class="badge badge-green">{{ $p[4] }}</span></td>
                        <td style="font-size:.8rem;color:var(--slate-500)">{{ $p[5] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection