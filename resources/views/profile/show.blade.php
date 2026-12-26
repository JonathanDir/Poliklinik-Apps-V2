<x-layouts.app title="Profil Saya">
    <div class="mx-auto max-w-4xl">
        <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Akun Anda</p>
            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-800">Profil</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Periksa informasi akun dan perbarui kata sandi Anda.</p>
        </div>

        <div class="grid gap-5 lg:grid-cols-[.9fr_1.1fr]">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-xl font-extrabold text-blue-700">{{ strtoupper(substr($user->nama ?? 'U', 0, 1)) }}</span>
                    <div class="min-w-0"><h2 class="truncate font-extrabold text-slate-800">{{ $user->nama }}</h2><p class="mt-1 truncate text-sm text-slate-500">{{ $user->email }}</p></div>
                </div>
                <dl class="mt-5 space-y-4">
                    <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Role</dt><dd class="mt-1 inline-flex rounded-full bg-blue-50 px-3 py-1 text-sm font-bold capitalize text-blue-700">{{ $user->role }}</dd></div>
                    @if($user->role === 'pasien')
                        <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-400">NIM</dt><dd class="mt-1 text-sm font-semibold text-slate-700">{{ $user->nim ?: 'Belum diisi' }}</dd></div>
                        <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor rekam medis</dt><dd class="mt-1 text-sm font-semibold text-slate-700">{{ $user->no_rm ?: 'Belum tersedia' }}</dd></div>
                    @elseif($user->role === 'dokter')
                        <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Poli</dt><dd class="mt-1 text-sm font-semibold text-slate-700">{{ $user->poli?->nama_poli ?? 'Belum ditentukan' }}</dd></div>
                    @endif
                    <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor telepon</dt><dd class="mt-1 text-sm font-semibold text-slate-700">{{ $user->no_hp ?: 'Belum diisi' }}</dd></div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5 flex items-start gap-3 border-b border-slate-100 pb-5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i class="fas fa-lock"></i></span>
                    <div><h2 class="font-extrabold text-slate-800">Ubah kata sandi</h2><p class="mt-1 text-sm leading-5 text-slate-500">Gunakan kata sandi baru yang berbeda dari kata sandi saat ini.</p></div>
                </div>
                <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label for="current_password" class="mb-2 block text-sm font-bold text-slate-700">Kata sandi saat ini <span class="text-rose-500">*</span></label>
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-50 @error('current_password') border-rose-400 @else border-slate-200 @enderror">
                        @error('current_password')<p class="mt-1.5 flex items-start gap-1.5 text-xs font-medium text-rose-600"><i class="fas fa-circle-exclamation mt-0.5"></i><span>{{ $message }}</span></p>@enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-bold text-slate-700">Kata sandi baru <span class="text-rose-500">*</span></label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-50 @error('password') border-rose-400 @else border-slate-200 @enderror">
                        @error('password')<p class="mt-1.5 flex items-start gap-1.5 text-xs font-medium text-rose-600"><i class="fas fa-circle-exclamation mt-0.5"></i><span>{{ $message }}</span></p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-bold text-slate-700">Konfirmasi kata sandi baru <span class="text-rose-500">*</span></label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-50 @error('password_confirmation') border-rose-400 @else border-slate-200 @enderror">
                        @error('password_confirmation')<p class="mt-1.5 flex items-start gap-1.5 text-xs font-medium text-rose-600"><i class="fas fa-circle-exclamation mt-0.5"></i><span>{{ $message }}</span></p>@enderror
                    </div>
                    <div class="border-t border-slate-100 pt-4"><button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary/90 focus:outline-none focus:ring-4 focus:ring-blue-100 sm:w-auto"><i class="fas fa-key"></i> Simpan kata sandi baru</button></div>
                </form>
            </section>
        </div>
    </div>
</x-layouts.app>
