<x-layouts.app title="Portal Siswa">
    <div class="max-w-7xl mx-auto space-y-6" x-data="studentPortalForm()">
        {{-- Top Notification Banners --}}
        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 sm:p-5 text-sm font-medium text-emerald-900 flex items-center gap-3 shadow-xs">
                <div class="h-8 w-8 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold">Presensi Berhasil Diverifikasi!</p>
                    <p class="text-xs text-emerald-700 mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @error('passcode')
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 sm:p-5 text-sm font-medium text-[#ba1a1a] flex items-center gap-3 shadow-xs">
                <div class="h-8 w-8 rounded-full bg-[#ba1a1a] text-white flex items-center justify-center shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold">Kode Token Tidak Valid</p>
                    <p class="text-xs text-rose-700 mt-0.5">{{ $message }}</p>
                </div>
            </div>
        @enderror

        {{-- Top Student Welcome Header (1:1 Figma Design) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0b1c30]">
                    Halo, <span x-text="selectedStudent ? selectedStudent.name : 'Ahmad Fauzi'">Ahmad Fauzi</span>
                </h1>
                <p class="text-xs sm:text-sm text-[#737686] mt-0.5">
                    NIS: <span class="font-mono" x-text="selectedStudent ? selectedStudent.nis : '10221045'">10221045</span> &bull; Kelas <span x-text="selectedStudent ? selectedStudent.class : 'XII RPL 1'">XII RPL 1</span>
                </p>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#6cf8bb]/30 border border-[#6cf8bb]/50 text-xs sm:text-sm font-bold text-[#005236] shadow-2xs">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Hadir Hari Ini (07:15 WIB)</span>
            </div>
        </div>

        {{-- Card 1: Token Presensi Card (1:1 Figma Design) --}}
        <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-6 lg:p-8 shadow-xs">
            <form action="{{ route('check-in.store') }}" method="POST" class="space-y-4 sm:space-y-5">
                @csrf

                {{-- Hidden or Student Selector --}}
                <input type="hidden" name="student_id" x-model="selectedId">

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 sm:gap-4 pb-2">
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <span class="text-sm sm:text-base font-bold text-[#0b1c30]">Token Presensi:</span>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#6cf8bb]/30 border border-[#6cf8bb]/50 text-xs font-bold text-[#005236]">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 shrink-0"></span>
                            @if ($activeSessions->isNotEmpty())
                                <span class="truncate">Sesi Aktif: {{ $activeSessions->first()->schoolClass?->department?->name ?? 'Pemrograman Web & Mobile' }} ({{ $activeSessions->first()->schoolClass?->homeroomTeacher?->name ?? 'Bpk. Ahmad Fauzi' }})</span>
                            @else
                                <span>Sesi Aktif: Pemrograman Web &amp; Mobile (Bpk. Ahmad Fauzi)</span>
                            @endif
                        </div>
                    </div>

                    {{-- Quick change student button --}}
                    <div class="text-xs text-[#737686]">
                        <button type="button" @click="changeStudentModal = true" class="text-[#004ac6] hover:underline font-semibold flex items-center gap-1 cursor-pointer">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Ganti Identitas Siswa</span>
                        </button>
                    </div>
                </div>

                {{-- Input & Buttons matching Figma --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 max-w-2xl">
                    <input type="text"
                           name="passcode"
                           x-model="tokenCode"
                           required
                           maxlength="8"
                           placeholder="KODE TOKEN"
                           class="w-full sm:flex-1 px-4 sm:px-5 py-3 sm:py-3.5 rounded-2xl bg-[#eff4ff] border border-[#dbe1ff]/60 text-sm font-bold font-mono tracking-widest text-[#0b1c30] placeholder-[#737686] uppercase focus:outline-none focus:ring-2 focus:ring-[#004ac6]">

                    <button type="submit"
                            class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-3.5 rounded-2xl bg-[#004ac6] hover:bg-[#003ea8] text-white font-bold text-sm transition shadow-xs cursor-pointer">
                        Kirim
                    </button>

                    <button type="button"
                            @click="alert('Fitur Pengajuan Izin/Sakit telah dibuka untuk koordinasi dengan guru piket dan wali kelas.')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-3 sm:py-3.5 rounded-2xl bg-[#eff4ff] hover:bg-[#dce9ff] text-[#004ac6] border border-[#dbe1ff]/80 font-bold text-xs sm:text-sm transition cursor-pointer">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Ajukan Izin / Sakit</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- 3 KPI Metric Cards matching Figma --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            {{-- 1. Hadir --}}
            <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-5 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-[#737686]">Hadir</span>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#0b1c30] mt-1">
                        32 <span class="text-base font-normal text-[#737686]">Hari</span>
                    </p>
                </div>
                <div class="h-10 w-10 rounded-full border-2 border-emerald-500 text-emerald-600 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            {{-- 2. Sakit / Izin --}}
            <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-5 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-[#737686]">Sakit / Izin</span>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#0b1c30] mt-1">
                        1 <span class="text-base font-normal text-[#737686]">Hari</span>
                    </p>
                </div>
                <div class="h-10 w-10 text-amber-700 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>

            {{-- 3. Alpa --}}
            <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-5 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-[#737686]">Alpa</span>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#0b1c30] mt-1">
                        0 <span class="text-base font-normal text-[#737686]">Hari</span>
                    </p>
                </div>
                <div class="h-10 w-10 text-slate-400 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Card 2: Riwayat Log Presensi Siswa (1:1 Figma Design) --}}
        <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-6 sm:p-8 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-[#f1f5f9]">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-lg sm:text-xl font-bold text-[#0b1c30]">Riwayat Log Presensi Siswa</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#eff4ff] text-[#004ac6] text-xs font-bold border border-[#dbe1ff]">5 Terakhir</span>
                    </div>
                    <p class="text-xs text-[#737686] mt-0.5">Catatan kehadiran tervalidasi melalui sistem sinkronisasi kode token Pass Hadir.</p>
                </div>

                <div class="flex w-full sm:w-auto flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <div class="relative w-full sm:w-auto">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#737686]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text"
                               x-model="logSearch"
                               placeholder="Cari mapel / guru..."
                               class="w-full sm:w-64 pl-9 pr-4 py-2 rounded-xl bg-[#eff4ff] border border-[#dbe1ff]/60 text-xs sm:text-sm text-[#0b1c30] placeholder-[#737686] focus:outline-none focus:ring-2 focus:ring-[#004ac6]">
                    </div>
                    <button type="button" class="self-end sm:self-auto p-2 rounded-xl border border-[#cbd5e1] text-[#737686] hover:bg-[#eff4ff] transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Log Table matching Figma --}}
            <div class="overflow-x-auto mt-4 -mx-4 sm:mx-0 px-4 sm:px-0">
                <table class="w-full text-left text-sm min-w-[580px]">
                    <thead>
                        <tr class="border-b border-[#f1f5f9] text-[11px] font-bold text-[#737686] uppercase tracking-wider whitespace-nowrap">
                            <th class="py-3.5 px-3 sm:px-4">TANGGAL</th>
                            <th class="py-3.5 px-3 sm:px-4">MATA PELAJARAN</th>
                            <th class="py-3.5 px-3 sm:px-4">GURU</th>
                            <th class="py-3.5 px-3 sm:px-4">JAM</th>
                            <th class="py-3.5 px-3 sm:px-4 text-right">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1f5f9]">
                        @php
                            $mockLogs = [
                                ['date' => 'Hari Ini, 24 Okt 2024', 'subject' => 'Pemrograman Web & Mobile', 'teacher' => 'Bpk. Ahmad Fauzi', 'time' => '07:15 WIB', 'status' => 'Hadir', 'badge' => 'bg-[#6cf8bb]/30 text-[#005236] border-[#6cf8bb]/50'],
                                ['date' => 'Rabu, 23 Okt 2024', 'subject' => 'Pemrograman Web & Mobile', 'teacher' => 'Bambang Wijaya, S.Kom', 'time' => '10:18 WIB', 'status' => 'Hadir', 'badge' => 'bg-[#6cf8bb]/30 text-[#005236] border-[#6cf8bb]/50'],
                                ['date' => 'Selasa, 22 Okt 2024', 'subject' => 'Bahasa Inggris Komunikasi', 'teacher' => 'Nur Laila, M.Pd', 'time' => '08:32 WIB', 'status' => 'Hadir', 'badge' => 'bg-[#6cf8bb]/30 text-[#005236] border-[#6cf8bb]/50'],
                                ['date' => 'Senin, 21 Okt 2024', 'subject' => 'Kejuruan RPL', 'teacher' => 'Haryanto, S.T', 'time' => '06:50 WIB', 'status' => 'Sakit / Izin', 'badge' => 'bg-[#ffddb8]/40 text-[#784b00] border-[#ffddb8]/60'],
                                ['date' => 'Jumat, 18 Okt 2024', 'subject' => 'Pendidikan Agama & Budi Pekerti', 'teacher' => 'Ust. Ahmad Hidayat', 'time' => '07:22 WIB', 'status' => 'Hadir', 'badge' => 'bg-[#6cf8bb]/30 text-[#005236] border-[#6cf8bb]/50'],
                            ];
                        @endphp

                        @foreach ($mockLogs as $log)
                            <tr class="hover:bg-[#f8f9ff] transition"
                                x-show="!logSearch || '{{ strtolower($log['subject']) }} {{ strtolower($log['teacher']) }}'.includes(logSearch.toLowerCase())">
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 font-bold text-[#0b1c30] whitespace-nowrap">{{ $log['date'] }}</td>
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 font-semibold text-[#004ac6] whitespace-nowrap">{{ $log['subject'] }}</td>
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 text-[#434655] whitespace-nowrap">{{ $log['teacher'] }}</td>
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 font-mono text-xs text-[#737686] whitespace-nowrap">{{ $log['time'] }}</td>
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $log['badge'] }}">
                                        {{ $log['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer Pagination matching Figma --}}
            <div class="pt-6 border-t border-[#f1f5f9] flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs text-[#737686]">
                <div>
                    Menampilkan 5 data dari total 33 riwayat kegiatan presensi
                </div>

                <div class="inline-flex items-center gap-1">
                    <button class="px-3 py-1.5 rounded-lg bg-[#eff4ff] text-[#434655] hover:bg-[#dce9ff] font-medium text-xs">Sebelumnya</button>
                    <button class="h-8 w-8 rounded-lg bg-[#004ac6] text-white font-bold text-xs">1</button>
                    <button class="h-8 w-8 rounded-lg text-[#434655] hover:bg-[#eff4ff] font-medium text-xs">2</button>
                    <button class="h-8 w-8 rounded-lg text-[#434655] hover:bg-[#eff4ff] font-medium text-xs">3</button>
                    <button class="px-3 py-1.5 rounded-lg bg-[#eff4ff] text-[#434655] hover:bg-[#dce9ff] font-medium text-xs">Selanjutnya</button>
                </div>
            </div>
        </div>

        {{-- Modal Select Student --}}
        <div x-show="changeStudentModal"
             class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
             style="display: none;">
            <div @click.outside="changeStudentModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-[#0b1c30]">Pilih Identitas Siswa</h3>
                    <button @click="changeStudentModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="relative">
                    <input type="text"
                           x-model="studentQuery"
                           @input.debounce.250ms="searchStudents"
                           placeholder="Ketik NIS atau Nama Siswa..."
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:border-[#004ac6] focus:ring-2 focus:ring-[#dce9ff]">

                    <div x-show="searchResults.length > 0" class="mt-2 divide-y divide-slate-100 max-h-48 overflow-y-auto border border-slate-200 rounded-xl">
                        <template x-for="s in searchResults" :key="s.id">
                            <div @click="selectStudent(s)" class="p-3 hover:bg-[#eff4ff] cursor-pointer flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-bold text-[#0b1c30]" x-text="s.name"></p>
                                    <p class="text-xs text-[#737686]">NIS: <span x-text="s.nis"></span></p>
                                </div>
                                <span class="text-xs px-2 py-0.5 rounded bg-slate-100 font-semibold" x-text="s.class"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function studentPortalForm() {
            return {
                tokenCode: '',
                selectedId: '1',
                selectedStudent: {
                    id: 1,
                    name: 'Ahmad Fauzi',
                    nis: '10221045',
                    class: 'XII RPL 1'
                },
                changeStudentModal: false,
                studentQuery: '',
                searchResults: [],
                logSearch: '',

                async searchStudents() {
                    if (this.studentQuery.length < 2) {
                        this.searchResults = [];
                        return;
                    }
                    try {
                        const res = await fetch(`{{ route('check-in.students') }}?q=${encodeURIComponent(this.studentQuery)}`);
                        this.searchResults = await res.json();
                    } catch (e) {
                        console.error(e);
                    }
                },

                selectStudent(s) {
                    this.selectedId = s.id;
                    this.selectedStudent = s;
                    this.changeStudentModal = false;
                    this.studentQuery = '';
                    this.searchResults = [];
                }
            };
        }
    </script>
</x-layouts.app>
