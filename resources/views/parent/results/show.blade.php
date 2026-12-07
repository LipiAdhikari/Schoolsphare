@extends('layouts.app')

@section('title', "Report Card — {$student->full_name} — SchoolSphere")

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between print:hidden">
        <a href="{{ route('parent.results.index') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
            &larr; Children's Results
        </a>
        <button type="button" onclick="window.print()" class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition-colors">
            Print Report Card
        </button>
    </div>

    @include('exams.partials.report-card-sheet', compact('exam', 'student', 'reportCard'))
</div>
@endsection
