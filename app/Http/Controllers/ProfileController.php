<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load('poli');

        return view('profile.show', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'different:current_password'],
            'password_confirmation' => ['required', 'string', 'same:password'],
        ], [
            'current_password.required' => 'Masukkan password lama.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Masukkan password baru.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
            'password_confirmation.required' => 'Masukkan konfirmasi password baru.',
            'password_confirmation.same' => 'Konfirmasi password baru belum sama.',
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return to_route('profile.show')->with('success', 'Password berhasil diperbarui. Gunakan password baru pada login berikutnya.');
    }
}
