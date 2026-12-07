@extends('layouts.app')

@section('title', 'Notices — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Faculty Notices</h1>
            <p class="mt-1 text-sm text-slate-500">Announcements published to teachers and the whole school.</p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('teacher.timetable.index')">My Timetable</x-button>
    </div>

    @include('partials.announcement-list', ['announcements' => $announcements])
</div>
@endsection
