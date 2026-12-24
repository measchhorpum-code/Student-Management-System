<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentScore extends Model
{
    use HasFactory;
    protected $fillable=['examination_id','subject_id','student_id','marks','percentage','grade'];
}
