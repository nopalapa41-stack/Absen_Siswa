<x-layouts.app :title="'Dashboard Guru'">
    <div class="max-w-7xl mx-auto space-y-6" x-data="{ searchQuery: '' }">
        {{-- Card 1: Sesi Aktif & Token Presensi (1:1 Figma Design TABEL SISWA) --}}
        <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-6 lg:p-8 shadow-xs">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-[#f1f5f9]">
                {{-- Left details --}}
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold tracking-wider">
                        <span class="inline-flex items-center gap-1.5 text-emerald-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            SESI AKTIF
                        </span>
                        <span class="text-[#cbd5e1]">&bull;</span>
                        <span class="text-[#434655] uppercase">{{ $schoolClass->class_code }}</span>
                    </div>

                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold tracking-tight text-[#0b1c30]">
                        {{ $schoolClass->department->name ?? 'Pemrograman Web & Mobile' }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-[#737686]">
                        <span>Ruang Kelas / Lab</span>
                        <span>&bull;</span>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-[#eff4ff] text-[#004ac6] font-semibold text-xs border border-[#dbe1ff]">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Sisa <span id="passcode-timer" data-remaining="{{ $session->remainingSeconds() }}" data-poll-url="{{ route('sessions.poll', $session) }}">{{ gmdate('i:s', $session->remainingSeconds()) }}</span></span>
                        </div>
                    </div>
                </div>

                {{-- Right Token Presensi Card matching Figma --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 bg-[#eff4ff] border border-[#dbe1ff]/80 p-4 sm:p-5 rounded-2xl">
                    <div class="flex-1">
                        <span class="block text-[11px] font-bold text-[#434655] uppercase tracking-wider">TOKEN PRESENSI</span>
                        <div class="flex items-center gap-3 mt-0.5">
                            <span class="text-2xl sm:text-3xl lg:text-4xl font-extrabold font-mono text-[#004ac6] tracking-wider" id="passcode-display">
                                {{ $session->passcode }}
                            </span>
                            {{-- Button to regenerate code --}}
                            <form action="{{ route('class-sessions.regenerate', $session) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" title="Generate Kode Baru" class="p-1.5 rounded-lg text-[#004ac6] hover:bg-white transition cursor-pointer">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="sm:border-l sm:border-[#dbe1ff] sm:pl-4 flex items-center">
                        {{-- Tutup Sesi Button in soft red (Figma style) --}}
                        <form action="{{ route('class-sessions.close', $session) }}" method="POST" onsubmit="return confirm('Tutup sesi presensi ini?')" class="w-full">
                            @csrf @method('PATCH')
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#ffdad6] hover:bg-[#ffc9c2] text-[#ba1a1a] font-bold text-xs transition cursor-pointer">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                                </svg>
                                <span>Tutup Sesi</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- 4 Metric Cards below header (matching Figma) --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 pt-6">
                <div class="bg-[#f8f9ff] border border-[#e2e8f0] rounded-2xl p-3.5 sm:p-5 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-[#737686]">Total Siswa</span>
                        <p class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-[#0b1c30] mt-1" id="stat-total">
                            {{ $schoolClass->students()->active()->count() }}
                        </p>
                    </div>
                </div>

                <div class="bg-[#f8f9ff] border border-[#e2e8f0] rounded-2xl p-3.5 sm:p-5 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-[#737686]">Hadir</span>
                        <p class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-emerald-600 mt-1" id="stat-hadir">
                            {{ $session->countByStatus('hadir') }}
                        </p>
                    </div>
                </div>

                <div class="bg-[#f8f9ff] border border-[#e2e8f0] rounded-2xl p-3.5 sm:p-5 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-[#737686]">Izin / Sakit</span>
                        <p class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-amber-600 mt-1" id="stat-sakit-izin">
                            {{ $session->countByStatus('sakit') + $session->countByStatus('izin') }}
                        </p>
                    </div>
                </div>

                <div class="bg-[#f8f9ff] border border-[#e2e8f0] rounded-2xl p-3.5 sm:p-5 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-[#737686]">Alpa</span>
                        <p class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-[#ba1a1a] mt-1" id="stat-alpa">
                            {{ $session->countByStatus('alpa') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Data Kehadiran Siswa Table (1:1 Figma Design) --}}
        <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-6 lg:p-8 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-[#f1f5f9]">
                <div>
                    <h2 class="text-lg sm:text-xl font-bold tracking-tight text-[#0b1c30]">Data Kehadiran</h2>
                    <p class="text-xs text-[#737686] mt-0.5">Presensi terkini sesi pelajaran ini</p>
                </div>

                <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 sm:gap-3 w-full sm:w-auto">
                    {{-- Search Input matching Figma --}}
                    <div class="relative flex-1 sm:flex-initial">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#737686]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text"
                               x-model="searchQuery"
                               placeholder="Cari siswa / NIS..."
                               class="w-full pl-9 pr-4 py-2 rounded-xl bg-[#eff4ff] border border-[#dbe1ff]/60 text-xs sm:text-sm text-[#0b1c30] placeholder-[#737686] focus:outline-none focus:ring-2 focus:ring-[#004ac6] sm:w-64">
                    </div>

                    {{-- Download/Export Button matching Figma --}}
                    <a href="{{ route('class-sessions.export', $session) }}"
                       title="Export Data Kehadiran"
                       class="p-2 rounded-xl border border-[#cbd5e1] text-[#434655] hover:bg-[#eff4ff] hover:text-[#004ac6] transition shrink-0">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Table matching Figma --}}
            <div class="overflow-x-auto mt-4 -mx-4 sm:mx-0 px-4 sm:px-0">
                <table class="w-full text-left text-sm min-w-[580px]">
                    <thead>
                        <tr class="border-b border-[#f1f5f9] text-[11px] font-bold text-[#737686] uppercase tracking-wider whitespace-nowrap">
                            <th class="py-3.5 px-3 sm:px-4">NO</th>
                            <th class="py-3.5 px-3 sm:px-4">NAMA SISWA</th>
                            <th class="py-3.5 px-3 sm:px-4">NIS</th>
                            <th class="py-3.5 px-3 sm:px-4">JAM PRESENSI</th>
                            <th class="py-3.5 px-3 sm:px-4 text-right">STATUS HADIR</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1f5f9]" id="attendance-table-body">
                        @foreach ($students as $index => $student)
                            @php
                                $att = $student->attendances->firstWhere('class_session_id', $session->id);
                                $status = $att?->status ?? 'alpa';
                            @endphp
                            <tr class="hover:bg-[#f8f9ff] transition student-row"
                                x-show="!searchQuery || '{{ strtolower($student->name) }} {{ $student->nis }}'.includes(searchQuery.toLowerCase())">
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 text-xs font-medium text-[#737686] whitespace-nowrap">
                                    {{ sprintf('%02d', $index + 1) }}
                                </td>
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 font-bold text-[#0b1c30] whitespace-nowrap">
                                    {{ $student->name }}
                                </td>
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 font-mono text-xs text-[#434655] whitespace-nowrap">
                                    {{ $student->nis }}
                                </td>
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 font-mono text-xs text-[#737686] whitespace-nowrap">
                                    {{ $att?->checked_in_at?->format('H:i:s') ?? '—' }}
                                </td>
                                <td class="py-3.5 sm:py-4 px-3 sm:px-4 text-right whitespace-nowrap">
                                    @if ($status === 'hadir')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#6cf8bb]/30 text-[#005236] border border-[#6cf8bb]/50">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Hadir
                                        </span>
                                    @elseif (in_array($status, ['izin', 'sakit']))
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#ffddb8]/40 text-[#784b00] border border-[#ffddb8]/60">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            {{ ucfirst($status) }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#ffdad6]/40 text-[#ba1a1a] border border-[#ffdad6]/60">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Alpa
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer Pagination matching Figma --}}
            <div class="pt-6 border-t border-[#f1f5f9] flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs text-[#737686]">
                <div>
                    Menampilkan <span class="font-bold text-[#0b1c30]">{{ $students->count() }}</span> dari <span class="font-bold text-[#0b1c30]">{{ $schoolClass->students()->active()->count() }}</span> siswa
                </div>

                {{-- Pagination Links --}}
                <div>
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Live Polling Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const timerEl = document.getElementById('passcode-timer');
            if (!timerEl) return;

            const pollUrl = timerEl.dataset.pollUrl;
            let remaining = parseInt(timerEl.dataset.remaining || 0, 10);

            function formatTime(sec) {
                const m = Math.floor(sec / 60);
                const s = sec % 60;
                return (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
            }

            // Local 1-second countdown
            setInterval(() => {
                if (remaining > 0) {
                    remaining--;
                    timerEl.textContent = formatTime(remaining);
                } else {
                    timerEl.textContent = '00:00';
                }
            }, 1000);

            // Poll server every 3s
            setInterval(async () => {
                try {
                    const res = await fetch(pollUrl, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();

                    if (data.passcode) {
                        const codeEl = document.getElementById('passcode-display');
                        if (codeEl) codeEl.textContent = data.passcode;
                    }

                    if (typeof data.remaining_seconds === 'number') {
                        remaining = data.remaining_seconds;
                        timerEl.textContent = formatTime(remaining);
                    }

                    if (typeof data.hadir === 'number') {
                        const h = document.getElementById('stat-hadir');
                        if (h) h.textContent = data.hadir;
                    }
                    if (typeof data.sakit_izin === 'number') {
                        const si = document.getElementById('stat-sakit-izin');
                        if (si) si.textContent = data.sakit_izin;
                    }
                    if (typeof data.alpa === 'number') {
                        const a = document.getElementById('stat-alpa');
                        if (a) a.textContent = data.alpa;
                    }
                } catch (e) {
                    console.error('Polling error', e);
                }
            }, 3000);
        });
    </script>
</x-layouts.app>
