<?php

namespace App\Http\Controllers;

use App\Models\{Examination,ExamSubject,GradingScale,StudentScore,Subject};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    public function scales()
    {
        $scales = GradingScale::orderByDesc('minimum_percentage')->get();
        return view('examinations.scales', compact('scales'));
    }

    public function storeScale(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'minimum_percentage' => 'required|numeric|min:0|max:100',
            'maximum_percentage' => 'required|numeric|min:0|max:100|gte:minimum_percentage',
            'grade' => 'required|string|max:10',
            'remark' => 'nullable|string|max:100',
        ]);
        GradingScale::create($data);
        return back()->with('success', 'Grading scale added successfully.');
    }

    public function scores(Examination $examination)
    {
        $subjects = $examination->school_class_id
            ? Subject::where('school_class_id', $examination->school_class_id)->get()
            : Subject::get();
        $students = $examination->schoolClass
            ? $examination->schoolClass->students()->get()
            : collect();
        $scores = StudentScore::where('examination_id', $examination->id)->get()
            ->keyBy(fn ($score) => $score->student_id . '-' . $score->subject_id);
        return view('examinations.scores', compact('examination', 'subjects', 'students', 'scores'));
    }

    public function storeScores(Request $request, Examination $examination)
    {
        $data = $request->validate([
            'scores' => 'required|array',
            'scores.*.*' => 'nullable|numeric|min:0',
            'max_marks' => 'required|numeric|min:1',
        ]);

        DB::transaction(function () use ($data, $examination) {
            foreach ($data['scores'] as $studentId => $subjects) {
                foreach ($subjects as $subjectId => $marks) {
                    if ($marks === null || $marks === '') {
                        continue;
                    }
                    if ((float) $marks > (float) $data['max_marks']) {
                        abort(422, 'Marks cannot exceed the maximum marks.');
                    }
                    $percentage = ((float) $marks / (float) $data['max_marks']) * 100;
                    $scale = GradingScale::where('minimum_percentage', '<=', $percentage)
                        ->where('maximum_percentage', '>=', $percentage)
                        ->first();
                    StudentScore::updateOrCreate(
                        ['examination_id' => $examination->id, 'subject_id' => $subjectId, 'student_id' => $studentId],
                        ['marks' => $marks, 'percentage' => $percentage, 'grade' => $scale?->grade]
                    );
                }
            }
        });

        return back()->with('success', 'Student scores saved successfully.');
    }
}
