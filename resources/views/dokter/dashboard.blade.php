<x-layouts.app title="Dashboard Dokter">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.16em] text-blue-700">Ringkasan praktik</p>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-800">Dashboard Dokter</h1>
            <p class="mt-2 text-sm text-slate-500">Selamat datang, {{ auth()->user()->nama }}. Berikut ringkasan layanan praktik Anda.</p>
        </div>
        <p class="w-fit rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600">
            <i class="fa-regular fa-calendar mr-2 text-blue-700" aria-hidden="true"></i>
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Ringkasan antrean hari ini">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div><p class="text-sm font-medium text-slate-500">Jadwal pasien hari ini</p><p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $todayCount }}</p></div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-lg text-blue-700"><i class="fas fa-calendar-day" aria-hidden="true"></i></span>
            </div>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div><p class="text-sm font-medium text-slate-500">Menunggu konfirmasi</p><p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $waitingCount }}</p></div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-lg text-amber-700"><i class="fas fa-user-clock" aria-hidden="true"></i></span>
            </div>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
            <div class="flex items-center justify-between gap-3">
                <div><p class="text-sm font-medium text-slate-500">Pemeriksaan selesai hari ini</p><p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $completedCount }}</p></div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-lg text-emerald-700"><i class="fas fa-circle-check" aria-hidden="true"></i></span>
            </div>
        </article>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.35fr_.85fr]">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div><h2 class="font-bold text-slate-800">Antrean hari ini</h2><p class="mt-1 text-sm text-slate-500">Pendaftaran pasien berdasarkan jadwal praktik Anda.</p></div>
                <a href="{{ route('dokter.antrian') }}" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2 text-sm font-bold text-white transition hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">
                    Buka antrean
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($todayAppointments as $item)
                    <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-sm font-extrabold text-blue-800">#{{ str_pad((string) $item->no_antrian, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="min-w-0"><p class="truncate font-semibold text-slate-800">{{ $item->pasien->nama }}</p><p class="mt-1 text-xs text-slate-500">{{ substr($item->jadwalPeriksa->jam_mulai, 0, 5) }}–{{ substr($item->jadwalPeriksa->jam_selesai, 0, 5) }} · {{ $item->pasien->nim ?? 'Mahasiswa' }}</p></div>
                        </div>
                        @php
                            $statusClass = match ($item->status) {
                                'selesai' => 'bg-emerald-50 text-emerald-700',
                                'diterima', 'diperiksa' => 'bg-blue-50 text-blue-700',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <span class="w-fit rounded-full px-3 py-1 text-xs font-bold {{ $statusClass }}">{{ ucfirst($item->status) }}</span>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400"><i class="fas fa-calendar-xmark" aria-hidden="true"></i></span>
                        <p class="mt-3 font-semibold text-slate-700">Belum ada pendaftaran hari ini</p>
                        <p class="mt-1 text-sm text-slate-500">Antrean pasien akan muncul di sini sesuai jadwal praktik.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div><h2 class="font-bold text-slate-800">Jadwal praktik</h2><p class="mt-1 text-sm text-slate-500">Hari dan jam layanan Anda.</p></div>
                <a href="{{ route('jadwal-periksa.index') }}" class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700" aria-label="Kelola jadwal praktik"><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($jadwals as $jadwal)
                    <div class="flex items-center justify-between gap-3 px-5 py-4">
                        <div><p class="font-semibold text-slate-800">{{ $jadwal->hari }}</p><p class="mt-1 text-xs text-slate-500">Jam praktik</p></div>
                        <span class="rounded-lg bg-slate-50 px-3 py-2 text-sm font-semibold text-slate-700">{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Jadwal praktik belum tersedia.</div>
                @endforelse
            </div>
            <div class="border-t border-slate-100 p-4">
                <a href="{{ route('jadwal-periksa.index') }}" class="flex min-h-10 items-center justify-center gap-2 rounded-xl border border-blue-200 px-4 py-2 text-sm font-bold text-blue-800 transition hover:bg-blue-50">
                    Kelola jadwal
                </a>
            </div>
        </section>
    </div>
</x-layouts.app>
