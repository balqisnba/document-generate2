<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'wanmuhammad.shahriman@lembahsari.com'],
            [
                'name' => 'Wan',
                'password' => Hash::make('test123'),
                'certus_api_key' => Crypt::encryptString(env('CERTUS_API_KEY_INTEGRATION')),
                'issuer' => 'utem',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    // public function run(): void
    // {
    //     DB::table('users')->updateOrInsert([
    //         'name' => 'Wan',
    //         'email' => 'wanmuhammad.shahriman@lembahsari.com',
    //         'password' => Hash::make('test123'),
    //         'certus_api_key' => Crypt::encryptString(env('CERTUS_API_KEY_INTEGRATION')),
    //         'issuer' => 'utem'
    //     ]);
    // }
}
