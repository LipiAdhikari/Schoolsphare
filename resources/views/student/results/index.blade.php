@extends('layouts.app')

@section('title', 'My Examination Results — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Published Examination Results</h1>
        <p class="mt-1 text-sm text-slate-500">
            View your official published report cards and subject performance summaries.
        </p>
    </div>

    <x-card class="overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-600 font-medium text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">Examination</th>
                        <th class="py-3 px-4">Academic Session</th>
                        <th class="py-3 px-4">Dates</th>
                        <th class="py-3 px-4 text-right">Report Card</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($exams as $exam)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-900">{{ $exam->name }}</div>
                                <div class="text-xs text-slate-500">{{ $exam->term }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-medium">{{ $exam->academicYear->name }}</td>
                            <td class="py-3.5 px-4 text-xs text-slate-500">
                                {{ $exam->start_date->format('M d') }} &ndash; {{ $exam->end_date->format('M d, Y') }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('student.results.show', $exam) }}" class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition-colors">
                                    View Report Card &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center">
                                <x-empty-state
                                    title="No Published Results Yet"
                                    description="Your official examination report cards will appear here once published by the administration."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
@endsection
