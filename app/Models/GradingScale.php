<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradingScale extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade',
        'min_percentage',
        'max_percentage',
        'grade_point',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'min_percentage' => 'decimal:2',
            'max_percentage' => 'decimal:2',
            'grade_point' => 'decimal:2',
        ];
    }

    /**
     * Resolve the matching grading scale entry for a percentage score.
     */
    public static function resolveGrade(float $percentage): ?self
    {
        $rounded = round($percentage, 2);

        return static::query()
            ->where('min_percentage', '<=', $rounded)
            ->where('max_percentage', '>=', $rounded)
            ->orderByDesc('min_percentage')
            ->first();
    }
}
