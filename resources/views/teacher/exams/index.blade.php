@extends('layouts.app')

@section('title', 'My Assigned Exams — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Examinations & Mark Entry</h1>
                @if($currentYear)
                    <x-badge color="indigo">{{ $currentYear->name }}</x-badge>
                @endif
            </div>
            <p class="mt-1 text-sm text-slate-500">
                Enter and review examination scores for subjects and classes assigned to you.
            </p>
        </div>
    </div>

    @forelse($exams as $exam)
        @php
            $statusColor = match($exam->status) {
                'published' => 'emerald',
                'completed' => 'indigo',
                'ongoing' => 'amber',
                default => 'blue',
            };
        @endphp
        <x-card class="overflow-hidden p-0">
            <div class="p-4 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-base font-bold text-slate-900">{{ $exam->name }}</h2>
                        <x-badge color="{{ $statusColor }}">{{ ucfirst($exam->status) }}</x-badge>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $exam->term }} &bull; {{ $exam->start_date->format('M d') }} &ndash; {{ $exam->end_date->format('M d, Y') }}
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-white text-slate-600 font-medium text-xs uppercase tracking-wider">
                            <th class="py-3 px-4">Class & Subject</th>
                            <th class="py-3 px-4 text-center">Max / Pass Marks</th>
                            <th class="py-3 px-4">Schedule</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach($exam->examSubjects as $paper)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-900">{{ $paper->subject->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $paper->schoolClass->name }} ({{ $paper->subject->code }})</div>
                                </td>
                                <td class="py-3.5 px-4 text-center font-mono text-xs">
                                    {{ (float) $paper->max_marks }} / {{ (float) $paper->pass_marks }}
                                </td>
                                <td class="py-3.5 px-4 text-xs text-slate-600">
                                    {{ $paper->exam_date ? $paper->exam_date->format('M d, Y') : 'TBD' }}
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('teacher.exams.marks', [$exam, $paper]) }}" class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition-colors">
                                        {{ $exam->isPublished() ? 'View Marks' : 'Enter Marks' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    @empty
        <x-card class="p-8 text-center">
            <x-empty-state
                title="No Assigned Examinations"
                description="There are currently no scheduled examinations matching your subject teaching assignments."
            />
        </x-card>
    @endforelse
</div>
@endsection
