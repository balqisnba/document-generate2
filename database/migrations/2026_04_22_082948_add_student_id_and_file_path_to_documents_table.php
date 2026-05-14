<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'student_id')) {
                $table->unsignedBigInteger('student_id')->nullable();
            }

            if (!Schema::hasColumn('documents', 'file_path')) {
                $table->string('file_path')->nullable()->after('batch_id');
            }
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    { 
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'student_id')) {
                $table->dropColumn('student_id');
            }

            if (Schema::hasColumn('documents', 'file_path')) {
                $table->dropColumn('file_path');
            }
        });
    }
};
