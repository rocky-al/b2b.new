<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'superadmin@b2bkeptofintech.com'],
            [
                'name' => 'Super Admin',
                'user_type' => 'super_admin',
                'phone_number' => '1234567890',
                'status' => 'activated',
                'email_verified_at' => now(),
                'email' => 'superadmin@b2bkeptofintech.com',
                'password' => Hash::make('#b2bkeptofintech@superadmin1234')
            ]
        );
    }
}
