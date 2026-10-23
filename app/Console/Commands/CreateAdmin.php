<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Vytvorí nový aktívny administrátorský účet cez terminál.';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('error: Tento príkaz je možné spustiť len v interaktívnom režime.');

            return self::FAILURE;
        }

        $data = [
            'first_name' => trim((string) $this->ask('Meno')),
            'last_name' => trim((string) $this->ask('Priezvisko')),
            'email' => Str::lower(trim((string) $this->ask('E-mail'))),
            'password' => $this->secret('Heslo (aspoň 8 znakov)', false),
            'password_confirmation' => $this->secret('Zopakuj heslo', false),
        ];

        $validator = Validator::make($data, [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        try {
            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => Role::Admin->value,
                'is_active' => true,
            ]);
        } catch (UniqueConstraintViolationException) {
            $this->error('Účet s týmto e-mailom už existuje; nebol zmenený.');

            return self::FAILURE;
        }

        $this->info("Administrátor {$user->email} bol vytvorený. Prihlás sa bežným loginom.");

        return self::SUCCESS;
    }
}
