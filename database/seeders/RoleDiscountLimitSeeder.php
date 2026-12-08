<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\RoleDiscountLimit;
use Illuminate\Database\Seeder;

class RoleDiscountLimitSeeder extends Seeder
{
    public function run(): void
    {
        $limits = [
            'Admin' => [
                'percentage' => 100,
                'fixed' => 100000,
            ],
            'Manager' => [
                'percentage' => 20,
                'fixed' => 10000,
            ],
            'Cashier' => [
                'percentage' => 5,
                'fixed' => 1000,
            ],
        ];

        foreach ($limits as $roleName => $discountLimits) {
            $role = Role::where('name', $roleName)->firstOrFail();

            foreach ($discountLimits as $type => $maximumValue) {
                RoleDiscountLimit::updateOrCreate(
                    [
                        'role_id' => $role->id,
                        'discount_type' => $type,
                    ],
                    [
                        'maximum_value' => $maximumValue,
                    ]
                );
            }
        }
    }
}