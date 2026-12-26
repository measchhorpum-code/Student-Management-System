<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Support\TeacherAccess;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function index(Request $request, TeacherAccess $teacherAccess)
    {
        $classQuery = SchoolClass::where('status', 'active');
        if ($request->user()->role === 'teacher') {
            $classQuery->whereIn('id', $teacherAccess->classIds($request->user()));
        }
        $classes = $classQuery->get();
        $classId = $request->integer('class_id');
        $date = $request->input('date', now()->toDateString());
        if ($classId) {
            $teacherAccess->ensureCanAccessClass($request->user(), $classId);
        }
        $students = $classId ? Student::where('school_class_id', $classId)->get() : collect();
        $attendance = $students->isNotEmpty() ? Attendance::where('school_class_id', $classId)->whereDate('attendance_date', $date)->get()->keyBy('student_id') : collect();

        return view('attendance.index', compact('classes', 'students', 'attendance', 'classId', 'date'));
    }

    public function store(Request $request, TeacherAccess $teacherAccess)
    {
        $data = $request->validate([
            'class_id' => 'required|integer|exists:school_classes,id',
            'date' => 'required|date',
            'attendance' => 'required|array|min:1',
            'attendance.*' => ['required', Rule::in(['present', 'absent', 'late', 'excused'])],
        ]);
        $classId = (int) $data['class_id'];
        $teacherAccess->ensureCanAccessClass($request->user(), $classId);
        $studentIds = array_keys($data['attendance']);
        $validStudentIds = Student::where('school_class_id', $classId)
            ->whereIn('id', $studentIds)
            ->pluck('id')
            ->map(static fn ($id) => (int) $id)
            ->all();

        if (count($validStudentIds) !== count($studentIds)) {
            throw ValidationException::withMessages([
                'attendance' => __('All attendance students must belong to the selected class.'),
            ]);
        }

        foreach ($data['attendance'] as $studentId => $status) {
            Attendance::updateOrCreate(['student_id' => $studentId, 'attendance_date' => $data['date']], ['school_class_id' => $classId, 'status' => $status]);
        }

        return back()->with('success', __('Attendance saved successfully.'));
    }

    public function destroy(Request $request, Attendance $attendance, TeacherAccess $teacherAccess)
    {
        $teacherAccess->ensureCanAccessClass($request->user(), $attendance->school_class_id);
        $attendance->delete();

        return back()->with('success', __('Attendance record deleted successfully.'));
    }

    public function history(Request $request, TeacherAccess $teacherAccess)
    {
        $query = Attendance::with(['student', 'schoolClass']);
        if ($request->user()->role === 'teacher') {
            $query->whereIn('school_class_id', $teacherAccess->classIds($request->user()));
        }
        $records = $query->latest('attendance_date')->paginate(20);

        return view('attendance.history', compact('records'));
    }
}
