@extends('layouts.app')

@section('title', 'Daftar Akun — HealthConnect')
@section('meta_desc', 'Buat akun staf HealthConnect untuk mengakses dashboard kesehatan terpadu.')

@section('head')
<style>
/* ── Layout — sama dengan login tapi kolom kiri beda konten ── */
.auth-page {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
}

/* ── Left Panel ──────────────────────────────────────────────────────── */
.auth-left {
    background: var(--slate-900);
    padding: 48px 56px;
    display: flex; flex-direction: column; justify-content: space-between;
    position: relative; overflow: hidden;
}
.auth-left::before {
    content: '';
    position: absolute; top: -120px; right: -120px;
    width: 480px; height: 480px;
    background: radial-gradient(ellipse, rgba(74,222,128,.10) 0%, transparent 65%);
    pointer-events: none;
}
.auth-left::after {
    content: '';
    position: absolute; bottom: -80px; left: -80px;
    width: 400px; height: 400px;
    background: radial-gradient(ellipse, rgba(45,212,191,.07) 0%, transparent 65%);
    pointer-events: none;
}
.left-brand {
    display: flex; align-items: center; gap: 10px;
    font-family: var(--font-display); font-size: 1.3rem; color: var(--white);
    position: relative; z-index: 1;
}
.left-brand-dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: var(--green-400);
    animation: pulse-dot 2s ease-in-out infinite;
}
@keyframes pulse-dot { 0%,100%{transform:scale(1)} 50%{transform:scale(1.4);opacity:.7} }

.left-body { position: relative; z-index: 1; }
.left-title {
    font-family: var(--font-display);
    font-size: clamp(1.8rem, 3vw, 2.6rem);
    color: var(--white); line-height: 1.18; margin-bottom: 18px;
}
.left-title em { color: var(--green-400); font-style: italic; }
.left-desc {
    font-size: .9rem; color: var(--slate-400); line-height: 1.75;
    max-width: 360px; margin-bottom: 36px;
}

/* Role info boxes */
.roles-list { display: flex; flex-direction: column; gap: 10px; }
.role-item {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 14px;
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.06);
    border-radius: var(--radius-md);
}
.role-emoji { font-size: 1.1rem; flex-shrink: 0; }
.role-info-name { font-size: .8rem; font-weight: 600; color: var(--slate-200); }
.role-info-desc { font-size: .75rem; color: var(--slate-500); margin-top: 1px; }
.role-note {
    margin-top: 16px;
    padding: 12px 14px;
    background: rgba(74,222,128,.07);
    border: 1px solid rgba(74,222,128,.15);
    border-radius: var(--radius-md);
    font-size: .8rem; color: var(--green-300); line-height: 1.6;
}
.left-footer { position: relative; z-index: 1; font-size: .8rem; color: var(--slate-600); }

/* ── Right Panel ─────────────────────────────────────────────────────── */
.auth-right {
    background: var(--white);
    display: flex; align-items: center; justify-content: center;
    padding: 48px 40px;
    overflow-y: auto;
}
.auth-form-wrap { width: 100%; max-width: 440px; }
.auth-form-header { margin-bottom: 32px; }
.auth-back {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: .8rem; font-weight: 500; color: var(--slate-400);
    margin-bottom: 24px; transition: color .15s;
}
.auth-back:hover { color: var(--green-600); }
.auth-form-title {
    font-family: var(--font-display); font-size: 2rem;
    color: var(--slate-900); line-height: 1.2; margin-bottom: 8px;
}
.auth-form-sub { font-size: .875rem; color: var(--slate-500); }
.auth-form-sub a { color: var(--green-600); font-weight: 500; }
.auth-form-sub a:hover { text-decoration: underline; }

/* ── Form fields ─────────────────────────────────────────────────────── */
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.form-group { margin-bottom: 18px; }
.form-label {
    display: block; font-size: .78rem; font-weight: 600;
    color: var(--slate-600); letter-spacing: .03em;
    text-transform: uppercase; margin-bottom: 7px;
}
.form-label-optional {
    font-weight: 400; color: var(--slate-400);
    text-transform: none; font-size: .75rem; letter-spacing: 0;
}
.form-input-wrap { position: relative; }
.form-input-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    color: var(--slate-400); pointer-events: none;
    display: flex; align-items: center;
}
.form-input {
    width: 100%; padding: 12px 16px 12px 42px;
    border-radius: var(--radius-md);
    border: 1.5px solid var(--slate-200);
    font-size: .9rem; font-family: var(--font-body);
    color: var(--slate-800); background: var(--white);
    outline: none;
    transition: border-color .15s, box-shadow .15s;
    -webkit-appearance: none;
}
.form-input::placeholder { color: var(--slate-400); }
.form-input:focus {
    border-color: var(--green-500);
    box-shadow: 0 0 0 3px rgba(34,197,94,.12);
}
.form-input.is-error { border-color: #ef4444; }
.form-input.is-error:focus { box-shadow: 0 0 0 3px rgba(239,68,68,.12); }
.form-error {
    font-size: .78rem; color: #dc2626;
    margin-top: 5px; display: flex; align-items: center; gap: 5px;
}

/* Password strength */
.strength-bar-wrap { margin-top: 8px; }
.strength-bar-track {
    height: 4px; border-radius: 2px; background: var(--slate-100);
    overflow: hidden;
}
.strength-bar-fill {
    height: 100%; border-radius: 2px;
    width: 0; transition: width .3s, background .3s;
}
.strength-label {
    font-size: .75rem; color: var(--slate-400); margin-top: 4px;
}

/* Password toggle */
.btn-eye {
    position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
    background: none; border: none; padding: 4px;
    color: var(--slate-400); cursor: pointer;
    display: flex; align-items: center; transition: color .15s;
}
.btn-eye:hover { color: var(--slate-600); }

/* Terms */
.terms-group {
    margin-bottom: 24px;
}
.checkbox-label {
    display: flex; align-items: flex-start; gap: 10px;
    font-size: .85rem; color: var(--slate-600); cursor: pointer; line-height: 1.5;
}
.checkbox-label input[type="checkbox"] {
    width: 16px; height: 16px; flex-shrink: 0;
    margin-top: 2px; accent-color: var(--green-600); cursor: pointer;
}
.checkbox-label a { color: var(--green-600); font-weight: 500; }

/* Submit */
.btn-submit {
    width: 100%; padding: 14px;
    border-radius: var(--radius-md);
    font-size: .95rem; font-weight: 600; color: var(--white);
    background: var(--green-600); border: none;
    box-shadow: 0 2px 12px rgba(22,163,74,.25);
    transition: background .15s, transform .1s, box-shadow .15s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    cursor: pointer;
}
.btn-submit:hover {
    background: var(--green-700); transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(22,163,74,.3);
}
.btn-submit:active { transform: translateY(0); }
.btn-submit:disabled { opacity: .6; cursor: not-allowed; transform: none; }

/* Login link */
.login-link-box {
    text-align: center; margin-top: 20px;
    padding: 14px; border-radius: var(--radius-md);
    background: var(--slate-50); border: 1px solid var(--slate-100);
    font-size: .875rem; color: var(--slate-600);
}
.login-link-box a { color: var(--green-600); font-weight: 600; }
.login-link-box a:hover { text-decoration: underline; }

/* ── Responsive ──────────────────────────────────────────────────────── */
@media (max-width: 768px) {
    .auth-page { grid-template-columns: 1fr; }
    .auth-left { display: none; }
    .auth-right { padding: 32px 20px; }
    .form-row { grid-template-columns: 1fr; gap: 0; }
}
</style>
@endsection

@section('content')
<main class="auth-page">

    <!-- ── Left Panel ── -->
    <aside class="auth-left" aria-hidden="true">
        <div class="left-brand">
            <span class="left-brand-dot"></span>
            HealthConnect
        </div>
        <div class="left-body">
            <h2 class="left-title">
                Bergabung sebagai<br><em>staf kesehatan</em><br>Indonesia
            </h2>
            <p class="left-desc">
                Setelah mendaftar, Super Admin akan menetapkan role dan unit kerja kamu sesuai posisi di fasilitas kesehatan.
            </p>
            <div class="roles-list">
                <div class="role-item">
                    <span class="role-emoji">🏥</span>
                    <div>
                        <div class="role-info-name">Klinik & Imunisasi</div>
                        <div class="role-info-desc">Admin klinik, dokter, petugas klinik</div>
                    </div>
                </div>
                <div class="role-item">
                    <span class="role-emoji">💊</span>
                    <div>
                        <div class="role-info-name">Apotek</div>
                        <div class="role-info-desc">Admin, apoteker, manager, kasir</div>
                    </div>
                </div>
                <div class="role-item">
                    <span class="role-emoji">🗺️</span>
                    <div>
                        <div class="role-info-name">Surveilans Penyakit</div>
                        <div class="role-info-desc">Epidemiolog, petugas lapangan</div>
                    </div>
                </div>
            </div>
            <div class="role-note">
                💡 Kamu tidak perlu memilih role saat mendaftar. Super Admin yang akan menetapkan role sesuai verifikasi identitas.
            </div>
        </div>
        <div class="left-footer">
            © {{ date('Y') }} HealthConnect — Platform Kesehatan Terpadu Indonesia
        </div>
    </aside>

    <!-- ── Right Panel ── -->
    <div class="auth-right">
        <div class="auth-form-wrap">
            <div class="auth-form-header">
                <a href="{{ route('landing') }}" class="auth-back">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    Kembali ke beranda
                </a>
                <h1 class="auth-form-title">Buat akun baru ✨</h1>
                <p class="auth-form-sub">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Masuk di sini</a>
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" novalidate id="registerForm">
                @csrf

                {{-- Nama --}}
                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <div class="form-input-wrap">
                        <span class="form-input-icon" aria-hidden="true">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-input @error('name') is-error @enderror"
                            placeholder="Nama sesuai identitas"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            aria-describedby="name-error"
                        >
                    </div>
                    @error('name')
                        <div class="form-error" id="name-error" role="alert">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Email + Telepon (2 kolom) --}}
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <div class="form-input-wrap">
                            <span class="form-input-icon" aria-hidden="true">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                </svg>
                            </span>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-input @error('email') is-error @enderror"
                                placeholder="email@domain.com"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required
                                aria-describedby="email-error"
                            >
                        </div>
                        @error('email')
                            <div class="form-error" id="email-error" role="alert">
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">
                            No. Telepon
                            <span class="form-label-optional">(opsional)</span>
                        </label>
                        <div class="form-input-wrap">
                            <span class="form-input-icon" aria-hidden="true">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                                </svg>
                            </span>
                            <input
                                type="tel"
                                name="phone"
                                id="phone"
                                class="form-input @error('phone') is-error @enderror"
                                placeholder="08xx-xxxx-xxxx"
                                value="{{ old('phone') }}"
                                autocomplete="tel"
                            >
                        </div>
                        @error('phone')
                            <div class="form-error" role="alert">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="form-input-wrap">
                        <span class="form-input-icon" aria-hidden="true">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-input @error('password') is-error @enderror"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                            aria-describedby="password-error password-strength"
                        >
                        <button type="button" class="btn-eye" id="togglePwd" aria-label="Tampilkan atau sembunyikan password">
                            <svg id="eyeIcon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                    <!-- Password strength bar -->
                    <div class="strength-bar-wrap" id="strengthWrap" style="display:none" aria-live="polite" id="password-strength">
                        <div class="strength-bar-track">
                            <div class="strength-bar-fill" id="strengthBar"></div>
                        </div>
                        <div class="strength-label" id="strengthLabel"></div>
                    </div>
                    @error('password')
                        <div class="form-error" id="password-error" role="alert">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <div class="form-input-wrap">
                        <span class="form-input-icon" aria-hidden="true">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-input"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required
                            aria-describedby="confirm-match"
                        >
                        <button type="button" class="btn-eye" id="toggleConfirm" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                            <svg id="eyeIconConfirm" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="form-error" id="confirm-match" style="display:none" role="alert" aria-live="polite">
                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        Password tidak cocok
                    </div>
                </div>

                {{-- Terms --}}
                <div class="terms-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="terms" id="terms" required>
                        Saya menyetujui <a href="#">Syarat & Ketentuan</a> serta <a href="#">Kebijakan Privasi</a> HealthConnect
                    </label>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                    </svg>
                    Buat Akun
                </button>
            </form>

            <div class="login-link-box">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini →</a>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
// ── Toggle password visibility ────────────────────────────────────────
function makeToggle(btnId, inputId, iconId) {
    const btn   = document.getElementById(btnId);
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    const openPath   = 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z M15 12a3 3 0 11-6 0 3 3 0 016 0z';
    const closedPath = 'M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88';
    btn.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="${show ? closedPath : openPath}"/>`;
        btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
}
makeToggle('togglePwd', 'password', 'eyeIcon');
makeToggle('toggleConfirm', 'password_confirmation', 'eyeIconConfirm');

// ── Password strength ─────────────────────────────────────────────────
const pwdInput     = document.getElementById('password');
const strengthWrap = document.getElementById('strengthWrap');
const strengthBar  = document.getElementById('strengthBar');
const strengthLabel= document.getElementById('strengthLabel');

function calcStrength(val) {
    let score = 0;
    if (val.length >= 8)  score++;
    if (val.length >= 12) score++;
    if (/[A-Z]/.test(val))  score++;
    if (/[0-9]/.test(val))  score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    return score;
}

pwdInput.addEventListener('input', () => {
    const val = pwdInput.value;
    if (!val) { strengthWrap.style.display = 'none'; return; }
    strengthWrap.style.display = 'block';
    const score = calcStrength(val);
    const levels = [
        { pct: '20%', color: '#ef4444', text: 'Sangat lemah' },
        { pct: '40%', color: '#f97316', text: 'Lemah' },
        { pct: '60%', color: '#eab308', text: 'Sedang' },
        { pct: '80%', color: '#22c55e', text: 'Kuat' },
        { pct: '100%', color: '#16a34a', text: 'Sangat kuat' },
    ];
    const lvl = levels[Math.max(0, Math.min(score - 1, 4))];
    strengthBar.style.width = lvl.pct;
    strengthBar.style.background = lvl.color;
    strengthLabel.textContent = lvl.text;
    strengthLabel.style.color = lvl.color;
});

// ── Confirm password match ────────────────────────────────────────────
const confirmInput = document.getElementById('password_confirmation');
const confirmMsg   = document.getElementById('confirm-match');

confirmInput.addEventListener('input', () => {
    const mismatch = confirmInput.value && confirmInput.value !== pwdInput.value;
    confirmMsg.style.display = mismatch ? 'flex' : 'none';
    confirmInput.classList.toggle('is-error', mismatch);
});

// ── Loading state on submit ───────────────────────────────────────────
document.getElementById('registerForm').addEventListener('submit', function(e) {
    // Client-side confirm check
    if (confirmInput.value !== pwdInput.value) {
        e.preventDefault();
        confirmMsg.style.display = 'flex';
        confirmInput.classList.add('is-error');
        confirmInput.focus();
        return;
    }
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = `
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true" style="animation:spin .7s linear infinite">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
        </svg>
        Membuat akun...
    `;
});
</script>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>
@endsection
