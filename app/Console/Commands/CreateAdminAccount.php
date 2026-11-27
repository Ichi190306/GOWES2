<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminAccount extends Command
{
    protected $signature = 'gowes:create-admin';

    protected $description = 'Create a GOWES administrator account interactively';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nama Admin'));
        $email = strtolower(trim((string) $this->ask('Email Admin')));
        $password = (string) $this->secret('Password Admin');
        $confirmation = (string) $this->secret('Konfirmasi Password Admin');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $admin = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        $admin->role = 'admin';
        $admin->save();

        $this->info('Akun Admin GOWES berhasil dibuat.');

        return self::SUCCESS;
    }
}
