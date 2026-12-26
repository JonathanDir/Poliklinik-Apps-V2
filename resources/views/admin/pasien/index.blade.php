<x-layouts.app title="Data Pasien">
    @include('admin.partials.page-header', ['title' => 'Data Pasien', 'description' => 'Tinjau informasi mahasiswa yang telah terdaftar sebagai pasien.', 'dataset' => 'pasien'])

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @include('admin.partials.list-heading', ['sectionTitle' => 'Daftar pasien', 'count' => $pasiens->total(), 'countLabel' => 'pasien terdaftar', 'icon' => 'fa-hospital-user', 'category' => 'Mahasiswa'])
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-6 py-4">Pasien</th><th class="px-6 py-4">NIM</th><th class="px-6 py-4">No. rekam medis</th><th class="px-6 py-4">Telepon</th><th class="px-6 py-4">Terdaftar</th></tr></thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($pasiens as $pasien)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 font-bold text-blue-700">{{ strtoupper(substr($pasien->nama, 0, 1)) }}</span><div><p class="font-bold text-slate-800">{{ $pasien->nama }}</p><p class="text-xs text-slate-500">{{ $pasien->email }}</p></div></div></td>
                            <td class="px-6 py-4">{{ $pasien->nim ?: '—' }}</td>
                            <td class="px-6 py-4">{{ $pasien->no_rm ?: '—' }}</td>
                            <td class="px-6 py-4">{{ $pasien->no_hp ?: '—' }}</td>
                            <td class="px-6 py-4">{{ $pasien->created_at?->format('d-m-Y') ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-14 text-center"><i class="fas fa-user-plus text-3xl text-slate-300"></i><p class="mt-3 font-bold text-slate-700">Belum ada pasien</p><p class="mt-1 text-sm text-slate-500">Data akan muncul setelah mahasiswa membuat akun pasien.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pasiens->hasPages())<div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $pasiens->links() }}</div>@endif
    </section>
</x-layouts.app>
