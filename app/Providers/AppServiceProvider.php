<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token): string {
            return route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]);
        });

        ResetPassword::toMailUsing(function (object $notifiable, string $token): MailMessage {
            $url = route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]);

            return (new MailMessage)
                ->subject('Atur Ulang Password Poliklinik UDINUS')
                ->greeting('Halo, '.$notifiable->nama)
                ->line('Kami menerima permintaan untuk mengatur ulang password akun Poliklinik UDINUS Anda.')
                ->action('Atur Ulang Password', $url)
                ->line('Tautan ini berlaku selama 60 menit.')
                ->line('Jika Anda tidak meminta pengaturan ulang password, abaikan email ini.');
        });
    }
}
