<x-layouts.guest title="Lupa Password">
    <div class="card w-full max-w-[420px] rounded-2xl border border-white/70 bg-white/95 shadow-2xl backdrop-blur">
        <div class="card-body p-8 sm:p-10">
            <div class="mb-7 text-center">
                <img src="{{ asset('images/logo-bengkot.png') }}" alt="Logo Poliklinik UDINUS" class="mx-auto mb-4 h-14 w-14 rounded-2xl object-cover">
                <h1 class="text-2xl font-extrabold tracking-tight text-[#153a70]">Lupa Password?</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.</p>
            </div>

            @if (session('status'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-5 text-emerald-800" role="status">{{ session('status') }}</div>
            @endif
            @if (session('warning'))
                <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-5 text-amber-900" role="alert">{{ session('warning') }}</div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="form-control mb-6">
                    <label for="email" class="label pb-1"><span class="text-sm font-semibold text-slate-700">Email</span></label>
                    <label class="input input-bordered flex w-full items-center gap-3 rounded-xl border-slate-200 bg-slate-50">
                        <i class="fas fa-envelope text-sm text-slate-400" aria-hidden="true"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" class="grow bg-transparent text-sm text-slate-800" required autofocus>
                    </label>
                    @error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-primary-gradient">
                    <i class="fas fa-paper-plane" aria-hidden="true"></i> Kirim Tautan Reset
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500"><a href="{{ route('login') }}" class="font-bold text-blue-800 hover:text-blue-950">Kembali ke Login</a></p>
        </div>
    </div>
</x-layouts.guest>
