<x-layouts.app title="Overview Dashboard">
    <div x-data="{ newSessionModal: false }">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Dashboard Kehadiran</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 flex flex-wrap items-center gap-1.5 sm:gap-2">
                    <span>Tanggal Rekap:</span>
                    <span class="font-semibold text-slate-800">{{ $ledgerDate->translatedFormat('l, d F Y') }}</span>
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    <span class="text-emerald-700 font-medium text-xs">Sistem Terhubung Real-Time</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <form method="GET" class="flex items-center gap-2 flex-1 sm:flex-initial">
                    <input type="date" name="ledger_date" value="{{ $ledgerDate->toDateString() }}"
                           class="w-full sm:w-auto rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 shadow-xs focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    <button type="submit" class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-xs transition cursor-pointer">
                        Filter
                    </button>
                </form>

                <button @click="newSessionModal = true"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-md shadow-blue-500/20 hover:shadow-lg transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Mulai Sesi Kelas</span>
                </button>
            </div>
        </div>

        {{-- 4 Stat Cards (from Figma) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            {{-- Total Siswa --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Siswa</span>
                    <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">{{ number_format($stats['total_students']) }}</p>
                <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1.5">
                    <span class="text-blue-600 font-semibold">{{ $liveClasses->count() }} Kelas</span> terdaftar aktif
                </p>
            </div>

            {{-- Hadir Hari Ini --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Hadir Hari Ini</span>
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-emerald-600 mt-3 tracking-tight">{{ number_format($stats['hadir']) }}</p>
                <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1.5">
                    <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">{{ $stats['attendance_rate'] }}%</span>
                    Tingkat kehadiran sekolah
                </p>
            </div>

            {{-- Terlambat / Izin --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Terlambat &amp; Izin</span>
                    <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-amber-600 mt-3 tracking-tight">{{ number_format($stats['terlambat'] + $stats['izin_sakit']) }}</p>
                <p class="text-xs text-slate-500 mt-1.5">
                    <span class="font-semibold text-slate-700">{{ $stats['terlambat'] }}</span> Terlambat &bull; <span class="font-semibold text-slate-700">{{ $stats['izin_sakit'] }}</span> Izin/Sakit
                </p>
            </div>

            {{-- Alpa / Belum Absen --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Alpa / Belum Absen</span>
                    <div class="h-10 w-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-extrabold text-rose-600 mt-3 tracking-tight">{{ number_format($stats['alpa']) }}</p>
                <p class="text-xs text-slate-500 mt-1.5">
                    <a href="{{ route('leave-requests.index', ['status' => 'pending']) }}" class="font-semibold text-rose-600 hover:underline">{{ $stats['pending_leaves'] }}</a> Pengajuan izin pending
                </p>
            </div>
        </div>

        {{-- Live Class Monitoring Grid --}}
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-blue-600"></span>
                    <h2 class="text-base font-bold text-slate-900 uppercase tracking-wider">Monitoring Sesi Kelas</h2>
                </div>
                <span class="text-xs text-slate-500">Klik kelas untuk buka proyektor passcode &amp; presensi live</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach ($liveClasses as $row)
                    @php
                        $pct = $row['total'] ? round($row['present'] / $row['total'] * 100) : 0;
                        $badge = match ($row['status']) {
                            'active' => ['label' => 'Sesi Aktif', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-300'],
                            'paused' => ['label' => 'Dijeda', 'class' => 'bg-amber-100 text-amber-800 border-amber-300'],
                            default  => ['label' => 'Belum Buka', 'class' => 'bg-slate-100 text-slate-600 border-slate-200'],
                        };
                        // Cek apakah sesi aktif ini milik guru yang sedang login
                        $isMySession = $row['session'] && $row['session']->teacher_id === auth()->id();
                    @endphp
                    <a href="{{ route('class-sessions.show', $row['class']) }}"
                       class="group bg-white rounded-2xl border-2 p-5 hover:shadow-lg transition flex flex-col justify-between
                              {{ $isMySession ? 'border-blue-500 shadow-md shadow-blue-500/20 ring-2 ring-blue-200' : 'border-slate-200/90 hover:border-blue-400' }}">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="text-base font-bold text-slate-900 group-hover:text-blue-600 transition">{{ $row['class']->class_code }}</span>
                                    @if ($isMySession)
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-blue-600 text-white">Sesi Anda</span>
                                    @endif
                                </div>
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold border {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1 truncate">
                                Wali: {{ $row['class']->homeroomTeacher?->name ?? '—' }}
                            </p>
                        </div>

                        <div class="mt-5 pt-3 border-t border-slate-100">
                            <div class="flex items-baseline justify-between text-xs mb-1.5">
                                <span class="text-slate-500 font-medium">Kehadiran</span>
                                <span class="font-bold text-slate-900">{{ $row['present'] }} <span class="text-slate-400">/ {{ $row['total'] }} Siswa</span></span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-2 rounded-full {{ $pct >= 80 ? 'bg-emerald-500' : ($pct >= 50 ? 'bg-amber-500' : 'bg-blue-600') }} transition-all duration-500" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="mt-3 flex items-center justify-between text-[11px] text-blue-600 font-semibold group-hover:translate-x-0.5 transition">
                                <span>{{ $isMySession ? '⚡ Buka Sesi Anda →' : 'Buka Layar Sesi →' }}</span>
                                <span class="text-slate-400 font-normal">{{ $pct }}%</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Recent Attendance Activity Table (from Figma) --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Aktivitas Presensi Terbaru</h2>
                    <p class="text-xs text-slate-500">Log kehadiran langsung dari siswa yang melakukan check-in di anjungan kiosk.</p>
                </div>
                <a href="{{ route('passcode-logs.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                    Lihat Semua Log &rarr;
                </a>
            </div>

            @if ($recentAttendances->isEmpty())
                <div class="p-8 text-center text-slate-400 text-xs">
                    Belum ada aktivitas presensi pada hari ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm min-w-[640px]">
                        <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                            <tr>
                                <th class="px-4 sm:px-6 py-3">NIS</th>
                                <th class="px-4 sm:px-6 py-3">Nama Siswa</th>
                                <th class="px-4 sm:px-6 py-3">Kelas</th>
                                <th class="px-4 sm:px-6 py-3">Waktu Check-In</th>
                                <th class="px-4 sm:px-6 py-3">Status</th>
                                <th class="px-4 sm:px-6 py-3">Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentAttendances as $att)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-4 sm:px-6 py-3.5 font-mono text-xs font-medium text-slate-500 whitespace-nowrap">{{ $att->student?->nis ?? '—' }}</td>
                                    <td class="px-4 sm:px-6 py-3.5 font-bold text-slate-900 whitespace-nowrap">{{ $att->student?->name ?? '—' }}</td>
                                    <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold">
                                            {{ $att->student?->schoolClass?->class_code ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 text-xs text-slate-600 font-mono whitespace-nowrap">
                                        {{ $att->checked_in_at?->format('H:i:s') ?? $att->created_at->format('H:i:s') }} WIB
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                        <span @class([
                                            'px-2.5 py-1 rounded-full text-xs font-bold inline-flex items-center gap-1.5',
                                            'bg-emerald-100 text-emerald-800' => $att->status === 'hadir',
                                            'bg-amber-100 text-amber-800' => $att->status === 'terlambat',
                                            'bg-indigo-100 text-indigo-800' => in_array($att->status, ['izin', 'sakit']),
                                            'bg-rose-100 text-rose-800' => $att->status === 'alpa',
                                        ])>
                                            <span @class([
                                                'h-1.5 w-1.5 rounded-full',
                                                'bg-emerald-600' => $att->status === 'hadir',
                                                'bg-amber-600' => $att->status === 'terlambat',
                                                'bg-indigo-600' => in_array($att->status, ['izin', 'sakit']),
                                                'bg-rose-600' => $att->status === 'alpa',
                                            ])></span>
                                            {{ ucfirst($att->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md font-medium text-[11px]">
                                            <svg class="h-3 w-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Passcode Valid
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Modal: Mulai Sesi Kelas Baru --}}
        <div x-show="newSessionModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
             style="display: none;">
            <div @click.outside="newSessionModal = false"
                 class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 bg-gradient-to-r from-blue-600 to-indigo-700 text-white flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold">Mulai Sesi Presensi Kelas</h3>
                        <p class="text-xs text-blue-100 mt-0.5">Sistem akan men-generate passcode 4 digit baru</p>
                    </div>
                    <button @click="newSessionModal = false" class="text-white/80 hover:text-white p-1">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('class-sessions.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Pilih Kelas
                        </label>
                        <select name="school_class_id" required
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 shadow-xs">
                            @foreach ($availableClasses as $c)
                                <option value="{{ $c->id }}">{{ $c->class_code }} ({{ $c->department?->name ?? 'Umum' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-900">
                        <p class="font-semibold flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Informasi Sesi
                        </p>
                        <p class="mt-1 text-blue-800">
                            Setelah dibuat, Anda akan diarahkan ke layar proyektor kode untuk ditampilkan di depan kelas.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                        <button type="button" @click="newSessionModal = false"
                                class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md hover:shadow-lg transition">
                            Buat Sesi &amp; Tampilkan Kode &rarr;
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
