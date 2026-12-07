<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\TimetableEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimetableAndAnnouncementTest extends TestCase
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
    protected TeachingAssignment $assignmentA;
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

        $this->assignmentA = TeachingAssignment::create([
            'academic_year_id' => $this->year->id,
            'teacher_id' => $this->teacher->id,
            'class_section_id' => $this->sectionA->id,
            'subject_id' => $this->math->id,
        ]);

        $this->student = Student::create([
            'user_id' => $this->studentUser->id,
            'admission_number' => 'STU-TT-01',
            'first_name' => 'Alexander',
            'last_name' => 'Hayes',
            'gender' => 'male',
            'date_of_birth' => '2010-05-14',
            'admission_date' => '2026-04-01',
            'status' => 'active',
        ]);

        $this->otherStudent = Student::create([
            'user_id' => $this->otherStudentUser->id,
            'admission_number' => 'STU-TT-02',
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
    }

    private function schedule(array $overrides = [])
    {
        return $this->actingAs($this->admin)->post('/admin/timetables', array_merge([
            'academic_year_id' => $this->year->id,
            'teaching_assignment_id' => $this->assignmentA->id,
            'day_of_week' => 1,
            'start_time' => '09:00',
            'end_time' => '10:00',
            'room_number' => 'Room 101',
        ], $overrides));
    }

    public function test_admin_can_schedule_a_lesson_for_a_valid_allocation(): void
    {
        $this->schedule()->assertRedirect();

        $entry = TimetableEntry::query()->sole();

        $this->assertSame($this->sectionA->id, $entry->class_section_id);
        $this->assertSame($this->teacher->id, $entry->teacher_id);
        $this->assertSame('09:00:00', $entry->start_time);
        $this->assertSame('10:00:00', $entry->end_time);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'created',
            'auditable_type' => TimetableEntry::class,
            'auditable_id' => $entry->id,
        ]);
    }

    public function test_overlapping_section_lesson_is_rejected(): void
    {
        $this->schedule()->assertRedirect();

        $this->schedule([
            'start_time' => '09:30',
            'end_time' => '10:30',
        ])->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('timetable_entries', 1);
    }

    public function test_overlapping_teacher_lesson_in_another_section_is_rejected(): void
    {
        $assignmentB = TeachingAssignment::create([
            'academic_year_id' => $this->year->id,
            'teacher_id' => $this->teacher->id,
            'class_section_id' => $this->sectionB->id,
            'subject_id' => $this->science->id,
        ]);

        $this->schedule()->assertRedirect();

        $this->schedule([
            'teaching_assignment_id' => $assignmentB->id,
            'start_time' => '09:30',
            'end_time' => '10:30',
        ])->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('timetable_entries', 1);
    }

    public function test_non_overlapping_adjacent_lessons_are_allowed(): void
    {
        $this->schedule()->assertRedirect();

        // 10:00-11:00 starts exactly when the first lesson ends: not an overlap.
        $this->schedule([
            'start_time' => '10:00',
            'end_time' => '11:00',
        ])->assertRedirect();

        $this->assertDatabaseCount('timetable_entries', 2);
    }

    public function test_allocation_from_a_different_academic_year_is_rejected(): void
    {
        $otherYear = AcademicYear::create([
            'name' => '2025-2026',
            'start_date' => '2025-04-01',
            'end_date' => '2026-03-31',
            'is_current' => false,
            'status' => 'active',
        ]);

        $otherAssignment = TeachingAssignment::create([
            'academic_year_id' => $otherYear->id,
            'teacher_id' => $this->teacher->id,
            'class_section_id' => $this->sectionA->id,
            'subject_id' => $this->science->id,
        ]);

        $this->schedule([
            'teaching_assignment_id' => $otherAssignment->id,
        ])->assertSessionHasErrors('teaching_assignment_id');

        $this->assertDatabaseCount('timetable_entries', 0);
    }

    public function test_role_timetables_show_the_relevant_lessons(): void
    {
        $this->schedule()->assertRedirect();

        $teacherView = $this->actingAs($this->teacher)->get('/teacher/timetable');
        $teacherView->assertOk();
        $teacherView->assertSee('Mathematics');
        $teacherView->assertSee('Section A');

        $studentView = $this->actingAs($this->studentUser)->get('/student/timetable');
        $studentView->assertOk();
        $studentView->assertSee('Mathematics');
        $studentView->assertSee('Room 101');

        $parentView = $this->actingAs($this->parentUser)->get('/parent/timetable');
        $parentView->assertOk();
        $parentView->assertSee('Mathematics');

        // A guardian cannot select an unrelated child.
        $this->actingAs($this->parentUser)
            ->get("/parent/timetable?student_id={$this->otherStudent->id}")
            ->assertStatus(403);
    }

    public function test_announcement_visibility_respects_audience_publish_state_and_expiry(): void
    {
        $publisher = $this->admin;

        Announcement::create([
            'title' => 'All School Notice',
            'content' => 'Visible to everyone.',
            'published_by_user_id' => $publisher->id,
            'target_role' => 'all',
            'published_at' => now()->subHour(),
            'status' => 'published',
        ]);

        Announcement::create([
            'title' => 'Teacher Only Notice',
            'content' => 'Only teachers.',
            'published_by_user_id' => $publisher->id,
            'target_role' => 'teacher',
            'published_at' => now()->subHour(),
            'status' => 'published',
        ]);

        Announcement::create([
            'title' => 'Student Only Notice',
            'content' => 'Only students.',
            'published_by_user_id' => $publisher->id,
            'target_role' => 'student',
            'published_at' => now()->subHour(),
            'status' => 'published',
        ]);

        Announcement::create([
            'title' => 'Expired Notice',
            'content' => 'Should be hidden.',
            'published_by_user_id' => $publisher->id,
            'target_role' => 'all',
            'published_at' => now()->subDays(2),
            'expires_at' => now()->subDay(),
            'status' => 'published',
        ]);

        Announcement::create([
            'title' => 'Draft Notice',
            'content' => 'Should be hidden.',
            'published_by_user_id' => $publisher->id,
            'target_role' => 'all',
            'status' => 'draft',
        ]);

        $teacherView = $this->actingAs($this->teacher)->get('/teacher/announcements');
        $teacherView->assertOk();
        $teacherView->assertSee('All School Notice');
        $teacherView->assertSee('Teacher Only Notice');
        $teacherView->assertDontSee('Student Only Notice');
        $teacherView->assertDontSee('Expired Notice');
        $teacherView->assertDontSee('Draft Notice');

        $studentView = $this->actingAs($this->studentUser)->get('/student/announcements');
        $studentView->assertOk();
        $studentView->assertSee('All School Notice');
        $studentView->assertSee('Student Only Notice');
        $studentView->assertDontSee('Teacher Only Notice');
        $studentView->assertDontSee('Draft Notice');

        $parentView = $this->actingAs($this->parentUser)->get('/parent/announcements');
        $parentView->assertOk();
        $parentView->assertSee('All School Notice');
        $parentView->assertDontSee('Teacher Only Notice');
        $parentView->assertDontSee('Student Only Notice');
        $parentView->assertDontSee('Draft Notice');

        // Administrators see every announcement, including drafts and expired ones.
        $adminView = $this->actingAs($this->admin)->get('/admin/announcements');
        $adminView->assertOk();
        $adminView->assertSee('Draft Notice');
        $adminView->assertSee('Expired Notice');
    }

    public function test_admin_can_publish_and_delete_announcements(): void
    {
        $this->actingAs($this->admin)->post('/admin/announcements', [
            'title' => 'Draft Bulletin',
            'content' => 'Draft body.',
            'target_role' => 'all',
            'status' => 'draft',
        ])->assertRedirect('/admin/announcements');

        $announcement = Announcement::query()->sole();
        $this->assertSame('draft', $announcement->status);
        $this->assertNull($announcement->published_at);

        $this->actingAs($this->admin)
            ->patch("/admin/announcements/{$announcement->id}/publish")
            ->assertRedirect('/admin/announcements');

        $announcement->refresh();
        $this->assertSame('published', $announcement->status);
        $this->assertNotNull($announcement->published_at);

        $this->actingAs($this->admin)
            ->delete("/admin/announcements/{$announcement->id}")
            ->assertRedirect('/admin/announcements');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'status_changed']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'deleted']);
    }

    public function test_non_admin_cannot_manage_timetables_or_announcements(): void
    {
        foreach ([$this->teacher, $this->studentUser, $this->parentUser] as $user) {
            $this->actingAs($user)->get('/admin/timetables')->assertStatus(403);
            $this->actingAs($user)->post('/admin/timetables', [])->assertStatus(403);
            $this->actingAs($user)->get('/admin/announcements')->assertStatus(403);
            $this->actingAs($user)->post('/admin/announcements', [])->assertStatus(403);
        }
    }
}
