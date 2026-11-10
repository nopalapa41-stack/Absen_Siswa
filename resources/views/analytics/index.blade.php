<x-layouts.app title="Laporan & Rekapitulasi">
    <div class="max-w-7xl mx-auto space-y-6" x-data="{
        searchQuery: '',
        statusFilter: 'all',
        filterClass: 'all'
    }">
        {{-- Header Section (1:1 Figma TABLE -GURU) --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 sm:gap-6">
            <div class="space-y-2 max-w-3xl">
                <div class="inline-flex flex-wrap items-center gap-2 text-xs font-bold tracking-wider text-[#004ac6]">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#eff4ff] border border-[#dbe1ff]">
                        <span class="h-2 w-2 rounded-full bg-[#004ac6]"></span>
                        Semester Ganjil 2024/2025
                    </span>
                    <span class="text-[#737686] uppercase font-semibold">LAPORAN RESMI AKADEMIK</span>
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-[#0b1c30]">
                    Rekapitulasi &amp; Laporan Presensi
                </h1>
                <p class="text-xs sm:text-sm text-[#737686] leading-relaxed">
                    Pantau rasio absensi berkala, tren kehadiran mingguan, dan rekap individual murid untuk kelayakan ujian serta evaluasi bimbingan konseling.
                </p>
            </div>

            {{-- Action Buttons matching Figma --}}
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 sm:gap-3 w-full lg:w-auto">
                <button onclick="window.print()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-[#cbd5e1] bg-white text-xs sm:text-sm font-bold text-[#0b1c30] hover:bg-[#f8f9ff] transition shadow-2xs cursor-pointer">
                    <svg class="h-4 w-4 text-[#004ac6]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export Excel (.xlsx)</span>
                </button>

                <button onclick="window.print()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#004ac6] hover:bg-[#003ea8] text-xs sm:text-sm font-bold text-white transition shadow-sm cursor-pointer">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span>Unduh PDF Resmi</span>
                </button>
            </div>
        </div>

        {{-- Filter Bar Card matching Figma --}}
        <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-6 shadow-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 sm:gap-4 items-end">
                {{-- Rombel / Kelas --}}
                <div class="sm:col-span-1 lg:col-span-4">
                    <label class="block text-xs font-bold text-[#737686] mb-1.5 flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5 text-[#004ac6] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Rombel / Kelas</span>
                    </label>
                    <select x-model="filterClass" class="w-full px-3.5 py-2.5 rounded-xl bg-[#eff4ff] border border-[#dbe1ff]/60 text-xs sm:text-sm font-medium text-[#0b1c30] focus:outline-none focus:ring-2 focus:ring-[#004ac6]">
                        <option value="all">XII RPL 1 (Rekayasa Perangkat Lunak)</option>
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}">{{ $c->class_code }} ({{ $c->department->name ?? 'Reguler' }})</option>
                        @endforeach
                    </select>
                </div>

                {{-- Mata Pelajaran --}}
                <div class="sm:col-span-1 lg:col-span-3">
                    <label class="block text-xs font-bold text-[#737686] mb-1.5 flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5 text-[#004ac6] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>Mata Pelajaran</span>
                    </label>
                    <select class="w-full px-3.5 py-2.5 rounded-xl bg-[#eff4ff] border border-[#dbe1ff]/60 text-xs sm:text-sm font-medium text-[#0b1c30] focus:outline-none focus:ring-2 focus:ring-[#004ac6]">
                        <option>Pemrograman Web &amp; Mobile</option>
                        <option>Basis Data &amp; SQL</option>
                        <option>Pemrograman Berorientasi Objek</option>
                        <option>Kejuruan RPL Produktif</option>
                    </select>
                </div>

                {{-- Rentang Periode --}}
                <div class="sm:col-span-1 lg:col-span-3">
                    <label class="block text-xs font-bold text-[#737686] mb-1.5 flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5 text-[#004ac6] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Rentang Periode</span>
                    </label>
                    <select class="w-full px-3.5 py-2.5 rounded-xl bg-[#eff4ff] border border-[#dbe1ff]/60 text-xs sm:text-sm font-medium text-[#0b1c30] focus:outline-none focus:ring-2 focus:ring-[#004ac6]">
                        <option>Bulan Ini (Oktober 2024)</option>
                        <option>Bulan Lalu (September 2024)</option>
                        <option>Semester Ganjil Penuh</option>
                    </select>
                </div>

                {{-- Filter & Reset Buttons --}}
                <div class="sm:col-span-1 lg:col-span-2 flex items-center gap-2">
                    <button type="button" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-[#004ac6] hover:bg-[#003ea8] text-white text-xs font-bold transition shadow-xs cursor-pointer">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>Filter</span>
                    </button>
                    <button type="button" title="Reset Filter" class="p-2.5 rounded-xl border border-[#cbd5e1] text-[#737686] hover:bg-[#eff4ff] transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- 4 Metric Cards matching Figma --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            {{-- 1. Rata-rata Presensi --}}
            <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-5 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-[#737686]">Rata-rata Presensi</span>
                    <p class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0b1c30] mt-1">{{ $overallRate }}%</p>
                </div>
                <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-2xl bg-[#6cf8bb]/30 flex items-center justify-center text-[#006c49] shrink-0">
                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
            </div>

            {{-- 2. Total Siswa Terdaftar --}}
            <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-5 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-[#737686]">Total Siswa</span>
                    <p class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0b1c30] mt-1">
                        36 <span class="text-xs sm:text-base font-normal text-[#737686]">Siswa</span>
                    </p>
                </div>
                <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-2xl bg-[#eff4ff] border border-[#dbe1ff] flex items-center justify-center text-[#004ac6] shrink-0">
                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>

            {{-- 3. Izin & Sakit Disetujui --}}
            <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-5 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-[#737686]">Izin &amp; Sakit</span>
                    <p class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0b1c30] mt-1">
                        18 <span class="text-xs sm:text-base font-normal text-[#737686]">Kasus</span>
                    </p>
                </div>
                <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-2xl bg-[#ffddb8]/40 border border-[#ffddb8] flex items-center justify-center text-[#784b00] shrink-0">
                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>

            {{-- 4. Alpha (Tanpa Keterangan) --}}
            <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-5 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-[#737686]">Alpha</span>
                    <p class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#ba1a1a] mt-1">
                        4 <span class="text-xs sm:text-base font-normal text-[#ba1a1a]">Insiden</span>
                    </p>
                </div>
                <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-2xl bg-[#ffdad6]/40 border border-[#ffdad6] flex items-center justify-center text-[#ba1a1a] shrink-0">
                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- 2 Charts Row matching Figma --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">
            {{-- Left Chart: Tren Kehadiran Mingguan --}}
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-6 lg:p-7 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                    <h2 class="text-base font-bold text-[#0b1c30]">Tren Kehadiran Mingguan</h2>
                    <div class="flex items-center gap-3 text-xs font-medium text-[#737686]">
                        <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-[#004ac6]"></span> Aktual</span>
                        <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-[#dbe1ff]"></span> Absen/Izin</span>
                    </div>
                </div>
                <p class="text-xs text-[#737686] mb-6">Rata-rata persentase per minggu pada mata pelajaran berjalan</p>

                {{-- Visual Bars matching Figma --}}
                <div class="h-44 flex items-end justify-between gap-2 sm:gap-4 px-2 sm:px-4 pb-4 pt-2 border-b border-[#f1f5f9] overflow-x-auto min-w-[280px]">
                    <div class="flex-1 min-w-[36px] flex flex-col items-center gap-2">
                        <div class="w-full max-w-[48px] bg-[#004ac6] rounded-t-xl transition-all" style="height: 120px;"></div>
                        <span class="text-[11px] sm:text-xs font-semibold text-[#434655]">Mgg 1</span>
                    </div>
                    <div class="flex-1 min-w-[36px] flex flex-col items-center gap-2">
                        <div class="w-full max-w-[48px] bg-[#004ac6] rounded-t-xl transition-all" style="height: 114px;"></div>
                        <span class="text-[11px] sm:text-xs font-semibold text-[#434655]">Mgg 2</span>
                    </div>
                    <div class="flex-1 min-w-[36px] flex flex-col items-center gap-2">
                        <div class="w-full max-w-[48px] bg-[#004ac6] rounded-t-xl transition-all" style="height: 110px;"></div>
                        <span class="text-[11px] sm:text-xs font-semibold text-[#434655]">Mgg 3</span>
                    </div>
                    <div class="flex-1 min-w-[36px] flex flex-col items-center gap-2">
                        <div class="w-full max-w-[48px] bg-[#004ac6] rounded-t-xl transition-all" style="height: 130px;"></div>
                        <span class="text-[11px] sm:text-xs font-semibold text-[#434655]">Mgg 4</span>
                    </div>
                    <div class="flex-1 min-w-[36px] flex flex-col items-center gap-2">
                        <div class="w-full max-w-[48px] bg-[#006c49] rounded-t-xl transition-all" style="height: 124px;"></div>
                        <span class="text-[11px] sm:text-xs font-bold text-[#006c49]">Mgg 5*</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-[11px] text-[#737686] mt-3">
                    <span>*Minggu berjalan dihitung berdasarkan 2 sesi tatap muka terakhir.</span>
                    <a href="#" class="font-semibold text-[#004ac6] hover:underline">Lihat Detail Grafik &rarr;</a>
                </div>
            </div>

            {{-- Right Card: Distribusi Status Kehadiran --}}
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-6 lg:p-7 shadow-xs flex flex-col justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#0b1c30]">Distribusi Status Kehadiran</h2>
                    <p class="text-xs text-[#737686] mt-0.5 mb-6">Komposisi dari 576 akumulasi checklist siswa</p>

                    {{-- Horizontal Stacked Bar --}}
                    <div class="h-3.5 w-full rounded-full bg-[#f1f5f9] overflow-hidden flex mb-6">
                        <div style="width: 88%" class="bg-[#006c49] h-full" title="Hadir 88%"></div>
                        <div style="width: 6%" class="bg-[#004ac6] h-full" title="Sakit 6%"></div>
                        <div style="width: 4%" class="bg-[#996100] h-full" title="Izin 4%"></div>
                        <div style="width: 2%" class="bg-[#ba1a1a] h-full" title="Alpha 2%"></div>
                    </div>

                    {{-- 4 Stat Pills --}}
                    <div class="grid grid-cols-2 gap-2 sm:gap-3 mb-6">
                        <div class="p-2.5 sm:p-3 rounded-2xl bg-[#eff4ff] border border-[#dbe1ff] flex items-center gap-2 sm:gap-2.5">
                            <span class="h-3 w-3 rounded-full bg-[#006c49] shrink-0"></span>
                            <div class="truncate">
                                <span class="text-[11px] font-medium text-[#737686] block">Hadir</span>
                                <p class="text-xs font-bold text-[#0b1c30] truncate">508 Sesi (88%)</p>
                            </div>
                        </div>

                        <div class="p-2.5 sm:p-3 rounded-2xl bg-[#eff4ff] border border-[#dbe1ff] flex items-center gap-2 sm:gap-2.5">
                            <span class="h-3 w-3 rounded-full bg-[#004ac6] shrink-0"></span>
                            <div class="truncate">
                                <span class="text-[11px] font-medium text-[#737686] block">Sakit</span>
                                <p class="text-xs font-bold text-[#0b1c30] truncate">35 Sesi (6%)</p>
                            </div>
                        </div>

                        <div class="p-2.5 sm:p-3 rounded-2xl bg-[#eff4ff] border border-[#dbe1ff] flex items-center gap-2 sm:gap-2.5">
                            <span class="h-3 w-3 rounded-full bg-[#996100] shrink-0"></span>
                            <div class="truncate">
                                <span class="text-[11px] font-medium text-[#737686] block">Izin</span>
                                <p class="text-xs font-bold text-[#0b1c30] truncate">23 Sesi (4%)</p>
                            </div>
                        </div>

                        <div class="p-2.5 sm:p-3 rounded-2xl bg-[#eff4ff] border border-[#dbe1ff] flex items-center gap-2 sm:gap-2.5">
                            <span class="h-3 w-3 rounded-full bg-[#ba1a1a] shrink-0"></span>
                            <div class="truncate">
                                <span class="text-[11px] font-medium text-[#737686] block">Alpha</span>
                                <p class="text-xs font-bold text-[#0b1c30] truncate">10 Sesi (2%)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-3 rounded-xl bg-[#eff4ff]/60 border border-[#dbe1ff]/60 text-[11px] text-[#434655]">
                    Tingkat kepatuhan presensi kelas melampaui standar akreditasi A (&ge; 85%).
                </div>
            </div>
        </div>

        {{-- Table Card: Data Rekapitulasi Presensi Siswa (1:1 Figma Design) --}}
        <div class="bg-white rounded-3xl border border-[#e2e8f0]/80 p-4 sm:p-6 lg:p-8 shadow-xs">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-[#f1f5f9]">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-xl bg-[#eff4ff] text-[#004ac6] shrink-0">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base sm:text-lg lg:text-xl font-bold text-[#0b1c30]">Data Rekapitulasi Presensi Siswa</h2>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#eff4ff] text-[#004ac6] text-xs font-bold border border-[#dbe1ff]">16 Pertemuan</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 w-full lg:w-auto">
                    {{-- Search bar --}}
                    <div class="relative flex-1 sm:w-64">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#737686]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text"
                               x-model="searchQuery"
                               placeholder="Cari nama atau NIS..."
                               class="w-full pl-9 pr-4 py-2 rounded-xl bg-[#eff4ff] border border-[#dbe1ff]/60 text-xs sm:text-sm text-[#0b1c30] placeholder-[#737686] focus:outline-none focus:ring-2 focus:ring-[#004ac6]">
                    </div>

                    {{-- Status Dropdown --}}
                    <select x-model="statusFilter" class="w-full sm:w-auto px-3 py-2 rounded-xl bg-[#eff4ff] border border-[#dbe1ff]/60 text-xs sm:text-sm text-[#0b1c30] focus:outline-none focus:ring-2 focus:ring-[#004ac6]">
                        <option value="all">Semua Status</option>
                        <option value="Sempurna">Sempurna</option>
                        <option value="Aman">Aman</option>
                        <option value="Perhatian">Perhatian</option>
                        <option value="Peringatan">Peringatan</option>
                    </select>
                </div>
            </div>

            {{-- Table with H S I A Matrix matching Figma --}}
            <div class="overflow-x-auto mt-4 -mx-4 sm:mx-0 px-4 sm:px-0">
                <table class="w-full text-left text-sm min-w-[860px]">
                    <thead>
                        <tr class="border-b border-[#f1f5f9] text-[11px] font-bold text-[#737686] uppercase tracking-wider whitespace-nowrap">
                            <th class="py-3 px-3">NO</th>
                            <th class="py-3 px-3">NIS / NISN</th>
                            <th class="py-3 px-3">NAMA SISWA</th>
                            <th class="py-3 px-2 text-center">TOTAL SESI</th>
                            <th class="py-3 px-2 text-center text-[#006c49]">H</th>
                            <th class="py-3 px-2 text-center text-[#004ac6]">S</th>
                            <th class="py-3 px-2 text-center text-[#996100]">I</th>
                            <th class="py-3 px-2 text-center text-[#ba1a1a]">A</th>
                            <th class="py-3 px-3 text-center">PERSENTASE</th>
                            <th class="py-3 px-3">KETERANGAN</th>
                            <th class="py-3 px-3 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1f5f9]">
                        @php
                            // Mock reference data from Figma
                            $recapList = [
                                ['no' => '1', 'nis' => '10214088', 'name' => 'Aditia Pratama Putra', 'gender' => 'Laki-laki', 'class' => 'XII RPL 1', 'initial' => 'AP', 'initial_color' => 'bg-indigo-100 text-indigo-700', 'total' => 16, 'h' => 16, 's' => 0, 'i' => 0, 'a' => 0, 'rate' => '100%', 'status' => 'Sempurna', 'badge' => 'bg-[#6cf8bb]/40 text-[#005236] border-[#6cf8bb]'],
                                ['no' => '2', 'nis' => '10214089', 'name' => 'Annisa Rahmawati', 'gender' => 'Perempuan', 'class' => 'XII RPL 1', 'initial' => 'AR', 'initial_color' => 'bg-amber-100 text-amber-800', 'total' => 16, 'h' => 15, 's' => 1, 'i' => 0, 'a' => 0, 'rate' => '93.8%', 'status' => 'Aman', 'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                                ['no' => '3', 'nis' => '10214092', 'name' => 'Bagas Kurniawan', 'gender' => 'Laki-laki', 'class' => 'XII RPL 1', 'initial' => 'BK', 'initial_color' => 'bg-blue-100 text-blue-800', 'total' => 16, 'h' => 13, 's' => 1, 'i' => 1, 'a' => 1, 'rate' => '81.3%', 'status' => 'Perhatian', 'badge' => 'bg-amber-100 text-amber-800 border-amber-200'],
                                ['no' => '4', 'nis' => '10214095', 'name' => 'Clarissa Nathania', 'gender' => 'Perempuan', 'class' => 'XII RPL 1', 'initial' => 'CN', 'initial_color' => 'bg-emerald-100 text-emerald-800', 'total' => 16, 'h' => 15, 's' => 0, 'i' => 1, 'a' => 0, 'rate' => '93.8%', 'status' => 'Aman', 'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                                ['no' => '5', 'nis' => '10214099', 'name' => 'Dimas Wahyu Pratama', 'gender' => 'Laki-laki', 'class' => 'XII RPL 1', 'initial' => 'DW', 'initial_color' => 'bg-rose-100 text-rose-800', 'total' => 16, 'h' => 11, 's' => 1, 'i' => 1, 'a' => 3, 'rate' => '68.8%', 'status' => 'Peringatan', 'badge' => 'bg-rose-100 text-rose-800 border-rose-200', 'alert' => true],
                                ['no' => '6', 'nis' => '10214104', 'name' => 'Farhan Maulana', 'gender' => 'Laki-laki', 'class' => 'XII RPL 1', 'initial' => 'FM', 'initial_color' => 'bg-cyan-100 text-cyan-800', 'total' => 16, 'h' => 16, 's' => 0, 'i' => 0, 'a' => 0, 'rate' => '100%', 'status' => 'Sempurna', 'badge' => 'bg-[#6cf8bb]/40 text-[#005236] border-[#6cf8bb]'],
                                ['no' => '7', 'nis' => '10214110', 'name' => 'Gita Savitri', 'gender' => 'Perempuan', 'class' => 'XII RPL 1', 'initial' => 'GS', 'initial_color' => 'bg-orange-100 text-orange-800', 'total' => 16, 'h' => 14, 's' => 2, 'i' => 0, 'a' => 0, 'rate' => '87.5%', 'status' => 'Aman', 'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                            ];
                        @endphp

                        @foreach ($recapList as $row)
                            <tr class="hover:bg-[#f8f9ff] transition"
                                x-show="(!searchQuery || '{{ strtolower($row['name']) }} {{ $row['nis'] }}'.includes(searchQuery.toLowerCase())) && (statusFilter === 'all' || statusFilter === '{{ $row['status'] }}')">
                                <td class="py-3.5 sm:py-4 px-3 text-xs text-[#737686] whitespace-nowrap">{{ $row['no'] }}</td>
                                <td class="py-3.5 sm:py-4 px-3 font-mono text-xs text-[#434655] whitespace-nowrap">{{ $row['nis'] }}</td>
                                <td class="py-3.5 sm:py-4 px-3 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 sm:h-9 sm:w-9 rounded-full {{ $row['initial_color'] }} flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ $row['initial'] }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-[#0b1c30]">{{ $row['name'] }}</p>
                                            <p class="text-[11px] text-[#737686]">{{ $row['gender'] }} &bull; {{ $row['class'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 sm:py-4 px-2 text-center font-bold text-[#0b1c30] whitespace-nowrap">{{ $row['total'] }}</td>
                                <td class="py-3.5 sm:py-4 px-2 text-center font-bold text-[#006c49] whitespace-nowrap">{{ $row['h'] }}</td>
                                <td class="py-3.5 sm:py-4 px-2 text-center font-bold text-[#004ac6] whitespace-nowrap">{{ $row['s'] }}</td>
                                <td class="py-3.5 sm:py-4 px-2 text-center font-bold text-[#996100] whitespace-nowrap">{{ $row['i'] }}</td>
                                <td class="py-3.5 sm:py-4 px-2 text-center font-bold text-[#ba1a1a] whitespace-nowrap">{{ $row['a'] }}</td>
                                <td class="py-3.5 sm:py-4 px-3 text-center font-extrabold whitespace-nowrap {{ $row['status'] === 'Peringatan' ? 'text-[#ba1a1a]' : 'text-[#006c49]' }}">
                                    {{ $row['rate'] }}
                                </td>
                                <td class="py-3.5 sm:py-4 px-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $row['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $row['status'] === 'Peringatan' ? 'bg-red-500' : ($row['status'] === 'Perhatian' ? 'bg-amber-500' : 'bg-emerald-500') }}"></span>
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 sm:py-4 px-3 text-center whitespace-nowrap">
                                    @if (!empty($row['alert']))
                                        <button title="Peringatan kehadiran di bawah batas" class="p-1.5 text-[#ba1a1a] hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </button>
                                    @else
                                        <button title="Lihat detail siswa" class="p-1.5 text-[#737686] hover:text-[#004ac6] hover:bg-[#eff4ff] rounded-lg transition cursor-pointer">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer Pagination matching Figma --}}
            <div class="pt-6 border-t border-[#f1f5f9] flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 text-xs text-[#737686]">
                <div>
                    Menampilkan 1 - 7 dari <span class="font-bold text-[#0b1c30]">36</span> siswa terdaftar
                </div>

                <div class="inline-flex items-center gap-1 overflow-x-auto">
                    <button class="p-1.5 rounded-lg border border-[#cbd5e1] text-[#737686] hover:bg-[#eff4ff] cursor-pointer">&lt;</button>
                    <button class="h-8 w-8 rounded-lg bg-[#004ac6] text-white font-bold text-xs cursor-pointer">1</button>
                    <button class="h-8 w-8 rounded-lg text-[#434655] hover:bg-[#eff4ff] font-medium text-xs cursor-pointer">2</button>
                    <button class="h-8 w-8 rounded-lg text-[#434655] hover:bg-[#eff4ff] font-medium text-xs cursor-pointer">3</button>
                    <span class="px-1 text-[#737686]">...</span>
                    <button class="h-8 w-8 rounded-lg text-[#434655] hover:bg-[#eff4ff] font-medium text-xs cursor-pointer">5</button>
                    <button class="p-1.5 rounded-lg border border-[#cbd5e1] text-[#737686] hover:bg-[#eff4ff] cursor-pointer">&gt;</button>
                </div>
            </div>
        </div>

        {{-- Bottom Info Box: Ketentuan Ambang Batas Kehadiran (matching Figma) --}}
        <div class="p-4 sm:p-6 rounded-3xl bg-[#eff4ff] border border-[#dbe1ff] flex flex-col sm:flex-row items-start gap-3.5 sm:gap-4">
            <div class="h-10 w-10 rounded-2xl bg-white border border-[#dbe1ff] text-[#004ac6] flex items-center justify-center shrink-0 shadow-xs">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="space-y-1">
                <h4 class="text-sm font-bold text-[#0b1c30]">Ketentuan Ambang Batas Kehadiran</h4>
                <p class="text-xs text-[#434655] leading-relaxed">
                    Berdasarkan Peraturan Akademik Kurikulum Merdeka SMK Pass Hadir, siswa dengan persentase kehadiran di bawah <strong>75%</strong> pada suatu mata pelajaran tidak memenuhi syarat mengikuti Sumatif Akhir Semester (SAS) tanpa surat rekomendasi khusus serta penugasan pengganti dari guru pengampu bersangkutan.
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
