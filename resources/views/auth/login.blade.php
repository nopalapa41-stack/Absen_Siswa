<x-guest-layout>
    <div class="min-h-screen flex flex-col lg:flex-row bg-[#f8f9ff]">
        {{-- Left Hero Section (1:1 Figma Design PAGE - LOGIN) --}}
        <div class="lg:w-1/2 bg-gradient-to-b from-[#004ac6] via-[#0042b3] to-[#002e82] text-white p-10 sm:p-16 lg:p-20 flex flex-col justify-between relative overflow-hidden shrink-0">
            {{-- Background subtle blur glow --}}
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-blue-400/15 rounded-full blur-3xl pointer-events-none"></div>

            {{-- Top Branding: Logo & Tagline --}}
            <div class="relative z-10">
                <div class="flex items-center gap-3.5">
                    <div class="h-12 w-12 rounded-2xl bg-white/15 border border-white/30 flex items-center justify-center backdrop-blur-md shadow-sm">
                        <svg class="h-7 w-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Pass Hadir</span>
                        <span class="block text-xs sm:text-sm text-blue-100/90 font-medium">Sistem Presensi Siswa &amp; Guru</span>
                    </div>
                </div>
            </div>

            {{-- Main Big Headline & Badge matching Figma --}}
            <div class="relative z-10 my-auto py-12 max-w-xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/20 text-xs font-semibold text-white mb-6 backdrop-blur-sm shadow-xs">
                    <span class="h-2 w-2 rounded-full bg-[#6cf8bb]"></span>
                    Platform Presensi Terintegrasi &amp; Real-time
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-5xl font-extrabold tracking-tight text-white leading-[1.18]">
                    Kelola kehadiran<br>
                    akademik sekolah<br>
                    secara mudah, tepat,<br>
                    dan transparan.
                </h1>
            </div>

            {{-- Bottom school note --}}
            <div class="relative z-10 text-xs text-blue-200/80">
                <span>v2.4.0 &bull; Pass Hadir Portal Terpadu</span>
            </div>
        </div>

        {{-- Right Column Form Section (1:1 Figma Card) --}}
        <div class="flex-1 flex items-center justify-center p-6 sm:p-12 lg:p-16">
            <div class="w-full max-w-md bg-white rounded-3xl p-8 sm:p-10 shadow-xl border border-[#e2e8f0]/80">
                <div class="text-center mb-8">
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0b1c30]">
                        Masuk ke Akun
                    </h2>
                    <p class="mt-2 text-sm text-[#737686]">
                        Silakan masuk menggunakan akun terdaftar Anda.
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email / Username Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-[#434655] uppercase tracking-wider mb-2">
                            USERNAME
                        </label>
                        <input id="email"
                               type="text"
                               name="email"
                               value="{{ old('email', 'admin@passhadir.test') }}"
                               required
                               autofocus
                               placeholder="Contoh: johndoe"
                               class="block w-full px-4 py-3 rounded-xl border border-[#cbd5e1] text-[#0b1c30] placeholder-[#94a3b8] text-sm focus:border-[#004ac6] focus:ring-3 focus:ring-[#dce9ff] transition shadow-xs">
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-bold text-[#434655] uppercase tracking-wider">
                                KATA SANDI
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-xs font-medium text-[#004ac6] hover:underline" href="{{ route('password.request') }}">
                                    Lupa sandi?
                                </a>
                            @endif
                        </div>
                        <input id="password"
                               type="password"
                               name="password"
                               value="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="block w-full px-4 py-3 rounded-xl border border-[#cbd5e1] text-[#0b1c30] placeholder-[#94a3b8] text-sm focus:border-[#004ac6] focus:ring-3 focus:ring-[#dce9ff] transition shadow-xs">
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Remember Me checkbox matching Figma -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   checked
                                   class="h-4 w-4 rounded border-slate-300 text-[#004ac6] focus:ring-[#004ac6]">
                            <span class="ml-2.5 text-sm text-[#434655]">Ingat sesi saya</span>
                        </label>
                    </div>

                    <!-- Submit Button matching Figma -->
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#004ac6] hover:bg-[#003ea8] text-white font-bold text-sm shadow-md hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-[#dce9ff] transition active:scale-[0.99] cursor-pointer">
                        <span>Masuk ke Akun</span>
                    </button>
                </form>

                {{-- Direct Link to Student Kiosk --}}
                <div class="mt-8 pt-6 border-t border-[#e2e8f0] text-center">
                    <p class="text-xs text-[#737686] mb-2">Siswa ingin melakukan absensi mandiri?</p>
                    <a href="{{ route('check-in.create') }}"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#eff4ff] hover:bg-[#dce9ff] text-[#004ac6] font-semibold text-xs transition">
                        <span>Buka Portal Presensi Siswa</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
