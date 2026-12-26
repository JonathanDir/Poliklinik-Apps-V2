<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Masukkan alamat email.',
            'email.email' => 'Format email belum benar.',
            'password.required' => 'Masukkan password.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'dokter') {
                return redirect()->route('dokter.dashboard');
            }

            return redirect()->route('pasien.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_ktp' => 'required|string|digits:16|unique:users,no_ktp',
            'no_hp' => 'required|string|max:30',
            'nim' => 'required|string|max:30|unique:users,nim',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|string|same:password',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'no_ktp.required' => 'Nomor KTP wajib diisi.',
            'no_ktp.digits' => 'NIK harus terdiri dari 16 angka.',
            'no_ktp.unique' => 'Nomor KTP sudah terdaftar.',
            'no_hp.required' => 'Nomor telepon wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_confirmation.same' => 'Konfirmasi password belum sama.',
        ]);

        DB::transaction(function () use ($validated): void {
            $pasien = User::create([
                'nama' => $validated['nama'],
                'alamat' => $validated['alamat'],
                'no_ktp' => $validated['no_ktp'],
                'no_hp' => $validated['no_hp'],
                'nim' => $validated['nim'],
                'role' => 'pasien',
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);
            $pasien->update([
                'no_rm' => now()->format('Ym').'-'.str_pad((string) $pasien->id, 3, '0', STR_PAD_LEFT),
            ]);
        });

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan masuk.');
    }

    public function logout(Request $request)
    {
        Auth::guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
