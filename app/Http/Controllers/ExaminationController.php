<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Examination;
use App\Models\SchoolClass;
use App\Support\TeacherAccess;
use Illuminate\Http\Request;

class ExaminationController extends Controller
{
    public function index(Request $request, TeacherAccess $teacherAccess)
    {
        $query = Examination::with(['academicYear', 'schoolClass']);
        if ($request->user()->role === 'teacher') {
            $query->whereIn('school_class_id', $teacherAccess->classIds($request->user()));
        }
        $examinations = $query->latest()->paginate(12);

        return view('examinations.index', compact('examinations'));
    }

    public function create()
    {
        return view('examinations.form', ['examination' => new Examination, 'years' => AcademicYear::get(), 'classes' => SchoolClass::get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required', 'type' => 'nullable', 'exam_date' => 'required|date', 'academic_year_id' => 'required|exists:academic_years,id', 'school_class_id' => 'nullable|exists:school_classes,id']);
        Examination::create($data);

        return redirect()->route('examinations.index')->with('success', __('Examination created successfully.'));
    }

    public function show(Request $request, Examination $examination, TeacherAccess $teacherAccess)
    {
        $teacherAccess->ensureCanAccessClass($request->user(), $examination->school_class_id);
        $examination->load(['academicYear', 'schoolClass']);

        return view('examinations.show', compact('examination'));
    }

    public function edit(Examination $examination)
    {
        return view('examinations.form', ['examination' => $examination, 'years' => AcademicYear::get(), 'classes' => SchoolClass::get()]);
    }

    public function update(Request $request, Examination $examination)
    {
        $data = $request->validate(['name' => 'required', 'type' => 'nullable', 'exam_date' => 'required|date', 'academic_year_id' => 'required|exists:academic_years,id', 'school_class_id' => 'nullable|exists:school_classes,id']);
        $examination->update($data);

        return redirect()->route('examinations.index')->with('success', __('Examination updated successfully.'));
    }

    public function destroy(Examination $examination)
    {
        $examination->delete();

        return back()->with('success', __('Examination deleted successfully.'));
    }
}
