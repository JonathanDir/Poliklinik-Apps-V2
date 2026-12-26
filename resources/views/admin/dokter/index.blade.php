<x-layouts.app title="Data Dokter">
    @include('admin.partials.page-header', ['title' => 'Data Dokter', 'description' => 'Kelola informasi akun dokter dan penempatan poli.', 'dataset' => 'dokter', 'createRouteName' => 'dokter.create', 'createLabel' => 'Tambah Dokter'])

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @include('admin.partials.list-heading', ['sectionTitle' => 'Daftar Dokter', 'count' => $dokters->count(), 'countLabel' => 'akun dokter', 'icon' => 'fa-user-doctor', 'category' => 'Tenaga medis'])
        <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-6 py-4">Dokter</th><th class="px-6 py-4">Poli</th><th class="px-6 py-4">Jadwal</th><th class="px-6 py-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100 text-slate-600">
                @forelse($dokters as $dokter)
                    <tr class="transition hover:bg-slate-50/80">
                        <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 font-bold text-blue-700">{{ strtoupper(substr($dokter->nama, 0, 1)) }}</span><div><p class="font-bold text-slate-800">{{ $dokter->nama }}</p><p class="text-xs text-slate-500">{{ $dokter->email }} · {{ $dokter->no_hp ?: 'No. HP belum diisi' }}</p></div></div></td>
                        <td class="px-6 py-4">{{ $dokter->poli?->nama_poli ?? 'Belum ditempatkan' }}</td>
                        <td class="px-6 py-4"><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ $dokter->jadwal_periksas_count }} sesi</span></td>
                        <td class="px-6 py-4"><div class="flex justify-end gap-2"><a href="{{ route('dokter.edit', $dokter) }}" class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-bold text-amber-700 hover:bg-amber-100"><i class="fas fa-pen mr-1"></i> Ubah</a><form action="{{ route('dokter.destroy', $dokter) }}" method="POST" onsubmit="return confirm('Hapus akun dokter ini?')">@csrf @method('DELETE')<button class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100"><i class="fas fa-trash mr-1"></i> Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-16 text-center"><i class="fas fa-user-doctor text-3xl text-slate-300"></i><p class="mt-3 font-bold text-slate-700">Belum ada data dokter</p><p class="mt-1 text-sm text-slate-500">Tambahkan akun dokter untuk membuka jadwal praktik.</p></td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>
</x-layouts.app>
