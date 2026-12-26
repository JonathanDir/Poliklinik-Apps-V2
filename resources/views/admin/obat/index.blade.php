<x-layouts.app title="Manajemen Obat">
    @include('admin.partials.page-header', ['title' => 'Data Obat', 'description' => 'Kelola nama, kemasan, stok, dan harga obat yang tersedia.', 'dataset' => 'obat', 'createRouteName' => 'obat.create', 'createLabel' => 'Tambah Obat'])

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @include('admin.partials.list-heading', ['sectionTitle' => 'Katalog dan stok obat', 'summary' => 'List Jenis Obat Tersedia', 'count' => $obats->count(), 'countLabel' => 'jenis obat terdaftar', 'icon' => 'fa-pills', 'category' => 'Farmasi'])
        <div class="overflow-x-auto"><table class="w-full min-w-[720px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-6 py-4">Nama obat</th><th class="px-6 py-4">Kemasan</th><th class="px-6 py-4 text-right">Stok</th><th class="px-6 py-4 text-right">Harga</th><th class="px-6 py-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($obats as $obat)
                    <tr class="transition hover:bg-slate-50/80">
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $obat->nama_obat }}</td>
                        <td class="px-6 py-4"><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $obat->kemasan ?: '—' }}</span></td>
                        <td class="px-6 py-4 text-right"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $obat->stok > 10 ? 'bg-emerald-50 text-emerald-700' : ($obat->stok > 0 ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">{{ number_format($obat->stok, 0, ',', '.') }} unit</span></td>
                        <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4"><div class="flex justify-end gap-2"><a href="{{ route('obat.edit', $obat) }}" class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-bold text-amber-700 transition hover:bg-amber-100"><i class="fas fa-pen mr-1"></i> Ubah</a><form action="{{ route('obat.destroy', $obat) }}" method="POST" onsubmit="return confirm('Hapus data obat ini?')">@csrf @method('DELETE')<button class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100"><i class="fas fa-trash mr-1"></i> Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-14 text-center"><i class="fas fa-pills text-3xl text-slate-300"></i><p class="mt-3 font-bold text-slate-700">Belum ada data obat</p><p class="mt-1 text-sm text-slate-500">Tambahkan obat untuk menyiapkan katalog farmasi klinik.</p></td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>
</x-layouts.app>
