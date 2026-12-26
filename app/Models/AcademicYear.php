<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'start_date', 'end_date', 'is_current', 'status'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'is_current' => 'boolean'];
    }

    public function classes()
    {
        return $this->hasMany(SchoolClass::class, 'academic_year_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'academic_year_id');
    }

    public function examinations()
    {
        return $this->hasMany(Examination::class, 'academic_year_id');
    }

    public function studentFees()
    {
        return $this->hasMany(StudentFee::class, 'academic_year_id');
    }
}
