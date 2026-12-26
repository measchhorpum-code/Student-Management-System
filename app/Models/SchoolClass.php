<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'grade_level', 'academic_year_id', 'class_teacher_id', 'room_number', 'capacity', 'description', 'status'];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'class_teacher_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'school_class_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class, 'school_class_id');
    }

    public function examinations()
    {
        return $this->hasMany(Examination::class, 'school_class_id');
    }
}
