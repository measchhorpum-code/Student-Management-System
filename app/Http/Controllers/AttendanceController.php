<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Attendance,SchoolClass,Student};

class AttendanceController extends Controller
{
 public function index(Request $request){
  $classes=SchoolClass::where('status','active')->get(); $classId=$request->integer('class_id'); $date=$request->input('date',now()->toDateString()); $students=$classId?Student::where('school_class_id',$classId)->get():collect();
  $attendance=$students->isNotEmpty()?Attendance::where('school_class_id',$classId)->whereDate('attendance_date',$date)->get()->keyBy('student_id'):collect();
  return view('attendance.index',compact('classes','students','attendance','classId','date'));
 }
 public function store(Request $request){
  $data=$request->validate(['class_id'=>'required|exists:school_classes,id','date'=>'required|date','attendance'=>'required|array']);
  foreach($data['attendance'] as $studentId=>$status){ Attendance::updateOrCreate(['student_id'=>$studentId,'attendance_date'=>$data['date']],['school_class_id'=>$data['class_id'],'status'=>$status]); } return back()->with('success','Attendance saved successfully.');
 }
 public function history(Request $request){ $records=Attendance::with(['student','schoolClass'])->latest('attendance_date')->paginate(20); return view('attendance.history',compact('records')); }
}
