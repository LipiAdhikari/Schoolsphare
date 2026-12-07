<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /**
     * Display all announcements with their publishing state.
     */
    public function index(Request $request): View
    {
        $announcements = Announcement::with('publisher')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('target_role'), fn ($query) => $query->where('target_role', $request->input('target_role')))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.announcements.index', compact('announcements'));
    }

    /**
     * Store a new draft or published announcement.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string', 'max:5000'],
            'target_role' => ['required', 'in:all,admin,teacher,student,parent'],
            'status' => ['required', 'in:draft,published'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $announcement = DB::transaction(function () use ($validated) {
            $announcement = Announcement::create([
                'title' => $validated['title'],
                'content' => $validated['content'],
                'published_by_user_id' => auth()->id(),
                'target_role' => $validated['target_role'],
                'published_at' => $validated['status'] === 'published' ? now() : null,
                'expires_at' => $validated['expires_at'] ?? null,
                'status' => $validated['status'],
            ]);

            AuditLog::record('created', $announcement, null, $announcement->only([
                'title', 'target_role', 'status', 'published_at', 'expires_at',
            ]));

            return $announcement;
        });

        return redirect()->route('admin.announcements.index')
            ->with('success', "Announcement '{$announcement->title}' saved as {$announcement->status}.");
    }

    /**
     * Update the editable fields of an announcement.
     */
    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string', 'max:5000'],
            'target_role' => ['required', 'in:all,admin,teacher,student,parent'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $old = $announcement->only(['title', 'content', 'target_role', 'expires_at']);

        $announcement->update($validated);

        AuditLog::record('updated', $announcement, $old, $announcement->only([
            'title', 'content', 'target_role', 'expires_at',
        ]));

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated.');
    }

    /**
     * Publish a draft announcement immediately.
     */
    public function publish(Announcement $announcement): RedirectResponse
    {
        if ($announcement->status === 'published') {
            return redirect()->back()->with('error', 'This announcement is already published.');
        }

        $old = $announcement->only(['status', 'published_at']);

        $announcement->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        AuditLog::record('status_changed', $announcement, $old, $announcement->only(['status', 'published_at']));

        return redirect()->route('admin.announcements.index')
            ->with('success', "Announcement '{$announcement->title}' is now live.");
    }

    /**
     * Delete an announcement.
     */
    public function destroy(Announcement $announcement): RedirectResponse
    {
        DB::transaction(function () use ($announcement) {
            AuditLog::record('deleted', $announcement, $announcement->only([
                'title', 'target_role', 'status',
            ]));

            $announcement->delete();
        });

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted.');
    }
}
