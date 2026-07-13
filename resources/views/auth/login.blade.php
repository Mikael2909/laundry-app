<x-guest-layout>

    {{-- Title & subtitle --}}
    <h1 class="auth-card-title">Selamat datang</h1>
    <p class="auth-card-subtitle">Masuk ke akun LaundryOS Anda</p>

    {{-- Session status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Username --}}
        <div>
            <x-input-label for="username" :value="__('Username')" />
            <div class="auth-field-wrap">
                <span class="auth-field-icon">
                    <i class="ti ti-user"></i>
                </span>
                <x-text-input
                    id="username"
                    class="block w-full"
                    type="text"
                    name="username"
                    :value="old('username')"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan username" />
            </div>
            <x-input-error :messages="$errors->get('username')" class="mt-1.5" />
        </div>

        {{-- Password --}}
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <div class="auth-field-wrap">
                <span class="auth-field-icon">
                    <i class="ti ti-lock"></i>
                </span>
                <x-text-input
                    id="password"
                    class="block w-full"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        {{-- Remember me & forgot password --}}
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer select-none">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember">
                <span class="text-sm text-[var(--text-secondary)]">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm text-[var(--text-accent)] hover:text-[var(--c-purple-800)] font-medium focus:outline-none focus:underline transition-colors">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        {{-- Submit --}}
        <div class="pt-1">
            <x-primary-button>
                <i class="ti ti-login mr-2 text-base"></i>
                {{ __('Masuk') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
