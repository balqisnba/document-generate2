<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->updateOrInsert(
            ['name' => 'SUPER ADMIN'],
            ['description' => 'Responsible to oversee all operations within the website.']
        );

        DB::table('roles')->updateOrInsert(
            ['name' => 'UG ADMIN'],
            ['description' => 'Responsible to oversee UG Students.']
        );

        DB::table('roles')->updateOrInsert(
            ['name' => 'UG SEPARA ADMIN'],
            ['description' => 'Responsible to oversee UG SEPARA Students.']
        );

        DB::table('roles')->updateOrInsert(
            ['name' => 'PG ADMIN'],
            ['description' => 'Responsible to oversee PG Students.']
        );
    }
}
