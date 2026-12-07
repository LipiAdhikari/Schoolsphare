@extends('layouts.app')

@section('title', 'My Timetable — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">My Class Timetable</h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ $section?->full_name ?? 'No class placement' }} &bull; {{ $currentYear?->name ?? 'Current academic year' }}
            </p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('student.announcements.index')">Notices</x-button>
    </div>

    <x-card title="Weekly Schedule" description="Lessons for your current class section." :padding="false">
        @include('partials.timetable-grid', [
            'entries' => $entries,
            'showTeacher' => true,
            'showSection' => false,
            'canManage' => false,
        ])
    </x-card>
</div>
@endsection
