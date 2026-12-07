<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Exam;
use App\Models\ExamSubject;
use App\Models\GradingScale;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Database\Seeders\Concerns\PreventsProductionSeeding;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    use PreventsProductionSeeding;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->guardDemoData();

        // 1. Default Configurable Grading Scale
        $scales = [
            ['grade' => 'A+', 'min_percentage' => 90.00, 'max_percentage' => 100.00, 'grade_point' => 4.00, 'remarks' => 'Outstanding'],
            ['grade' => 'A',  'min_percentage' => 80.00, 'max_percentage' => 89.99,  'grade_point' => 3.60, 'remarks' => 'Excellent'],
            ['grade' => 'B+', 'min_percentage' => 70.00, 'max_percentage' => 79.99,  'grade_point' => 3.20, 'remarks' => 'Very Good'],
            ['grade' => 'B',  'min_percentage' => 60.00, 'max_percentage' => 69.99,  'grade_point' => 2.80, 'remarks' => 'Good'],
            ['grade' => 'C+', 'min_percentage' => 50.00, 'max_percentage' => 59.99,  'grade_point' => 2.40, 'remarks' => 'Satisfactory'],
            ['grade' => 'C',  'min_percentage' => 40.00, 'max_percentage' => 49.99,  'grade_point' => 2.00, 'remarks' => 'Acceptable'],
            ['grade' => 'F',  'min_percentage' => 0.00,  'max_percentage' => 39.99,  'grade_point' => 0.00, 'remarks' => 'Fail'],
        ];

        foreach ($scales as $scale) {
            GradingScale::updateOrCreate(['grade' => $scale['grade']], $scale);
        }

        $currentYear = AcademicYear::current()->first();
        $grade10 = SchoolClass::where('numeric_level', 10)->first();
        $math = Subject::where('code', 'MTH-101')->first();
        $science = Subject::where('code', 'SCI-101')->first();
        $alexander = Student::where('admission_number', 'STU-2026-0001')->first();

        if (! $currentYear || ! $grade10) {
            return;
        }

        // 2. Published Midterm Examination
        $midterm = Exam::updateOrCreate(
            [
                'academic_year_id' => $currentYear->id,
                'name' => 'Midterm Examinations 2026',
            ],
            [
                'term' => 'Mid Term',
                'start_date' => '2026-09-10',
                'end_date' => '2026-09-18',
                'status' => 'published',
                'description' => 'First semester midterm assessment.',
            ]
        );

        if ($math) {
            $mathPaper = ExamSubject::updateOrCreate(
                [
                    'exam_id' => $midterm->id,
                    'class_id' => $grade10->id,
                    'subject_id' => $math->id,
                ],
                [
                    'max_marks' => 100.00,
                    'pass_marks' => 40.00,
                    'exam_date' => '2026-09-10',
                    'start_time' => '09:00:00',
                    'end_time' => '12:00:00',
                ]
            );

            if ($alexander) {
                $mathPaper->saveStudentMarks([
                    ['student_id' => $alexander->id, 'marks_obtained' => 88, 'remarks' => 'Strong analytical reasoning'],
                ]);
            }
        }

        if ($science) {
            $sciencePaper = ExamSubject::updateOrCreate(
                [
                    'exam_id' => $midterm->id,
                    'class_id' => $grade10->id,
                    'subject_id' => $science->id,
                ],
                [
                    'max_marks' => 100.00,
                    'pass_marks' => 40.00,
                    'exam_date' => '2026-09-12',
                    'start_time' => '09:00:00',
                    'end_time' => '12:00:00',
                ]
            );

            if ($alexander) {
                $sciencePaper->saveStudentMarks([
                    ['student_id' => $alexander->id, 'marks_obtained' => 92, 'remarks' => 'Excellent lab accuracy'],
                ]);
            }
        }

        // 3. Upcoming Scheduled Examination (for teacher mark entry testing)
        $finalExam = Exam::updateOrCreate(
            [
                'academic_year_id' => $currentYear->id,
                'name' => 'Final Term Examinations 2027',
            ],
            [
                'term' => 'Final Term',
                'start_date' => '2027-03-01',
                'end_date' => '2027-03-12',
                'status' => 'scheduled',
                'description' => 'Annual promotion examinations.',
            ]
        );

        if ($math) {
            ExamSubject::updateOrCreate(
                [
                    'exam_id' => $finalExam->id,
                    'class_id' => $grade10->id,
                    'subject_id' => $math->id,
                ],
                [
                    'max_marks' => 100.00,
                    'pass_marks' => 40.00,
                    'exam_date' => '2027-03-01',
                    'start_time' => '09:00:00',
                    'end_time' => '12:00:00',
                ]
            );
        }
    }
}
