<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

class PasswordResetController extends Controller
{
    public function create()
    {
        return view('auth.passwords.email');
    }

    public function sendLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Masukkan alamat email.',
            'email.email' => 'Format email belum benar.',
        ]);

        if (config('mail.default') === 'log') {
            return back()->withInput($request->only('email'))->with('warning', 'Pengiriman email belum aktif karena aplikasi masih memakai mailer log. Atur koneksi SMTP di file .env agar tautan reset masuk ke email.');
        }

        if (config('mail.default') === 'smtp' && blank(config('mail.mailers.smtp.password'))) {
            return back()->withInput($request->only('email'))
                ->with('warning', 'Password SMTP belum diisi. Masukkan App Password Gmail pada MAIL_PASSWORD di file .env, lalu muat ulang konfigurasi.');
        }

        if (config('mail.default') === 'smtp'
            && config('mail.mailers.smtp.host') === 'smtp.gmail.com'
            && strlen(preg_replace('/\s+/', '', (string) config('mail.mailers.smtp.password'))) !== 16) {
            return back()->withInput($request->only('email'))
                ->with('warning', 'App Password Gmail harus berisi 16 karakter. Buat App Password baru, lalu masukkan seluruh kodenya tanpa spasi pada MAIL_PASSWORD.');
        }

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (Throwable $exception) {
            $exceptionMessage = strtolower($exception->getMessage());
            $failureReason = match (true) {
                str_contains($exceptionMessage, '535'),
                str_contains($exceptionMessage, 'authentication'),
                str_contains($exceptionMessage, 'username and password') => 'authentication',
                str_contains($exceptionMessage, 'connection could not be established'),
                str_contains($exceptionMessage, 'connection refused'),
                str_contains($exceptionMessage, 'timed out') => 'connection',
                str_contains($exceptionMessage, 'expected response code'),
                str_contains($exceptionMessage, 'message rejected') => 'rejected',
                default => 'unknown',
            };

            Log::warning('Password reset email could not be sent.', [
                'exception' => $exception::class,
                'reason' => $failureReason,
            ]);

            $warning = match ($failureReason) {
                'authentication' => 'Gmail menolak autentikasi SMTP. Periksa kembali App Password 16 karakter dan akun pengirim di .env.',
                'connection' => 'Aplikasi tidak dapat terhubung ke SMTP Gmail. Periksa koneksi internet, host, dan port 587.',
                'rejected' => 'SMTP Gmail menolak email reset. Periksa alamat pengirim dan setelan akun Gmail.',
                default => 'Email reset gagal dikirim. Periksa setelan SMTP di .env dan coba kembali.',
            };

            return back()->withInput($request->only('email'))
                ->with('warning', $warning);
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput($request->only('email'))
                ->with('warning', 'Tautan reset baru saja diminta. Tunggu sekitar satu menit sebelum meminta tautan lagi.');
        }

        return back()->with('status', 'Jika alamat email terdaftar, tautan untuk mengatur ulang password akan dikirim. Silakan periksa kotak masuk atau folder spam.');
    }

    public function edit(Request $request, string $token)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'Masukkan alamat email.',
            'email.email' => 'Format email belum benar.',
            'password.required' => 'Masukkan password baru.',
            'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password belum sama.',
        ]);

        $status = Password::reset(
            $validated,
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Password berhasil diatur ulang. Silakan masuk dengan password baru.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru untuk melanjutkan.']);
    }
}
