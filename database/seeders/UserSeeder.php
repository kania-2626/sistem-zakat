<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'       => 'Fajar',
                'email'      => 'fajar@bmhkaltim.com',
                'password'   => Hash::make('bmh12345'),
                'role'       => 'pimpinan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Bakri',
                'email'      => 'bakri@bmhkaltim.com',
                'password'   => Hash::make('bmh12345'),
                'role'       => 'marketing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Kurniadi',
                'email'      => 'kurniadi@bmhkaltim.com',
                'password'   => Hash::make('bmh12345'),
                'role'       => 'marketing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Wahid',
                'email'      => 'wahid@bmhkaltim.com',
                'password'   => Hash::make('bmh12345'),
                'role'       => 'marketing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Rasyid',
                'email'      => 'rasyid@bmhkaltim.com',
                'password'   => Hash::make('bmh12345'),
                'role'       => 'marketing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Safar Hariyadi',
                'email'      => 'safar@bmhkaltim.com',
                'password'   => Hash::make('bmh12345'),
                'role'       => 'marketing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('users')->insert($users);
    }
}
