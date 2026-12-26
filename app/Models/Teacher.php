<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = ['teacher_id', 'name', 'gender', 'date_of_birth', 'phone', 'email', 'address', 'qualification', 'specialization', 'hire_date', 'photo', 'status'];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date', 'hire_date' => 'date'];
    }

    public function classes()
    {
        return $this->hasMany(SchoolClass::class, 'class_teacher_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}
