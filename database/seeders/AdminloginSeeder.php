<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adminlogin;
use Illuminate\Support\Facades\Hash;

class AdminloginSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Adminlogin::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@kasirmanja.com',
                'password' => 'password',
                'is_mutlak' => true,
                'accessible_pages' => null,
            ]
        );

        Adminlogin::updateOrCreate(
            ['username' => 'admin2'],
            [
                'name' => 'Super Admin 2',
                'email' => 'admin@gmail.com',
                'password' => 'password',
                'is_mutlak' => true,
                'accessible_pages' => null,
            ]
        );
    }
}
