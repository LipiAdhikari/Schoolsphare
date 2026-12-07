@extends('layouts.app')

@section('title', "Marks Entry — {$examSubject->subject->name} ({$examSubject->schoolClass->name}) — SchoolSphere")

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Marks Entry</h1>
                <x-badge color="indigo">{{ $examSubject->schoolClass->name }} &bull; {{ $examSubject->subject->name }}</x-badge>
            </div>
            <p class="mt-1 text-sm text-slate-500">
                {{ $exam->name }} &bull; Maximum: <strong>{{ (float) $examSubject->max_marks }}</strong> &bull; Pass Threshold: <strong>{{ (float) $examSubject->pass_marks }}</strong>
            </p>
        </div>
        <div>
            <a href="{{ route('admin.exams.show', $exam) }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
                &larr; Back to Exam
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <div class="font-semibold mb-1">Validation failed:</div>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Section Filter -->
    @if($sections->count() > 1)
        <x-card class="p-4">
            <form method="GET" action="{{ route('admin.exams.marks', [$exam, $examSubject]) }}" class="flex flex-wrap items-center gap-3">
                <label for="class_section_id" class="text-xs font-semibold uppercase tracking-wider text-slate-600">Filter Section:</label>
                <select name="class_section_id" id="class_section_id" class="px-3 py-1.5 text-sm border border-slate-300 rounded-lg">
                    <option value="">All Sections of {{ $examSubject->schoolClass->name }}</option>
                    @foreach($sections as $sec)
                        <option value="{{ $sec->id }}" {{ $selectedSectionId == $sec->id ? 'selected' : '' }}>{{ $sec->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-1.5 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg">Apply</button>
            </form>
        </x-card>
    @endif

    @if($students->isNotEmpty())
        <form method="POST" action="{{ route('admin.exams.marks.store', [$exam, $examSubject]) }}">
            @csrf
            <x-card class="overflow-hidden p-0">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-slate-600 font-medium text-xs uppercase tracking-wider">
                                <th class="py-3 px-4">Student</th>
                                <th class="py-3 px-4">Section & Roll</th>
                                <th class="py-3 px-4 w-40">Marks (Max {{ (float) $examSubject->max_marks }})</th>
                                <th class="py-3 px-4 text-center w-24">Absent</th>
                                <th class="py-3 px-4 text-center">Grade</th>
                                <th class="py-3 px-4">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($students as $index => $student)
                                @php
                                    $enrollment = $enrollments->get($student->user_id);
                                    $existing = $existingResults->get($student->id);
                                    $marksVal = old("entries.{$index}.marks_obtained", $existing && !$existing->is_absent ? (float) $existing->marks_obtained : '');
                                    $isAbsent = (bool) old("entries.{$index}.is_absent", $existing?->is_absent ?? false);
                                    $remarksVal = old("entries.{$index}.remarks", $existing?->remarks ?? '');
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3 px-4">
                                        <input type="hidden" name="entries[{{ $index }}][student_id]" value="{{ $student->id }}">
                                        <div class="font-semibold text-slate-900">{{ $student->full_name }}</div>
                                        <div class="text-xs text-slate-400 font-mono">{{ $student->admission_number }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-xs">
                                        <div>{{ $enrollment?->classSection?->name ?? '—' }}</div>
                                        <div class="text-slate-400 font-mono">{{ $enrollment?->roll_number ? 'Roll: '.$enrollment->roll_number : '' }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="number" step="0.5" min="0" max="{{ (float) $examSubject->max_marks }}"
                                            name="entries[{{ $index }}][marks_obtained]"
                                            id="marks_input_{{ $index }}"
                                            value="{{ $marksVal }}"
                                            {{ $isAbsent ? 'disabled' : '' }}
                                            placeholder="0 - {{ (float) $examSubject->max_marks }}"
                                            class="w-full px-3 py-1.5 text-sm font-mono border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-100 disabled:text-slate-400">
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <input type="checkbox" name="entries[{{ $index }}][is_absent]" value="1"
                                            {{ $isAbsent ? 'checked' : '' }}
                                            onchange="toggleAbsentInput({{ $index }}, this.checked)"
                                            class="h-4 w-4 rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if($existing)
                                            <x-badge color="{{ $existing->isPassed() ? 'emerald' : 'rose' }}">
                                                {{ $existing->grade ?? '—' }}
                                            </x-badge>
                                        @else
                                            <span class="text-xs text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="text" name="entries[{{ $index }}][remarks]" value="{{ $remarksVal }}"
                                            placeholder="Optional note..."
                                            class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg focus:ring-1 focus:ring-indigo-500">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-xs text-slate-500">Grades and GPA points are automatically computed on save using active grading rules.</span>
                    <button type="submit" class="px-6 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition-colors">
                        Save & Calculate Grades
                    </button>
                </div>
            </x-card>
        </form>

        <script>
            function toggleAbsentInput(index, isAbsent) {
                const input = document.getElementById('marks_input_' + index);
                if (!input) return;
                input.disabled = isAbsent;
                if (isAbsent) {
                    input.value = '';
                }
            }
        </script>
    @else
        <x-card class="p-8 text-center">
            <x-empty-state
                title="No Students Enrolled"
                description="No active students are enrolled in {{ $examSubject->schoolClass->name }} for {{ $exam->academicYear->name }}."
            />
        </x-card>
    @endif
</div>
@endsection
