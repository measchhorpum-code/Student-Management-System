<?php
namespace App\Http\Controllers;
use App\Models\{AcademicYear,Examination,SchoolClass};
use Illuminate\Http\Request;
class ExaminationController extends Controller
{
 public function index(){ $examinations=Examination::with(['academicYear','schoolClass'])->latest()->paginate(12); return view('examinations.index',compact('examinations')); }
 public function create(){ return view('examinations.form',['examination'=>new Examination,'years'=>AcademicYear::get(),'classes'=>SchoolClass::get()]);}
 public function store(Request $request){ $data=$request->validate(['name'=>'required','type'=>'nullable','exam_date'=>'required|date','academic_year_id'=>'required|exists:academic_years,id','school_class_id'=>'nullable|exists:school_classes,id']); Examination::create($data); return redirect()->route('examinations.index')->with('success','Examination created successfully.');}
 public function show(Examination $examination){ $examination->load(['academicYear','schoolClass']); return view('examinations.show',compact('examination')); }
 public function edit(Examination $examination){ return view('examinations.form',['examination'=>$examination,'years'=>AcademicYear::get(),'classes'=>SchoolClass::get()]);}
 public function update(Request $request,Examination $examination){ $data=$request->validate(['name'=>'required','type'=>'nullable','exam_date'=>'required|date','academic_year_id'=>'required|exists:academic_years,id','school_class_id'=>'nullable|exists:school_classes,id']); $examination->update($data); return redirect()->route('examinations.index')->with('success','Examination updated successfully.');}
 public function destroy(Examination $examination){ $examination->delete(); return back()->with('success','Examination deleted successfully.');}
}
