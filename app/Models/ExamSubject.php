<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSubject extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['examination_id', 'subject_id', 'max_marks'];
}
