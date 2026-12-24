<?php
namespace App\Http\Controllers;
use App\Models\{SchoolClass,Subject,Teacher};
use Illuminate\Http\Request;
class SubjectController extends Controller
{
 public function index(){ $subjects=Subject::with(['teacher','schoolClass'])->paginate(12); return view('subjects.index',compact('subjects')); }
 public function create(){ return view('subjects.form',['subject'=>new Subject,'classes'=>SchoolClass::get(),'teachers'=>Teacher::get()]);}
 public function store(Request $request){ $data=$request->validate(['name'=>'required','code'=>'required|unique:subjects','description'=>'nullable','teacher_id'=>'nullable|exists:teachers,id','school_class_id'=>'nullable|exists:school_classes,id','status'=>'required']); Subject::create($data); return redirect()->route('subjects.index')->with('success','Subject created successfully.');}
 public function show(Subject $subject){ return view('subjects.show',compact('subject')); }
 public function edit(Subject $subject){ return view('subjects.form',['subject'=>$subject,'classes'=>SchoolClass::get(),'teachers'=>Teacher::get()]);}
 public function update(Request $request,Subject $subject){ $data=$request->validate(['name'=>'required','code'=>'required|unique:subjects,code,'.$subject->id,'description'=>'nullable','teacher_id'=>'nullable|exists:teachers,id','school_class_id'=>'nullable|exists:school_classes,id','status'=>'required']); $subject->update($data); return redirect()->route('subjects.index')->with('success','Subject updated successfully.');}
 public function destroy(Subject $subject){ $subject->delete(); return back()->with('success','Subject deleted successfully.');}
}
