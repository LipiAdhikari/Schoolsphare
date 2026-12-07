@extends('layouts.app')

@section('title', 'Timetables — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Timetable Management</h1>
            <p class="mt-1 text-sm text-slate-500">Schedule weekly lessons and automatically reject overlapping teacher or section periods.</p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('admin.announcements.index')">Announcements</x-button>
    </div>

    <!-- Filters -->
    <x-card class="p-4">
        <form method="GET" action="{{ route('admin.timetables.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            <div>
                <label for="academic_year_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Academic Year</label>
                <select name="academic_year_id" id="academic_year_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" {{ (int) $currentYear?->id === $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="class_section_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Class Section</label>
                <select name="class_section_id" id="class_section_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" {{ $selectedSectionId === $section->id ? 'selected' : '' }}>{{ $section->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">Apply Filters</button>
            </div>
        </form>
    </x-card>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Weekly grid -->
        <x-card class="lg:col-span-2" title="Weekly Schedule" description="Lessons for the selected class section." :padding="false">
            @include('partials.timetable-grid', [
                'entries' => $entries,
                'showTeacher' => true,
                'showSection' => false,
                'canManage' => true,
            ])
        </x-card>

        <!-- Add lesson -->
        <x-card title="Add Lesson" description="Only valid teaching allocations can be scheduled.">
            @if(! $currentYear || $assignments->isEmpty())
                <x-empty-state title="No Allocations" description="Create teaching assignments for this academic year before scheduling lessons." />
            @else
                <form method="POST" action="{{ route('admin.timetables.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="academic_year_id" value="{{ $currentYear->id }}">

                    <div>
                        <x-input-label for="teaching_assignment_id" value="Teaching Allocation" />
                        <select id="teaching_assignment_id" name="teaching_assignment_id" required class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select section, subject and teacher…</option>
                            @foreach($assignments as $assignment)
                                <option value="{{ $assignment->id }}" {{ old('teaching_assignment_id') == $assignment->id ? 'selected' : '' }}>
                                    {{ $assignment->classSection?->full_name }} — {{ $assignment->subject?->name }} ({{ $assignment->teacher?->name }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('teaching_assignment_id')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="day_of_week" value="Day" />
                        <select id="day_of_week" name="day_of_week" required class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            @foreach(\App\Models\TimetableEntry::DAYS as $number => $name)
                                <option value="{{ $number }}" {{ (int) old('day_of_week', 1) === $number ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('day_of_week')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <x-input-label for="start_time" value="Start" />
                            <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full" :value="old('start_time', '09:00')" required />
                            <x-input-error :messages="$errors->get('start_time')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="end_time" value="End" />
                            <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full" :value="old('end_time', '10:00')" required />
                            <x-input-error :messages="$errors->get('end_time')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="room_number" value="Room (optional)" />
                        <x-text-input id="room_number" name="room_number" type="text" class="mt-1 block w-full" :value="old('room_number')" placeholder="e.g. Room 204" />
                        <x-input-error :messages="$errors->get('room_number')" class="mt-1" />
                    </div>

                    <x-button type="submit" variant="primary" class="w-full">Add to Timetable</x-button>
                </form>
            @endif
        </x-card>
    </div>
</div>
@endsection
