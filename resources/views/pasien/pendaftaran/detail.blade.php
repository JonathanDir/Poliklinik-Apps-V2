<x-layouts.app title="Detail Pemeriksaan">
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('pendaftaran.index') }}#riwayat-pemeriksaan" class="mb-5 inline-flex min-h-10 items-center gap-2 rounded-lg text-sm font-semibold text-blue-700 transition hover:text-blue-900 focus:outline-none focus:ring-4 focus:ring-blue-100"><i class="fas fa-arrow-left"></i> Kembali ke riwayat pemeriksaan</a>

        <div class="mb-6 flex items-start gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-blue-700"><i class="fas fa-file-medical text-lg"></i></span>
            <div>
                <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Riwayat pemeriksaan</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">Detail Pemeriksaan</h1>
                <p class="mt-1 text-sm leading-6 text-slate-500">Catatan dokter, obat, dan rincian biaya kunjungan Anda.</p>
            </div>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="bg-gradient-to-br from-blue-50 via-white to-white p-5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-600">{{ $daftarPoli->jadwalPeriksa?->dokter?->poli?->nama_poli ?? 'Poli' }}</p>
                        <h2 class="mt-1 text-xl font-extrabold text-slate-800">{{ $daftarPoli->jadwalPeriksa?->dokter?->nama ?? 'Dokter' }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $daftarPoli->tanggal_periksa?->locale('id')->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/10"><i class="fas fa-circle-check"></i> Pemeriksaan selesai</span>
                </div>
                <div class="mt-5 flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700"><i class="fas fa-ticket text-blue-500"></i> Antrean #{{ str_pad((string) $daftarPoli->no_antrian, 3, '0', STR_PAD_LEFT) }}</span>
                    <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700"><i class="fas fa-clock text-blue-500"></i> {{ substr($daftarPoli->jadwalPeriksa?->jam_mulai ?? '', 0, 5) }}–{{ substr($daftarPoli->jadwalPeriksa?->jam_selesai ?? '', 0, 5) }}</span>
                </div>
            </div>

            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                <div class="sm:col-span-2">
                    <h3 class="text-sm font-bold text-slate-800">Keluhan pasien</h3>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $daftarPoli->keluhan ?: 'Tidak ada catatan keluhan.' }}</p>
                </div>
                <div class="sm:col-span-2 rounded-2xl border border-blue-100 bg-blue-50/60 p-5">
                    <div class="flex items-center gap-2"><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-blue-600"><i class="fas fa-notes-medical"></i></span><h3 class="text-sm font-extrabold text-blue-900">Catatan dokter</h3></div>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $hasil->catatan ?: 'Tidak ada catatan dokter.' }}</p>
                    <p class="mt-3 text-xs text-slate-500">Diperiksa pada {{ $hasil->tgl_periksa?->locale('id')->translatedFormat('d F Y, H:i') ?? $hasil->tgl_periksa }}</p>
                </div>
            </div>

            <div class="border-t border-slate-100 px-5 py-5 sm:px-6">
                <div class="flex items-center justify-between gap-3"><div><h3 class="font-extrabold text-slate-800">Obat yang diberikan</h3><p class="mt-1 text-xs text-slate-500">Rincian obat yang tercatat pada pemeriksaan ini.</p></div><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">{{ $hasil->detailPeriksas->count() }} item</span></div>
                @if($hasil->detailPeriksas->isNotEmpty())
                    <div class="mt-3 divide-y divide-slate-100 rounded-xl border border-slate-200">
                        @foreach($hasil->detailPeriksas as $detail)
                            <div class="flex items-center justify-between gap-4 px-4 py-3.5 text-sm">
                                <div class="flex min-w-0 items-center gap-3"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i class="fas fa-capsules"></i></span><div class="min-w-0"><p class="font-bold text-slate-700">{{ $detail->obat?->nama_obat ?? 'Obat dihapus' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $detail->obat?->kemasan ?? '—' }}</p></div></div>
                                <span class="shrink-0 font-semibold text-slate-700">Rp {{ number_format($detail->harga ?? $detail->obat?->harga ?? 0, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-2 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-500">Tidak ada obat yang diresepkan.</p>
                @endif
            </div>

            <div class="mx-5 mb-5 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:mx-6 sm:mb-6 sm:p-5">
                <h3 class="mb-4 text-sm font-extrabold text-slate-800">Ringkasan biaya</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between gap-4 text-slate-600"><span>Biaya pemeriksaan</span><span class="font-medium text-slate-800">Rp {{ number_format($hasil->biaya_periksa, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between gap-4 text-slate-600"><span>Total obat</span><span class="font-medium text-slate-800">Rp {{ number_format($totalObat, 0, ',', '.') }}</span></div>
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl bg-blue-700 px-4 py-3.5 text-base font-extrabold text-white"><span>Total biaya</span><span>Rp {{ number_format($totalBiaya, 0, ',', '.') }}</span></div>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
