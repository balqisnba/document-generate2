<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'matric_no',
        'name',
        'programme_code',
        'faculty_code',
        'graduation_year',
        'student_type_id',
    ];

    

}
