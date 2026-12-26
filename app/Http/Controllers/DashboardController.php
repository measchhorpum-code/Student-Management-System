<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\TeacherAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request, TeacherAccess $teacherAccess)
    {
        $today = Carbon::today();
        $isTeacher = $request->user()->role === 'teacher';
        $canViewFinance = in_array($request->user()->role, ['super_admin', 'school_admin', 'accountant'], true);
        $studentQuery = Student::query();
        $attendanceQuery = Attendance::query();
        $classQuery = SchoolClass::query();
        $subjectQuery = Subject::query();

        if ($isTeacher) {
            $classIds = $teacherAccess->classIds($request->user());
            $teacher = $teacherAccess->teacherFor($request->user());
            $studentQuery->whereIn('school_class_id', $classIds);
            $attendanceQuery->whereIn('school_class_id', $classIds);
            $classQuery->whereIn('id', $classIds);
            $subjectQuery->where(function ($query) use ($classIds, $teacher) {
                $query->whereIn('school_class_id', $classIds);
                if ($teacher) {
                    $query->orWhere('teacher_id', $teacher->id);
                }
            });
        }

        $pending = ! $canViewFinance
            ? 0
            : StudentFee::withSum('payments', 'amount')->get()->sum(fn ($fee) => max(0, (float) $fee->amount - (float) ($fee->payments_sum_amount ?? 0)));
        $totalStudents = $studentQuery->count();
        $genderDistribution = (clone $studentQuery)
            ->selectRaw('gender, COUNT(*) as total')
            ->groupBy('gender')
            ->orderBy('gender')
            ->get()
            ->map(function ($row) use ($totalStudents) {
                $count = (int) $row->total;
                $gender = $row->gender;

                return [
                    'gender' => $gender,
                    'label' => $gender ? __($gender) : __('Unknown'),
                    'count' => $count,
                    'percentage' => $totalStudents > 0 ? round(($count / $totalStudents) * 100, 1) : 0,
                    'color' => match ($gender) {
                        'female' => 'danger',
                        'male' => 'primary',
                        'other' => 'warning',
                        default => 'secondary',
                    },
                ];
            })
            ->values();

        return view('dashboard', [
            'totalStudents' => $totalStudents,
            'genderDistribution' => $genderDistribution,
            'totalTeachers' => $isTeacher ? 0 : Teacher::count(),
            'totalClasses' => $classQuery->count(),
            'totalSubjects' => $subjectQuery->count(),
            'presentToday' => (clone $attendanceQuery)->whereDate('attendance_date', $today)->where('status', 'present')->count(),
            'absentToday' => (clone $attendanceQuery)->whereDate('attendance_date', $today)->where('status', 'absent')->count(),
            'totalRevenue' => $canViewFinance ? Payment::sum('amount') : 0,
            'pendingPayments' => $pending,
            'isTeacher' => $isTeacher,
            'canViewFinance' => $canViewFinance,
            'recentStudents' => $studentQuery->with('schoolClass')->latest()->take(5)->get(),
        ]);
    }
}
