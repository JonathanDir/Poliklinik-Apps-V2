<x-layouts.guest title="Atur Ulang Password">
    <div class="card w-full max-w-[420px] rounded-2xl border border-white/70 bg-white/95 shadow-2xl backdrop-blur">
        <div class="card-body p-8 sm:p-10">
            <div class="mb-7 text-center">
                <img src="{{ asset('images/logo-bengkot.png') }}" alt="Logo Poliklinik UDINUS" class="mx-auto mb-4 h-14 w-14 rounded-2xl object-cover">
                <h1 class="text-2xl font-extrabold tracking-tight text-[#153a70]">Buat Password Baru</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan password baru untuk masuk kembali ke akun Anda.</p>
            </div>

            <form action="{{ route('password.store') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-control mb-4">
                    <label for="email" class="label pb-1"><span class="text-sm font-semibold text-slate-700">Email</span></label>
                    <label class="input input-bordered flex w-full items-center gap-3 rounded-xl border-slate-200 bg-slate-50">
                        <i class="fas fa-envelope text-sm text-slate-400" aria-hidden="true"></i>
                        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" class="grow bg-transparent text-sm text-slate-800" required autofocus>
                    </label>
                    @error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="form-control mb-4">
                    <label for="password" class="label pb-1"><span class="text-sm font-semibold text-slate-700">Password Baru</span></label>
                    <label class="input input-bordered flex w-full items-center gap-3 rounded-xl border-slate-200 bg-slate-50">
                        <i class="fas fa-lock text-sm text-slate-400" aria-hidden="true"></i>
                        <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Masukkan password baru" class="grow bg-transparent text-sm text-slate-800" required>
                    </label>
                    @error('password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="form-control mb-6">
                    <label for="password_confirmation" class="label pb-1"><span class="text-sm font-semibold text-slate-700">Konfirmasi Password Baru</span></label>
                    <label class="input input-bordered flex w-full items-center gap-3 rounded-xl border-slate-200 bg-slate-50">
                        <i class="fas fa-lock text-sm text-slate-400" aria-hidden="true"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password baru" class="grow bg-transparent text-sm text-slate-800" required>
                    </label>
                </div>

                <button type="submit" class="btn-primary-gradient"><i class="fas fa-key" aria-hidden="true"></i> Simpan Password Baru</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500"><a href="{{ route('login') }}" class="font-bold text-blue-800 hover:text-blue-950">Kembali ke Login</a></p>
        </div>
    </div>
</x-layouts.guest>
