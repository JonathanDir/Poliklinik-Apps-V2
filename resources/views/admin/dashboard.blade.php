<x-layouts.app title="Dashboard Poliklinik">
    <div class="mb-7">
        <p class="mb-2 text-xs font-bold uppercase tracking-[.16em] text-blue-700">Ringkasan layanan</p>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-800">Dashboard Poliklinik</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Pantau data utama dan pengelolaan layanan Poliklinik UDINUS.</p>
    </div>

    <div class="mb-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Dokter', $jumlahDokter, 'dokter terdaftar', 'fa-user-doctor', 'dokter.index', 'Lihat data dokter'],
            ['Pasien', $jumlahPasien, 'mahasiswa terdaftar', 'fa-user-group', 'admin.pasien.index', 'Lihat data pasien'],
            ['Poliklinik', $jumlahPoli, 'layanan tersedia', 'fa-hospital', 'poli.index', 'Lihat daftar poliklinik'],
            ['Obat', $jumlahObat, 'jenis obat', 'fa-capsules', 'obat.index', 'Lihat data obat'],
        ] as [$label, $jumlah, $keterangan, $icon, $routeName, $actionLabel])
            <a href="{{ route($routeName) }}" class="group flex min-h-44 flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-blue-800">
                        <i class="fas {{ $icon }} text-lg" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-4 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-slate-700">{{ $label }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $keterangan }}</p>
                    </div>
                    <span class="text-3xl font-extrabold leading-none tracking-tight text-slate-800">{{ number_format($jumlah, 0, ',', '.') }}</span>
                </div>
                <div class="mt-4 border-t border-slate-100 pt-3 text-xs font-bold text-blue-800">{{ $actionLabel }}</div>
            </a>
        @endforeach
    </div>

    <section class="mb-7 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="font-bold text-slate-800">Persediaan obat</h2>
                <p class="mt-1 text-sm text-slate-500">Daftar obat, kemasan, stok, dan harga yang tercatat.</p>
            </div>
            <a href="{{ route('obat.index') }}" class="inline-flex min-h-10 w-fit items-center gap-2 rounded-lg border border-blue-200 px-3.5 py-2 text-sm font-bold text-blue-800 transition hover:bg-blue-50">
                <i class="fas fa-capsules" aria-hidden="true"></i> Buka manajemen obat
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[620px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr><th class="px-5 py-3.5 font-bold sm:px-6">Nama obat</th><th class="px-5 py-3.5 font-bold sm:px-6">Kemasan</th><th class="px-5 py-3.5 text-right font-bold sm:px-6">Stok</th><th class="px-5 py-3.5 text-right font-bold sm:px-6">Harga</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($obats as $obat)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-3.5 font-semibold text-slate-800 sm:px-6">{{ $obat->nama_obat }}</td>
                            <td class="px-5 py-3.5 sm:px-6">{{ $obat->kemasan ?: '—' }}</td>
                            <td class="px-5 py-3.5 text-right sm:px-6"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $obat->stok > 10 ? 'bg-emerald-50 text-emerald-700' : ($obat->stok > 0 ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">{{ number_format($obat->stok, 0, ',', '.') }} unit</span></td>
                            <td class="px-5 py-3.5 text-right font-semibold text-slate-700 sm:px-6">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center"><i class="fas fa-capsules text-2xl text-slate-300" aria-hidden="true"></i><p class="mt-3 font-semibold text-slate-700">Belum ada data obat</p><p class="mt-1 text-sm text-slate-500">Data persediaan akan tampil setelah obat ditambahkan.</p><a href="{{ route('obat.create') }}" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-blue-800"><i class="fas fa-plus" aria-hidden="true"></i> Tambah obat</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex items-start gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-800"><i class="fas fa-circle-info" aria-hidden="true"></i></span>
            <div>
                <h2 class="font-bold text-slate-800">Alur layanan</h2>
                <p class="mt-2 max-w-4xl text-sm leading-6 text-slate-600">Dokter mengatur jadwal praktik melalui akunnya. Mahasiswa mendaftar menggunakan NIM dan memilih sesi yang tersedia. Dokter meninjau pendaftaran, menangani antrean, dan mencatat hasil pemeriksaan.</p>
                <a href="{{ route('dokter.index') }}" class="mt-4 inline-flex min-h-10 items-center gap-2 rounded-lg text-sm font-bold text-blue-800 transition hover:text-blue-950">
                    <i class="fas fa-user-doctor" aria-hidden="true"></i> Tinjau data dokter
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
