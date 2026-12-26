<x-layouts.guest title="Masuk">

    <div class="card bg-base-100 shadow-2xl rounded-2xl w-full max-w-[420px]">
        <div class="card-body my-2 p-[40px]">

            {{-- Logo & Title --}}
            <div class="text-center mb-8">
                <img src="{{ asset('images/logo-bengkot.png') }}" alt="Logo Poliklinik UDINUS"
                    class="mx-auto mb-[14px] block h-[60px] w-[60px] rounded-[16px] object-cover">

                <h1 class="text-[1.5rem] font-extrabold text-[#0b3d7d] m-0 mb-[6px]">
                    Poliklinik UDINUS
                </h1>

                <p class="text-[0.83rem] text-slate-400 m-0">
                    Klinik Pratama · Masuk ke akun Anda
                </p>
            </div>


            <form action="{{ route('login') }}" method="POST">
                @csrf


                {{-- Email --}}
                <div class="form-control mb-4">

                    <label for="email" class="label pb-1">
                        <span class="text-[0.82rem] font-semibold text-gray-700">
                            Email
                        </span>
                    </label>

                    <label class="input input-bordered flex items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-envelope text-slate-400 text-[0.82rem]"></i>

                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email..." autocomplete="username"
                            class="grow bg-transparent text-slate-800 text-[0.88rem]" required>
                    </label>
                    @error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror

                </div>


                {{-- Password --}}
                <div class="form-control mb-6">

                    <label for="password_login" class="label pb-1">
                        <span class="text-[0.82rem] font-semibold text-gray-700">
                            Password
                        </span>
                    </label>

                    <label class="input input-bordered flex items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-lock text-slate-400 text-[0.82rem]"></i>

                        <input type="password" name="password" id="password_login" placeholder="Masukkan password..."
                            class="grow bg-transparent text-slate-800 text-[0.88rem]" autocomplete="current-password" required>

                        <i class="fas fa-eye text-slate-400 text-[0.82rem] cursor-pointer" id="toggle_login"
                            onclick="togglePassword('password_login', 'toggle_login')"></i>

                    </label>
                    @error('password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror

                </div>

                <div class="mb-5 -mt-3 text-right">
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-blue-800 hover:text-blue-950">Lupa password?</a>
                </div>


                {{-- Submit Button --}}
                <button type="submit" class="btn-primary-gradient">
                    <i class="fas fa-right-to-bracket"></i>
                    Masuk
                </button>

            </form>


            {{-- Register --}}
            <p class="text-center mt-5 text-[0.83rem] text-slate-400">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#1269b3] font-bold no-underline">
                    Daftar
                </a>
            </p>

        </div>
    </div>


    @push('scripts')
    <script>
        function togglePassword(inputId, iconId) {

            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
            else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }

        }

    </script>
    @endpush

</x-layouts.guest>
