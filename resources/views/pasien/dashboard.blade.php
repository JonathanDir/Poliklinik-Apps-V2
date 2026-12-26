<x-layouts.app title="Dashboard Mahasiswa">
    <div class="mb-7">
        <p class="mb-2 text-xs font-bold uppercase tracking-[.16em] text-blue-700">Layanan Poliklinik UDINUS</p>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-800">Selamat datang, {{ auth()->user()->nama }}</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Akses pendaftaran pemeriksaan dan pantau riwayat layanan kesehatan Anda dari halaman ini.</p>
    </div>

    <section class="grid gap-4 md:grid-cols-2" aria-label="Pintasan layanan pasien">
        <a href="{{ route('pendaftaran.index') }}#form-pendaftaran" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-blue-100 sm:p-6">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-blue-800"><i class="fas fa-calendar-plus text-lg" aria-hidden="true"></i></span>
            <h2 class="mt-4 text-lg font-bold text-slate-800">Pendaftaran Pemeriksaan</h2>
            <p class="mt-1 text-sm leading-6 text-slate-500">Pilih jadwal dokter, verifikasi NIK, dan sampaikan keluhan untuk mengajukan pemeriksaan.</p>
            <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-blue-800">Buat pendaftaran <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-1" aria-hidden="true"></i></span>
        </a>

        <a href="{{ route('pendaftaran.index') }}#riwayat-pemeriksaan" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-blue-100 sm:p-6">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-blue-700"><i class="fas fa-clipboard-list text-lg" aria-hidden="true"></i></span>
            <h2 class="mt-4 text-lg font-bold text-slate-800">Riwayat Pemeriksaan</h2>
            <p class="mt-1 text-sm leading-6 text-slate-500">Lihat jadwal, nomor antrean, status, dan detail hasil pemeriksaan Anda.</p>
            <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-blue-700">Buka riwayat <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-1" aria-hidden="true"></i></span>
        </a>
    </section>

    <aside class="mt-6 flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50/80 p-4 text-sm leading-6 text-blue-950">
        <i class="fas fa-circle-info mt-1 text-blue-700" aria-hidden="true"></i>
        <p>Datang sesuai jadwal praktik dan siapkan Kartu Tanda Penduduk (KTP) untuk verifikasi identitas.</p>
    </aside>
</x-layouts.app>
