<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /**
     * Display announcements published to teachers.
     */
    public function index(): View
    {
        $announcements = Announcement::with('publisher')
            ->published()
            ->visibleTo('teacher')
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('teacher.announcements.index', compact('announcements'));
    }
}
