<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — HealthConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style>
    /* ═══════════════════════════════════════════════════════════
       CSS VARIABLES & RESET
    ═══════════════════════════════════════════════════════════ */
    :root {
        /* Brand */
        --green-400: #4ade80;
        --green-500: #22c55e;
        --green-600: #16a34a;
        --green-700: #15803d;
        --teal-400:  #2dd4bf;
        --teal-500:  #14b8a6;
        --amber-400: #fbbf24;
        --amber-500: #f59e0b;
        --blue-400:  #60a5fa;
        --blue-500:  #3b82f6;
        --red-400:   #f87171;
        --red-500:   #ef4444;
        --purple-400:#c084fc;
        --purple-500:#a855f7;

        /* Neutrals */
        --slate-50:  #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --slate-300: #cbd5e1;
        --slate-400: #94a3b8;
        --slate-500: #64748b;
        --slate-600: #475569;
        --slate-700: #334155;
        --slate-800: #1e293b;
        --slate-900: #0f172a;
        --slate-950: #020617;
        --white:     #ffffff;

        /* Sidebar */
        --sidebar-w: 260px;
        --sidebar-bg: #0f172a;
        --sidebar-border: rgba(255,255,255,.06);
        --topbar-h: 64px;

        /* Misc */
        --r-sm: 8px;
        --r-md: 12px;
        --r-lg: 16px;
        --r-xl: 20px;
        --r-full: 9999px;
        --shadow-sm: 0 1px 3px rgba(0,0,0,.06);
        --shadow-md: 0 4px 16px rgba(0,0,0,.08);
        --shadow-lg: 0 12px 40px rgba(0,0,0,.12);

        --font-display: 'Instrument Serif', Georgia, serif;
        --font-body:    'Plus Jakarta Sans', sans-serif;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { font-size: 16px; }
    body {
        font-family: var(--font-body);
        background: var(--slate-50);
        color: var(--slate-800);
        -webkit-font-smoothing: antialiased;
        display: flex; min-height: 100vh;
    }
    a { text-decoration: none; color: inherit; }
    button { cursor: pointer; font-family: inherit; }
    img { max-width: 100%; display: block; }

    /* ═══════════════════════════════════════════════════════════
       SIDEBAR
    ═══════════════════════════════════════════════════════════ */
    .sidebar {
        width: var(--sidebar-w);
        min-height: 100vh;
        background: var(--sidebar-bg);
        border-right: 1px solid var(--sidebar-border);
        display: flex; flex-direction: column;
        position: fixed; top: 0; left: 0; bottom: 0;
        z-index: 200;
        transition: transform .25s ease;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: rgba(255,255,255,.1) transparent;
    }
    .sidebar::-webkit-scrollbar { width: 4px; }
    .sidebar::-webkit-scrollbar-track { background: transparent; }
    .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 2px; }

    /* Brand */
    .sidebar-brand {
        padding: 20px 20px 16px;
        display: flex; align-items: center; gap: 10px;
        border-bottom: 1px solid var(--sidebar-border);
        flex-shrink: 0;
    }
    .sidebar-brand-dot {
        width: 9px; height: 9px; border-radius: 50%;
        background: var(--green-400);
        animation: pulse-dot 2s ease-in-out infinite;
        flex-shrink: 0;
    }
    @keyframes pulse-dot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.6;transform:scale(1.3)} }
    .sidebar-brand-name {
        font-family: var(--font-display);
        font-size: 1.15rem; color: var(--white);
        letter-spacing: -.01em;
    }
    .sidebar-brand-badge {
        margin-left: auto;
        font-size: .65rem; font-weight: 700;
        padding: 2px 7px; border-radius: var(--r-full);
        background: rgba(74,222,128,.15);
        color: var(--green-400);
        letter-spacing: .04em; text-transform: uppercase;
        white-space: nowrap;
    }

    /* User info */
    .sidebar-user {
        padding: 16px 20px;
        border-bottom: 1px solid var(--sidebar-border);
        display: flex; align-items: center; gap: 12px;
        flex-shrink: 0;
    }
    .sidebar-avatar {
        width: 38px; height: 38px; border-radius: 50%;
        background: linear-gradient(135deg, var(--green-600), var(--teal-500));
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: .9rem; color: var(--white);
        flex-shrink: 0;
    }
    .sidebar-user-name {
        font-size: .85rem; font-weight: 600; color: var(--white);
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .sidebar-user-role {
        font-size: .72rem; color: var(--slate-400);
        margin-top: 1px; white-space: nowrap;
    }

    /* Nav sections */
    .sidebar-section {
        padding: 12px 12px 4px;
    }
    .sidebar-section-label {
        font-size: .65rem; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: var(--slate-500);
        padding: 0 8px; margin-bottom: 4px;
    }
    .nav-item {
        display: flex; align-items: center; gap: 10px;
        padding: 9px 10px;
        border-radius: var(--r-md);
        font-size: .83rem; font-weight: 500;
        color: var(--slate-400);
        transition: background .15s, color .15s;
        position: relative;
        white-space: nowrap;
    }
    .nav-item:hover { background: rgba(255,255,255,.05); color: var(--white); }
    .nav-item.active {
        background: rgba(74,222,128,.12);
        color: var(--green-400);
    }
    .nav-item.active::before {
        content: '';
        position: absolute; left: 0; top: 50%; transform: translateY(-50%);
        width: 3px; height: 60%; border-radius: 0 2px 2px 0;
        background: var(--green-400);
    }
    .nav-icon {
        width: 18px; height: 18px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
    }
    .nav-badge {
        margin-left: auto;
        font-size: .65rem; font-weight: 700;
        padding: 2px 6px; border-radius: var(--r-full);
        background: var(--red-500); color: var(--white);
    }

    /* Sidebar footer */
    .sidebar-footer {
        margin-top: auto;
        padding: 12px;
        border-top: 1px solid var(--sidebar-border);
        flex-shrink: 0;
    }
    .sidebar-logout {
        display: flex; align-items: center; gap: 10px;
        padding: 9px 10px; border-radius: var(--r-md);
        font-size: .83rem; font-weight: 500; color: var(--slate-400);
        background: none; border: none; width: 100%;
        transition: background .15s, color .15s;
    }
    .sidebar-logout:hover { background: rgba(239,68,68,.1); color: var(--red-400); }

    /* ═══════════════════════════════════════════════════════════
       MAIN CONTENT
    ═══════════════════════════════════════════════════════════ */
    .main-wrap {
        margin-left: var(--sidebar-w);
        flex: 1; min-height: 100vh;
        display: flex; flex-direction: column;
    }

    /* Topbar */
    .topbar {
        height: var(--topbar-h);
        background: var(--white);
        border-bottom: 1px solid var(--slate-200);
        display: flex; align-items: center; justify-content: space-between;
        padding: 0 28px;
        position: sticky; top: 0; z-index: 100;
        gap: 16px;
    }
    .topbar-left { display: flex; align-items: center; gap: 12px; }
    .topbar-menu-btn {
        display: none;
        background: none; border: none; padding: 6px;
        color: var(--slate-600); border-radius: var(--r-sm);
    }
    .topbar-title { font-size: 1rem; font-weight: 600; color: var(--slate-800); }
    .topbar-right { display: flex; align-items: center; gap: 8px; }

    .topbar-search {
        display: flex; align-items: center; gap: 8px;
        padding: 8px 14px;
        border-radius: var(--r-full);
        background: var(--slate-100);
        border: 1.5px solid transparent;
        font-size: .83rem; color: var(--slate-500);
        cursor: text; transition: border-color .15s, background .15s;
        min-width: 200px;
    }
    .topbar-search:hover { background: var(--slate-50); border-color: var(--slate-200); }

    .topbar-icon-btn {
        width: 38px; height: 38px; border-radius: var(--r-md);
        background: none; border: 1px solid var(--slate-200);
        display: flex; align-items: center; justify-content: center;
        color: var(--slate-500); transition: background .15s, color .15s;
        position: relative;
    }
    .topbar-icon-btn:hover { background: var(--slate-100); color: var(--slate-700); }
    .notif-dot {
        position: absolute; top: 6px; right: 6px;
        width: 7px; height: 7px; border-radius: 50%;
        background: var(--red-500);
        border: 1.5px solid var(--white);
    }
    .topbar-user-btn {
        display: flex; align-items: center; gap: 8px;
        padding: 5px 12px 5px 5px;
        border-radius: var(--r-full);
        background: none; border: 1px solid var(--slate-200);
        transition: background .15s;
    }
    .topbar-user-btn:hover { background: var(--slate-100); }
    .topbar-avatar {
        width: 28px; height: 28px; border-radius: 50%;
        background: linear-gradient(135deg, var(--green-600), var(--teal-500));
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: .75rem; color: var(--white);
    }
    .topbar-uname { font-size: .8rem; font-weight: 600; color: var(--slate-700); }

    /* Page content */
    .page-content { padding: 28px; flex: 1; }
    .page-header { margin-bottom: 28px; }
    .page-eyebrow {
        font-size: .72rem; font-weight: 700; letter-spacing: .08em;
        text-transform: uppercase; color: var(--green-600); margin-bottom: 6px;
    }
    .page-title {
        font-family: var(--font-display);
        font-size: 1.7rem; color: var(--slate-900); line-height: 1.2;
        margin-bottom: 4px;
    }
    .page-sub { font-size: .875rem; color: var(--slate-400); }

    /* ═══════════════════════════════════════════════════════════
       STAT CARDS
    ═══════════════════════════════════════════════════════════ */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }
    .stat-card {
        background: var(--white);
        border: 1px solid var(--slate-200);
        border-radius: var(--r-xl);
        padding: 20px 22px;
        display: flex; flex-direction: column; gap: 12px;
        transition: box-shadow .2s, transform .2s;
        position: relative; overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0;
        height: 3px;
        background: var(--card-accent, var(--green-500));
    }
    .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
    .stat-card-top { display: flex; align-items: center; justify-content: space-between; }
    .stat-card-label { font-size: .78rem; font-weight: 500; color: var(--slate-400); }
    .stat-card-icon {
        width: 36px; height: 36px; border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        background: var(--icon-bg, var(--slate-100));
    }
    .stat-card-val {
        font-family: var(--font-display);
        font-size: 2rem; font-weight: 400;
        color: var(--slate-900); line-height: 1;
    }
    .stat-card-trend {
        font-size: .75rem; font-weight: 500;
        display: flex; align-items: center; gap: 4px;
    }
    .trend-up   { color: var(--green-600); }
    .trend-down { color: var(--red-500); }
    .trend-flat { color: var(--slate-400); }

    /* ═══════════════════════════════════════════════════════════
       CONTENT GRID
    ═══════════════════════════════════════════════════════════ */
    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    .content-grid.three { grid-template-columns: 1fr 1fr 1fr; }
    .content-grid.wide  { grid-template-columns: 2fr 1fr; }
    .content-grid.full  { grid-template-columns: 1fr; }

    /* Card */
    .card {
        background: var(--white);
        border: 1px solid var(--slate-200);
        border-radius: var(--r-xl);
        overflow: hidden;
    }
    .card-header {
        padding: 18px 22px 14px;
        display: flex; align-items: center; justify-content: space-between;
        border-bottom: 1px solid var(--slate-100);
    }
    .card-title {
        font-size: .9rem; font-weight: 700; color: var(--slate-800);
        display: flex; align-items: center; gap: 8px;
    }
    .card-title-icon { font-size: 1rem; }
    .card-action {
        font-size: .78rem; font-weight: 500; color: var(--green-600);
        padding: 5px 12px; border-radius: var(--r-full);
        border: 1px solid var(--green-200); background: var(--white);
        transition: background .15s, border-color .15s;
    }
    .card-action:hover { background: var(--green-50); border-color: var(--green-400); }
    .card-body { padding: 18px 22px; }

    /* Table */
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th {
        font-size: .72rem; font-weight: 700; letter-spacing: .06em;
        text-transform: uppercase; color: var(--slate-400);
        padding: 8px 14px; text-align: left;
        border-bottom: 1px solid var(--slate-100);
        background: var(--slate-50);
    }
    .data-table td {
        padding: 11px 14px; font-size: .83rem; color: var(--slate-700);
        border-bottom: 1px solid var(--slate-50);
    }
    .data-table tr:last-child td { border-bottom: none; }
    .data-table tr:hover td { background: var(--slate-50); }

    /* Badge */
    .badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 9px; border-radius: var(--r-full);
        font-size: .7rem; font-weight: 700;
    }
    .badge-green  { background: #dcfce7; color: #15803d; }
    .badge-red    { background: #fee2e2; color: #b91c1c; }
    .badge-amber  { background: #fef9c3; color: #854d0e; }
    .badge-blue   { background: #dbeafe; color: #1d4ed8; }
    .badge-purple { background: #f3e8ff; color: #7e22ce; }
    .badge-slate  { background: var(--slate-100); color: var(--slate-600); }

    /* Progress bar */
    .progress-track {
        height: 6px; border-radius: 3px;
        background: var(--slate-100); overflow: hidden;
    }
    .progress-fill {
        height: 100%; border-radius: 3px;
        background: var(--green-500);
        transition: width .4s ease;
    }

    /* Activity list */
    .activity-list { display: flex; flex-direction: column; gap: 0; }
    .activity-item {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 12px 0; border-bottom: 1px solid var(--slate-50);
    }
    .activity-item:last-child { border-bottom: none; }
    .activity-dot {
        width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem;
    }
    .activity-body { flex: 1; min-width: 0; }
    .activity-text { font-size: .82rem; color: var(--slate-700); line-height: 1.5; }
    .activity-text strong { color: var(--slate-900); font-weight: 600; }
    .activity-time { font-size: .72rem; color: var(--slate-400); margin-top: 2px; }

    /* Quick action buttons */
    .quick-actions { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px; }
    .quick-btn {
        display: flex; flex-direction: column; align-items: center; gap: 8px;
        padding: 16px 12px; border-radius: var(--r-lg);
        border: 1.5px solid var(--slate-200);
        background: var(--white);
        font-size: .78rem; font-weight: 600; color: var(--slate-600);
        transition: border-color .15s, background .15s, transform .15s, color .15s;
        text-align: center;
    }
    .quick-btn:hover {
        border-color: var(--green-300);
        background: var(--green-50);
        color: var(--green-700);
        transform: translateY(-2px);
    }
    .quick-btn-icon { font-size: 1.5rem; }

    /* Chart placeholder */
    .chart-placeholder {
        height: 180px;
        background: linear-gradient(to bottom, var(--slate-50), var(--white));
        border-radius: var(--r-lg);
        display: flex; align-items: flex-end;
        gap: 6px; padding: 16px;
        overflow: hidden;
    }
    .chart-bar {
        flex: 1; border-radius: 4px 4px 0 0;
        background: linear-gradient(to top, var(--green-600), var(--green-400));
        opacity: .8;
        transition: opacity .2s;
    }
    .chart-bar:hover { opacity: 1; }

    /* Map placeholder */
    .map-placeholder {
        height: 200px;
        background: linear-gradient(135deg, #e0f2f1, #b2dfdb);
        border-radius: var(--r-lg);
        display: flex; align-items: center; justify-content: center;
        flex-direction: column; gap: 8px;
        color: var(--teal-700); font-size: .85rem;
        position: relative; overflow: hidden;
    }
    .map-placeholder::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%230d9488' fill-opacity='0.05'%3E%3Cpath d='M0 0h20v20H0V0zm20 20h20v20H20V20z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* Donut chart placeholder */
    .donut-wrap { display: flex; align-items: center; gap: 20px; }
    .donut-svg { flex-shrink: 0; }
    .donut-legend { display: flex; flex-direction: column; gap: 8px; flex: 1; }
    .donut-legend-item { display: flex; align-items: center; gap: 8px; font-size: .78rem; color: var(--slate-600); }
    .donut-legend-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

    /* Alert/notice */
    .alert {
        padding: 12px 16px; border-radius: var(--r-md);
        font-size: .83rem; display: flex; align-items: flex-start; gap: 10px;
        margin-bottom: 16px;
    }
    .alert-warning { background: #fffbeb; border: 1px solid #fcd34d; color: #92400e; }
    .alert-info    { background: #eff6ff; border: 1px solid #93c5fd; color: #1e40af; }
    .alert-success { background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
    .alert-danger  { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }

    /* ═══════════════════════════════════════════════════════════
       RESPONSIVE
    ═══════════════════════════════════════════════════════════ */
    @media (max-width: 1024px) {
        .content-grid.three { grid-template-columns: 1fr 1fr; }
        .content-grid.wide  { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .sidebar { transform: translateX(-100%); }
        .sidebar.open { transform: translateX(0); }
        .main-wrap { margin-left: 0; }
        .topbar-menu-btn { display: flex; }
        .topbar-search { display: none; }
        .content-grid, .content-grid.three, .content-grid.wide { grid-template-columns: 1fr; }
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .page-content { padding: 16px; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
    }

    /* ═══════════════════════════════════════════════════════════
       OVERLAY (mobile)
    ═══════════════════════════════════════════════════════════ */
    .sidebar-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,.5); z-index: 199;
    }
    .sidebar-overlay.show { display: block; }

    /* Fade-in animation */
    .fade-in { animation: fade-in .3s ease both; }
    @keyframes fade-in { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:none} }

    /* Stagger children */
    .stagger > * { animation: fade-in .3s ease both; }
    .stagger > *:nth-child(1) { animation-delay: .05s; }
    .stagger > *:nth-child(2) { animation-delay: .10s; }
    .stagger > *:nth-child(3) { animation-delay: .15s; }
    .stagger > *:nth-child(4) { animation-delay: .20s; }
    .stagger > *:nth-child(5) { animation-delay: .25s; }
    .stagger > *:nth-child(6) { animation-delay: .30s; }
    </style>
    @yield('extra_styles')
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar" id="sidebar" role="navigation" aria-label="Navigasi dashboard">

    <!-- Brand -->
    <div class="sidebar-brand">
        <span class="sidebar-brand-dot" aria-hidden="true"></span>
        <span class="sidebar-brand-name">HealthConnect</span>
        <span class="sidebar-brand-badge">{{ strtoupper(str_replace('_',' ', Auth::user()->role)) }}</span>
    </div>

    <!-- User info -->
    <div class="sidebar-user">
        <div class="sidebar-avatar" aria-hidden="true">
            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>
        <div>
            <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
            <div class="sidebar-user-role">{{ ucwords(str_replace('_',' ', Auth::user()->role)) }}</div>
        </div>
    </div>

    <!-- Dynamic Nav -->
    @yield('sidebar_nav')

    <!-- Footer -->
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout">
                <svg class="nav-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                </svg>
                Keluar
            </button>
        </form>
    </div>
</aside>

<!-- ═══ MAIN WRAP ═══ -->
<div class="main-wrap">

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="topbar-menu-btn" id="menuBtn" aria-label="Buka menu">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
            </button>
            <span class="topbar-title">@yield('topbar_title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            <div class="topbar-search" role="search" aria-label="Cari">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                Cari...
            </div>
            <button class="topbar-icon-btn" aria-label="Notifikasi">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                </svg>
                <span class="notif-dot" aria-hidden="true"></span>
            </button>
            <button class="topbar-user-btn" aria-label="Menu user">
                <div class="topbar-avatar" aria-hidden="true">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <span class="topbar-uname">{{ explode(' ', Auth::user()->name)[0] }}</span>
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                </svg>
            </button>
        </div>
    </header>

    <!-- Flash messages -->
    @if(session('success'))
    <div style="margin: 16px 28px 0; padding: 12px 16px; background:#f0fdf4; border:1px solid #86efac; color:#166534; border-radius:12px; font-size:.85rem; display:flex; align-items:center; gap:8px;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    <!-- Page content -->
    <main class="page-content" role="main">
        @yield('content')
    </main>
</div>

<script>
const sidebar  = document.getElementById('sidebar');
const overlay  = document.getElementById('sidebarOverlay');
const menuBtn  = document.getElementById('menuBtn');

menuBtn?.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
});
overlay?.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.classList.remove('show');
});
</script>
@yield('extra_scripts')
</body>
</html>