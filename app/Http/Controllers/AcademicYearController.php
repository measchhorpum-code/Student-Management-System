<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicYearController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::latest('start_date')->paginate(12);

        return view('academic-years.index', compact('academicYears'));
    }

    public function create()
    {
        return view('academic-years.form', ['academicYear' => new AcademicYear]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:academic_years,name',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_current' => 'sometimes|boolean',
            'status' => 'required|in:active,inactive',
        ]);
        $data['is_current'] = $request->boolean('is_current');

        DB::transaction(function () use ($data) {
            if ($data['is_current']) {
                AcademicYear::where('is_current', true)->update(['is_current' => false]);
            }
            AcademicYear::create($data);
        });

        return redirect()->route('academic-years.index')->with('success', __('Academic year created successfully.'));
    }

    public function edit(AcademicYear $academicYear)
    {
        return view('academic-years.form', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:academic_years,name,'.$academicYear->id,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_current' => 'sometimes|boolean',
            'status' => 'required|in:active,inactive',
        ]);
        $data['is_current'] = $request->boolean('is_current');

        DB::transaction(function () use ($data, $academicYear) {
            if ($data['is_current']) {
                AcademicYear::whereKeyNot($academicYear->id)->update(['is_current' => false]);
            }
            $academicYear->update($data);
        });

        return redirect()->route('academic-years.index')->with('success', __('Academic year updated successfully.'));
    }

    public function destroy(AcademicYear $academicYear)
    {
        if ($academicYear->classes()->exists()
            || $academicYear->students()->exists()
            || $academicYear->examinations()->exists()
            || $academicYear->studentFees()->exists()) {
            return back()->withErrors(__('Reassign classes and students before deleting this academic year.'));
        }
        $academicYear->delete();

        return back()->with('success', __('Academic year deleted successfully.'));
    }
}
