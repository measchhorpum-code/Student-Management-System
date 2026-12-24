<?php

namespace App\Http\Controllers;

use App\Models\{AcademicYear,FeeCategory,Student,StudentFee};
use Illuminate\Http\Request;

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
        return back()->with('success', 'Student fee assigned successfully.');
    }

    public function destroy(StudentFee $studentFee)
    {
        if ($studentFee->payments()->exists()) {
            return back()->withErrors('Delete or reverse associated payment records before removing this fee.');
        }
        $studentFee->delete();
        return back()->with('success', 'Student fee removed successfully.');
    }
}
