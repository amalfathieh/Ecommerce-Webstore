<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=> 'Amal Fat',
            'email' => 'm@amal.ps',
            'password' => Hash::make('12345678'),
            'phone_number' => '987654321'
        ]);

        DB::table('users')->insert([
                'name'=> 'System admin',
                'email' => 'sys@amal.ps',
                'password' => Hash::make('12345678'),
                'phone_number' => '9876543210'
        ]);
    }
}
