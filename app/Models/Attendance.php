<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;
    protected $fillable=['student_id','school_class_id','attendance_date','status','notes'];
    protected function casts(): array { return ['attendance_date'=>'date']; }
    public function student(){ return $this->belongsTo(Student::class); }
    public function schoolClass(){ return $this->belongsTo(SchoolClass::class,'school_class_id'); }
}
