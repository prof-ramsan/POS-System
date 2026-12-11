<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateStaffUser extends Command
{
    protected $signature = 'pos:create-staff';

    protected $description = 'Create a Manager or Cashier account';

    public function handle(): int
    {
        $name = $this->ask('Enter staff name');
        $email = $this->ask('Enter staff email');

        if (! $name || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Please enter a valid name and email.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('This email address already exists.');
            return self::FAILURE;
        }

        $roleName = $this->choice(
            'Select staff role',
            ['Manager', 'Cashier']
        );

        $role = Role::where('name', $roleName)->first();

        if (! $role) {
            $this->error('Selected role was not found.');
            return self::FAILURE;
        }

        $password = $this->secret('Enter password');

        if (! $password || strlen($password) < 12) {
            $this->error('Password must contain at least 12 characters.');
            return self::FAILURE;
        }

        $confirmation = $this->secret('Confirm password');

        if ($password !== $confirmation) {
            $this->error('Passwords do not match.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role_id' => $role->id,
            'status' => 'active',
        ]);

        $this->info($roleName . ' account created successfully.');

        return self::SUCCESS;
    }
}
