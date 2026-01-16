<?php

namespace App\Console\Commands;

use App\Enums\RoleEnum;
use App\Models\Admin;
use App\Models\Country;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateFilamentAdminCommand extends Command
{
    protected $signature = 'make:filament-user';
    protected $description = 'Create a new Filament admin user with Admin morph relationship';

    public function handle()
    {
        $name = $this->validateInput('Name', [
            'required',
            'string',
            'min:3',
            'max:255'
        ]);

        $email = $this->validateInput('Email address', [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')
        ]);

        $password = $this->validateInput('Password (hidden)', [
            'required',
            Password::min(8),
        ], true);

        // Create User with Admin morph
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $user->assignRole(RoleEnum::ADMIN->value);



        $this->info("Admin user created successfully!");
        $this->line("Name: {$name}");
        $this->line("Email: {$email}");
    }

    protected function validateInput(string $field, array $rules, bool $secret = false)
    {
        while (true) {
            $value = $secret
                ? $this->secret($field)
                : $this->ask($field);

            $validator = Validator::make([$field => $value], [$field => $rules]);

            if ($validator->fails()) {
                $this->error($validator->errors()->first());
                continue;
            }

            return $value;
        }
    }
}
