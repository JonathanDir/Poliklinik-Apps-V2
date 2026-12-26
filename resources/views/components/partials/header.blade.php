<header class="flex items-center gap-4 border-b border-slate-200 bg-white px-6 shadow-sm sticky top-0 z-30">
    <button type="button" onclick="toggleSidebar()" aria-label="Buka menu navigasi"
        aria-controls="appSidebar" aria-expanded="false" id="sidebarToggle"
        class="btn btn-square btn-ghost lg:hidden">
        <i class="fas fa-bars text-lg" aria-hidden="true"></i>
    </button>

    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2 text-sm">
            <span class="hidden text-slate-400 sm:inline">Poliklinik UDINUS</span>
            <i class="fas fa-chevron-right hidden text-[10px] text-slate-300 sm:inline" aria-hidden="true"></i>
            <span class="truncate font-bold text-slate-800">{{ $title ?? 'Dashboard' }}</span>
        </div>
    </div>

    <button type="button" onclick="toggleFullscreen()" aria-label="Aktifkan layar penuh"
        class="btn btn-square btn-ghost hidden sm:inline-flex">
        <i id="fsIcon" class="fas fa-expand" aria-hidden="true"></i>
    </button>

    @php
        $headerRole = match (auth()->user()?->role) {
            'admin' => 'Administrator',
            'dokter' => 'Dokter',
            'pasien' => 'Mahasiswa',
            default => 'Pengguna',
        };
    @endphp
    <a href="{{ route('profile.show') }}" class="flex min-w-0 items-center gap-2.5 rounded-xl px-2 py-1.5 transition hover:bg-slate-50" aria-label="Buka profil {{ $headerRole }}">
        <div class="hidden min-w-0 text-right sm:block">
            <div class="max-w-44 truncate text-sm font-bold leading-tight text-slate-800">{{ auth()->user()->nama ?? 'Pengguna' }}</div>
            <div class="mt-1 text-[11px] leading-tight text-slate-500">{{ $headerRole }}</div>
        </div>
        <div class="avatar">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-primary-content">
                <i class="fas fa-user text-sm" aria-hidden="true"></i>
            </div>
        </div>
    </a>
</header>
