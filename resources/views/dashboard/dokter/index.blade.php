@extends('layouts.dashboard')
@section('title','Dokter')
@section('topbar_title','Rekam Medis & Konsultasi')

@section('sidebar_nav')
<div class="sidebar-section">
    <div class="sidebar-section-label">Utama</div>
    <a href="/dashboard/dokter" class="nav-item active">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
        Dashboard
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5"/></svg>
        Jadwal Hari Ini
    </a>
</div>
<div class="sidebar-section">
    <div class="sidebar-section-label">Pasien</div>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
        Rekam Medis Pasien
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
        Chat Konsultasi
        <span class="nav-badge">3</span>
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/></svg>
        Verifikasi Keluhan Vaksin
        <span class="nav-badge">2</span>
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375"/></svg>
        Rekomendasi Vaksin
    </a>
    <a href="#" class="nav-item">
        <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Riwayat Kesehatan
    </a>
</div>
@endsection

@section('content')
<div class="page-header fade-in">
    <div class="page-eyebrow">Modul Klinik — Dokter</div>
    <h1 class="page-title">Rekam Medis & Konsultasi</h1>
    <p class="page-sub">dr. {{ Auth::user()->name }} · Klinik Bunda Sehat</p>
</div>

<div class="stats-grid stagger">
    <div class="stat-card" style="--card-accent:var(--blue-500)">
        <div class="stat-card-top"><span class="stat-card-label">Pasien Hari Ini</span><div class="stat-card-icon" style="--icon-bg:#eff6ff">👶</div></div>
        <div class="stat-card-val">11</div>
        <div class="stat-card-trend trend-flat">→ 4 selesai, 7 menunggu</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--green-500)">
        <div class="stat-card-top"><span class="stat-card-label">Konsultasi Selesai</span><div class="stat-card-icon" style="--icon-bg:#f0fdf4">✅</div></div>
        <div class="stat-card-val">4</div>
        <div class="stat-card-trend trend-up">↑ Hari ini</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--amber-500)">
        <div class="stat-card-top"><span class="stat-card-label">Chat Belum Dibalas</span><div class="stat-card-icon" style="--icon-bg:#fffbeb">💬</div></div>
        <div class="stat-card-val">3</div>
        <div class="stat-card-trend trend-down">Perlu direspons</div>
    </div>
    <div class="stat-card" style="--card-accent:var(--red-500)">
        <div class="stat-card-top"><span class="stat-card-label">Keluhan Vaksin</span><div class="stat-card-icon" style="--icon-bg:#fef2f2">⚠️</div></div>
        <div class="stat-card-val">2</div>
        <div class="stat-card-trend trend-down">Perlu verifikasi</div>
    </div>
</div>

<div class="content-grid wide">
    <!-- Jadwal pasien -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><span class="card-title-icon">📋</span>Pasien Hari Ini</div>
            <button class="card-action">Lihat Semua</button>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Waktu</th><th>Nama Pasien</th><th>Usia</th><th>Keperluan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @php $pasien = [
                        ['08:00','Arya Pratama','6 bln','Vaksinasi DPT','Selesai','rekam'],
                        ['08:30','Bella Nanda','9 bln','Vaksinasi Polio','Selesai','rekam'],
                        ['09:00','Candra Putra','12 bln','Vaksinasi Campak','Selesai','rekam'],
                        ['09:30','Dina Safira','18 bln','Konsultasi & Vaksin','Proses','rekam'],
                        ['10:00','Evan Kusuma','2 thn','Vaksinasi Varisela','Menunggu','mulai'],
                        ['10:30','Fira Amalia','5 thn','Pemeriksaan umum','Menunggu','mulai'],
                        ['11:00','Gilang Santoso','3 thn','Keluhan pasca vaksin','Menunggu','mulai'],
                    ]; @endphp
                    @foreach($pasien as $p)
                    <tr>
                        <td><strong>{{ $p[0] }}</strong></td>
                        <td>{{ $p[1] }}</td>
                        <td style="color:var(--slate-400)">{{ $p[2] }}</td>
                        <td style="font-size:.8rem;color:var(--slate-600)">{{ $p[3] }}</td>
                        <td><span class="badge {{ $p[4]==='Selesai' ? 'badge-green' : ($p[4]==='Proses' ? 'badge-blue' : 'badge-slate') }}">{{ $p[4] }}</span></td>
                        <td>
                            <button style="font-size:.75rem;padding:4px 10px;border-radius:6px;border:1px solid var(--blue-200);background:var(--blue-50);color:var(--blue-700);font-weight:600">
                                {{ $p[5]==='rekam' ? '📋 Rekam' : '▶ Mulai' }}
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
        <!-- Chat konsultasi -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">💬</span>Chat Konsultasi</div>
                <span class="badge badge-amber">3 belum dibaca</span>
            </div>
            <div class="card-body" style="padding:0 22px">
                <div class="activity-list">
                    @foreach([
                        ['Ibu Sari','Anak saya demam setelah vaksin DPT, bagaimana dok?','5 mnt lalu','amber'],
                        ['Pak Budi','Apakah vaksin polio bisa digabung dengan DT?','1 jam lalu','amber'],
                        ['Ibu Dewi','Terima kasih dokter, anak sudah membaik!','2 jam lalu','green'],
                    ] as $chat)
                    <div class="activity-item">
                        <div class="activity-dot" style="background:{{ $chat[3]==='amber' ? '#fffbeb' : '#f0fdf4' }};font-size:.9rem">💬</div>
                        <div class="activity-body">
                            <div class="activity-text"><strong>{{ $chat[0] }}</strong>: "{{ $chat[1] }}"</div>
                            <div class="activity-time">{{ $chat[2] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button style="width:100%;margin-top:12px;padding:9px;border-radius:var(--r-md);background:var(--blue-50);color:var(--blue-700);border:1.5px solid var(--blue-200);font-size:.83rem;font-weight:600;cursor:pointer">
                    Buka Semua Konsultasi →
                </button>
            </div>
        </div>

        <!-- Keluhan vaksin -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">⚠️</span>Keluhan Pasca Vaksin</div>
                <button class="card-action">Verifikasi</button>
            </div>
            <div class="card-body" style="padding:0 22px">
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-dot" style="background:#fef2f2">🌡️</div>
                        <div class="activity-body">
                            <div class="activity-text"><strong>Arya Pratama</strong> — Demam 38.5°C pasca DPT-HB-Hib 3</div>
                            <div class="activity-time">2 jam lalu · Perlu verifikasi</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-dot" style="background:#fef2f2">🩹</div>
                        <div class="activity-body">
                            <div class="activity-text"><strong>Bella Nanda</strong> — Bengkak area suntik, tidak gatal</div>
                            <div class="activity-time">5 jam lalu · Sedang dipantau</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekomendasi vaksin -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><span class="card-title-icon">💡</span>Rekomendasi Vaksin Berikutnya</div>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:8px">
                    @foreach([['Candra Putra (12 bln)','MMR — jadwal bulan depan'],['Dina Safira (18 bln)','DPT Ulangan — sudah terlambat 1 bln'],['Evan Kusuma (2 thn)','Tifoid — opsional'],] as $r)
                    <div style="padding:10px 12px;background:var(--slate-50);border-radius:var(--r-md);border:1px solid var(--slate-200)">
                        <div style="font-size:.82rem;font-weight:600;color:var(--slate-800)">{{ $r[0] }}</div>
                        <div style="font-size:.75rem;color:var(--slate-400);margin-top:2px">{{ $r[1] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection