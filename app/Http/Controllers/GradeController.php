<?php

namespace App\Http\Controllers;

use App\Models\Examination;
use App\Models\GradingScale;
use App\Models\StudentScore;
use App\Models\Subject;
use App\Support\TeacherAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradeController extends Controller
{
    public function scales()
    {
        $scales = GradingScale::orderByDesc('minimum_percentage')->get();

        return view('examinations.scales', compact('scales'));
    }

    public function storeScale(Request $request)
    {
        GradingScale::create($this->validateScale($request));

        return back()->with('success', __('Grading scale added successfully.'));
    }

    public function updateScale(Request $request, GradingScale $gradingScale)
    {
        $gradingScale->update($this->validateScale($request));

        return back()->with('success', __('Grading scale updated successfully.'));
    }

    private function validateScale(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'minimum_percentage' => 'required|numeric|min:0|max:100',
            'maximum_percentage' => 'required|numeric|min:0|max:100|gte:minimum_percentage',
            'grade' => 'required|string|max:10',
            'remark' => 'nullable|string|max:100',
        ]);
    }

    public function destroyScale(GradingScale $gradingScale)
    {
        $gradingScale->delete();

        return back()->with('success', __('Grading scale deleted successfully.'));
    }

    public function scores(Request $request, Examination $examination, TeacherAccess $teacherAccess)
    {
        $teacherAccess->ensureCanAccessClass($request->user(), $examination->school_class_id);
        $subjects = $examination->school_class_id
            ? Subject::where('school_class_id', $examination->school_class_id)->get()
            : Subject::get();
        $students = $examination->schoolClass
            ? $examination->schoolClass->students()->get()
            : collect();
        $scores = StudentScore::where('examination_id', $examination->id)->get()
            ->keyBy(fn ($score) => $score->student_id.'-'.$score->subject_id);

        return view('examinations.scores', compact('examination', 'subjects', 'students', 'scores'));
    }

    public function storeScores(Request $request, Examination $examination, TeacherAccess $teacherAccess)
    {
        $data = $request->validate([
            'scores' => 'required|array|min:1',
            'scores.*' => 'required|array',
            'scores.*.*' => 'nullable|numeric|min:0',
            'max_marks' => 'required|numeric|min:1',
        ]);
        if (! $examination->school_class_id) {
            throw ValidationException::withMessages([
                'examination' => __('Assign a class to the examination before entering scores.'),
            ]);
        }
        $teacherAccess->ensureCanAccessClass($request->user(), $examination->school_class_id);

        $studentIds = array_keys($data['scores']);
        $subjectIds = collect($data['scores'])->flatMap(fn (array $subjects) => array_keys($subjects))->unique()->all();
        $validStudentCount = $examination->schoolClass->students()
            ->whereIn('id', $studentIds)
            ->count();
        $validSubjectCount = Subject::where('school_class_id', $examination->school_class_id)
            ->whereIn('id', $subjectIds)
            ->count();

        if ($validStudentCount !== count($studentIds) || $validSubjectCount !== count($subjectIds)) {
            throw ValidationException::withMessages([
                'scores' => __('Scores contain students or subjects not assigned to this examination.'),
            ]);
        }

        DB::transaction(function () use ($data, $examination) {
            foreach ($data['scores'] as $studentId => $subjects) {
                foreach ($subjects as $subjectId => $marks) {
                    if ($marks === null || $marks === '') {
                        continue;
                    }
                    if ((float) $marks > (float) $data['max_marks']) {
                        abort(422, __('Marks cannot exceed the maximum marks.'));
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

        return back()->with('success', __('Student scores saved successfully.'));
    }

    public function destroyScore(Request $request, Examination $examination, StudentScore $studentScore, TeacherAccess $teacherAccess)
    {
        abort_unless((int) $studentScore->examination_id === $examination->id, 404);
        $teacherAccess->ensureCanAccessClass($request->user(), $examination->school_class_id);
        $studentScore->delete();

        return back()->with('success', __('Student score deleted successfully.'));
    }
}
