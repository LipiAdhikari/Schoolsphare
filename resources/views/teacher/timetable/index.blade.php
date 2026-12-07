@extends('layouts.app')

@section('title', 'My Timetable — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">My Teaching Timetable</h1>
            <p class="mt-1 text-sm text-slate-500">Your weekly lessons for {{ $currentYear?->name ?? 'the current academic year' }}.</p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('teacher.announcements.index')">Notices</x-button>
    </div>

    <x-card title="Weekly Schedule" description="Class sections and rooms you are scheduled to teach." :padding="false">
        @include('partials.timetable-grid', [
            'entries' => $entries,
            'showTeacher' => false,
            'showSection' => true,
            'canManage' => false,
        ])
    </x-card>
</div>
@endsection
