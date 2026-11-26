@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-[440px] z-10">
    <div class="login-card rounded-xl p-8 md:p-10 shadow-sm transition-all duration-300">
        <div class="text-center mb-8">
            <h1 class="font-display-lg text-display-lg text-primary mb-2">TukangAja</h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Masuk untuk mengelola proyek konstruksi Anda.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-error-container border border-error text-error px-4 py-3 rounded-lg font-body-sm text-body-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="space-y-6" method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block uppercase" for="email">Email</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant">mail</span>
                    <input class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-body-sm transition-all focus:ring-2 focus:ring-primary/5"
                           id="email" name="email" placeholder="nama@perusahaan.com" required type="email" value="{{ old('email') }}"/>
                </div>
            </div>

            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant block uppercase" for="password">Password</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant">lock</span>
                    <input class="w-full pl-10 pr-12 py-3 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-body-sm transition-all focus:ring-2 focus:ring-primary/5"
                           id="password" name="password" placeholder="••••••••" required type="password"/>
                    <button type="button" onclick="togglePassword()" class="absolute right-3 text-on-surface-variant hover:text-on-surface transition-colors" tabindex="-1" title="Tampilkan/Sembunyikan password">
                        <span id="password-toggle-icon" class="material-symbols-outlined">visibility</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary" type="checkbox" name="remember"/>
                    <span class="font-body-sm text-body-sm text-on-surface-variant group-hover:text-on-surface">Ingat saya</span>
                </label>
            </div>

            <button class="w-full py-4 bg-primary text-on-primary font-headline-sm text-headline-sm rounded-lg hover:opacity-90 active:scale-[0.98] transition-all flex justify-center items-center gap-2" type="submit">
                Masuk
                <span class="material-symbols-outlined">arrow_forward</span>
            </button>
        </form>

        <div class="mt-8 pt-8 border-t border-outline-variant text-center">
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                Lupa akun Anda? Hubungi Admin sistem.
            </p>
        </div>
    </div>

    <div class="mt-8 flex items-center justify-center gap-4 text-on-surface-variant opacity-60">
        <div class="flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">verified_user</span>
            <span class="font-label-caps text-[10px]">SECURE LOGIN</span>
        </div>
        <div class="w-1 h-1 bg-outline-variant rounded-full"></div>
        <div class="flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">encrypted</span>
            <span class="font-label-caps text-[10px]">SSL ENCRYPTED</span>
        </div>
    </div>
</div>
@endsection

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('password-toggle-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility';
    }
}
</script>
