<x-layouts.app title="Manajemen Jurusan">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Manajemen Jurusan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola struktur jurusan, kelas, dan alokasi tenaga pengajar.</p>
        </div>
        <button onclick="document.getElementById('new-class-modal').classList.remove('hidden')"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kelas
        </button>
    </div>

    {{-- Department Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach ($departments as $dept)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-10 w-10 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-700 text-sm font-bold">{{ strtoupper(substr($dept->code, 0, 2)) }}</span>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800">{{ $dept->code }}</p>
                        <p class="text-xs text-slate-500 leading-tight">{{ $dept->name }}</p>
                    </div>
                </div>
                <div class="space-y-2 text-xs border-t border-slate-100 pt-4">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Total Kelas</span>
                        <span class="font-semibold text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md">{{ $dept->total_classes }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Total Siswa</span>
                        <span class="font-semibold text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md">{{ $dept->total_students }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Kepala Jurusan</span>
                        <span class="font-semibold text-slate-700">{{ $dept->head?->name ? Str::limit($dept->head->name, 12) : '—' }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Class Allocation Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-4 sm:px-6 py-4 border-b border-slate-100">
            <div>
                <h2 class="font-bold text-slate-800">Matriks Alokasi Kelas</h2>
                <p class="text-xs text-slate-500 mt-0.5">Detail penugasan kelas dan wali kelas.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 whitespace-nowrap">
                    <th class="px-4 sm:px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Kelas</th>
                    <th class="px-4 sm:px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jurusan</th>
                    <th class="px-4 sm:px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tingkat</th>
                    <th class="px-4 sm:px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Wali Kelas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($classes as $class)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700">
                                {{ $class->class_code }}
                            </span>
                        </td>
                        <td class="px-4 sm:px-6 py-3.5 text-slate-600 whitespace-nowrap">{{ $class->department->name }}</td>
                        <td class="px-4 sm:px-6 py-3.5 text-slate-600 whitespace-nowrap">Kelas {{ $class->grade_level }}</td>
                        <td class="px-4 sm:px-6 py-3.5 text-slate-600 whitespace-nowrap">
                            @if($class->homeroomTeacher)
                                <div class="flex items-center gap-2">
                                    <div class="h-6 w-6 rounded-full bg-blue-600 flex items-center justify-center text-white text-[10px] font-bold flex-shrink-0">
                                        {{ $class->homeroomTeacher->initials() }}
                                    </div>
                                    {{ $class->homeroomTeacher->name }}
                                </div>
                            @else
                                <span class="text-slate-400">— Belum ditentukan</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center text-slate-400 text-sm">
                            Belum ada kelas terdaftar. Silakan tambahkan kelas baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="px-4 sm:px-6 py-3 border-t border-slate-100">{{ $classes->links() }}</div>
    </div>

    {{-- New Class Modal --}}
    <div id="new-class-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-5 sm:p-6" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-base sm:text-lg font-bold text-slate-800">Tambah Kelas Baru</h2>
                <button onclick="document.getElementById('new-class-modal').classList.add('hidden')"
                        class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('departments.classes.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kode Kelas</label>
                    <input type="text" name="class_code" placeholder="contoh: XI RPL 3" required
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jurusan</label>
                    <select name="department_id" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tingkat Kelas</label>
                    <select name="grade_level" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="10">Kelas 10</option>
                        <option value="11">Kelas 11</option>
                        <option value="12">Kelas 12</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Wali Kelas</label>
                    <select name="homeroom_teacher_id"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">— Belum ditentukan</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('new-class-modal').classList.add('hidden')"
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-xs sm:text-sm font-semibold hover:bg-blue-700 transition-colors cursor-pointer">
                        Simpan Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
