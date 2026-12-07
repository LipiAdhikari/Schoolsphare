@extends('layouts.app')

@section('title', "Children's Exam Results — SchoolSphere")

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Children's Report Cards</h1>
        <p class="mt-1 text-sm text-slate-500">
            Access published academic examination results for your linked students.
        </p>
    </div>

    @forelse($children as $child)
        <x-card class="overflow-hidden p-0">
            <div class="p-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">{{ $child->full_name }}</h2>
                    <p class="text-xs text-slate-500 font-mono">
                        {{ $child->admission_number }}
                        @if($child->currentEnrollment?->classSection)
                            &bull; {{ $child->currentEnrollment->classSection->full_name }}
                        @endif
                    </p>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($publishedExams as $exam)
                    <div class="p-4 flex items-center justify-between hover:bg-slate-50/70">
                        <div>
                            <div class="font-semibold text-slate-900 text-sm">{{ $exam->name }}</div>
                            <div class="text-xs text-slate-500">{{ $exam->term }} &bull; {{ $exam->academicYear->name }}</div>
                        </div>
                        <a href="{{ route('parent.results.show', [$exam, $child]) }}" class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition-colors">
                            View Report Card &rarr;
                        </a>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-slate-400 italic">
                        No published examinations available yet.
                    </div>
                @endforelse
            </div>
        </x-card>
    @empty
        <x-card class="p-8 text-center">
            <x-empty-state
                title="No Linked Students"
                description="No student profiles are currently linked to your guardian account."
            />
        </x-card>
    @endforelse
</div>
@endsection
