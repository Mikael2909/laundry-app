<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LaundryOS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div x-data="sidebarState()" class="flex h-screen overflow-hidden bg-[var(--surface-0)]">
        @include('layouts.navigation')

        <div
            :style="isMobile ? {} : { 'margin-left': sidebarWidth + 'px' }"
            class="flex-1 flex flex-col min-w-0 transition-all duration-200"
        >
            <header class="topbar">
                <button
                    @click="toggleCollapse"
                    class="btn-ghost !p-2 !h-8 !w-8 shrink-0"
                    aria-label="Toggle sidebar"
                >
                    <i class="ti ti-menu-2 text-lg"></i>
                </button>

                <div class="flex-1 min-w-0">
                    @isset($header)
                        {{ $header }}
                    @else
                        <h1 class="topbar-title truncate">{{ config('app.name', 'LaundryOS') }}</h1>
                    @endisset
                </div>

                <div class="ml-auto flex items-center gap-2">
                    <div class="relative" x-data="{ openLang: false }" @click.outside="openLang = false">
                        <button
                            @click="openLang = !openLang"
                            class="btn-ghost !px-2 !h-8 gap-1 text-sm"
                        >
                            <i class="ti ti-language text-base"></i>
                            <span class="uppercase font-medium text-[var(--text-primary)]">{{ app()->getLocale() }}</span>
                        </button>
                        <div
                            x-show="openLang"
                            @click="openLang = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-1 w-40 bg-[var(--surface-1)] border border-[var(--border)] rounded-lg shadow-lg z-50 py-1"
                            style="display: none;"
                        >
                            <a href="{{ route('lang.switch', 'id') }}" class="block px-4 py-2 text-sm text-[var(--text-primary)] hover:bg-gray-50 {{ app()->getLocale() === 'id' ? 'font-medium text-[var(--text-accent)]' : '' }}">
                                {{ __('Indonesia') }}
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}" class="block px-4 py-2 text-sm text-[var(--text-primary)] hover:bg-gray-50 {{ app()->getLocale() === 'en' ? 'font-medium text-[var(--text-accent)]' : '' }}">
                                {{ __('Inggris') }}
                            </a>
                        </div>
                    </div>

                    <span class="text-sm text-[var(--text-secondary)] hidden sm:inline">{{ Auth::user()->name }}</span>
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button
                            @click="open = !open"
                            class="flex items-center gap-2 h-8 px-2 rounded-lg hover:bg-gray-100 transition-colors"
                        >
                            <div class="w-7 h-7 rounded-full bg-[var(--bg-accent)] flex items-center justify-center text-[var(--text-accent)] text-xs font-medium">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <i class="ti ti-chevron-down text-xs text-[var(--text-muted)]"></i>
                        </button>
                        <div
                            x-show="open"
                            @click="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-1 w-48 bg-[var(--surface-1)] border border-[var(--border)] rounded-lg shadow-lg z-50 py-1"
                            style="display: none;"
                        >
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-[var(--text-primary)] hover:bg-gray-50">{{ __('Profile') }}</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-[var(--text-danger)] hover:bg-gray-50">
                                    {{ __('Log Out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="content-area">
                {{ $slot }}
            </main>
        </div>

        <template x-teleport="body">
            <div
                x-show="isMobile && mobileOpen"
                @click="closeMobile"
                class="sidebar-backdrop"
                style="display: none;"
                x-transition:enter="transition-opacity duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
            ></div>
        </template>
    </div>

    @stack('scripts')
</body>
</html>
