<?php

namespace App\Support;

use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;

class TeacherAccess
{
    public function teacherFor(User $user): ?Teacher
    {
        return Teacher::query()->where('email', $user->email)->first();
    }

    public function classIds(User $user): array
    {
        $teacher = $this->teacherFor($user);

        if (! $teacher) {
            return [];
        }

        return $teacher->classes()->pluck('id')
            ->merge(Subject::query()->where('teacher_id', $teacher->id)->whereNotNull('school_class_id')->pluck('school_class_id'))
            ->unique()
            ->map(static fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    public function ensureCanAccessClass(User $user, ?int $classId): void
    {
        if ($user->role !== 'teacher') {
            return;
        }

        abort_unless(
            $classId !== null && in_array($classId, $this->classIds($user), true),
            403,
            __('You are not assigned to this class.')
        );
    }

    public function ensureCanAccessSubject(User $user, Subject $subject): void
    {
        if ($user->role !== 'teacher') {
            return;
        }

        $teacher = $this->teacherFor($user);
        abort_unless(
            $teacher && (
                $subject->teacher_id === $teacher->id
                || in_array((int) $subject->school_class_id, $this->classIds($user), true)
            ),
            403,
            __('You are not assigned to this subject.')
        );
    }
}
