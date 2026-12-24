<?php

namespace App\Http\Controllers;

use App\Models\{AcademicYear,ParentGuardian,SchoolClass,Student};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request) {
        $students=Student::with(['schoolClass','academicYear'])->when($request->search,fn($q,$v)=>$q->where(fn($x)=>$x->where('first_name','like',"%$v%")->orWhere('last_name','like',"%$v%")->orWhere('student_id','like',"%$v%")))->latest()->paginate(12)->withQueryString();
        return view('students.index',compact('students'));
    }
    public function create(){     return view('students.form',['student'=>new Student,'classes'=>SchoolClass::where('status','active')->get(),'years'=>AcademicYear::where('status','active')->get(),'parents'=>ParentGuardian::orderBy('name')->get()]); }
    public function store(Request $request){
        $data=$this->validateData($request);
        $data['student_id']=$data['student_id']??'STU-'.str_pad((string)(Student::withTrashed()->count()+1),4,'0',STR_PAD_LEFT);
        if($request->hasFile('photo')) $data['photo']=$request->file('photo')->store('students','public');
        $parentId=$data['parent_id']??null;
        $relationship=$data['relationship']??null;
        unset($data['parent_id'],$data['relationship']);
        $student=Student::create($data);
        if($parentId){$student->parents()->sync([$parentId=>['relationship'=>$relationship,'is_primary'=>true]]);}
        return redirect()->route('students.index')->with('success','Student created successfully.');
    }
    public function show(Student $student){ $student->load(['schoolClass','academicYear','parents','fees.payments','scores']); return view('students.show',compact('student')); }
    public function edit(Student $student){     return view('students.form',['student'=>$student,'classes'=>SchoolClass::where('status','active')->get(),'years'=>AcademicYear::where('status','active')->get(),'parents'=>ParentGuardian::orderBy('name')->get()]); }
    public function update(Request $request,Student $student){
        $data=$this->validateData($request,$student->id);
        if($request->hasFile('photo')){$data['photo']=$request->file('photo')->store('students','public'); if($student->photo) Storage::disk('public')->delete($student->photo);}
        $parentId=$data['parent_id']??null;
        $relationship=$data['relationship']??null;
        unset($data['parent_id'],$data['relationship']);
        $student->update($data);
        if($parentId){$student->parents()->sync([$parentId=>['relationship'=>$relationship,'is_primary'=>true]]);}else{$student->parents()->detach();}
        return redirect()->route('students.index')->with('success','Student updated successfully.');
    }
    public function destroy(Student $student){ $student->delete(); return back()->with('success','Student deleted successfully.'); }
    private function validateData(Request $request,$id=null):array{
        return $request->validate(['student_id'=>['nullable','string','max:30','unique:students,student_id,'.($id??'null')],'first_name'=>['required','string','max:100'],'last_name'=>['required','string','max:100'],'gender'=>['required','in:male,female,other'],'date_of_birth'=>['nullable','date'],'place_of_birth'=>['nullable','string','max:100'],'photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'phone'=>['nullable','string','max:30'],'email'=>['nullable','email'],'address'=>['nullable','string'],'school_class_id'=>['nullable','exists:school_classes,id'],'academic_year_id'=>['nullable','exists:academic_years,id'],'enrollment_date'=>['required','date'],'status'=>['required','in:active,inactive,graduated,withdrawn'],'parent_id'=>['nullable','exists:parents,id'],'relationship'=>['nullable','string','max:50']]);
    }
}
