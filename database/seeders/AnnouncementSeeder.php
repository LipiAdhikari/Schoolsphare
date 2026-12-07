<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Database\Seeders\Concerns\PreventsProductionSeeding;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    use PreventsProductionSeeding;

    /**
     * Seed a few published notices for different audiences.
     */
    public function run(): void
    {
        $this->guardDemoData();

        $admin = User::where('role', 'admin')->first();

        if (! $admin) {
            return;
        }

        $announcements = [
            [
                'title' => 'Term 1 Parent-Teacher Conference',
                'content' => 'Parent-teacher conferences are scheduled for next Friday. Families can review progress with class teachers and subject specialists. Please arrive ten minutes before your allotted slot.',
                'target_role' => 'all',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Mid-Term Marks Entry Deadline',
                'content' => 'All teachers must finalize and review submitted practical marks before the end of this week. Contact the academic office if a correction is required.',
                'target_role' => 'teacher',
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Second Term Fee Reminder',
                'content' => 'Second term invoices are now available in the family portal. Payments can be made at the front office or by bank transfer. Please include the invoice number as your reference.',
                'target_role' => 'parent',
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'Library Extended Hours',
                'content' => 'The library will remain open until 6:00 PM on weekdays during the examination period. Bring your student ID to borrow reference materials.',
                'target_role' => 'student',
                'published_at' => now()->subHours(20),
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(
                ['title' => $announcement['title']],
                $announcement + [
                    'published_by_user_id' => $admin->id,
                    'status' => 'published',
                    'expires_at' => null,
                ]
            );
        }
    }
}
