<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Member::create([
            'given_name' => 'Admin',
            'email'      => 'admin@bistro.test',
            'password'   => Hash::make('secret123'),
            'role'       => 'admin',
        ]);
    }
}
