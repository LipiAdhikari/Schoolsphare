<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_subject_id',
        'student_id',
        'marks_obtained',
        'is_absent',
        'grade',
        'grade_point',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'marks_obtained' => 'decimal:2',
            'is_absent' => 'boolean',
            'grade_point' => 'decimal:2',
        ];
    }

    /**
     * Associated exam subject paper.
     */
    public function examSubject(): BelongsTo
    {
        return $this->belongsTo(ExamSubject::class);
    }

    /**
     * Student who achieved this result.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Determine if the student met the subject pass threshold.
     */
    public function isPassed(): bool
    {
        if ($this->is_absent || $this->marks_obtained === null || ! $this->examSubject) {
            return false;
        }

        return (float) $this->marks_obtained >= (float) $this->examSubject->pass_marks;
    }
}
