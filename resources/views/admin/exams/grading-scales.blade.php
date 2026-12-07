@extends('layouts.app')

@section('title', 'Grading Scales — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Configurable Grading Scales</h1>
            <p class="mt-1 text-sm text-slate-500">
                Configure percentage bands, letter grades, and GPA points used for automated grade calculation.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.exams.index') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
                &larr; Examinations
            </a>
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
        <div class="lg:col-span-2">
            <x-card class="overflow-hidden p-0">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-slate-600 font-medium text-xs uppercase tracking-wider">
                                <th class="py-3 px-4">Grade</th>
                                <th class="py-3 px-4">Percentage Range</th>
                                <th class="py-3 px-4 text-center">Grade Point (GPA)</th>
                                <th class="py-3 px-4">Remarks</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($scales as $scale)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3 px-4 font-bold text-slate-900">
                                        <x-badge color="{{ $scale->grade === 'F' ? 'rose' : 'indigo' }}">{{ $scale->grade }}</x-badge>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs">
                                        {{ number_format((float) $scale->min_percentage, 2) }}% &ndash; {{ number_format((float) $scale->max_percentage, 2) }}%
                                    </td>
                                    <td class="py-3 px-4 text-center font-mono font-semibold">
                                        {{ number_format((float) $scale->grade_point, 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-xs text-slate-600">
                                        {{ $scale->remarks ?? '—' }}
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <form method="POST" action="{{ route('admin.grading-scales.destroy', $scale) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50 rounded transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-xs text-slate-400 italic">
                                        No grading scales configured yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <div>
            <x-card class="p-5">
                <h2 class="text-base font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-100">Add Grading Band</h2>
                <form method="POST" action="{{ route('admin.grading-scales.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="grade" class="block text-xs font-medium text-slate-700 mb-1">Grade Label <span class="text-rose-500">*</span></label>
                            <input type="text" name="grade" id="grade" value="{{ old('grade') }}" required placeholder="e.g. A+"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        </div>
                        <div>
                            <label for="grade_point" class="block text-xs font-medium text-slate-700 mb-1">Grade Point <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.01" min="0" max="4" name="grade_point" id="grade_point" value="{{ old('grade_point') }}" required placeholder="4.00"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="min_percentage" class="block text-xs font-medium text-slate-700 mb-1">Min % <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" name="min_percentage" id="min_percentage" value="{{ old('min_percentage') }}" required placeholder="90.00"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        </div>
                        <div>
                            <label for="max_percentage" class="block text-xs font-medium text-slate-700 mb-1">Max % <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" name="max_percentage" id="max_percentage" value="{{ old('max_percentage') }}" required placeholder="100.00"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        </div>
                    </div>
                    <div>
                        <label for="remarks" class="block text-xs font-medium text-slate-700 mb-1">Descriptor / Remarks</label>
                        <input type="text" name="remarks" id="remarks" value="{{ old('remarks') }}" placeholder="e.g. Outstanding"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                    </div>
                    <button type="submit" class="w-full px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition-colors">
                        Save Grading Band
                    </button>
                </form>
            </x-card>
        </div>
    </div>
</div>
@endsection
