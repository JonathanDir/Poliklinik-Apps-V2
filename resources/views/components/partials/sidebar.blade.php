@php
    $roleLabel = match (auth()->user()?->role) {
        'admin' => 'Administrator',
        'dokter' => 'Dokter',
        'pasien' => 'Mahasiswa',
        default => 'Pengguna',
    };
    $baseLink = 'flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition-all duration-200';
    $inactive = 'text-slate-200 hover:bg-white/10 hover:text-white';
    $active = 'bg-gradient-to-r from-white/20 to-white/5 text-white font-semibold border border-blue-200/30';
@endphp

<aside class="flex min-h-screen w-full flex-col bg-transparent text-slate-200" aria-label="Navigasi utama">
    <div class="border-b border-white/10 px-5 py-5">
        <a href="{{ auth()->user()?->role === 'admin' ? route('admin.dashboard') : (auth()->user()?->role === 'dokter' ? route('dokter.dashboard') : route('pasien.dashboard')) }}"
            class="flex items-center gap-3 rounded-xl focus-visible:outline-white">
            <img src="{{ asset('images/logo-bengkot.png') }}" class="h-11 w-11 rounded-xl object-cover" alt="Logo Poliklinik UDINUS">
            <span class="min-w-0">
                <span class="block text-[15px] font-extrabold leading-tight tracking-wide text-white">Poliklinik UDINUS</span>
                <span class="mt-1 block text-[11px] font-bold tracking-[.12em] text-blue-200">Klinik Pratama</span>
            </span>
        </a>
        <div class="mt-4">
            <span class="inline-flex items-center gap-2 rounded-full border border-blue-200/20 bg-white/[0.08] px-3 py-1.5 text-xs font-semibold text-white">
                <i class="fas {{ auth()->user()?->role === 'admin' ? 'fa-shield-halved' : (auth()->user()?->role === 'dokter' ? 'fa-user-doctor' : 'fa-user-graduate') }} text-blue-200" aria-hidden="true"></i>
                Masuk sebagai {{ $roleLabel }}
            </span>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-5" aria-label="Menu role">
        @if(auth()->user()?->role === 'admin')
            <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[.16em] text-blue-200">Administrasi</p>
            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="{{ $baseLink }} {{ request()->routeIs('admin.dashboard') ? $active : $inactive }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <i class="fas fa-gauge-high w-4 text-center" aria-hidden="true"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('obat.index') }}" class="{{ $baseLink }} {{ request()->routeIs('obat.*') ? $active : $inactive }}" @if(request()->routeIs('obat.*')) aria-current="page" @endif>
                    <i class="fas fa-pills w-4 text-center" aria-hidden="true"></i><span>Manajemen Obat</span>
                </a>
                <a href="{{ route('poli.index') }}" class="{{ $baseLink }} {{ request()->routeIs('poli.*') ? $active : $inactive }}" @if(request()->routeIs('poli.*')) aria-current="page" @endif>
                    <i class="fas fa-hospital w-4 text-center" aria-hidden="true"></i><span>Poliklinik</span>
                </a>
                <a href="{{ route('dokter.index') }}" class="{{ $baseLink }} {{ request()->routeIs('dokter.index', 'dokter.create', 'dokter.edit', 'dokter.store', 'dokter.update', 'dokter.destroy') ? $active : $inactive }}" @if(request()->routeIs('dokter.index', 'dokter.create', 'dokter.edit', 'dokter.store', 'dokter.update', 'dokter.destroy')) aria-current="page" @endif>
                    <i class="fas fa-user-doctor w-4 text-center" aria-hidden="true"></i><span>Data Dokter</span>
                </a>
                <a href="{{ route('admin.pasien.index') }}" class="{{ $baseLink }} {{ request()->routeIs('admin.pasien.*') ? $active : $inactive }}" @if(request()->routeIs('admin.pasien.*')) aria-current="page" @endif>
                    <i class="fas fa-hospital-user w-4 text-center" aria-hidden="true"></i><span>Data Pasien</span>
                </a>
            </div>
        @endif

        @if(auth()->user()?->role === 'pasien')
            <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[.16em] text-blue-200">Layanan mahasiswa</p>
            <div class="space-y-1">
                <a href="{{ route('pasien.dashboard') }}" class="{{ $baseLink }} {{ request()->routeIs('pasien.dashboard') ? $active : $inactive }}" @if(request()->routeIs('pasien.dashboard')) aria-current="page" @endif>
                    <i class="fas fa-house-medical w-4 text-center" aria-hidden="true"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('pendaftaran.index') }}#form-pendaftaran" class="{{ $baseLink }} {{ request()->routeIs('pendaftaran.*') ? $active : $inactive }}" @if(request()->routeIs('pendaftaran.*')) aria-current="page" @endif>
                    <i class="fas fa-calendar-plus w-4 text-center" aria-hidden="true"></i><span>Pendaftaran &amp; Riwayat Pemeriksaan</span>
                </a>
            </div>
        @endif

        @if(auth()->user()?->role === 'dokter')
            <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[.16em] text-blue-200">Layanan dokter</p>
            <div class="space-y-1">
                <a href="{{ route('dokter.dashboard') }}" class="{{ $baseLink }} {{ request()->routeIs('dokter.dashboard') ? $active : $inactive }}" @if(request()->routeIs('dokter.dashboard')) aria-current="page" @endif>
                    <i class="fas fa-house-medical w-4 text-center" aria-hidden="true"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('jadwal-periksa.index') }}" class="{{ $baseLink }} {{ request()->routeIs('jadwal-periksa.*') ? $active : $inactive }}" @if(request()->routeIs('jadwal-periksa.*')) aria-current="page" @endif>
                    <i class="fas fa-calendar-check w-4 text-center" aria-hidden="true"></i><span>Jadwal Periksa</span>
                </a>
                <a href="{{ route('dokter.antrian') }}" class="{{ $baseLink }} {{ request()->routeIs('dokter.antrian*') ? $active : $inactive }}" @if(request()->routeIs('dokter.antrian*')) aria-current="page" @endif>
                    <i class="fas fa-clipboard-list w-4 text-center" aria-hidden="true"></i><span>Antrean Pasien</span>
                </a>
            </div>
        @endif

        <div class="mt-6 border-t border-white/10 pt-5">
            <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[.16em] text-blue-200">Akun</p>
            <a href="{{ route('profile.show') }}" class="{{ $baseLink }} {{ request()->routeIs('profile.*') ? $active : $inactive }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>
                <i class="fas fa-user-gear w-4 text-center" aria-hidden="true"></i><span>Profile</span>
            </a>
        </div>
    </nav>

    <div class="border-t border-white/10 p-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold text-white transition">
                <i class="fas fa-right-from-bracket" aria-hidden="true"></i>LOG OUT
            </button>
        </form>
    </div>
</aside>
