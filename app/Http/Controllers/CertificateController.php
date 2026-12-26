<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CertificateController extends Controller
{
    public function template(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['nullable', 'integer', 'exists:students,id'],
        ]);
        $students = Student::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'student_id', 'first_name', 'last_name']);
        $selectedStudent = isset($validated['student_id'])
            ? Student::with(['schoolClass', 'academicYear'])->findOrFail($validated['student_id'])
            : null;

        return view('certificates.graduation', [
            ...$this->certificateSettings(),
            'studentName' => $selectedStudent?->full_name ?? 'Student Name',
            'studentId' => $selectedStudent?->student_id ?? 'Student ID',
            'className' => $selectedStudent?->schoolClass?->name ?? ($selectedStudent ? '—' : 'Class Name'),
            'academicYearName' => $selectedStudent?->academicYear?->name ?? ($selectedStudent ? '—' : 'Academic Year'),
            'isTemplate' => true,
            'students' => $students,
            'selectedStudent' => $selectedStudent,
        ]);
    }

    public function index()
    {
        $students = Student::with(['schoolClass', 'academicYear'])
            ->where('status', 'graduated')
            ->latest()
            ->paginate(12);

        return view('certificates.index', compact('students'));
    }

    public function graduation(Student $student)
    {
        abort_unless($student->status === 'graduated', 404);

        $student->load(['schoolClass', 'academicYear']);

        return view('certificates.graduation', [
            ...$this->certificateSettings(),
            'studentName' => $student->full_name,
            'studentId' => $student->student_id,
            'className' => $student->schoolClass?->name ?? '—',
            'academicYearName' => $student->academicYear?->name ?? '—',
            'isTemplate' => false,
        ]);
    }

    /**
     * @return array{
     *     schoolName: string,
     *     schoolAddress: ?string,
     *     schoolLogo: ?string,
     *     issuedDate: string,
     *     principalName: ?string,
     *     certificateEyebrow: string,
     *     certificateTitle: string,
     *     certificateIntro: string,
     *     certificateStatement: string,
     *     certificateSignatoryTitle: string
     * }
     */
    private function certificateSettings(): array
    {
        $settings = Setting::whereIn('key', [
            'school_name',
            'school_address',
            'certificate_logo',
            'principal_name',
            'certificate_eyebrow',
            'certificate_title',
            'certificate_intro',
            'certificate_statement',
            'certificate_signatory_title',
            'certificate_issued_date',
        ])->pluck('value', 'key');
        $schoolName = $settings->get('school_name') ?: 'EduManage School';
        $certificateStatement = $settings->get('certificate_statement')
            ?: 'for successfully completing the academic requirements of :school_name.';
        $issuedDate = $settings->get('certificate_issued_date');

        return [
            'schoolName' => $schoolName,
            'schoolAddress' => $settings->get('school_address'),
            'schoolLogo' => $settings->get('certificate_logo'),
            'issuedDate' => $issuedDate
                ? Carbon::parse($issuedDate)->format('F j, Y')
                : now()->format('F j, Y'),
            'principalName' => $settings->get('principal_name') ?: 'Principal Name',
            'certificateEyebrow' => $settings->get('certificate_eyebrow') ?: 'Official Certificate',
            'certificateTitle' => $settings->get('certificate_title') ?: 'Certificate of Graduation',
            'certificateIntro' => $settings->get('certificate_intro') ?: 'This certificate is proudly presented to',
            'certificateStatement' => str_replace(':school_name', $schoolName, $certificateStatement),
            'certificateSignatoryTitle' => $settings->get('certificate_signatory_title') ?: __('Principal'),
        ];
    }
}
