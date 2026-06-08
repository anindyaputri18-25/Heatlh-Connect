@extends('layouts.app')

@section('title', 'HealthConnect — Platform Kesehatan Terpadu Indonesia')
@section('meta_desc', 'Platform digital terpadu untuk imunisasi anak, manajemen apotek, dan pemantauan penyakit di seluruh Indonesia.')

@section('head')
<style>
/* ── Navbar ──────────────────────────────────────────────────────────── */
.navbar {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    padding: 0 40px;
    height: 68px;
    display: flex; align-items: center; justify-content: space-between;
    background: rgba(255,255,255,.85);
    backdrop-filter: blur(16px);
    border-bottom: 1px solid rgba(0,0,0,.06);
    transition: box-shadow .2s;
}
.navbar.scrolled { box-shadow: var(--shadow-sm); }
.nav-brand {
    display: flex; align-items: center; gap: 10px;
    font-family: var(--font-display);
    font-size: 1.3rem;
    color: var(--green-700);
}
.nav-brand-dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: var(--green-500);
    animation: pulse-dot 2s ease-in-out infinite;
}
@keyframes pulse-dot {
    0%,100%{transform:scale(1);opacity:1}
    50%{transform:scale(1.4);opacity:.7}
}
.nav-links {
    display: flex; align-items: center; gap: 32px;
    list-style: none;
}
.nav-links a {
    font-size: .875rem; font-weight: 500;
    color: var(--slate-600);
    transition: color .15s;
}
.nav-links a:hover { color: var(--green-700); }
.nav-cta {
    display: flex; align-items: center; gap: 10px;
}
.btn-ghost {
    padding: 9px 20px;
    border-radius: var(--radius-full);
    font-size: .875rem; font-weight: 500;
    color: var(--green-700);
    border: 1.5px solid var(--green-200);
    background: transparent;
    transition: background .15s, border-color .15s;
}
.btn-ghost:hover { background: var(--green-50); border-color: var(--green-400); }
.btn-primary {
    padding: 9px 22px;
    border-radius: var(--radius-full);
    font-size: .875rem; font-weight: 600;
    color: var(--white);
    background: var(--green-600);
    border: none;
    transition: background .15s, transform .1s;
    box-shadow: 0 2px 8px rgba(22,163,74,.25);
}
.btn-primary:hover { background: var(--green-700); transform: translateY(-1px); }
.btn-primary:active { transform: translateY(0); }

/* ── Hero ────────────────────────────────────────────────────────────── */
.hero {
    min-height: 100vh;
    padding: 120px 40px 80px;
    display: flex; align-items: center;
    background:
        radial-gradient(ellipse 80% 60% at 60% 40%, rgba(187,247,208,.35) 0%, transparent 70%),
        radial-gradient(ellipse 50% 40% at 20% 80%, rgba(204,251,241,.3) 0%, transparent 60%),
        var(--white);
    position: relative; overflow: hidden;
}
.hero-bg-grid {
    position: absolute; inset: 0; pointer-events: none;
    background-image: linear-gradient(rgba(22,163,74,.04) 1px, transparent 1px),
                      linear-gradient(90deg, rgba(22,163,74,.04) 1px, transparent 1px);
    background-size: 48px 48px;
}
.hero-inner {
    max-width: 1100px; margin: 0 auto; width: 100%;
    display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center;
}
.hero-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 6px 14px;
    border-radius: var(--radius-full);
    background: var(--green-50);
    border: 1px solid var(--green-200);
    font-size: .8rem; font-weight: 600;
    color: var(--green-700);
    letter-spacing: .04em;
    text-transform: uppercase;
    margin-bottom: 24px;
}
.hero-eyebrow span { width: 6px; height: 6px; border-radius: 50%; background: var(--green-500); }
.hero-title {
    font-family: var(--font-display);
    font-size: clamp(2.4rem, 4vw, 3.6rem);
    line-height: 1.12;
    color: var(--slate-900);
    margin-bottom: 20px;
}
.hero-title em {
    font-style: italic;
    color: var(--green-700);
}
.hero-desc {
    font-size: 1.05rem;
    color: var(--slate-500);
    line-height: 1.75;
    margin-bottom: 36px;
    max-width: 480px;
}
.hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
.btn-hero-primary {
    padding: 14px 32px;
    border-radius: var(--radius-full);
    font-size: 1rem; font-weight: 600;
    color: var(--white);
    background: var(--green-600);
    border: none;
    box-shadow: 0 4px 20px rgba(22,163,74,.3);
    transition: background .15s, transform .1s, box-shadow .15s;
    display: inline-flex; align-items: center; gap: 8px;
}
.btn-hero-primary:hover {
    background: var(--green-700);
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(22,163,74,.35);
}
.btn-hero-secondary {
    padding: 14px 28px;
    border-radius: var(--radius-full);
    font-size: 1rem; font-weight: 500;
    color: var(--slate-700);
    background: var(--white);
    border: 1.5px solid var(--slate-200);
    transition: border-color .15s, transform .1s;
    display: inline-flex; align-items: center; gap: 8px;
}
.btn-hero-secondary:hover { border-color: var(--green-300); transform: translateY(-2px); }

/* Hero visual */
.hero-visual {
    display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
    animation: float-in .8s ease-out both;
}
@keyframes float-in {
    from { opacity:0; transform: translateY(24px); }
    to   { opacity:1; transform: translateY(0); }
}
.hero-card {
    background: var(--white);
    border: 1px solid var(--slate-100);
    border-radius: var(--radius-lg);
    padding: 20px;
    box-shadow: var(--shadow-md);
    transition: transform .2s;
}
.hero-card:hover { transform: translateY(-4px); }
.hero-card-icon {
    width: 44px; height: 44px; border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; margin-bottom: 12px;
}
.hero-card-title { font-weight: 600; font-size: .95rem; color: var(--slate-800); margin-bottom: 4px; }
.hero-card-val { font-family: var(--font-display); font-size: 1.8rem; color: var(--green-700); }
.hero-card-sub { font-size: .75rem; color: var(--slate-400); margin-top: 2px; }
.hero-card.wide { grid-column: span 2; }

/* ── Stats bar ───────────────────────────────────────────────────────── */
.stats-bar {
    background: var(--slate-900);
    padding: 28px 40px;
}
.stats-inner {
    max-width: 1100px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 24px;
    text-align: center;
}
.stat-item-num {
    font-family: var(--font-display);
    font-size: 2.2rem;
    color: var(--green-400);
}
.stat-item-label {
    font-size: .8rem;
    color: var(--slate-400);
    margin-top: 4px;
    font-weight: 500;
    letter-spacing: .03em;
    text-transform: uppercase;
}

/* ── Fitur ───────────────────────────────────────────────────────────── */
.section { padding: 96px 40px; }
.section-inner { max-width: 1100px; margin: 0 auto; }
.section-label {
    display: inline-block;
    font-size: .75rem; font-weight: 700;
    letter-spacing: .08em; text-transform: uppercase;
    color: var(--green-600);
    margin-bottom: 14px;
}
.section-title {
    font-family: var(--font-display);
    font-size: clamp(1.8rem, 3vw, 2.8rem);
    line-height: 1.18;
    color: var(--slate-900);
    margin-bottom: 16px;
}
.section-desc {
    font-size: 1rem;
    color: var(--slate-500);
    max-width: 520px;
    line-height: 1.75;
    margin-bottom: 56px;
}

.features-grid {
    display: grid; grid-template-columns: repeat(3,1fr); gap: 20px;
}
.feature-card {
    background: var(--white);
    border: 1px solid var(--slate-100);
    border-radius: var(--radius-xl);
    padding: 28px;
    box-shadow: var(--shadow-sm);
    transition: box-shadow .2s, transform .2s, border-color .2s;
}
.feature-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-4px);
    border-color: var(--green-200);
}
.feature-icon {
    width: 52px; height: 52px; border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 18px;
}
.feature-title {
    font-weight: 700; font-size: 1rem;
    color: var(--slate-800); margin-bottom: 8px;
}
.feature-desc {
    font-size: .875rem; color: var(--slate-500); line-height: 1.7;
}

/* ── Cara kerja / Steps ──────────────────────────────────────────────── */
.steps-section { background: var(--slate-50); padding: 96px 40px; }
.steps-grid {
    display: grid; grid-template-columns: repeat(4,1fr); gap: 24px;
    margin-top: 0; counter-reset: step;
}
.step-card {
    position: relative; padding: 28px 24px 24px;
    background: var(--white);
    border-radius: var(--radius-xl);
    border: 1px solid var(--slate-100);
}
.step-num {
    width: 36px; height: 36px; border-radius: 50%;
    background: var(--green-600); color: var(--white);
    font-weight: 700; font-size: .85rem;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;
}
.step-title { font-weight: 700; font-size: .95rem; margin-bottom: 8px; color: var(--slate-800); }
.step-desc { font-size: .85rem; color: var(--slate-500); line-height: 1.65; }

/* ── Publik CTA section ──────────────────────────────────────────────── */
.public-features { padding: 96px 40px; background: var(--white); }
.pub-grid {
    display: grid; grid-template-columns: repeat(3,1fr); gap: 16px;
}
.pub-card {
    border: 1px solid var(--slate-100);
    border-radius: var(--radius-lg);
    padding: 24px;
    transition: border-color .2s, box-shadow .2s;
}
.pub-card:hover { border-color: var(--green-200); box-shadow: var(--shadow-md); }
.pub-card-badge {
    font-size: .7rem; font-weight: 700; letter-spacing: .06em;
    text-transform: uppercase;
    padding: 3px 10px; border-radius: var(--radius-full);
    background: var(--green-50); color: var(--green-700);
    display: inline-block; margin-bottom: 14px;
}
.pub-card-title { font-weight: 700; font-size: .95rem; margin-bottom: 6px; color: var(--slate-800); }
.pub-card-desc { font-size: .85rem; color: var(--slate-500); line-height: 1.65; }

/* ── CTA Banner ──────────────────────────────────────────────────────── */
.cta-section {
    padding: 96px 40px;
    background: var(--slate-900);
    text-align: center;
    position: relative; overflow: hidden;
}
.cta-section::before {
    content: '';
    position: absolute; top: -50%; left: 50%; transform: translateX(-50%);
    width: 700px; height: 500px;
    background: radial-gradient(ellipse, rgba(74,222,128,.12) 0%, transparent 70%);
    pointer-events: none;
}
.cta-title {
    font-family: var(--font-display);
    font-size: clamp(2rem, 4vw, 3rem);
    color: var(--white); margin-bottom: 16px;
    position: relative;
}
.cta-title em { color: var(--green-400); font-style: italic; }
.cta-desc { font-size: 1rem; color: var(--slate-400); max-width: 480px; margin: 0 auto 36px; line-height: 1.75; }
.cta-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
.btn-cta-primary {
    padding: 14px 36px;
    border-radius: var(--radius-full);
    font-size: 1rem; font-weight: 600;
    color: var(--slate-900);
    background: var(--green-400);
    border: none;
    transition: background .15s, transform .1s;
    box-shadow: 0 4px 20px rgba(74,222,128,.3);
}
.btn-cta-primary:hover { background: var(--green-500); transform: translateY(-2px); }
.btn-cta-outline {
    padding: 14px 32px;
    border-radius: var(--radius-full);
    font-size: 1rem; font-weight: 500;
    color: var(--white);
    background: transparent;
    border: 1.5px solid rgba(255,255,255,.2);
    transition: border-color .15s, transform .1s;
}
.btn-cta-outline:hover { border-color: rgba(255,255,255,.5); transform: translateY(-2px); }

/* ── Footer ──────────────────────────────────────────────────────────── */
.footer {
    background: var(--slate-900);
    border-top: 1px solid rgba(255,255,255,.06);
    padding: 40px 40px 32px;
}
.footer-inner {
    max-width: 1100px; margin: 0 auto;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 16px;
}
.footer-brand {
    font-family: var(--font-display);
    font-size: 1.1rem; color: var(--white);
    display: flex; align-items: center; gap: 8px;
}
.footer-links {
    display: flex; gap: 24px; list-style: none;
}
.footer-links a { font-size: .85rem; color: var(--slate-400); transition: color .15s; }
.footer-links a:hover { color: var(--green-400); }
.footer-copy { font-size: .8rem; color: var(--slate-600); width: 100%; text-align: center; margin-top: 24px; }

/* ── Responsive ──────────────────────────────────────────────────────── */
@media (max-width: 900px) {
    .navbar { padding: 0 20px; }
    .nav-links { display: none; }
    .hero { padding: 100px 20px 60px; }
    .hero-inner { grid-template-columns: 1fr; gap: 40px; }
    .features-grid { grid-template-columns: 1fr 1fr; }
    .steps-grid { grid-template-columns: 1fr 1fr; }
    .stats-inner { grid-template-columns: 1fr 1fr; }
    .pub-grid { grid-template-columns: 1fr; }
}
@media (max-width: 560px) {
    .features-grid { grid-template-columns: 1fr; }
    .steps-grid { grid-template-columns: 1fr; }
    .stats-inner { grid-template-columns: 1fr 1fr; }
    .section, .steps-section, .public-features, .cta-section { padding: 64px 20px; }
    .stats-bar { padding: 24px 20px; }
    .footer { padding: 32px 20px 24px; }
    .hero-actions { flex-direction: column; }
    .hero-visual { grid-template-columns: 1fr; }
    .hero-card.wide { grid-column: span 1; }
}

/* ── Entrance animations ──────────────────────────────────────────────── */
.fade-up {
    opacity: 0; transform: translateY(28px);
    transition: opacity .6s ease, transform .6s ease;
}
.fade-up.visible { opacity: 1; transform: translateY(0); }
</style>
@endsection

@section('content')
<!-- ── Navbar ── -->
<nav class="navbar" id="navbar" role="navigation" aria-label="Navigasi utama">
    <a href="{{ route('landing') }}" class="nav-brand">
        <span class="nav-brand-dot" aria-hidden="true"></span>
        HealthConnect
    </a>
    <ul class="nav-links" role="list">
        <li><a href="#fitur">Fitur</a></li>
        <li><a href="#cara-kerja">Cara Kerja</a></li>
        <li><a href="#publik">Layanan Publik</a></li>
    </ul>
    <div class="nav-cta">
        <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
        <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
    </div>
</nav>

<!-- ── Flash ── -->
@if(session('success'))
<div class="flash flash-success" style="position:fixed;top:80px;right:24px;z-index:200;max-width:360px;box-shadow:var(--shadow-lg)">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
</div>
@endif

<!-- ── Hero ── -->
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-bg-grid" aria-hidden="true"></div>
    <div class="hero-inner">
        <div class="hero-content">
            <div class="hero-eyebrow"><span aria-hidden="true"></span>Platform Kesehatan Indonesia</div>
            <h1 class="hero-title" id="hero-title">
                Satu platform untuk<br>
                <em>kesehatan</em> yang<br>lebih terhubung
            </h1>
            <p class="hero-desc">
                HealthConnect mengintegrasikan imunisasi anak, manajemen apotek multi-lokasi, dan surveilans penyakit nasional dalam satu ekosistem digital.
            </p>
            <div class="hero-actions">
                <a href="{{ route('register') }}" class="btn-hero-primary">
                    Mulai Sekarang
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="#fitur" class="btn-hero-secondary">
                    Lihat Fitur
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </a>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="hero-card">
                <div class="hero-card-icon" style="background:#f0fdf4;">💉</div>
                <div class="hero-card-title">Imunisasi</div>
                <div class="hero-card-val">34 Prov</div>
                <div class="hero-card-sub">Terjangkau nasional</div>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon" style="background:#f0fdfa;">🏥</div>
                <div class="hero-card-title">Apotek aktif</div>
                <div class="hero-card-val">2.400+</div>
                <div class="hero-card-sub">Tersebar di Indonesia</div>
            </div>
            <div class="hero-card wide">
                <div class="hero-card-icon" style="background:#fefce8;">📊</div>
                <div class="hero-card-title">Pemantauan penyakit real-time</div>
                <div class="hero-card-val">514 Kab/Kota</div>
                <div class="hero-card-sub">Data surveilans terpadu</div>
            </div>
        </div>
    </div>
</section>

<!-- ── Stats Bar ── -->
<div class="stats-bar" aria-label="Statistik platform">
    <div class="stats-inner">
        <div class="stat-item">
            <div class="stat-item-num">34</div>
            <div class="stat-item-label">Provinsi terhubung</div>
        </div>
        <div class="stat-item">
            <div class="stat-item-num">18</div>
            <div class="stat-item-label">Jenis vaksin terpantau</div>
        </div>
        <div class="stat-item">
            <div class="stat-item-num">9</div>
            <div class="stat-item-label">Role pengguna staf</div>
        </div>
        <div class="stat-item">
            <div class="stat-item-num">3</div>
            <div class="stat-item-label">Modul terintegrasi</div>
        </div>
    </div>
</div>

<!-- ── Fitur ── -->
<section class="section" id="fitur" aria-labelledby="fitur-title">
    <div class="section-inner">
        <span class="section-label">Fitur platform</span>
        <h2 class="section-title" id="fitur-title">Semua yang dibutuhkan<br>dalam satu tempat</h2>
        <p class="section-desc">Dari jadwal imunisasi anak hingga pemantauan wabah nasional — dikelola dengan sistem yang saling terhubung.</p>

        <div class="features-grid">
            <div class="feature-card fade-up">
                <div class="feature-icon" style="background:#f0fdf4;">💉</div>
                <div class="feature-title">Imunisasi & Vaksinasi Anak</div>
                <p class="feature-desc">Pendaftaran online, jadwal otomatis, reminder WhatsApp, dan rekomendasi jenis vaksin sesuai usia anak.</p>
            </div>
            <div class="feature-card fade-up" style="transition-delay:.08s">
                <div class="feature-icon" style="background:#f0fdfa;">💊</div>
                <div class="feature-title">Manajemen Apotek Multi-Lokasi</div>
                <p class="feature-desc">Stok obat real-time, racikan otomatis, kalkulator margin harga, dan pemantauan lintas cabang apotek.</p>
            </div>
            <div class="feature-card fade-up" style="transition-delay:.16s">
                <div class="feature-icon" style="background:#eff6ff;">🗺️</div>
                <div class="feature-title">Surveilans Penyakit Nasional</div>
                <p class="feature-desc">Peta interaktif persebaran penyakit, grafik tren, integrasi data BPS, dan analisis wilayah tingkat kecamatan.</p>
            </div>
            <div class="feature-card fade-up" style="transition-delay:.24s">
                <div class="feature-icon" style="background:#fefce8;">🤖</div>
                <div class="feature-title">AI Edukasi Kesehatan</div>
                <p class="feature-desc">Asisten berbasis AI untuk edukasi kesehatan, analisis tren penyakit, dan rekomendasi berbasis data.</p>
            </div>
            <div class="feature-card fade-up" style="transition-delay:.32s">
                <div class="feature-icon" style="background:#fdf4ff;">🔔</div>
                <div class="feature-title">Notifikasi WhatsApp Terpadu</div>
                <p class="feature-desc">Reminder vaksin, info stok obat menipis, dan notifikasi klinik — semua melalui satu service WA terintegrasi.</p>
            </div>
            <div class="feature-card fade-up" style="transition-delay:.4s">
                <div class="feature-icon" style="background:#fff7ed;">📋</div>
                <div class="feature-title">Laporan & Ekspor Data</div>
                <p class="feature-desc">Laporan inventaris, data imunisasi, dan surveilans penyakit bisa dicetak atau diekspor dalam format CSV/PDF.</p>
            </div>
        </div>
    </div>
</section>

<!-- ── Cara Kerja ── -->
<section class="steps-section" id="cara-kerja" aria-labelledby="steps-title">
    <div class="section-inner">
        <span class="section-label">Cara kerja</span>
        <h2 class="section-title" id="steps-title">Mulai dalam 4 langkah</h2>
        <p class="section-desc" style="margin-bottom:48px">Proses onboarding yang sederhana untuk staf kesehatan di seluruh Indonesia.</p>
        <div class="steps-grid">
            <div class="step-card fade-up">
                <div class="step-num">1</div>
                <div class="step-title">Daftar akun</div>
                <p class="step-desc">Buat akun dengan email dan password. Tidak perlu memilih role — Super Admin yang akan menetapkan role sesuai posisi.</p>
            </div>
            <div class="step-card fade-up" style="transition-delay:.1s">
                <div class="step-num">2</div>
                <div class="step-title">Verifikasi identitas</div>
                <p class="step-desc">Super Admin memverifikasi akun dan menetapkan role serta unit kerja (klinik, apotek, atau wilayah).</p>
            </div>
            <div class="step-card fade-up" style="transition-delay:.2s">
                <div class="step-num">3</div>
                <div class="step-title">Masuk ke dashboard</div>
                <p class="step-desc">Login dan langsung diarahkan ke dashboard sesuai role — tampilan dan fitur berbeda tiap peran.</p>
            </div>
            <div class="step-card fade-up" style="transition-delay:.3s">
                <div class="step-num">4</div>
                <div class="step-title">Mulai kelola data</div>
                <p class="step-desc">Input data pasien, kelola stok, pantau penyakit, dan kirim notifikasi — semuanya dari satu platform.</p>
            </div>
        </div>
    </div>
</section>

<!-- ── Layanan Publik ── -->
<section class="public-features" id="publik" aria-labelledby="publik-title">
    <div class="section-inner">
        <span class="section-label">Untuk masyarakat umum</span>
        <h2 class="section-title" id="publik-title">Akses informasi kesehatan,<br>tanpa perlu login</h2>
        <p class="section-desc" style="margin-bottom:48px">Beberapa layanan bisa langsung diakses oleh siapa saja.</p>
        <div class="pub-grid">
            <div class="pub-card fade-up">
                <span class="pub-card-badge">Publik</span>
                <div class="pub-card-title">🗺️ Peta klinik & apotek terdekat</div>
                <p class="pub-card-desc">Temukan fasilitas kesehatan di sekitarmu menggunakan peta interaktif OpenStreetMap, lengkap dengan jam buka dan kontak.</p>
            </div>
            <div class="pub-card fade-up" style="transition-delay:.1s">
                <span class="pub-card-badge">Publik</span>
                <div class="pub-card-title">💉 Jadwal imunisasi nasional</div>
                <p class="pub-card-desc">Informasi jadwal imunisasi dasar anak sesuai rekomendasi Kemenkes RI — bisa diakses tanpa akun.</p>
            </div>
            <div class="pub-card fade-up" style="transition-delay:.2s">
                <span class="pub-card-badge">Publik</span>
                <div class="pub-card-title">📊 Statistik kesehatan nasional</div>
                <p class="pub-card-desc">Data cakupan vaksinasi dan tren penyakit se-Indonesia — transparan dan dapat dipantau masyarakat.</p>
            </div>
            <div class="pub-card fade-up" style="transition-delay:.3s">
                <span class="pub-card-badge">Publik</span>
                <div class="pub-card-title">💊 Cek ketersediaan obat</div>
                <p class="pub-card-desc">Cari tahu apotek mana yang menyediakan obat yang kamu butuhkan, tanpa harus mendaftar terlebih dahulu.</p>
            </div>
            <div class="pub-card fade-up" style="transition-delay:.4s">
                <span class="pub-card-badge">Publik</span>
                <div class="pub-card-title">🤖 Tanya AI kesehatan</div>
                <p class="pub-card-desc">Ajukan pertanyaan seputar kesehatan umum kepada AI — tanpa data pribadi, aman dan mudah.</p>
            </div>
            <div class="pub-card fade-up" style="transition-delay:.5s">
                <span class="pub-card-badge">Publik</span>
                <div class="pub-card-title">📋 Daftar vaksinasi awal</div>
                <p class="pub-card-desc">Isi form pendaftaran vaksinasi anak secara online tanpa akun — staf klinik akan mengkonfirmasi jadwalnya.</p>
            </div>
        </div>
    </div>
</section>

<!-- ── CTA ── -->
<section class="cta-section" aria-labelledby="cta-title">
    <h2 class="cta-title" id="cta-title">Siap bergabung dengan<br><em>HealthConnect?</em></h2>
    <p class="cta-desc">Daftarkan diri sebagai staf kesehatan dan kelola data dengan lebih efisien, cepat, dan terintegrasi.</p>
    <div class="cta-actions">
        <a href="{{ route('register') }}" class="btn-cta-primary">Daftar Sekarang</a>
        <a href="{{ route('login') }}" class="btn-cta-outline">Sudah punya akun? Masuk</a>
    </div>
</section>

<!-- ── Footer ── -->
<footer class="footer" role="contentinfo">
    <div class="footer-inner">
        <div class="footer-brand">
            <span style="width:8px;height:8px;border-radius:50%;background:var(--green-500);display:inline-block" aria-hidden="true"></span>
            HealthConnect
        </div>
        <ul class="footer-links" role="list">
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="#cara-kerja">Cara Kerja</a></li>
            <li><a href="#publik">Layanan Publik</a></li>
            <li><a href="{{ route('login') }}">Masuk</a></li>
        </ul>
    </div>
    <p class="footer-copy">© {{ date('Y') }} HealthConnect. Platform Kesehatan Terpadu Indonesia.</p>
</footer>
@endsection

@section('scripts')
<script>
// Navbar scroll effect
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 20);
}, { passive: true });

// Fade-up intersection observer
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.15 });
document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

// Auto-dismiss flash
const flash = document.querySelector('.flash');
if (flash) setTimeout(() => flash.style.opacity = '0', 4000);
</script>
@endsection
