<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} — Pass Hadir</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="ph-page-surface min-h-full text-[#10233f] font-sans antialiased selection:bg-[#0c66bd] selection:text-white"
      x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen"
             @click="sidebarOpen = false"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"
             style="display: none;"></div>

        {{-- Sidebar (1:1 Figma Design) --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="ph-shell-sidebar fixed inset-y-0 left-0 z-50 w-64 border-r px-5 py-6 flex flex-col justify-between transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 shrink-0">
            <div>
                {{-- Logo & App Brand --}}
                <div class="flex items-center justify-between px-2 mb-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <div class="h-9 w-9 rounded-xl bg-[#38c895] flex items-center justify-center text-[#082e29] shadow-md shadow-black/10">
                            {{-- Pass Hadir Brand Icon --}}
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                                <polyline points="16 11 18 13 22 9" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight text-white">Pass Hadir</span>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-[#b9cbe0] hover:text-white p-1 ph-focus-ring">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Navigation Links matching Figma --}}
                <nav class="space-y-1.5">
                    @php
                        $isDashboard = request()->routeIs('dashboard') || request()->routeIs('class-sessions.*');
                        $isSettings = request()->routeIs('settings.*');
                    @endphp

                    {{-- 1. Dashboard --}}
                    <a href="{{ route('dashboard') }}"
                       class="ph-shell-nav-link {{ $isDashboard ? 'is-active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    {{-- 2. Pengaturan Sistem --}}
                    @if (auth()->user()?->isAdmin())
                    <a href="{{ route('settings.edit') }}"
                       class="ph-shell-nav-link {{ $isSettings ? 'is-active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Pengaturan Sistem</span>
                    </a>
                    @endif

                    {{-- 4. Portal Siswa --}}
                    <a href="{{ route('check-in.create') }}" target="_blank"
                       class="ph-shell-nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                        <span>Portal Siswa</span>
                    </a>

                    {{-- Admin Management sub-section --}}
                    @if (auth()->user()?->isAdmin())
                        <div class="pt-4 mt-4 border-t border-[#31516f]">
                            <p class="ph-shell-section-label px-3 mb-2 text-[11px] font-bold uppercase tracking-wider">Manajemen Data</p>
                            <a href="{{ route('data-master.index') }}"
                               class="ph-shell-nav-link {{ request()->routeIs('data-master.*') ? 'is-active' : '' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-medium">
                                <x-icon name="folder" class="h-4 w-4" />
                                <span>Data Siswa &amp; Guru</span>
                            </a>
                            <a href="{{ route('passcode-logs.index') }}"
                               class="ph-shell-nav-link {{ request()->routeIs('passcode-logs.*') ? 'is-active' : '' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-medium">
                                <x-icon name="ticket" class="h-4 w-4" />
                                <span>Log Passcode</span>
                            </a>
                            <a href="{{ route('leave-requests.index') }}"
                               class="ph-shell-nav-link {{ request()->routeIs('leave-requests.*') ? 'is-active' : '' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-medium">
                                <x-icon name="ticket" class="h-4 w-4" />
                                <span>Izin &amp; Sakit</span>
                            </a>
                        </div>
                    @endif
                </nav>
            </div>

            {{-- Footer info matching Figma --}}
            <div class="pt-4 px-2">
                <p class="text-xs font-medium text-[#91abc7]">v2.4.0 &bull; Pass Hadir</p>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top Navbar matching Figma --}}
            <header class="ph-shell-topbar backdrop-blur-md border-b px-4 sm:px-6 lg:px-10 py-3.5 sm:py-4 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 text-[#434655] hover:bg-[#eaf2fb] rounded-xl shrink-0 ph-focus-ring">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    {{-- Breadcrumbs matching Figma --}}
                    <nav class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm text-[#737686] truncate">
                        <span class="font-medium text-[#0b1c30] shrink-0">Pass Hadir</span>
                        <span>/</span>
                        <span class="font-semibold text-[#004ac6] truncate">{{ $title ?? 'Dashboard Guru' }}</span>
                    </nav>
                </div>

                {{-- Right: Notification bell & User Profile dropdown --}}
                <div class="flex items-center gap-3 sm:gap-5 shrink-0">
                    {{-- Bell icon with red indicator --}}
                    <div class="relative cursor-pointer p-1.5 rounded-xl text-[#434655] hover:bg-[#eff4ff] transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-[#ba1a1a]"></span>
                    </div>

                    {{-- User Profile Pill (Figma style) --}}
                    <div x-data="{ userMenu: false }" class="relative">
                        <button @click="userMenu = !userMenu" class="flex items-center gap-2 sm:gap-3 text-left focus:outline-none cursor-pointer">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-bold text-[#0b1c30] leading-none">{{ auth()->user()?->name ?? 'Bpk. Ahmad Fauzi' }}</p>
                                <p class="text-xs text-[#737686] mt-1">{{ auth()->user()?->isAdmin() ? 'Administrator Sekolah' : 'Guru Produktif RPL' }}</p>
                            </div>
                            <div class="h-9 w-9 sm:h-10 sm:w-10 rounded-full bg-[#004ac6] text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-sm shrink-0">
                                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <svg class="h-4 w-4 text-[#737686] hidden sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        {{-- Dropdown for Logout --}}
                        <div x-show="userMenu"
                             @click.outside="userMenu = false"
                             class="absolute right-0 mt-2 w-48 rounded-xl bg-white border border-[#e2e8f0] shadow-xl py-2 z-50 divide-y divide-slate-100"
                             style="display: none;">
                            <div class="px-4 py-2 text-xs text-[#737686]">
                                Masuk sebagai <strong class="text-[#0b1c30]">{{ auth()->user()?->email }}</strong>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-[#ba1a1a] hover:bg-[#ffdad6]/30 flex items-center gap-2 cursor-pointer">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span>Keluar Akun</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Main page content --}}
            <main class="flex-1 px-4 sm:px-6 lg:px-10 py-6 sm:py-8 max-w-[1600px] w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-900 flex items-center gap-3 shadow-xs">
                        <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm font-medium text-[#ba1a1a] flex items-center gap-3 shadow-xs">
                        <svg class="h-5 w-5 text-[#ba1a1a] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
