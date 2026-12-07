@extends('layouts.app')

@section('title', $title . ' — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $title }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
        </div>
        <div class="flex items-center gap-2">
            <x-button variant="secondary" size="sm" :href="route('admin.reports.index')">All Reports</x-button>
            <x-button variant="primary" size="sm" :href="$exportRoute">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Export CSV
            </x-button>
        </div>
    </div>

    @if($summary)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @if(isset($summary['billed']))
                <x-stat-card title="Total Billed" :value="'NPR ' . number_format($summary['billed'], 2)" subtext="Filtered invoice total" />
            @endif
            @if(isset($summary['collected']))
                <x-stat-card title="Collected" :value="'NPR ' . number_format($summary['collected'], 2)" changeType="positive" subtext="Payments received" />
            @endif
            @if(isset($summary['outstanding']))
                <x-stat-card title="Outstanding" :value="'NPR ' . number_format($summary['outstanding'], 2)" changeType="negative" :subtext="($summary['count'] ?? 'Open') . ' invoice(s) unpaid'" />
            @endif
        </div>
    @endif

    <!-- Filters -->
    <x-card class="p-4">
        <form method="GET" action="{{ url()->current() }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
            @if($reportKey === 'admin.reports.students')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or admission no…" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        <option value="">All</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            @endif

            @if(in_array($reportKey, ['admin.reports.enrollments', 'admin.reports.outstanding', 'admin.reports.attendance', 'admin.reports.teacher-assignments'], true))
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Academic Year</label>
                    <select name="academic_year_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        <option value="">All years</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" {{ (int) request('academic_year_id') === $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if(in_array($reportKey, ['admin.reports.students', 'admin.reports.enrollments', 'admin.reports.attendance', 'admin.reports.outstanding', 'admin.reports.teacher-assignments'], true))
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Class Section</label>
                    <select name="class_section_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        <option value="">All sections</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ (int) request('class_section_id') === $section->id ? 'selected' : '' }}>{{ $section->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if($reportKey === 'admin.reports.enrollments')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        <option value="">All</option>
                        <option value="enrolled" {{ request('status') === 'enrolled' ? 'selected' : '' }}>Enrolled</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="withdrawn" {{ request('status') === 'withdrawn' ? 'selected' : '' }}>Withdrawn</option>
                    </select>
                </div>
            @endif

            @if($reportKey === 'admin.reports.attendance')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">From</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">To</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
            @endif

            @if($reportKey === 'admin.reports.results')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Examination</label>
                    <select name="exam_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        <option value="">All exams</option>
                        @foreach($exams as $exam)
                            <option value="{{ $exam->id }}" {{ (int) request('exam_id') === $exam->id ? 'selected' : '' }}>{{ $exam->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Class</label>
                    <select name="class_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        <option value="">All classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ (int) request('class_id') === $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if($reportKey === 'admin.reports.fees')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Academic Year</label>
                    <select name="academic_year_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        <option value="">All years</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" {{ (int) request('academic_year_id') === $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        <option value="">All</option>
                        @foreach(['unpaid', 'partially_paid', 'paid', 'overdue', 'cancelled', 'outstanding'] as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Issued From</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Issued To</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                </div>
            @endif

            @if($reportKey === 'admin.reports.teacher-assignments')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Teacher</label>
                    <select name="teacher_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        <option value="">All teachers</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->user_id }}" {{ (int) request('teacher_id') === $teacher->user_id ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">Filter</button>
                @if(request()->hasAny(['search', 'status', 'academic_year_id', 'class_section_id', 'from', 'to', 'exam_id', 'class_id', 'teacher_id']))
                    <a href="{{ url()->current() }}" class="px-3 py-2 text-sm font-medium text-slate-500 hover:text-slate-700">Reset</a>
                @endif
            </div>
        </form>
    </x-card>

    <!-- Results table -->
    <x-card :padding="false">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                        @foreach($headers as $header)
                            <th class="py-3 px-4 whitespace-nowrap">{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rows as $row)
                        <tr class="hover:bg-slate-50/70">
                            @foreach($row as $cell)
                                <td class="py-3 px-4 whitespace-nowrap text-slate-700">{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($headers) }}" class="p-8">
                                <x-empty-state title="No Records" description="No data matches the selected filters." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rows->hasPages())
            <div class="p-4 border-t border-slate-200">{{ $rows->links() }}</div>
        @endif
    </x-card>

    <p class="text-[11px] text-slate-400">
        Exports include every row matching the current filters, not just the current page. File downloads are protected by the administrator role.
    </p>
</div>
@endsection
