<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSubject extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'class_id',
        'subject_id',
        'max_marks',
        'pass_marks',
        'exam_date',
        'start_time',
        'end_time',
    ];

    protected function casts(): array
    {
        return [
            'exam_date' => 'date',
            'max_marks' => 'decimal:2',
            'pass_marks' => 'decimal:2',
        ];
    }

    /**
     * Parent examination.
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Target grade/class for this subject paper.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Subject being examined.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Student results recorded for this exam subject paper.
     */
    public function results(): HasMany
    {
        return $this->hasMany(ExamResult::class);
    }

    /**
     * Validate and upsert marks for a list of students, computing grades server-side.
     *
     * @param  array<int, array<string, mixed>>  $entries
     */
    public function saveStudentMarks(array $entries): int
    {
        $maxMarks = (float) $this->max_marks;
        $saved = 0;

        foreach ($entries as $entry) {
            $isAbsent = ! empty($entry['is_absent']);
            $marksObtained = (! $isAbsent && isset($entry['marks_obtained']) && $entry['marks_obtained'] !== '')
                ? round((float) $entry['marks_obtained'], 2)
                : null;

            if ($isAbsent) {
                $grade = 'AB';
                $gradePoint = 0.00;
            } elseif ($marksObtained !== null && $maxMarks > 0) {
                $percentage = ($marksObtained / $maxMarks) * 100;
                $scale = GradingScale::resolveGrade($percentage);
                $grade = $scale?->grade;
                $gradePoint = $scale?->grade_point;
            } else {
                // Skip completely blank non-absent rows so ungraded students stay unrecorded
                continue;
            }

            ExamResult::updateOrCreate(
                [
                    'exam_subject_id' => $this->id,
                    'student_id' => $entry['student_id'],
                ],
                [
                    'marks_obtained' => $marksObtained,
                    'is_absent' => $isAbsent,
                    'grade' => $grade,
                    'grade_point' => $gradePoint,
                    'remarks' => $entry['remarks'] ?? null,
                ]
            );

            $saved++;
        }

        return $saved;
    }
}
