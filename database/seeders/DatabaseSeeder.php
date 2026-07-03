<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staf 1',
            'username' => 'staf1',
            'password' => Hash::make('12345678'),
            'role' => 'staff',
        ]);

        User::create([
            'name' => 'Staf 2',
            'username' => 'staf2',
            'password' => Hash::make('12345678'),
            'role' => 'staff',
        ]);
    }
}
