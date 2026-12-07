<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /**
     * Display announcements published to parents and guardians.
     */
    public function index(): View
    {
        $announcements = Announcement::with('publisher')
            ->published()
            ->visibleTo('parent')
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('parent.announcements.index', compact('announcements'));
    }
}
