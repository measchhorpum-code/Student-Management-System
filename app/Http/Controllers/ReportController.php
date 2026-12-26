<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Student;
use App\Support\TeacherAccess;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, TeacherAccess $teacherAccess)
    {
        $isTeacher = $request->user()->role === 'teacher';
        $classIds = $isTeacher ? $teacherAccess->classIds($request->user()) : null;

        return view('reports.index', [
            'studentCount' => $this->studentsQuery($classIds)->count(),
            'attendanceCount' => $this->attendanceQuery($classIds)->count(),
            'paymentCount' => $isTeacher ? 0 : Payment::count(),
            'revenue' => $isTeacher ? 0 : Payment::sum('amount'),
            'canViewFinance' => in_array($request->user()->role, ['super_admin', 'school_admin', 'accountant'], true),
        ]);
    }

    public function studentsCsv(Request $request, TeacherAccess $teacherAccess): StreamedResponse
    {
        $classIds = $request->user()->role === 'teacher'
            ? $teacherAccess->classIds($request->user())
            : null;
        $filename = 'student-report-'.$this->timestamp().'.csv';

        return response()->streamDownload(function () use ($classIds) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [__('Student ID'), __('First Name'), __('Last Name'), __('Gender'), __('Class'), __('Academic Year'), __('Status')]);
            $this->studentsQuery($classIds)->with(['schoolClass', 'academicYear'])->chunk(200, function ($students) use ($out) {
                foreach ($students as $student) {
                    fputcsv($out, array_map([$this, 'safeCsvValue'], [$student->student_id, $student->first_name, $student->last_name, __($student->gender), $student->schoolClass?->name, $student->academicYear?->name, __(ucfirst($student->status))]));
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function paymentsCsv(): StreamedResponse
    {
        $filename = 'payment-report-'.$this->timestamp().'.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [__('Reference'), __('Student'), __('Fee'), __('Amount'), __('Method'), __('Status'), __('Paid At')]);
            Payment::with('studentFee.student', 'studentFee.feeCategory')->chunk(200, function ($payments) use ($out) {
                foreach ($payments as $payment) {
                    fputcsv($out, array_map([$this, 'safeCsvValue'], [$payment->reference, $payment->studentFee?->student?->full_name, $payment->studentFee?->feeCategory?->name, $payment->amount, __($payment->payment_method), __(ucfirst($payment->status)), $payment->paid_at?->format('Y-m-d H:i:s')]));
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function printStudents(Request $request, TeacherAccess $teacherAccess)
    {
        $classIds = $request->user()->role === 'teacher'
            ? $teacherAccess->classIds($request->user())
            : null;
        $students = $this->studentsQuery($classIds)->with(['schoolClass', 'academicYear'])->latest()->get();

        return view('reports.print-students', compact('students'));
    }

    private function studentsQuery(?array $classIds): Builder
    {
        return Student::query()->when($classIds !== null, fn (Builder $query) => $query->whereIn('school_class_id', $classIds));
    }

    private function attendanceQuery(?array $classIds): Builder
    {
        return Attendance::query()->when($classIds !== null, fn (Builder $query) => $query->whereIn('school_class_id', $classIds));
    }

    private function timestamp(): string
    {
        return now()->format('Ymd-His');
    }

    private function safeCsvValue(mixed $value): mixed
    {
        if (is_string($value) && preg_match('/^[\t\r\n ]*[=+\-@]/', $value)) {
            return "'".$value;
        }

        return $value;
    }
}
