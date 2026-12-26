<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Support\TeacherAccess;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index(Request $request, TeacherAccess $teacherAccess)
    {
        $query = SchoolClass::with(['academicYear', 'teacher'])->withCount('students');
        if ($request->user()->role === 'teacher') {
            $query->whereIn('id', $teacherAccess->classIds($request->user()));
        }
        $classes = $query->paginate(12);

        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        return view('classes.form', ['class' => new SchoolClass, 'years' => AcademicYear::get(), 'teachers' => Teacher::get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required', 'code' => 'required|unique:school_classes', 'grade_level' => 'nullable', 'academic_year_id' => 'required|exists:academic_years,id', 'class_teacher_id' => 'nullable|exists:teachers,id', 'room_number' => 'nullable', 'capacity' => 'required|integer|min:1', 'description' => 'nullable', 'status' => 'required']);
        SchoolClass::create($data);

        return redirect()->route('classes.index')->with('success', __('Class created successfully.'));
    }

    public function show(Request $request, SchoolClass $class, TeacherAccess $teacherAccess)
    {
        $teacherAccess->ensureCanAccessClass($request->user(), $class->id);
        $class->load(['students', 'teacher', 'subjects']);

        return view('classes.show', compact('class'));
    }

    public function edit(SchoolClass $class)
    {
        return view('classes.form', ['class' => $class, 'years' => AcademicYear::get(), 'teachers' => Teacher::get()]);
    }

    public function update(Request $request, SchoolClass $class)
    {
        $data = $request->validate(['name' => 'required', 'code' => 'required|unique:school_classes,code,'.$class->id, 'grade_level' => 'nullable', 'academic_year_id' => 'required|exists:academic_years,id', 'class_teacher_id' => 'nullable|exists:teachers,id', 'room_number' => 'nullable', 'capacity' => 'required|integer|min:1', 'description' => 'nullable', 'status' => 'required']);
        $class->update($data);

        return redirect()->route('classes.index')->with('success', __('Class updated successfully.'));
    }

    public function destroy(SchoolClass $class)
    {
        if ($class->students()->exists() || $class->subjects()->exists() || $class->examinations()->exists()) {
            return back()->withErrors(__('Reassign students, subjects, and examinations before deleting this class.'));
        } $class->delete();

        return back()->with('success', __('Class deleted successfully.'));
    }
}
