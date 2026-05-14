<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documents extends Model
{
    protected $table = 'documents'; 
    
    protected $fillable = [
        'name',
        'batch_id',
        'status',
        'created_at',
        'updated_at',
        'student_id',
    ];

    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

}
