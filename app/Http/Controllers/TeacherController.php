<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request){ $teachers=Teacher::when($request->search,fn($q,$v)=>$q->where('name','like',"%$v%")->orWhere('teacher_id','like',"%$v%"))->paginate(12); return view('teachers.index',compact('teachers')); }
    public function create(){ return view('teachers.form',['teacher'=>new Teacher]); }
    public function store(Request $request){ $data=$request->validate(['teacher_id'=>'required|unique:teachers','name'=>'required','gender'=>'nullable','date_of_birth'=>'nullable|date','phone'=>'nullable','email'=>'nullable|email','address'=>'nullable','qualification'=>'nullable','specialization'=>'nullable','hire_date'=>'nullable|date','photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'status'=>'required']); if($request->hasFile('photo'))$data['photo']=$request->file('photo')->store('teachers','public'); Teacher::create($data); return redirect()->route('teachers.index')->with('success','Teacher created successfully.');}
    public function show(Teacher $teacher){ $teacher->load(['classes','subjects']); return view('teachers.show',compact('teacher')); }
    public function edit(Teacher $teacher){ return view('teachers.form',compact('teacher')); }
    public function update(Request $request,Teacher $teacher){ $data=$request->validate(['teacher_id'=>'required|unique:teachers,teacher_id,'.$teacher->id,'name'=>'required','gender'=>'nullable','date_of_birth'=>'nullable|date','phone'=>'nullable','email'=>'nullable|email','address'=>'nullable','qualification'=>'nullable','specialization'=>'nullable','hire_date'=>'nullable|date','photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'status'=>'required']); if($request->hasFile('photo')){$data['photo']=$request->file('photo')->store('teachers','public'); if($teacher->photo) \Illuminate\Support\Facades\Storage::disk('public')->delete($teacher->photo);} $teacher->update($data); return redirect()->route('teachers.index')->with('success','Teacher updated successfully.'); }
    public function destroy(Teacher $teacher){ $teacher->delete(); return back()->with('success','Teacher deleted successfully.'); }
}
