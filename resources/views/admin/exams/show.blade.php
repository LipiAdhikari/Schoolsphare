@extends('layouts.app')

@section('title', "{$exam->name} — Examination Manager — SchoolSphere")

@section('content')
@php
    $statusColor = match($exam->status) {
        'published' => 'emerald',
        'completed' => 'indigo',
        'ongoing' => 'amber',
        'scheduled' => 'blue',
        default => 'slate',
    };
@endphp
<div class="space-y-6">
    <!-- Header & Status Workflow -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $exam->name }}</h1>
                <x-badge color="{{ $statusColor }}">{{ ucfirst($exam->status) }}</x-badge>
            </div>
            <p class="mt-1 text-sm text-slate-500">
                {{ $exam->term }} &bull; {{ $exam->academicYear->name }} &bull; {{ $exam->start_date->format('M d, Y') }} to {{ $exam->end_date->format('M d, Y') }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.exams.index') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
                &larr; All Exams
            </a>

            <form method="POST" action="{{ route('admin.exams.status', $exam) }}" class="inline-flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="px-3 py-2 text-xs font-medium border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-indigo-500">
                    @foreach(['draft', 'scheduled', 'ongoing', 'completed', 'published'] as $st)
                        <option value="{{ $st }}" {{ $exam->status === $st ? 'selected' : '' }}>Status: {{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3.5 py-2 text-xs font-semibold text-white bg-slate-800 hover:bg-slate-900 rounded-lg transition-colors">
                    Update Status
                </button>
            </form>

            @if($exam->status !== 'published')
                <form method="POST" action="{{ route('admin.exams.status', $exam) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="published">
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-xs transition-colors">
                        Publish Results
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left (2 cols): Scheduled Subject Papers -->
        <div class="lg:col-span-2 space-y-6">
            <x-card class="overflow-hidden p-0">
                <div class="p-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Scheduled Subject Papers</h2>
                        <p class="text-xs text-slate-500">Define max/pass marks per grade and enter student assessment scores.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-white text-slate-600 font-medium text-xs uppercase tracking-wider">
                                <th class="py-3 px-4">Class & Subject</th>
                                <th class="py-3 px-4 text-center">Max / Pass</th>
                                <th class="py-3 px-4">Date & Time</th>
                                <th class="py-3 px-4 text-center">Graded</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($exam->examSubjects->sortBy('schoolClass.numeric_level') as $paper)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-slate-900">{{ $paper->subject->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $paper->schoolClass->name }} &bull; <span class="font-mono">{{ $paper->subject->code }}</span></div>
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-mono text-xs">
                                        <span class="font-bold text-slate-900">{{ (float) $paper->max_marks }}</span>
                                        <span class="text-slate-400">/</span>
                                        <span class="text-emerald-700">{{ (float) $paper->pass_marks }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs text-slate-600">
                                        @if($paper->exam_date)
                                            <div>{{ $paper->exam_date->format('M d, Y') }}</div>
                                            @if($paper->start_time)
                                                <div class="text-[11px] text-slate-400">{{ substr($paper->start_time, 0, 5) }} - {{ substr($paper->end_time ?? '', 0, 5) }}</div>
                                            @endif
                                        @else
                                            <span class="text-slate-400 italic">Not scheduled</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="px-2 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-indigo-700">
                                            {{ $paper->results->count() }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.exams.marks', [$exam, $paper]) }}" class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition-colors">
                                                Marks Entry
                                            </a>
                                            @if($paper->results->count() === 0)
                                                <form method="POST" action="{{ route('admin.exams.subjects.destroy', [$exam, $paper]) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50 rounded transition-colors">
                                                        Remove
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-xs text-slate-400 italic">
                                        No subject papers attached yet. Use the form on the right to schedule subjects.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

            <!-- Student Report Cards Quick Lookup -->
            @if($enrolledStudents->isNotEmpty())
                <x-card class="overflow-hidden p-0">
                    <div class="p-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Student Report Cards</h2>
                            <p class="text-xs text-slate-500">Generate printable official report cards for enrolled students.</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 bg-white text-slate-600 font-medium text-xs uppercase tracking-wider">
                                    <th class="py-2.5 px-4">Student</th>
                                    <th class="py-2.5 px-4">Section</th>
                                    <th class="py-2.5 px-4 text-right">Transcript</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @foreach($enrolledStudents as $stu)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-2.5 px-4">
                                            <div class="font-semibold text-slate-900">{{ $stu->full_name }}</div>
                                            <div class="text-xs text-slate-400 font-mono">{{ $stu->admission_number }}</div>
                                        </td>
                                        <td class="py-2.5 px-4 text-xs">
                                            {{ $stu->currentEnrollment?->classSection?->full_name ?? '—' }}
                                        </td>
                                        <td class="py-2.5 px-4 text-right">
                                            <a href="{{ route('admin.exams.report-card', [$exam, $stu]) }}" class="px-3 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">
                                                View Report Card &rarr;
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            @endif
        </div>

        <!-- Right: Add Subject Paper Form -->
        <div>
            <x-card class="p-5">
                <h2 class="text-base font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-100">
                    Add Subject Paper
                </h2>
                <form method="POST" action="{{ route('admin.exams.subjects.store', $exam) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="class_id" class="block text-xs font-medium text-slate-700 mb-1">Grade / Class <span class="text-rose-500">*</span></label>
                        <select name="class_id" id="class_id" required
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select Class...</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="subject_id" class="block text-xs font-medium text-slate-700 mb-1">Subject <span class="text-rose-500">*</span></label>
                        <select name="subject_id" id="subject_id" required
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select Subject...</option>
                            @foreach($subjects as $sub)
                                <option value="{{ $sub->id }}" {{ old('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }} ({{ $sub->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="max_marks" class="block text-xs font-medium text-slate-700 mb-1">Max Marks <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.5" min="1" name="max_marks" id="max_marks" value="{{ old('max_marks', 100) }}" required
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="pass_marks" class="block text-xs font-medium text-slate-700 mb-1">Pass Marks <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.5" min="0" name="pass_marks" id="pass_marks" value="{{ old('pass_marks', 40) }}" required
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                    <div>
                        <label for="exam_date" class="block text-xs font-medium text-slate-700 mb-1">Exam Date</label>
                        <input type="date" name="exam_date" id="exam_date" value="{{ old('exam_date', $exam->start_date->format('Y-m-d')) }}"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="start_time" class="block text-xs font-medium text-slate-700 mb-1">Start Time</label>
                            <input type="time" name="start_time" id="start_time" value="{{ old('start_time', '09:00') }}"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="end_time" class="block text-xs font-medium text-slate-700 mb-1">End Time</label>
                            <input type="time" name="end_time" id="end_time" value="{{ old('end_time', '12:00') }}"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                    <button type="submit" class="w-full px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition-colors">
                        + Attach Subject Paper
                    </button>
                </form>
            </x-card>
        </div>
    </div>
</div>
@endsection
