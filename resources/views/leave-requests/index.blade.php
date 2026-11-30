<x-layouts.app title="Izin & Sakit">
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Izin &amp; Sakit</h1>
            <p class="text-sm text-slate-500 mt-1">Catat, tinjau, dan setujui pengajuan ketidakhadiran siswa.</p>
        </div>
        <a href="{{ route('leave-requests.index', ['status' => 'pending']) }}" class="rounded-xl bg-amber-100 px-4 py-2.5 text-sm font-semibold text-amber-800">
            {{ $requests->total() }} data ditampilkan
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-slate-800">Daftar Pengajuan</h2>
                <div class="flex gap-2 text-xs font-semibold">
                    @foreach (['pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $key => $label)
                        <a href="{{ route('leave-requests.index', ['status' => $key]) }}" class="rounded-lg px-3 py-2 {{ $status === $key ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr><th class="px-5 py-3">Siswa</th><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Jenis</th><th class="px-5 py-3">Keterangan</th><th class="px-5 py-3 text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($requests as $item)
                            <tr>
                                <td class="px-5 py-4"><p class="font-semibold text-slate-800">{{ $item->student?->name }}</p><p class="text-xs text-slate-500">{{ $item->student?->nis }} · {{ $item->student?->schoolClass?->class_code }}</p></td>
                                <td class="px-5 py-4 whitespace-nowrap">{{ $item->leave_date?->format('d/m/Y') }}</td>
                                <td class="px-5 py-4"><span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">{{ ucfirst($item->type) }}</span></td>
                                <td class="max-w-xs px-5 py-4 text-slate-600">{{ $item->reason ?: '-' }}</td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if ($item->status === 'pending')
                                        <form method="POST" action="{{ route('leave-requests.approve', $item) }}" class="inline">@csrf @method('PATCH')<button class="rounded-lg bg-emerald-100 px-3 py-2 text-xs font-bold text-emerald-800">Setujui</button></form>
                                        <form method="POST" action="{{ route('leave-requests.reject', $item) }}" class="inline">@csrf @method('PATCH')<button class="rounded-lg bg-rose-100 px-3 py-2 text-xs font-bold text-rose-800">Tolak</button></form>
                                    @else
                                        <span class="text-xs font-semibold text-slate-500">{{ ucfirst($item->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada pengajuan pada status ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $requests->links() }}</div>
        </section>

        <section class="h-fit rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-800">Catat Pengajuan</h2>
            <p class="mt-1 text-xs text-slate-500">Gunakan untuk input surat izin atau keterangan sakit dari wali siswa.</p>
            <form method="POST" action="{{ route('leave-requests.store') }}" class="mt-5 space-y-4">
                @csrf
                <div><label class="mb-1 block text-xs font-semibold text-slate-600">Siswa</label><select name="student_id" required class="w-full rounded-xl border-slate-300 text-sm"><option value="">Pilih siswa</option>@foreach ($students as $student)<option value="{{ $student->id }}">{{ $student->name }} — {{ $student->schoolClass?->class_code }}</option>@endforeach</select></div>
                <div><label class="mb-1 block text-xs font-semibold text-slate-600">Tanggal</label><input type="date" name="leave_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border-slate-300 text-sm"></div>
                <div><label class="mb-1 block text-xs font-semibold text-slate-600">Jenis</label><select name="type" required class="w-full rounded-xl border-slate-300 text-sm"><option value="izin">Izin</option><option value="sakit">Sakit</option></select></div>
                <div><label class="mb-1 block text-xs font-semibold text-slate-600">Keterangan</label><textarea name="reason" rows="3" class="w-full rounded-xl border-slate-300 text-sm" placeholder="Contoh: demam, keperluan keluarga..."></textarea></div>
                <button class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white hover:bg-blue-700">Simpan Pengajuan</button>
            </form>
        </section>
    </div>
</x-layouts.app>
