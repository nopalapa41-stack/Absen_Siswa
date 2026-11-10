<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PassHadir — Kiosk Presensi Mandiri Siswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-full bg-slate-100 text-slate-900 font-sans flex flex-col justify-between antialiased selection:bg-emerald-500 selection:text-white">
    {{-- Modern Top Navbar (Emerald Theme from Figma) --}}
    <header class="bg-gradient-to-r from-emerald-600 via-emerald-700 to-teal-800 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            {{-- Left: Brand & School Name --}}
            <div class="flex items-center gap-3.5">
                <a href="{{ route('check-in.create') }}" class="h-11 w-11 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shadow-inner hover:bg-white/20 transition">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-bold tracking-tight text-white">PassHadir</span>
                        <span class="px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider bg-emerald-500/40 text-emerald-100 rounded-full border border-emerald-400/30">Kiosk Siswa</span>
                    </div>
                    <p class="text-xs text-emerald-100/80 font-medium">SMA NEGERI 1 &bull; ANJUNGAN PRESENSI MANDIRI</p>
                </div>
            </div>

            {{-- Center: Live Realtime Clock --}}
            <div class="hidden md:flex flex-col items-center bg-black/15 px-4 py-1.5 rounded-xl border border-white/10"
                 x-data="{ time: '', date: '' }"
                 x-init="
                    const update = () => {
                        const now = new Date();
                        time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
                        date = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                    };
                    update();
                    setInterval(update, 1000);
                 ">
                <span class="font-mono text-lg font-bold tracking-widest text-emerald-200" x-text="time">--:--:-- WIB</span>
                <span class="text-[11px] text-white/80 font-medium" x-text="date">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>

            {{-- Right: Link to Teacher/Admin Portal --}}
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-emerald-800 hover:bg-emerald-50 font-semibold text-xs transition shadow-xs">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Dashboard Guru</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 text-white font-medium text-xs transition backdrop-blur-xs">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Portal Guru / Admin</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Main Content Slot --}}
    <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="py-4 border-t border-slate-200 bg-white/60 backdrop-blur-xs text-center text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} PassHadir &bull; Sistem Presensi Mandiri Sekolah Menengah Atas 1</p>
    </footer>
</body>
</html>
