<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\ExamSubject;
use App\Models\GradingScale;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamAndResultTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $teacher;
    protected User $studentUser;
    protected User $otherStudentUser;
    protected User $parentUser;
    protected AcademicYear $year;
    protected SchoolClass $class;
    protected ClassSection $sectionA;
    protected ClassSection $sectionB;
    protected Subject $math;
    protected Subject $science;
    protected Student $student;
    protected Student $otherStudent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->teacher = User::factory()->teacher()->create();
        $this->studentUser = User::factory()->create(['role' => 'student']);
        $this->otherStudentUser = User::factory()->create(['role' => 'student']);
        $this->parentUser = User::factory()->parent()->create();

        $this->year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_current' => true,
            'status' => 'active',
        ]);

        $this->class = SchoolClass::create(['name' => 'Grade 10', 'numeric_level' => 10]);
        $this->sectionA = ClassSection::create(['class_id' => $this->class->id, 'name' => 'Section A', 'capacity' => 35]);
        $this->sectionB = ClassSection::create(['class_id' => $this->class->id, 'name' => 'Section B', 'capacity' => 35]);

        $this->math = Subject::create(['name' => 'Mathematics', 'code' => 'MTH-101', 'type' => 'theory']);
        $this->science = Subject::create(['name' => 'Science', 'code' => 'SCI-101', 'type' => 'composite']);

        $this->student = Student::create([
            'user_id' => $this->studentUser->id,
            'admission_number' => 'STU-EX-01',
            'first_name' => 'Alexander',
            'last_name' => 'Hayes',
            'gender' => 'male',
            'date_of_birth' => '2010-05-14',
            'admission_date' => '2026-04-01',
            'status' => 'active',
        ]);

        $this->otherStudent = Student::create([
            'user_id' => $this->otherStudentUser->id,
            'admission_number' => 'STU-EX-02',
            'first_name' => 'Emily',
            'last_name' => 'Chen',
            'gender' => 'female',
            'date_of_birth' => '2010-09-20',
            'admission_date' => '2026-04-01',
            'status' => 'active',
        ]);

        Enrollment::create([
            'student_id' => $this->studentUser->id,
            'academic_year_id' => $this->year->id,
            'class_section_id' => $this->sectionA->id,
            'roll_number' => '10A-01',
            'status' => 'enrolled',
        ]);

        Enrollment::create([
            'student_id' => $this->otherStudentUser->id,
            'academic_year_id' => $this->year->id,
            'class_section_id' => $this->sectionB->id,
            'roll_number' => '10B-01',
            'status' => 'enrolled',
        ]);

        $guardian = Guardian::create([
            'user_id' => $this->parentUser->id,
            'first_name' => 'Marcus',
            'last_name' => 'Hayes',
            'relationship' => 'Father',
            'phone' => '+1-555-0100',
        ]);
        $this->student->guardians()->attach($guardian->id, ['relation_type' => 'father', 'is_primary' => true]);

        // Seed grading bands
        GradingScale::create(['grade' => 'A+', 'min_percentage' => 90, 'max_percentage' => 100, 'grade_point' => 4.00, 'remarks' => 'Outstanding']);
        GradingScale::create(['grade' => 'A',  'min_percentage' => 80, 'max_percentage' => 89.99, 'grade_point' => 3.60, 'remarks' => 'Excellent']);
        GradingScale::create(['grade' => 'B',  'min_percentage' => 60, 'max_percentage' => 79.99, 'grade_point' => 3.00, 'remarks' => 'Good']);
        GradingScale::create(['grade' => 'C',  'min_percentage' => 40, 'max_percentage' => 59.99, 'grade_point' => 2.00, 'remarks' => 'Pass']);
        GradingScale::create(['grade' => 'F',  'min_percentage' => 0,  'max_percentage' => 39.99, 'grade_point' => 0.00, 'remarks' => 'Fail']);
    }

    public function test_admin_can_create_exam_and_attach_subject_papers(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/exams', [
            'academic_year_id' => $this->year->id,
            'name' => 'First Term Exam',
            'term' => 'First Term',
            'start_date' => '2026-08-01',
            'end_date' => '2026-08-10',
            'status' => 'scheduled',
        ]);

        $exam = Exam::where('name', 'First Term Exam')->first();
        $this->assertNotNull($exam);
        $response->assertRedirect("/admin/exams/{$exam->id}");

        $subjectRes = $this->actingAs($this->admin)->post("/admin/exams/{$exam->id}/subjects", [
            'class_id' => $this->class->id,
            'subject_id' => $this->math->id,
            'max_marks' => 100,
            'pass_marks' => 40,
            'exam_date' => '2026-08-02',
        ]);
        $subjectRes->assertRedirect("/admin/exams/{$exam->id}");
        $this->assertDatabaseHas('exam_subjects', [
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->math->id,
        ]);
    }

    public function test_invalid_pass_marks_and_duplicate_subject_paper_are_rejected(): void
    {
        $exam = Exam::create([
            'academic_year_id' => $this->year->id,
            'name' => 'Validation Exam',
            'term' => 'Mid Term',
            'start_date' => '2026-09-01',
            'end_date' => '2026-09-05',
            'status' => 'draft',
        ]);

        // pass_marks > max_marks should fail
        $badPass = $this->actingAs($this->admin)->post("/admin/exams/{$exam->id}/subjects", [
            'class_id' => $this->class->id,
            'subject_id' => $this->math->id,
            'max_marks' => 50,
            'pass_marks' => 60,
        ]);
        $badPass->assertSessionHasErrors('pass_marks');

        // Create valid paper, then reject duplicate
        ExamSubject::create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->math->id,
            'max_marks' => 100,
            'pass_marks' => 40,
        ]);

        $dup = $this->actingAs($this->admin)->post("/admin/exams/{$exam->id}/subjects", [
            'class_id' => $this->class->id,
            'subject_id' => $this->math->id,
            'max_marks' => 100,
            'pass_marks' => 40,
        ]);
        $dup->assertSessionHasErrors('subject_id');
    }

    public function test_marks_validation_and_automatic_grade_calculation(): void
    {
        $exam = Exam::create([
            'academic_year_id' => $this->year->id,
            'name' => 'Midterm 2026',
            'term' => 'Mid Term',
            'start_date' => '2026-09-10',
            'end_date' => '2026-09-15',
            'status' => 'ongoing',
        ]);

        $paper = ExamSubject::create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->math->id,
            'max_marks' => 80,
            'pass_marks' => 32,
        ]);

        // Marks > max_marks (90 > 80) must be rejected
        $invalid = $this->actingAs($this->admin)->post("/admin/exams/{$exam->id}/subjects/{$paper->id}/marks", [
            'entries' => [
                ['student_id' => $this->student->id, 'marks_obtained' => 90],
            ],
        ]);
        $invalid->assertSessionHasErrors('entries.0.marks_obtained');

        // Valid marks: 72 / 80 = 90% -> A+ (4.00 GPA), and student 2 absent -> AB (0.00)
        $valid = $this->actingAs($this->admin)->post("/admin/exams/{$exam->id}/subjects/{$paper->id}/marks", [
            'entries' => [
                ['student_id' => $this->student->id, 'marks_obtained' => 72],
                ['student_id' => $this->otherStudent->id, 'is_absent' => 1],
            ],
        ]);
        $valid->assertRedirect("/admin/exams/{$exam->id}/subjects/{$paper->id}/marks");

        $this->assertDatabaseHas('exam_results', [
            'exam_subject_id' => $paper->id,
            'student_id' => $this->student->id,
            'marks_obtained' => 72.00,
            'grade' => 'A+',
            'grade_point' => 4.00,
        ]);

        $this->assertDatabaseHas('exam_results', [
            'exam_subject_id' => $paper->id,
            'student_id' => $this->otherStudent->id,
            'is_absent' => 1,
            'grade' => 'AB',
            'grade_point' => 0.00,
        ]);
    }

    public function test_teacher_mark_entry_restrictions_and_publish_lock(): void
    {
        // Teacher teaches Math in Section A ONLY (not Science, and not Section B)
        TeachingAssignment::create([
            'academic_year_id' => $this->year->id,
            'teacher_id' => $this->teacher->id,
            'class_section_id' => $this->sectionA->id,
            'subject_id' => $this->math->id,
        ]);

        $exam = Exam::create([
            'academic_year_id' => $this->year->id,
            'name' => 'Teacher Scope Exam',
            'term' => 'Mid Term',
            'start_date' => '2026-09-10',
            'end_date' => '2026-09-15',
            'status' => 'ongoing',
        ]);

        $mathPaper = ExamSubject::create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->math->id,
            'max_marks' => 100,
            'pass_marks' => 40,
        ]);

        $sciencePaper = ExamSubject::create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->science->id,
            'max_marks' => 100,
            'pass_marks' => 40,
        ]);

        // Unassigned subject -> HTTP 403
        $this->actingAs($this->teacher)
            ->get("/teacher/exams/{$exam->id}/subjects/{$sciencePaper->id}/marks")
            ->assertStatus(403);

        // Tampering POST to grade Section B student -> HTTP 403
        $this->actingAs($this->teacher)
            ->post("/teacher/exams/{$exam->id}/subjects/{$mathPaper->id}/marks", [
                'entries' => [
                    ['student_id' => $this->otherStudent->id, 'marks_obtained' => 85],
                ],
            ])
            ->assertStatus(403);

        // Authorized Section A student -> succeeds
        $this->actingAs($this->teacher)
            ->post("/teacher/exams/{$exam->id}/subjects/{$mathPaper->id}/marks", [
                'entries' => [
                    ['student_id' => $this->student->id, 'marks_obtained' => 85],
                ],
            ])
            ->assertRedirect("/teacher/exams/{$exam->id}/subjects/{$mathPaper->id}/marks");

        $this->assertDatabaseHas('exam_results', [
            'exam_subject_id' => $mathPaper->id,
            'student_id' => $this->student->id,
            'grade' => 'A',
        ]);

        // Once published, teacher cannot edit marks
        $exam->update(['status' => 'published']);
        $this->actingAs($this->teacher)
            ->post("/teacher/exams/{$exam->id}/subjects/{$mathPaper->id}/marks", [
                'entries' => [
                    ['student_id' => $this->student->id, 'marks_obtained' => 99],
                ],
            ])
            ->assertStatus(403);
    }

    public function test_unpublished_results_remain_restricted_and_published_results_accessible_to_authorized_users(): void
    {
        $exam = Exam::create([
            'academic_year_id' => $this->year->id,
            'name' => 'Visibility Exam',
            'term' => 'Final Term',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-10',
            'status' => 'completed', // Not published yet
        ]);

        $paper = ExamSubject::create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->math->id,
            'max_marks' => 100,
            'pass_marks' => 40,
        ]);

        $paper->saveStudentMarks([
            ['student_id' => $this->student->id, 'marks_obtained' => 91],
        ]);

        // Unpublished -> student & parent blocked (403)
        $this->actingAs($this->studentUser)->get("/student/results/{$exam->id}")->assertStatus(403);
        $this->actingAs($this->parentUser)->get("/parent/results/{$exam->id}/students/{$this->student->id}")->assertStatus(403);

        // Publish exam
        $this->actingAs($this->admin)->patch("/admin/exams/{$exam->id}/status", ['status' => 'published']);

        // Student sees own published report card
        $studentView = $this->actingAs($this->studentUser)->get("/student/results/{$exam->id}");
        $studentView->assertStatus(200);
        $studentView->assertSee('Alexander Hayes');
        $studentView->assertSee('91.0');
        $studentView->assertSee('A+');

        // Parent sees linked child's published report card
        $parentView = $this->actingAs($this->parentUser)->get("/parent/results/{$exam->id}/students/{$this->student->id}");
        $parentView->assertStatus(200);
        $parentView->assertSee('Alexander Hayes');

        // Parent CANNOT view an unrelated child's report card (IDOR check)
        $this->actingAs($this->parentUser)
            ->get("/parent/results/{$exam->id}/students/{$this->otherStudent->id}")
            ->assertStatus(403);
    }

    public function test_grading_scale_rejects_overlapping_ranges(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/grading-scales', [
            'grade' => 'A-',
            'min_percentage' => 85,
            'max_percentage' => 92,
            'grade_point' => 3.70,
        ]);

        $response->assertSessionHasErrors('min_percentage');
    }
}
