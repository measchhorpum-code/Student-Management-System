<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $teachers = Teacher::when($request->search, fn ($query, $search) => $query->where(fn ($matches) => $matches
            ->where('name', 'like', "%{$search}%")
            ->orWhere('teacher_id', 'like', "%{$search}%")))
            ->paginate(12)
            ->withQueryString();

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.form', ['teacher' => new Teacher]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['teacher_id' => 'required|unique:teachers', 'name' => 'required', 'gender' => 'nullable', 'date_of_birth' => 'nullable|date', 'phone' => 'nullable', 'email' => 'nullable|email', 'address' => 'nullable', 'qualification' => 'nullable', 'specialization' => 'nullable', 'hire_date' => 'nullable|date', 'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'status' => 'required']);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('teachers', 'public');
        } Teacher::create($data);

        return redirect()->route('teachers.index')->with('success', __('Teacher created successfully.'));
    }

    public function show(Teacher $teacher)
    {
        $teacher->load(['classes', 'subjects']);

        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.form', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate(['teacher_id' => 'required|unique:teachers,teacher_id,'.$teacher->id, 'name' => 'required', 'gender' => 'nullable', 'date_of_birth' => 'nullable|date', 'phone' => 'nullable', 'email' => 'nullable|email', 'address' => 'nullable', 'qualification' => 'nullable', 'specialization' => 'nullable', 'hire_date' => 'nullable|date', 'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'status' => 'required']);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('teachers', 'public');
            if ($teacher->photo) {
                Storage::disk('public')->delete($teacher->photo);
            }
        } $teacher->update($data);

        return redirect()->route('teachers.index')->with('success', __('Teacher updated successfully.'));
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->classes()->exists() || $teacher->subjects()->exists()) {
            return back()->withErrors(__('Reassign classes and subjects before deleting this teacher.'));
        }
        if ($teacher->photo) {
            Storage::disk('public')->delete($teacher->photo);
        }
        $teacher->delete();

        return back()->with('success', __('Teacher deleted successfully.'));
    }
}
