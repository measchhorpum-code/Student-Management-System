<?php
namespace App\Http\Controllers;
use App\Models\{AcademicYear,SchoolClass,Teacher};
use Illuminate\Http\Request;
class SchoolClassController extends Controller
{
 public function index(){ $classes=SchoolClass::with(['academicYear','teacher'])->withCount('students')->paginate(12); return view('classes.index',compact('classes')); }
 public function create(){ return view('classes.form',['class'=>new SchoolClass,'years'=>AcademicYear::get(),'teachers'=>Teacher::get()]); }
 public function store(Request $request){ $data=$request->validate(['name'=>'required','code'=>'required|unique:school_classes','grade_level'=>'nullable','academic_year_id'=>'required|exists:academic_years,id','class_teacher_id'=>'nullable|exists:teachers,id','room_number'=>'nullable','capacity'=>'required|integer|min:1','description'=>'nullable','status'=>'required']); SchoolClass::create($data); return redirect()->route('classes.index')->with('success','Class created successfully.');}
 public function show(SchoolClass $class){ $class->load(['students','teacher','subjects']); return view('classes.show',compact('class')); }
 public function edit(SchoolClass $class){ return view('classes.form',['class'=>$class,'years'=>AcademicYear::get(),'teachers'=>Teacher::get()]);}
 public function update(Request $request,SchoolClass $class){ $data=$request->validate(['name'=>'required','code'=>'required|unique:school_classes,code,'.$class->id,'grade_level'=>'nullable','academic_year_id'=>'required|exists:academic_years,id','class_teacher_id'=>'nullable|exists:teachers,id','room_number'=>'nullable','capacity'=>'required|integer|min:1','description'=>'nullable','status'=>'required']); $class->update($data); return redirect()->route('classes.index')->with('success','Class updated successfully.');}
 public function destroy(SchoolClass $class){ if($class->students()->exists()) return back()->withErrors('Reassign students before deleting this class.'); $class->delete(); return back()->with('success','Class deleted successfully.');}
}
