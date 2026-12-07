<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /**
     * Display announcements published to students.
     */
    public function index(): View
    {
        $announcements = Announcement::with('publisher')
            ->published()
            ->visibleTo('student')
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('student.announcements.index', compact('announcements'));
    }
}
