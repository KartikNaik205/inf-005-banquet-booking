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
                'name' => 'Super Administrator',
                'description' => 'Full system access and configuration management.',
            ],
            [
                'name' => 'Administrator',
                'description' => 'Manages halls, events, vendors, and operational activities.',
            ],
            [
                'name' => 'Booking Manager',
                'description' => 'Manages customers, enquiries, quotations, and bookings.',
            ],
            [
                'name' => 'Accountant',
                'description' => 'Manages payments, invoices, and financial reports.',
            ],
            [
                'name' => 'Customer',
                'description' => 'Can submit booking requests and track event information.',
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