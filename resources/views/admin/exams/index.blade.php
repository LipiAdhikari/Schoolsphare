@extends('layouts.app')

@section('title', 'Examinations & Results — SchoolSphere')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Examinations & Results</h1>
                @if($currentYear)
                    <x-badge color="indigo">{{ $currentYear->name }}</x-badge>
                @endif
            </div>
            <p class="mt-1 text-sm text-slate-500">
                Schedule assessments, configure subject maximum/pass thresholds, manage mark entry, and publish report cards.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.grading-scales.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg transition-colors">
                Grading Scales ({{ $gradingCount }})
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <div class="font-semibold mb-1">Please fix the following validation errors:</div>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left (2 cols): Filter & Exams Table -->
        <div class="lg:col-span-2 space-y-4">
            <x-card class="p-4">
                <form method="GET" action="{{ route('admin.exams.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                    <div>
                        <label for="academic_year_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Academic Year</label>
                        <select name="academic_year_id" id="academic_year_id"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" {{ request('academic_year_id', $currentYear?->id) == $year->id ? 'selected' : '' }}>
                                    {{ $year->name }} {{ $year->is_current ? '(Current)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
                        <select name="status" id="status"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Statuses</option>
                            @foreach(['draft', 'scheduled', 'ongoing', 'completed', 'published'] as $st)
                                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                            Filter
                        </button>
                        @if(request()->hasAny(['academic_year_id', 'status']))
                            <a href="{{ route('admin.exams.index') }}" class="px-3 py-2 text-sm font-medium text-slate-500 hover:text-slate-700">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </x-card>

            <x-card class="overflow-hidden p-0">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-slate-600 font-medium text-xs uppercase tracking-wider">
                                <th class="py-3 px-4">Examination</th>
                                <th class="py-3 px-4">Schedule Dates</th>
                                <th class="py-3 px-4 text-center">Papers</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($exams as $exam)
                                @php
                                    $statusColor = match($exam->status) {
                                        'published' => 'emerald',
                                        'completed' => 'indigo',
                                        'ongoing' => 'amber',
                                        'scheduled' => 'blue',
                                        default => 'slate',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-4">
                                        <a href="{{ route('admin.exams.show', $exam) }}" class="font-semibold text-slate-900 hover:text-indigo-600 transition-colors">
                                            {{ $exam->name }}
                                        </a>
                                        <div class="text-xs text-slate-500">{{ $exam->term }} &bull; {{ $exam->academicYear->name }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs text-slate-600">
                                        {{ $exam->start_date->format('M d') }} &ndash; {{ $exam->end_date->format('M d, Y') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ $exam->examSubjects->count() }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <x-badge color="{{ $statusColor }}">{{ ucfirst($exam->status) }}</x-badge>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <a href="{{ route('admin.exams.show', $exam) }}" class="px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-lg transition-colors">
                                            Manage &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center">
                                        <x-empty-state
                                            title="No Examinations Found"
                                            description="Create your first examination term using the form on the right to schedule papers and record marks."
                                        />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($exams->hasPages())
                    <div class="p-4 border-t border-slate-200">{{ $exams->links() }}</div>
                @endif
            </x-card>
        </div>

        <!-- Right: Create Examination Form -->
        <div>
            <x-card class="p-5">
                <h2 class="text-base font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-100">
                    Create New Examination
                </h2>
                <form method="POST" action="{{ route('admin.exams.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="create_academic_year_id" class="block text-xs font-medium text-slate-700 mb-1">Academic Year <span class="text-rose-500">*</span></label>
                        <select name="academic_year_id" id="create_academic_year_id" required
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" {{ old('academic_year_id', $currentYear?->id) == $year->id ? 'selected' : '' }}>
                                    {{ $year->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="name" class="block text-xs font-medium text-slate-700 mb-1">Examination Title <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. Midterm Examinations 2026"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="term" class="block text-xs font-medium text-slate-700 mb-1">Term / Type <span class="text-rose-500">*</span></label>
                        <input type="text" name="term" id="term" value="{{ old('term', 'Mid Term') }}" required placeholder="e.g. First Term, Mid Term, Final"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="start_date" class="block text-xs font-medium text-slate-700 mb-1">Start Date <span class="text-rose-500">*</span></label>
                            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="end_date" class="block text-xs font-medium text-slate-700 mb-1">End Date <span class="text-rose-500">*</span></label>
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', date('Y-m-d', strtotime('+7 days'))) }}" required
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                    <div>
                        <label for="create_status" class="block text-xs font-medium text-slate-700 mb-1">Initial Status <span class="text-rose-500">*</span></label>
                        <select name="status" id="create_status" required
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Hidden from teachers/students)</option>
                            <option value="scheduled" {{ old('status', 'scheduled') === 'scheduled' ? 'selected' : '' }}>Scheduled (Ready for teachers)</option>
                            <option value="ongoing" {{ old('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div>
                        <label for="description" class="block text-xs font-medium text-slate-700 mb-1">Notes / Instructions</label>
                        <textarea name="description" id="description" rows="2" placeholder="Optional exam guidelines..."
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
                    </div>
                    <button type="submit" class="w-full px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition-colors">
                        Create Examination
                    </button>
                </form>
            </x-card>
        </div>
    </div>
</div>
@endsection
