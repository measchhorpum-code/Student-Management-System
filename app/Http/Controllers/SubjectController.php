<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\TeacherAccess;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request, TeacherAccess $teacherAccess)
    {
        $query = Subject::with(['teacher', 'schoolClass']);
        if ($request->user()->role === 'teacher') {
            $teacher = $teacherAccess->teacherFor($request->user());
            $query->where(function ($subjects) use ($request, $teacher, $teacherAccess) {
                $subjects->whereIn('school_class_id', $teacherAccess->classIds($request->user()));
                if ($teacher) {
                    $subjects->orWhere('teacher_id', $teacher->id);
                }
            });
        }
        $subjects = $query->paginate(12);

        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.form', ['subject' => new Subject, 'classes' => SchoolClass::get(), 'teachers' => Teacher::get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required', 'code' => 'required|unique:subjects', 'description' => 'nullable', 'teacher_id' => 'nullable|exists:teachers,id', 'school_class_id' => 'nullable|exists:school_classes,id', 'status' => 'required']);
        Subject::create($data);

        return redirect()->route('subjects.index')->with('success', __('Subject created successfully.'));
    }

    public function show(Request $request, Subject $subject, TeacherAccess $teacherAccess)
    {
        $teacherAccess->ensureCanAccessSubject($request->user(), $subject);

        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        return view('subjects.form', ['subject' => $subject, 'classes' => SchoolClass::get(), 'teachers' => Teacher::get()]);
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate(['name' => 'required', 'code' => 'required|unique:subjects,code,'.$subject->id, 'description' => 'nullable', 'teacher_id' => 'nullable|exists:teachers,id', 'school_class_id' => 'nullable|exists:school_classes,id', 'status' => 'required']);
        $subject->update($data);

        return redirect()->route('subjects.index')->with('success', __('Subject updated successfully.'));
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return back()->with('success', __('Subject deleted successfully.'));
    }
}
