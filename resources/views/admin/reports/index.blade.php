@extends('layouts.app')

@section('title', 'Reports — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Reports & Exports</h1>
            <p class="mt-1 text-sm text-slate-500">
                Operational reports for {{ $currentYear?->name ?? 'all academic years' }}. Every report can be downloaded as CSV.
            </p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('admin.audit-logs.index')">Audit Trail</x-button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <x-stat-card title="Active Students" :value="number_format($stats['students'])" subtext="Students with active status" />
        <x-stat-card title="Teachers" :value="number_format($stats['teachers'])" subtext="Staff profiles on record" />
        <x-stat-card title="Class Sections" :value="number_format($stats['sections'])" subtext="Sections across all grades" />
        <x-stat-card title="Total Billed" :value="'NPR ' . number_format($stats['billed'], 2)" subtext="Active invoices this year" />
        <x-stat-card title="Collected" :value="'NPR ' . number_format($stats['collected'], 2)" changeType="positive" subtext="Payments received" />
        <x-stat-card title="Outstanding" :value="'NPR ' . number_format($stats['outstanding'], 2)" changeType="negative" subtext="Still to be collected" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @php
            $reports = [
                ['route' => 'admin.reports.students', 'title' => 'Student Report', 'text' => 'Admission details, current class placement, and status.'],
                ['route' => 'admin.reports.enrollments', 'title' => 'Enrollment Report', 'text' => 'Session placements and roll numbers by section.'],
                ['route' => 'admin.reports.attendance', 'title' => 'Attendance Report', 'text' => 'Session counts, present/absent totals, and rates.'],
                ['route' => 'admin.reports.results', 'title' => 'Results Report', 'text' => 'Marks, grades, and pass status per exam paper.'],
                ['route' => 'admin.reports.fees', 'title' => 'Fee Collection', 'text' => 'Billed, collected, and balance per invoice.'],
                ['route' => 'admin.reports.outstanding', 'title' => 'Outstanding Fees', 'text' => 'Unpaid and partial invoices by due date.'],
                ['route' => 'admin.reports.teacher-assignments', 'title' => 'Teacher Allocations', 'text' => 'Teacher, subject, and section assignments.'],
            ];
        @endphp

        @foreach($reports as $report)
            <a href="{{ route($report['route']) }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-xs hover:border-indigo-300 hover:shadow-sm transition-all">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="text-sm font-semibold text-slate-900 group-hover:text-indigo-700">{{ $report['title'] }}</h3>
                    <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </div>
                <p class="mt-1.5 text-xs text-slate-500">{{ $report['text'] }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
