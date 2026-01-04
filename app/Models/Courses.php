<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Courses extends Model
{
    protected $table = 'courses';
    protected $primaryKey = 'id';  
    protected $fillable = ['name', 'syllabus', 'duration'];
    use HasFactory;
    
    public function duration()
{
    return $this->duration. " Months";
}

}
