@extends('layouts.app')

@section('title', 'Masuk — HealthConnect')
@section('meta_desc', 'Masuk ke dashboard HealthConnect sebagai staf kesehatan.')

@section('head')
<style>
/* ── Layout ──────────────────────────────────────────────────────────── */
.auth-page {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
}

/* ── Left Panel ──────────────────────────────────────────────────────── */
.auth-left {
    background: var(--slate-900);
    padding: 48px 56px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}
.auth-left::before {
    content: '';
    position: absolute;
    top: -100px; left: -100px;
    width: 500px; height: 500px;
    background: radial-gradient(ellipse, rgba(74,222,128,.10) 0%, transparent 65%);
    pointer-events: none;
}
.auth-left::after {
    content: '';
    position: absolute;
    bottom: -80px; right: -80px;
    width: 400px; height: 400px;
    background: radial-gradient(ellipse, rgba(45,212,191,.08) 0%, transparent 65%);
    pointer-events: none;
}
.left-brand {
    display: flex; align-items: center; gap: 10px;
    font-family: var(--font-display);
    font-size: 1.3rem;
    color: var(--white);
    position: relative; z-index: 1;
}
.left-brand-dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: var(--green-400);
    animation: pulse-dot 2s ease-in-out infinite;
}
@keyframes pulse-dot {
    0%,100%{transform:scale(1)} 50%{transform:scale(1.4);opacity:.7}
}
.left-body {
    position: relative; z-index: 1;
}
.left-title {
    font-family: var(--font-display);
    font-size: clamp(2rem, 3.5vw, 2.8rem);
    color: var(--white);
    line-height: 1.15;
    margin-bottom: 18px;
}
.left-title em { color: var(--green-400); font-style: italic; }
.left-desc {
    font-size: .95rem;
    color: var(--slate-400);
    line-height: 1.75;
    max-width: 380px;
    margin-bottom: 40px;
}
.left-features { list-style: none; display: flex; flex-direction: column; gap: 14px; }
.left-feature {
    display: flex; align-items: center; gap: 12px;
    font-size: .875rem;
    color: var(--slate-300);
}
.left-feature-icon {
    width: 32px; height: 32px; flex-shrink: 0;
    border-radius: var(--radius-sm);
    background: rgba(255,255,255,.06);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
}
.left-footer {
    position: relative; z-index: 1;
    font-size: .8rem; color: var(--slate-600);
}

/* ── Right Panel ─────────────────────────────────────────────────────── */
.auth-right {
    background: var(--white);
    display: flex; align-items: center; justify-content: center;
    padding: 48px 40px;
}
.auth-form-wrap {
    width: 100%; max-width: 420px;
}
.auth-form-header { margin-bottom: 36px; }
.auth-back {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: .8rem; font-weight: 500;
    color: var(--slate-400);
    margin-bottom: 28px;
    transition: color .15s;
}
.auth-back:hover { color: var(--green-600); }
.auth-form-title {
    font-family: var(--font-display);
    font-size: 2rem;
    color: var(--slate-900);
    line-height: 1.2;
    margin-bottom: 8px;
}
.auth-form-sub {
    font-size: .9rem;
    color: var(--slate-500);
}
.auth-form-sub a { color: var(--green-600); font-weight: 500; }
.auth-form-sub a:hover { text-decoration: underline; }

/* ── Form ────────────────────────────────────────────────────────────── */
.form-group { margin-bottom: 20px; }
.form-label {
    display: block;
    font-size: .8rem; font-weight: 600;
    color: var(--slate-600);
    letter-spacing: .03em;
    text-transform: uppercase;
    margin-bottom: 8px;
}
.form-input-wrap { position: relative; }
.form-input-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    color: var(--slate-400); pointer-events: none;
    display: flex; align-items: center;
}
.form-input {
    width: 100%;
    padding: 13px 16px 13px 42px;
    border-radius: var(--radius-md);
    border: 1.5px solid var(--slate-200);
    font-size: .9rem;
    font-family: var(--font-body);
    color: var(--slate-800);
    background: var(--white);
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
    font-size: .8rem; color: #dc2626;
    margin-top: 6px; display: flex; align-items: center; gap: 5px;
}

/* Password toggle */
.btn-eye {
    position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
    background: none; border: none; padding: 4px;
    color: var(--slate-400); cursor: pointer;
    display: flex; align-items: center;
    transition: color .15s;
}
.btn-eye:hover { color: var(--slate-600); }

/* Remember + Forgot */
.form-row-between {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 28px; gap: 12px; flex-wrap: wrap;
}
.checkbox-label {
    display: flex; align-items: center; gap: 8px;
    font-size: .875rem; color: var(--slate-600);
    cursor: pointer;
}
.checkbox-label input[type="checkbox"] {
    width: 16px; height: 16px;
    accent-color: var(--green-600);
    cursor: pointer;
}
.form-forgot {
    font-size: .875rem; font-weight: 500;
    color: var(--green-600);
    transition: color .15s;
}
.form-forgot:hover { color: var(--green-800); }

/* Submit */
.btn-submit {
    width: 100%;
    padding: 14px;
    border-radius: var(--radius-md);
    font-size: .95rem; font-weight: 600;
    color: var(--white);
    background: var(--green-600);
    border: none;
    box-shadow: 0 2px 12px rgba(22,163,74,.25);
    transition: background .15s, transform .1s, box-shadow .15s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    cursor: pointer;
}
.btn-submit:hover {
    background: var(--green-700);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(22,163,74,.3);
}
.btn-submit:active { transform: translateY(0); }
.btn-submit:disabled { opacity: .6; cursor: not-allowed; transform: none; }

/* Divider */
.form-divider {
    display: flex; align-items: center; gap: 12px;
    margin: 24px 0; color: var(--slate-300); font-size: .8rem;
}
.form-divider::before, .form-divider::after {
    content: ''; flex: 1; height: 1px; background: var(--slate-200);
}

/* Register link */
.register-link-box {
    text-align: center;
    padding: 16px;
    border-radius: var(--radius-md);
    background: var(--slate-50);
    border: 1px solid var(--slate-100);
    font-size: .875rem; color: var(--slate-600);
}
.register-link-box a { color: var(--green-600); font-weight: 600; }
.register-link-box a:hover { text-decoration: underline; }

/* Global error */
.alert-error {
    padding: 13px 16px;
    border-radius: var(--radius-md);
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    font-size: .875rem;
    margin-bottom: 24px;
    display: flex; align-items: flex-start; gap: 10px;
}

/* ── Responsive ──────────────────────────────────────────────────────── */
@media (max-width: 768px) {
    .auth-page { grid-template-columns: 1fr; }
    .auth-left { display: none; }
    .auth-right { padding: 32px 20px; }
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
                Dashboard staf<br>kesehatan yang<br><em>terintegrasi</em>
            </h2>
            <p class="left-desc">
                Kelola imunisasi, stok apotek, dan pemantauan penyakit — semua dalam satu platform yang aman.
            </p>
            <ul class="left-features">
                <li class="left-feature">
                    <span class="left-feature-icon">💉</span>
                    Manajemen imunisasi & vaksinasi anak
                </li>
                <li class="left-feature">
                    <span class="left-feature-icon">💊</span>
                    Stok obat & apotek multi-lokasi
                </li>
                <li class="left-feature">
                    <span class="left-feature-icon">🗺️</span>
                    Peta & surveilans penyakit nasional
                </li>
                <li class="left-feature">
                    <span class="left-feature-icon">🔐</span>
                    Dashboard sesuai role & akses
                </li>
            </ul>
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
                <h1 class="auth-form-title">Selamat datang<br>kembali 👋</h1>
                <p class="auth-form-sub">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </p>
            </div>

            {{-- Global error --}}
            @if($errors->has('email') && !$errors->has('name'))
            <div class="alert-error" role="alert">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" style="flex-shrink:0;margin-top:1px">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/>
                </svg>
                {{ $errors->first('email') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" novalidate id="loginForm">
                @csrf

                {{-- Email --}}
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
                            placeholder="nama@email.com"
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
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                            aria-describedby="password-error"
                        >
                        <button type="button" class="btn-eye" id="togglePwd" aria-label="Tampilkan atau sembunyikan password">
                            <svg id="eyeIcon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="form-error" id="password-error" role="alert">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Remember + Forgot --}}
                <div class="form-row-between">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya
                    </label>
                    <a href="#" class="form-forgot">Lupa password?</a>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="form-divider">atau</div>

            <div class="register-link-box">
                Belum punya akun staf?
                <a href="{{ route('register') }}">Daftar di sini →</a>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
// Toggle password visibility
const togglePwd = document.getElementById('togglePwd');
const pwdInput  = document.getElementById('password');
const eyeIcon   = document.getElementById('eyeIcon');

const eyeOpenPath  = 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z M15 12a3 3 0 11-6 0 3 3 0 016 0z';
const eyeClosedPath = 'M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88';

togglePwd.addEventListener('click', () => {
    const isPassword = pwdInput.type === 'password';
    pwdInput.type = isPassword ? 'text' : 'password';
    eyeIcon.innerHTML = isPassword
        ? `<path stroke-linecap="round" stroke-linejoin="round" d="${eyeClosedPath}"/>`
        : `<path stroke-linecap="round" stroke-linejoin="round" d="${eyeOpenPath}"/>`;
    togglePwd.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
});

// Loading state on submit
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = `
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true" style="animation:spin .7s linear infinite">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
        </svg>
        Memproses...
    `;
});
</script>
<style>
@keyframes spin { to { transform: rotate(360deg); } }
</style>
@endsection
