@php
    $days = \App\Models\TimetableEntry::DAYS;
    $grouped = $entries->groupBy('day_of_week');
    $showTeacher = $showTeacher ?? false;
    $showSection = $showSection ?? false;
    $canManage = $canManage ?? false;
@endphp

@if($entries->isEmpty())
    <x-empty-state title="No Lessons Scheduled" description="There are no timetable entries for this selection yet." />
@else
    <div class="divide-y divide-slate-100">
        @foreach($days as $dayNumber => $dayName)
            @if($grouped->has($dayNumber))
                <div class="p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-2">
                        <div class="text-xs font-bold uppercase tracking-wider text-indigo-700">{{ $dayName }}</div>
                        <div class="text-[11px] text-slate-400">{{ $grouped[$dayNumber]->count() }} lesson(s)</div>
                    </div>
                    <div class="sm:col-span-10 space-y-2">
                        @foreach($grouped[$dayNumber] as $entry)
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50/60 px-3 py-2.5">
                                <div class="flex items-start gap-3">
                                    <div class="shrink-0 rounded-md bg-white border border-slate-200 px-2 py-1 text-[11px] font-mono font-semibold text-slate-700">
                                        {{ \Illuminate\Support\Str::of($entry->start_time)->substr(0, 5) }}–{{ \Illuminate\Support\Str::of($entry->end_time)->substr(0, 5) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">{{ $entry->subject?->name ?? 'Lesson' }}</div>
                                        <div class="text-[11px] text-slate-500">
                                            @if($showSection && $entry->classSection)
                                                {{ $entry->classSection->full_name }}
                                            @endif
                                            @if($showTeacher && $entry->teacher)
                                                <span class="{{ $showSection ? 'mx-1' : '' }}">&bull; {{ $entry->teacher->name }}</span>
                                            @endif
                                            @if($entry->room_number)
                                                <span class="mx-1">&bull;</span> Room {{ $entry->room_number }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if($canManage)
                                    <form method="POST" action="{{ route('admin.timetables.destroy', $entry) }}" onsubmit="return confirm('Remove this lesson from the timetable?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] font-medium text-rose-600 hover:bg-rose-50 rounded px-2 py-1">Remove</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif
