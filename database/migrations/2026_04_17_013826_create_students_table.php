<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            $table->string('matric_no')->unique();
            $table->string('name')->nullable();

            $table->string('programme_code');
            $table->string('faculty_code');

            $table->year('graduation_year');

            $table->unsignedBigInteger('student_type_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
