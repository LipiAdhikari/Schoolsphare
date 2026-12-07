@extends('layouts.app')

@section('title', 'Announcements — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Announcements</h1>
                <x-badge variant="indigo">{{ $announcements->total() }} Total</x-badge>
            </div>
            <p class="mt-1 text-sm text-slate-500">Author notices, target specific audiences, and publish them to the portal.</p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('admin.timetables.index')">Timetables</x-button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Create -->
        <x-card title="New Announcement" description="Drafts are only visible to administrators.">
            <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-4">
                @csrf
                <div>
                    <x-input-label for="title" value="Title" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required placeholder="e.g. Parent-Teacher Conference" />
                    <x-input-error :messages="$errors->get('title')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="content" value="Message" />
                    <textarea id="content" name="content" rows="5" required class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Write the announcement…">{{ old('content') }}</textarea>
                    <x-input-error :messages="$errors->get('content')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="target_role" value="Audience" />
                    <select id="target_role" name="target_role" class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="all" {{ old('target_role') === 'all' ? 'selected' : '' }}>All School</option>
                        <option value="teacher" {{ old('target_role') === 'teacher' ? 'selected' : '' }}>Teachers</option>
                        <option value="student" {{ old('target_role') === 'student' ? 'selected' : '' }}>Students</option>
                        <option value="parent" {{ old('target_role') === 'parent' ? 'selected' : '' }}>Parents / Guardians</option>
                        <option value="admin" {{ old('target_role') === 'admin' ? 'selected' : '' }}>Administrators</option>
                    </select>
                    <x-input-error :messages="$errors->get('target_role')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="status" value="Publishing" />
                    <select id="status" name="status" class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Save as draft</option>
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Publish immediately</option>
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="expires_at" value="Expires At (optional)" />
                    <x-text-input id="expires_at" name="expires_at" type="datetime-local" class="mt-1 block w-full" :value="old('expires_at')" />
                    <x-input-error :messages="$errors->get('expires_at')" class="mt-1" />
                </div>
                <x-button type="submit" variant="primary" class="w-full">Save Announcement</x-button>
            </form>
        </x-card>

        <!-- List -->
        <x-card class="lg:col-span-2" title="All Announcements" description="Publish drafts or remove outdated notices." :padding="false">
            <div class="p-4 border-b border-slate-100">
                <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex flex-wrap items-center gap-2">
                    <select name="status" class="px-3 py-2 text-xs border border-slate-300 rounded-lg">
                        <option value="">All statuses</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    <select name="target_role" class="px-3 py-2 text-xs border border-slate-300 rounded-lg">
                        <option value="">All audiences</option>
                        @foreach(['all', 'teacher', 'student', 'parent', 'admin'] as $role)
                            <option value="{{ $role }}" {{ request('target_role') === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3 py-2 text-xs font-medium bg-slate-100 hover:bg-slate-200 rounded-lg">Filter</button>
                </form>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($announcements as $announcement)
                    <div class="p-5">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-sm font-semibold text-slate-900">{{ $announcement->title }}</h3>
                                    <x-badge :variant="match($announcement->status) { 'published' => 'emerald', 'archived' => 'slate', default => 'amber' }" size="sm">
                                        {{ ucfirst($announcement->status) }}
                                    </x-badge>
                                    <x-badge variant="sky" size="sm">{{ $announcement->target_role === 'all' ? 'All School' : ucfirst($announcement->target_role) }}</x-badge>
                                </div>
                                <p class="mt-1 text-xs text-slate-600 whitespace-pre-line">{{ \Illuminate\Support\Str::limit($announcement->content, 240) }}</p>
                                <p class="mt-2 text-[11px] text-slate-400">
                                    By {{ $announcement->publisher?->name ?? 'System' }} &bull;
                                    {{ $announcement->published_at ? 'Published ' . $announcement->published_at->format('M d, Y H:i') : 'Created ' . $announcement->created_at?->format('M d, Y H:i') }}
                                    @if($announcement->expires_at) &bull; Expires {{ $announcement->expires_at->format('M d, Y') }} @endif
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                @if($announcement->status !== 'published')
                                    <form method="POST" action="{{ route('admin.announcements.publish', $announcement) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-50 rounded">Publish</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50 rounded">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8">
                        <x-empty-state title="No Announcements" description="Create your first announcement using the form on the left." />
                    </div>
                @endforelse
            </div>

            @if($announcements->hasPages())
                <div class="p-4 border-t border-slate-100">{{ $announcements->links() }}</div>
            @endif
        </x-card>
    </div>
</div>
@endsection
