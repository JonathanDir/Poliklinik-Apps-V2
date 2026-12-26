<x-layouts.app title="Pendaftaran Pemeriksaan">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="mb-2 text-xs font-bold uppercase tracking-[.18em] text-blue-700">Layanan mahasiswa</p><h1 class="text-3xl font-extrabold tracking-tight text-slate-800">Pendaftaran Pemeriksaan</h1><p class="mt-2 text-sm leading-6 text-slate-500">Pilih jadwal praktik dokter, ajukan pemeriksaan, dan pantau nomor antrean Anda.</p></div>
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm"><p class="text-xs text-slate-500">Akun mahasiswa</p><p class="mt-1 font-bold text-slate-800">{{ $pasien->nama }}</p><p class="mt-1 text-xs text-slate-500">NIK {{ $pasien->no_ktp ? 'terdaftar' : 'perlu diverifikasi' }}</p></div>
    </div>

    <section class="mb-6 grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-800 to-blue-950 p-5 text-white shadow-sm md:col-span-1"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15"><i class="fas fa-id-card" aria-hidden="true"></i></span><h2 class="mt-4 font-bold">Verifikasi NIK</h2><p class="mt-1 text-sm leading-6 text-blue-100">NIK dicocokkan dengan data identitas pada akun Anda sebelum pendaftaran diproses.</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:col-span-2"><div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i class="fas fa-user-doctor"></i></span><div><h2 class="font-bold text-slate-800">Jadwal praktik tersedia</h2><p class="text-sm text-slate-500">Jadwal ditampilkan untuk 21 hari ke depan. Kapasitas 20 pasien per sesi.</p></div></div>
            @if(count($slots))<div class="mt-4 grid gap-2 sm:grid-cols-2">@foreach(array_slice($slots, 0, 4) as $slot)<div class="rounded-xl border border-slate-100 bg-slate-50 px-3.5 py-3"><p class="text-xs font-bold text-blue-800">{{ $slot['tanggal'] }}</p><p class="mt-1 text-sm font-semibold leading-5 text-slate-800">{{ $slot['jadwal']->dokter->nama }}</p><p class="mt-1 text-xs text-slate-500">{{ $slot['jadwal']->dokter->poli->nama_poli ?? 'Poliklinik belum ditentukan' }} <span class="px-1 text-slate-300">·</span> {{ substr($slot['jadwal']->jam_mulai, 0, 5) }}–{{ substr($slot['jadwal']->jam_selesai, 0, 5) }}</p><p class="mt-1 text-xs font-semibold text-emerald-700">{{ $slot['sisa'] }} kuota tersedia</p></div>@endforeach</div>@else<p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">Belum ada jadwal praktik tersedia. Silakan periksa kembali nanti.</p>@endif
        </div>
    </section>

    <section id="form-pendaftaran" class="mb-7 scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4 sm:px-6"><h2 class="font-bold text-slate-800">Ajukan Pendaftaran</h2><p class="mt-1 text-sm text-slate-500">Pilih sesi praktik, verifikasi NIK, lalu sampaikan keluhan utama Anda.</p></div>
        <form action="{{ route('pendaftaran.store') }}" method="POST" class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
            @csrf
            <div><label for="nik" class="mb-2 block text-sm font-bold text-slate-700">NIK <span class="text-rose-500">*</span></label><input id="nik" name="nik" value="{{ old('nik', $pasien->no_ktp) }}" type="text" required minlength="16" maxlength="16" inputmode="numeric" autocomplete="off" placeholder="Masukkan 16 digit NIK" class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-50 @error('nik') border-rose-400 @else border-slate-200 @enderror">@if(!$pasien->no_ktp)<p class="mt-1 text-xs text-slate-500">NIK akan disimpan pada akun setelah berhasil diverifikasi.</p>@endif @error('nik')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
            <div><label for="slot" class="mb-2 block text-sm font-bold text-slate-700">Dokter dan jadwal praktik <span class="text-rose-500">*</span></label><select id="slot" name="slot" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-50"><option value="">Pilih tanggal, dokter, dan jam praktik</option>@foreach(collect($slots)->groupBy('tanggal') as $tanggal => $jadwalHari)<optgroup label="{{ $tanggal }}">@foreach($jadwalHari as $slot)<option value="{{ $slot['value'] }}" @selected(old('slot') === $slot['value'])>{{ $slot['jadwal']->dokter->poli->nama_poli ?? 'Poliklinik' }} · {{ $slot['jadwal']->dokter->nama }} · {{ substr($slot['jadwal']->jam_mulai, 0, 5) }}–{{ substr($slot['jadwal']->jam_selesai, 0, 5) }} · {{ $slot['sisa'] }} kuota</option>@endforeach</optgroup>@endforeach</select>@error('slot')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror<p class="mt-1 text-xs text-slate-500">Pilihan dikelompokkan berdasarkan tanggal dan hanya menampilkan jadwal dengan kuota tersedia.</p></div>
            <div class="sm:col-span-2"><label for="keluhan" class="mb-2 block text-sm font-bold text-slate-700">Keluhan utama <span class="text-rose-500">*</span></label><textarea id="keluhan" name="keluhan" rows="3" maxlength="2000" required placeholder="Tuliskan keluhan yang ingin dikonsultasikan..." class="w-full resize-y rounded-xl border px-4 py-3 text-sm leading-6 outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-50 @error('keluhan') border-rose-400 @else border-slate-200 @enderror">{{ old('keluhan') }}</textarea>@error('keluhan')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
            <div class="flex flex-col gap-3 border-t border-slate-100 pt-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between"><p class="text-xs leading-5 text-slate-500"><i class="fas fa-circle-info mr-1 text-blue-600" aria-hidden="true"></i> Datang sesuai jadwal praktik dan siapkan Kartu Tanda Penduduk (KTP).</p><button type="submit" @disabled(!count($slots)) class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-50"><i class="fas fa-calendar-check" aria-hidden="true"></i> Kirim Pendaftaran</button></div>
        </form>
    </section>

    <section id="riwayat-pemeriksaan" class="scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-blue-700">Layanan Anda</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-800">Riwayat Pemeriksaan</h2>
                <p class="mt-1 text-sm text-slate-500">Pantau jadwal, nomor antrean, status, dan hasil pemeriksaan.</p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600"><i class="fas fa-clipboard-list text-blue-500"></i>{{ $riwayat->count() }} pendaftaran</span>
        </div>
        <div class="space-y-3 bg-slate-50/60 p-4 sm:p-5">
            @forelse($riwayat as $item)
                @php
                    $tanggalKunjungan = $item->tanggal_periksa ?? $item->periksas->first()?->tgl_periksa ?? $item->created_at;
                    $sudahDiperiksa = $item->periksas->isNotEmpty();
                    $statusLabel = $sudahDiperiksa ? 'Selesai' : ($item->status === 'diterima' ? 'Diterima dokter' : ucfirst($item->status));
                    $statusClass = $sudahDiperiksa || $item->status === 'diterima'
                        ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/10'
                        : ($item->status === 'batal'
                            ? 'bg-slate-100 text-slate-600 ring-slate-500/10'
                            : ($item->status === 'diperiksa'
                                ? 'bg-blue-50 text-blue-700 ring-blue-600/10'
                                : 'bg-amber-50 text-amber-700 ring-amber-600/10'));
                @endphp
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-blue-200 sm:p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex min-w-0 gap-3 sm:gap-4">
                            <div class="flex h-[68px] w-[68px] shrink-0 flex-col items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-blue-500">Antrean</span>
                                <span class="mt-0.5 text-lg font-extrabold">#{{ str_pad((string) $item->no_antrian, 3, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-extrabold text-slate-800">{{ $item->jadwalPeriksa?->dokter?->poli?->nama_poli ?? 'Poliklinik' }}</h3>
                                    <span class="rounded-full px-2.5 py-1 text-[11px] font-bold ring-1 ring-inset {{ $statusClass }}">{{ $statusLabel }}</span>
                                </div>
                                <p class="mt-1 text-sm font-medium text-slate-600">{{ $item->jadwalPeriksa?->dokter?->nama ?? 'Dokter belum ditentukan' }}</p>
                                <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500">
                                    <span class="inline-flex items-center gap-1.5"><i class="fas fa-calendar-day text-blue-400"></i>{{ \Carbon\Carbon::parse($tanggalKunjungan)->locale('id')->translatedFormat('l, d F Y') }}</span>
                                    <span class="inline-flex items-center gap-1.5"><i class="fas fa-clock text-blue-400"></i>{{ substr($item->jadwalPeriksa?->jam_mulai ?? '', 0, 5) }}–{{ substr($item->jadwalPeriksa?->jam_selesai ?? '', 0, 5) }}</span>
                                </div>
                                <div class="mt-4 rounded-xl bg-slate-50 px-3.5 py-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Keluhan</p>
                                    <p class="mt-1 text-sm leading-5 text-slate-700">{{ $item->keluhan }}</p>
                                </div>
                                @if($sudahDiperiksa)
                                    <a href="{{ route('pendaftaran.detail', $item) }}" class="mt-3 inline-flex min-h-10 items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100">
                                        <i class="fas fa-file-medical"></i> Lihat detail pemeriksaan <i class="fas fa-arrow-right text-xs"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        @if($item->status === 'menunggu' && $item->tanggal_periksa?->isFuture())
                            <form action="{{ route('pendaftaran.destroy', $item) }}" method="POST" onsubmit="return confirm('Batalkan pendaftaran ini?')" class="sm:pl-3">
                                @csrf @method('DELETE')
                                <button class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-rose-200 px-3.5 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-50 focus:outline-none focus:ring-4 focus:ring-rose-100"><i class="fas fa-xmark"></i> Batalkan</button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-500"><i class="fas fa-calendar-check text-xl"></i></span>
                    <p class="mt-4 font-bold text-slate-800">Belum ada pendaftaran</p>
                    <p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-500">Pilih jadwal dokter yang tersedia di atas untuk mengambil nomor antrean.</p>
                </div>
            @endforelse
        </div>
    </section>
</x-layouts.app>
