<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create {--name=} {--email=}';

    protected $description = 'Create an administrator account with an interactive password prompt';

    public function handle(): int
    {
        $name = trim((string) ($this->option('name') ?: $this->ask('Administrator name')));
        $email = trim((string) ($this->option('email') ?: $this->ask('Administrator email')));

        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255']],
        );

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->components->error('Email tersebut sudah digunakan oleh akun lain.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password administrator (minimal 12 karakter)');
        $confirmation = (string) $this->secret('Konfirmasi password');

        if (strlen($password) < 12 || ! hash_equals($password, $confirmation)) {
            $this->components->error('Password harus minimal 12 karakter dan konfirmasinya harus sama.');

            return self::FAILURE;
        }

        User::create([
            'nama' => $name,
            'email' => $email,
            'role' => 'admin',
            'password' => Hash::make($password),
        ]);

        $this->components->info("Akun administrator {$email} berhasil dibuat.");

        return self::SUCCESS;
    }
}
