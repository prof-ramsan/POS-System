<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'pos:create-admin';

    protected $description = 'Create the initial POS administrator account';

    public function handle(): int
    {
        $name = $this->ask('Enter administrator name');
        $email = $this->ask('Enter administrator email');

        if (! $name || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Please enter a valid name and email address.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('A user with this email already exists.');
            return self::FAILURE;
        }

        $password = $this->secret('Enter administrator password');

        if (! $password || strlen($password) < 12) {
            $this->error('Password must contain at least 12 characters.');
            return self::FAILURE;
        }

        $confirmation = $this->secret('Confirm administrator password');

        if ($password !== $confirmation) {
            $this->error('Passwords do not match.');
            return self::FAILURE;
        }

        $adminRole = Role::where('name', 'Admin')->first();

        if (! $adminRole) {
            $this->error('Admin role not found. Run the database seeders first.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role_id' => $adminRole->id,
            'status' => 'active',
        ]);

        $this->info('Administrator account created successfully.');

        return self::SUCCESS;
    }
}
