@extends('layouts.app')
@section('title', 'Masuk — Deadline.')

@section('content')
<div class="flex min-h-dvh flex-col bg-[#efebe2] bg-[radial-gradient(#cfc7b7_1px,transparent_1px)] [background-size:18px_18px]">
    <header class="flex items-center border-b border-[#ded7c9] bg-paper px-4 py-3 sm:px-8">
        <div class="flex items-center gap-2.5">
            <span class="grid size-9 -rotate-6 place-items-center rounded-[10px] bg-sage text-ink">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 7h14v13H5zM9 4v5m6-5v5"/><path d="m9 14 2 2 4-4"/>
                </svg>
            </span>
            <span class="font-display text-[24px] leading-none font-bold tracking-[-0.06em]">Deadline<span class="text-[#537961]">.</span></span>
        </div>
    </header>

    <main class="grid flex-1 place-items-center px-4 py-8 sm:py-12">
        <section class="w-full max-w-[480px] rounded-[24px] border border-[#d8d0c2] bg-[#fdfbf7] shadow-[0_5px_0_-1px_#e6ded1,0_6px_0_0_#d8d0c2]">
            <div class="relative isolate overflow-hidden rounded-t-[23px] bg-ink px-5 pt-6 pb-5 text-paper sm:px-8 sm:pt-7 sm:pb-6">
                <div class="relative z-10">
                    <p class="font-mono text-sm font-medium tracking-[0.06em] text-sage">biar kamu inget tugas kamu</p>
                    <h1 id="auth-heading" class="mt-2 font-display text-[clamp(1.8rem,7vw,2.55rem)] leading-[1.08] font-bold tracking-[-0.06em]">Lanjut belajar.</h1>
                    <p id="auth-desc" class="mt-2 max-w-[31ch] text-sm leading-5 text-[#ded9cd]">Masuk untuk melihat tugas dan tenggatmu.</p>
                </div>
                <span aria-hidden="true" class="pointer-events-none absolute top-6 right-6 hidden size-[66px] rotate-12 place-items-center rounded-[17px] border border-[#b6ceba] bg-sage text-[#284338] ring-1 ring-[#819789]/60 ring-offset-4 ring-offset-ink sm:grid">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 7h14v13H5zM9 4v5m6-5v5"/><path d="m9 14 2 2 4-4"/>
                    </svg>
                </span>
            </div>

            <div class="px-5 pt-4 pb-6 sm:px-8">
                <div role="group" class="mb-5 grid grid-cols-2 gap-1 rounded-xl border border-[#e9e1d4] bg-[#efeae0] p-1">
                    <button type="button" id="tab-login" onclick="switchTab('login')" class="min-h-11 rounded-lg bg-[#fdfbf7] px-2 text-sm font-bold text-ink shadow-[0_1px_3px_#1c1c1e15] transition-colors">
                        <span class="mr-1.5 font-mono text-xs text-[#365d45]">01</span>Masuk
                    </button>
                    <button type="button" id="tab-register" onclick="switchTab('register')" class="min-h-11 rounded-lg px-2 text-sm font-bold text-muted hover:bg-[#e8e0d2] transition-colors">
                        <span class="mr-1.5 font-mono text-xs">02</span>Daftar akun
                    </button>
                </div>

                @if (session('status'))
                    <p class="mb-4 rounded-xl bg-[#e7efe3] px-3 py-2.5 text-sm text-[#355040]">{{ session('status') }}</p>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-[#fdecee] px-3 py-2.5 text-sm text-[#8e354d]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form id="form-login" method="POST" action="{{ route('login.post') }}" class="space-y-3.5">
                    @csrf
                    <label class="block text-sm font-semibold">Email kampus
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@kampus.ac.id"
                            class="mt-1.5 min-h-12 w-full rounded-xl border border-[#d9d2c6] bg-[#f7f3eb] px-3 py-2 text-sm focus:border-ink focus:outline-none">
                    </label>
                    <div>
                        <label for="login-password" class="block text-sm font-semibold">Kata sandi</label>
                        <div class="relative mt-1.5">
                            <input id="login-password" type="password" name="password" required placeholder="Masukkan kata sandi"
                                class="min-h-12 w-full rounded-xl border border-[#d9d2c6] bg-[#f7f3eb] px-3 pr-12 py-2 text-sm focus:border-ink focus:outline-none">
                            <button type="button" onclick="togglePassword('login-password', this)" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute right-1.5 top-1/2 -translate-y-1/2 grid size-9 place-items-center rounded-lg text-[#315840] hover:bg-[#edf1e8]">
                                <svg class="eye-open" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-off hidden" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-ink px-5 text-sm font-bold text-paper transition-colors hover:bg-[#3a3a3d]">
                        Masuk
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
                    </button>
                </form>

                <form id="form-register" method="POST" action="{{ route('register.post') }}" class="hidden space-y-3.5">
                    @csrf
                    <label class="block text-sm font-semibold">Nama lengkap
                        <input type="text" name="name" value="{{ old('name') }}" required maxlength="80" placeholder="Contoh: Adellia Valencia"
                            class="mt-1.5 min-h-12 w-full rounded-xl border border-[#d9d2c6] bg-[#f7f3eb] px-3 py-2 text-sm focus:border-ink focus:outline-none">
                    </label>
                    <label class="block text-sm font-semibold">Email kampus
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@kampus.ac.id"
                            class="mt-1.5 min-h-12 w-full rounded-xl border border-[#d9d2c6] bg-[#f7f3eb] px-3 py-2 text-sm focus:border-ink focus:outline-none">
                    </label>
                    <div>
                        <label for="reg-password" class="block text-sm font-semibold">Kata sandi</label>
                        <div class="relative mt-1.5">
                            <input id="reg-password" type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                                class="min-h-12 w-full rounded-xl border border-[#d9d2c6] bg-[#f7f3eb] px-3 pr-12 py-2 text-sm focus:border-ink focus:outline-none">
                            <button type="button" onclick="togglePassword('reg-password', this)" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute right-1.5 top-1/2 -translate-y-1/2 grid size-9 place-items-center rounded-lg text-[#315840] hover:bg-[#edf1e8]">
                                <svg class="eye-open" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-off hidden" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="reg-password-confirm" class="block text-sm font-semibold">Konfirmasi kata sandi</label>
                        <div class="relative mt-1.5">
                            <input id="reg-password-confirm" type="password" name="password_confirmation" required placeholder="Ketik ulang kata sandi"
                                class="min-h-12 w-full rounded-xl border border-[#d9d2c6] bg-[#f7f3eb] px-3 pr-12 py-2 text-sm focus:border-ink focus:outline-none">
                            <button type="button" onclick="togglePassword('reg-password-confirm', this)" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                                class="absolute right-1.5 top-1/2 -translate-y-1/2 grid size-9 place-items-center rounded-lg text-[#315840] hover:bg-[#edf1e8]">
                                <svg class="eye-open" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-off hidden" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-ink px-5 text-sm font-bold text-paper transition-colors hover:bg-[#3a3a3d]">
                        Buat Akun
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
                    </button>
                </form>

                <p id="auth-footer" class="mt-4 border-t border-dashed border-[#ded7c9] pt-3 text-center text-sm text-muted">
                    Belum punya akun? <button type="button" onclick="switchTab('register')" class="font-semibold text-[#315840] hover:underline">Daftar di sini</button>
                </p>
            </div>
        </section>
    </main>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.querySelector('.eye-open').classList.toggle('hidden', show);   // kelihatan saat tersembunyi, hilang saat terlihat
    btn.querySelector('.eye-off').classList.toggle('hidden', !show);   // dicoret saat terlihat
}

function switchTab(mode) {
    const isReg = mode === 'register';
    document.getElementById('form-login').classList.toggle('hidden', isReg);
    document.getElementById('form-register').classList.toggle('hidden', !isReg);
    document.getElementById('auth-heading').textContent = isReg ? 'Buka lembar baru.' : 'Lanjut belajar.';
    document.getElementById('auth-desc').textContent = isReg
        ? 'Buat akun untuk mulai mencatat tugas dan tenggatmu.'
        : 'Masuk untuk melihat tugas dan tenggatmu.';
    document.getElementById('auth-footer').innerHTML = isReg
        ? 'Sudah punya akun? <button type="button" onclick="switchTab(\'login\')" class="font-semibold text-[#315840] hover:underline">Masuk di sini</button>'
        : 'Belum punya akun? <button type="button" onclick="switchTab(\'register\')" class="font-semibold text-[#315840] hover:underline">Daftar di sini</button>';

    const tLogin = document.getElementById('tab-login');
    const tReg = document.getElementById('tab-register');
    const active = ['bg-[#fdfbf7]', 'text-ink', 'shadow-[0_1px_3px_#1c1c1e15]'];
    const inactive = ['text-muted', 'hover:bg-[#e8e0d2]'];
    active.forEach(c => { tLogin.classList.toggle(c, !isReg); tReg.classList.toggle(c, isReg); });
    inactive.forEach(c => { tLogin.classList.toggle(c, isReg); tReg.classList.toggle(c, !isReg); });
}

@if (($tab ?? null) === 'register' || $errors->has('name') || $errors->has('password_confirmation'))
    switchTab('register');
@endif
</script>
@endsection