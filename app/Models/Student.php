<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'first_name', 'last_name', 'gender', 'date_of_birth', 'place_of_birth', 'photo', 'phone', 'email', 'address', 'school_class_id', 'academic_year_id', 'enrollment_date', 'status'];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date', 'enrollment_date' => 'date'];
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function parents()
    {
        return $this->belongsToMany(ParentGuardian::class, 'parent_student', 'student_id', 'parent_id')->withPivot('relationship', 'is_primary');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function fees()
    {
        return $this->hasMany(StudentFee::class);
    }

    public function scores()
    {
        return $this->hasMany(StudentScore::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
