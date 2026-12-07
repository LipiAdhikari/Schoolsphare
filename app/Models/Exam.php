<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'name',
        'term',
        'start_date',
        'end_date',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Academic year in which this exam is conducted.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Subject assessment papers scheduled for this exam.
     */
    public function examSubjects(): HasMany
    {
        return $this->hasMany(ExamSubject::class);
    }

    /**
     * Scope query to only published exams.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Determine whether results for this exam are published.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Aggregate subject results, GPA, and pass/fail status for a student's report card.
     *
     * @return array<string, mixed>
     */
    public function buildReportCardForStudent(Student $student): array
    {
        $enrollment = $student->enrollments()
            ->with('classSection.schoolClass')
            ->where('academic_year_id', $this->academic_year_id)
            ->first();

        $examSubjectsQuery = $this->examSubjects()
            ->with(['subject', 'schoolClass', 'results' => fn ($q) => $q->where('student_id', $student->id)])
            ->orderBy('exam_date')
            ->orderBy('id');

        if ($enrollment && $enrollment->classSection) {
            $examSubjectsQuery->where('class_id', $enrollment->classSection->class_id);
        } else {
            $examSubjectsQuery->whereHas('results', fn ($q) => $q->where('student_id', $student->id));
        }

        $examSubjects = $examSubjectsQuery->get();

        $rows = [];
        $totalMax = 0.0;
        $totalObtained = 0.0;
        $gpaSum = 0.0;
        $gradedCount = 0;
        $hasFailure = false;

        foreach ($examSubjects as $paper) {
            $result = $paper->results->first();
            $maxMarks = (float) $paper->max_marks;
            $passMarks = (float) $paper->pass_marks;
            $totalMax += $maxMarks;

            $isAbsent = $result ? $result->is_absent : false;
            $marks = ($result && ! $isAbsent && $result->marks_obtained !== null) ? (float) $result->marks_obtained : null;

            if ($marks !== null) {
                $totalObtained += $marks;
            }

            $passed = $result ? $result->isPassed() : false;
            if (! $result || ! $passed) {
                $hasFailure = true;
            }

            if ($result && $result->grade_point !== null) {
                $gpaSum += (float) $result->grade_point;
                $gradedCount++;
            }

            $rows[] = [
                'exam_subject' => $paper,
                'result' => $result,
                'max_marks' => $maxMarks,
                'pass_marks' => $passMarks,
                'marks_obtained' => $marks,
                'is_absent' => $isAbsent,
                'grade' => $result?->grade ?? ($isAbsent ? 'AB' : '—'),
                'grade_point' => $result?->grade_point,
                'passed' => $passed,
                'remarks' => $result?->remarks,
            ];
        }

        $overallPercentage = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 2) : 0.0;
        $gpa = $gradedCount > 0 ? round($gpaSum / $gradedCount, 2) : 0.0;
        $overallScale = $totalMax > 0 ? GradingScale::resolveGrade($overallPercentage) : null;

        return [
            'exam' => $this,
            'student' => $student,
            'enrollment' => $enrollment,
            'rows' => $rows,
            'total_max' => $totalMax,
            'total_obtained' => $totalObtained,
            'percentage' => $overallPercentage,
            'gpa' => $gpa,
            'overall_grade' => $hasFailure && count($rows) > 0 ? 'F' : ($overallScale?->grade ?? '—'),
            'overall_remarks' => $hasFailure && count($rows) > 0 ? 'Needs Improvement' : ($overallScale?->remarks ?? '—'),
            'passed_all' => count($rows) > 0 && ! $hasFailure,
        ];
    }
}
