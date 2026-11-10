<x-layouts.app title="Pengaturan Sistem">
    <div class="max-w-4xl mx-auto space-y-6" x-data="{
        duration: {{ $setting->passcode_expiration_seconds ?? 300 }},
        lateTolerance: true,
        autoEmail: true
    }">
        {{-- Header Section (1:1 Figma) --}}
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0b1c30]">
                Pengaturan Sistem
            </h1>
            <p class="text-xs sm:text-sm text-[#737686] mt-1">
                Konfigurasi durasi presensi, validasi kehadiran siswa, dan notifikasi rekap harian sekolah.
            </p>
        </div>

        {{-- Main Settings Card (1:1 Figma Card) --}}
        <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            <input type="hidden" name="school_name" value="{{ $setting->school_name ?? 'SMK Pass Hadir' }}">
            <input type="hidden" name="school_start_time" value="{{ substr($setting->school_start_time ?? '07:00', 0, 5) }}">
            <input type="hidden" name="late_cutoff_minutes" :value="lateTolerance ? 15 : 0">
            <input type="hidden" name="passcode_expiration_seconds" :value="duration">

            <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-6 sm:p-8 shadow-xs space-y-8">
                {{-- 1. Durasi Kode Presensi --}}
                <div class="space-y-3">
                    <div>
                        <h2 class="text-base font-bold text-[#0b1c30]">Durasi Kode Presensi</h2>
                        <p class="text-xs text-[#737686] mt-0.5">Tentukan batas aktif kode presensi dinamis saat dibuka oleh guru.</p>
                    </div>

                    {{-- 4 Duration Buttons/Pills --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <button type="button"
                                @click="duration = 180"
                                :class="duration === 180 ? 'bg-[#004ac6] text-white font-bold shadow-xs' : 'bg-[#eff4ff] text-[#0b1c30] hover:bg-[#dbe1ff]/60 font-semibold'"
                                class="py-3 px-4 rounded-2xl text-xs sm:text-sm transition text-center cursor-pointer">
                            3 Menit
                        </button>

                        <button type="button"
                                @click="duration = 300"
                                :class="duration === 300 ? 'bg-[#004ac6] text-white font-bold shadow-xs' : 'bg-[#eff4ff] text-[#0b1c30] hover:bg-[#dbe1ff]/60 font-semibold'"
                                class="py-3 px-4 rounded-2xl text-xs sm:text-sm transition text-center cursor-pointer">
                            5 Menit
                        </button>

                        <button type="button"
                                @click="duration = 600"
                                :class="duration === 600 ? 'bg-[#004ac6] text-white font-bold shadow-xs' : 'bg-[#eff4ff] text-[#0b1c30] hover:bg-[#dbe1ff]/60 font-semibold'"
                                class="py-3 px-4 rounded-2xl text-xs sm:text-sm transition text-center cursor-pointer">
                            10 Menit
                        </button>

                        <button type="button"
                                @click="duration = 900"
                                :class="duration === 900 ? 'bg-[#004ac6] text-white font-bold shadow-xs' : 'bg-[#eff4ff] text-[#0b1c30] hover:bg-[#dbe1ff]/60 font-semibold'"
                                class="py-3 px-4 rounded-2xl text-xs sm:text-sm transition text-center cursor-pointer">
                            15 Menit
                        </button>
                    </div>
                </div>

                <hr class="border-[#f1f5f9]">

                {{-- 2. Toleransi Keterlambatan --}}
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-[#0b1c30]">Toleransi Keterlambatan</h2>
                        <p class="text-xs text-[#737686] mt-0.5">Siswa diverifikasi berstatus 'Terlambat' dalam 15 menit awal sesi.</p>
                    </div>

                    {{-- Toggle switch matching Figma --}}
                    <button type="button"
                            @click="lateTolerance = !lateTolerance"
                            :class="lateTolerance ? 'bg-[#004ac6]' : 'bg-slate-300'"
                            class="relative inline-flex h-7 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none shadow-inner"
                            role="switch"
                            :aria-checked="lateTolerance">
                        <span :class="lateTolerance ? 'translate-x-5' : 'translate-x-0'"
                              class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"></span>
                    </button>
                </div>

                <hr class="border-[#f1f5f9]">

                {{-- 3. Email Notification Box matching Figma --}}
                <div class="p-5 rounded-2xl bg-[#eff4ff] border border-[#dbe1ff]/80 flex items-start gap-3.5">
                    <input id="auto_email"
                           type="checkbox"
                           x-model="autoEmail"
                           class="mt-1 h-4 w-4 rounded border-slate-300 text-[#004ac6] focus:ring-[#004ac6]">
                    <label for="auto_email" class="cursor-pointer">
                        <p class="text-xs sm:text-sm font-bold text-[#0b1c30]">
                            Kirim rekap harian ke email wali kelas secara otomatis
                        </p>
                        <p class="text-xs text-[#737686] mt-0.5">
                            Spreadsheet kehadiran akan dikirim tiap pukul 16:30 WIB ke email wali kelas.
                        </p>
                    </label>
                </div>
            </div>

            {{-- Bottom Buttons matching Figma --}}
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('dashboard') }}"
                   class="px-6 py-2.5 rounded-xl bg-[#dce9ff] hover:bg-[#c9ddff] text-[#0b1c30] text-xs sm:text-sm font-bold transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#004ac6] hover:bg-[#003ea8] text-white text-xs sm:text-sm font-bold transition shadow-xs cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
