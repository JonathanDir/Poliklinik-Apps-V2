<x-layouts.guest title="Daftar Pasien">

    <div class="card bg-base-100 shadow-2xl rounded-2xl w-full max-w-[480px]">
        <div class="card-body p-[40px]">

            {{-- Logo & Title --}}
            <div class="text-center mb-7">
                <img src="{{ asset('images/logo-bengkot.png') }}" alt="Logo Poliklinik UDINUS"
                     class="mx-auto mb-[14px] block h-[60px] w-[60px] rounded-[16px] object-cover">
                <h1 class="text-[1.5rem] font-extrabold text-[#0b3d7d] m-0 mb-[6px]">Poliklinik UDINUS</h1>
                <p class="text-[0.83rem] text-slate-400 m-0">Klinik Pratama · Buat akun baru</p>
            </div>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-control mb-4">
                    <label for="nim" class="label pb-1"><span class="text-[0.82rem] font-semibold text-gray-700">NIM Mahasiswa</span></label>
                    <label class="input input-bordered flex items-center gap-3 w-full rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-graduation-cap text-slate-400 text-[0.82rem]"></i>
                        <input type="text" id="nim" name="nim" value="{{ old('nim') }}" placeholder="Masukkan NIM mahasiswa..." maxlength="30" autocomplete="off" class="grow bg-transparent text-slate-800 text-[0.88rem]" required>
                    </label>
                    @error('nim')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Nama Lengkap --}}
                <div class="form-control mb-4">
                    <label for="nama" class="label pb-1">
                        <span class="text-[0.82rem] font-semibold text-gray-700">Nama Lengkap</span>
                    </label>
                    <label class="input input-bordered flex items-center gap-3 w-full rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-user text-slate-400 text-[0.82rem]"></i>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                               placeholder="Masukkan nama lengkap..."
                               class="grow bg-transparent text-slate-800 text-[0.88rem]"
                               required>
                    </label>
                    @error('nama')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Email --}}
                <div class="form-control mb-4">
                    <label for="email" class="label pb-1">
                        <span class="text-[0.82rem] font-semibold text-gray-700">Email</span>
                    </label>
                    <label class="input input-bordered flex items-center gap-3 w-full rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-envelope text-slate-400 text-[0.82rem]"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                               placeholder="Masukkan email..."
                               class="grow bg-transparent text-slate-800 text-[0.88rem]"
                               required>
                    </label>
                    @error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Alamat --}}
                <div class="form-control mb-4">
                    <label for="alamat" class="label pb-1">
                        <span class="text-[0.82rem] font-semibold text-gray-700">Alamat</span>
                    </label>
                    <label class="input input-bordered flex items-center gap-3 w-full rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-map-marker-alt text-slate-400 text-[0.82rem]"></i>
                        <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" autocomplete="street-address"
                               placeholder="Masukkan alamat..."
                               class="grow bg-transparent text-slate-800 text-[0.88rem]"
                               required>
                    </label>
                    @error('alamat')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- No. HP & NIK --}}
                <div class="grid grid-cols-2 gap-[14px] mb-4">
                    <div class="form-control">
                        <label for="no_hp" class="label pb-1">
                            <span class="text-[0.82rem] font-semibold text-gray-700">No. HP</span>
                        </label>
                        <label class="input input-bordered flex items-center gap-2 rounded-[10px] border-slate-200 bg-slate-50">
                            <i class="fas fa-phone text-slate-400 text-[0.78rem]"></i>
                            <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" autocomplete="tel" inputmode="tel"
                                   placeholder="No. HP..."
                                   class="grow bg-transparent text-slate-800 text-[0.85rem]"
                                   required>
                        </label>
                        @error('no_hp')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-control">
                        <label for="no_ktp" class="label pb-1">
                            <span class="text-[0.82rem] font-semibold text-gray-700">NIK</span>
                        </label>
                        <label class="input input-bordered flex items-center gap-2 rounded-[10px] border-slate-200 bg-slate-50">
                            <i class="fas fa-address-card text-slate-400 text-[0.78rem]"></i>
                            <input type="text" id="no_ktp" name="no_ktp" value="{{ old('no_ktp') }}" inputmode="numeric" minlength="16" maxlength="16" autocomplete="off"
                                   placeholder="Masukkan NIK..."
                                   class="grow bg-transparent text-slate-800 text-[0.85rem]"
                                   required>
                        </label>
                        @error('no_ktp')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Password --}}
                <div class="form-control mb-4">
                    <label for="password_reg" class="label pb-1">
                        <span class="text-[0.82rem] font-semibold text-gray-700">Password</span>
                    </label>
                    <label class="input input-bordered flex items-center gap-2 w-full rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-lock text-slate-400 text-[0.78rem]"></i>
                        <input type="password" name="password" id="password_reg" autocomplete="new-password" minlength="8"
                               placeholder="Buat password..."
                               class="grow bg-transparent text-slate-800 text-[0.85rem]"
                               required>
                        <i class="fas fa-eye text-slate-400 text-[0.78rem] cursor-pointer" id="toggle_reg"
                           onclick="togglePassword('password_reg', 'toggle_reg')"></i>
                    </label>
                    @error('password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="form-control mb-6">
                    <label for="password_confirm" class="label pb-1">
                        <span class="text-[0.82rem] font-semibold text-gray-700">Konfirmasi Password</span>
                    </label>
                    <label class="input input-bordered flex items-center gap-2 w-full rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-lock text-slate-400 text-[0.78rem]"></i>
                        <input type="password" name="password_confirmation" id="password_confirm" autocomplete="new-password" minlength="8"
                               placeholder="Ulangi password..."
                               class="grow bg-transparent text-slate-800 text-[0.85rem]"
                               required>
                        <i class="fas fa-eye text-slate-400 text-[0.78rem] cursor-pointer" id="toggle_confirm"
                           onclick="togglePassword('password_confirm', 'toggle_confirm')"></i>
                    </label>
                    @error('password_confirmation')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="btn-primary-gradient">
                    <i class="fas fa-user-plus"></i> Buat akun
                </button>
            </form>

            <p class="text-center mt-5 text-[0.83rem] text-slate-400">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-[#1269b3] font-bold no-underline">Masuk</a>
            </p>

        </div>
    </div>

    @push('scripts')
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
    @endpush

</x-layouts.guest>
