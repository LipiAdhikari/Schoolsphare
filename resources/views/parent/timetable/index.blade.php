@extends('layouts.app')

@section('title', 'Children Timetable — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Children's Timetable</h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ $selectedChild->full_name }} &bull; {{ $section?->full_name ?? 'No class placement' }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="{{ route('parent.timetable.index') }}">
                <select name="student_id" onchange="this.form.submit()" class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach($children as $child)
                        <option value="{{ $child->id }}" {{ $selectedStudentId === $child->id ? 'selected' : '' }}>{{ $child->full_name }}</option>
                    @endforeach
                </select>
            </form>
            <x-button variant="secondary" size="sm" :href="route('parent.announcements.index')">Notices</x-button>
        </div>
    </div>

    <x-card title="Weekly Schedule" description="Lessons for the selected child's class section." :padding="false">
        @include('partials.timetable-grid', [
            'entries' => $entries,
            'showTeacher' => true,
            'showSection' => false,
            'canManage' => false,
        ])
    </x-card>
</div>
@endsection
