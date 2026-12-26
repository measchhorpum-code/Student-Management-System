<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\FeeCategory;
use App\Models\Student;
use App\Models\StudentFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentFeeController extends Controller
{
    public function index()
    {
        $fees = StudentFee::with(['student', 'feeCategory', 'academicYear', 'payments'])
            ->latest()
            ->paginate(12);
        $students = Student::where('status', 'active')->get();
        $categories = FeeCategory::whereNull('deleted_at')->get();
        $academicYears = AcademicYear::where('status', 'active')->get();

        return view('finance.student-fees', compact('fees', 'students', 'categories', 'academicYears'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_category_id' => 'required|exists:fee_categories,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
        ]);
        StudentFee::create($data);

        return back()->with('success', __('Student fee assigned successfully.'));
    }

    public function update(Request $request, StudentFee $studentFee)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($data, $studentFee) {
            $lockedStudentFee = StudentFee::query()->lockForUpdate()->findOrFail($studentFee->id);
            if ((float) $data['amount'] < $lockedStudentFee->paidAmount()) {
                throw ValidationException::withMessages([
                    'amount' => __('Fee amount cannot be less than payments already recorded.'),
                ]);
            }

            $lockedStudentFee->update($data);
        });

        return back()->with('success', __('Student fee updated successfully.'));
    }

    public function destroy(StudentFee $studentFee)
    {
        if ($studentFee->payments()->exists()) {
            return back()->withErrors(__('Delete or reverse associated payment records before removing this fee.'));
        }
        $studentFee->delete();

        return back()->with('success', __('Student fee removed successfully.'));
    }
}
