<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'description' => 'Full system access and administration.',
            ],
            [
                'name' => 'Manager',
                'description' => 'Operational management access.',
            ],
            [
                'name' => 'Cashier',
                'description' => 'Point of sale and permitted sales operations.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }
    }
}