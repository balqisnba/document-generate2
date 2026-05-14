<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentTypeSeeder extends Seeder
{
    
    public function run(): void
    {
        $types = ['UG', 'UG SEPARA', 'PG'];

        foreach ($types as $type) {
            DB::table('student_types')->updateOrInsert(
                ['name' => $type],  
                ['name' => $type]
            );
        }
    }

}