<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $table = 'enrollments';
    protected $primaryKey = 'id';
    protected $fillable = [
        'enroll_no',
        'student_name',
        'join_date',
        'fee'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function batches()
    {
        return $this->belongsTo(batches::class);
    }


    
}
