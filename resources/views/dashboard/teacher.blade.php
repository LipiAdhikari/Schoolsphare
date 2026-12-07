<x-app-layout>
    <x-slot:header>
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Teacher Workspace</h1>
            <p class="text-xs text-slate-500 mt-0.5">Welcome back, {{ $user->name }}. {{ $currentYear?->name ?? 'No active academic year' }}.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <x-button variant="secondary" size="sm" :href="route('teacher.timetable.index')">My Timetable</x-button>
            <x-button variant="primary" size="sm" :href="route('teacher.attendance.create')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Record Attendance
            </x-button>
        </div>
    </x-slot:header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card title="Today's Lessons" :value="number_format($todayEntries->count())" subtext="Scheduled for {{ now()->format('l') }}">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
        <x-stat-card title="Weekly Lessons" :value="number_format($entries->count())" subtext="Across all allocated sections">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
        <x-stat-card title="Notices" :value="number_format($announcements->count())" subtext="Latest published for faculty">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Today's Schedule" description="Lessons scheduled for {{ now()->format('l, M d') }}." :padding="false">
                <x-slot:actions>
                    <x-button variant="outline" size="xs" :href="route('teacher.timetable.index')">Full Week</x-button>
                </x-slot:actions>

                @if($todayEntries->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="No Lessons Today" description="You have no lessons scheduled for today." />
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($todayEntries as $entry)
                            <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                                <div class="flex items-start gap-3">
                                    <span class="shrink-0 rounded-md bg-slate-100 px-2 py-1 text-[11px] font-mono font-semibold text-slate-700">
                                        {{ \Illuminate\Support\Str::of($entry->start_time)->substr(0, 5) }}–{{ \Illuminate\Support\Str::of($entry->end_time)->substr(0, 5) }}
                                    </span>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">{{ $entry->subject?->name ?? 'Lesson' }}</div>
                                        <div class="text-[11px] text-slate-500">
                                            {{ $entry->classSection?->full_name ?? '—' }}
                                            @if($entry->room_number) &bull; Room {{ $entry->room_number }} @endif
                                        </div>
                                    </div>
                                </div>
                                <x-badge variant="indigo" size="sm">{{ $entry->classSection?->schoolClass?->name ?? 'Class' }}</x-badge>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

            <x-card title="Your Weekly Load" description="All lessons in the current academic year." :padding="false">
                @include('partials.timetable-grid', [
                    'entries' => $entries,
                    'showTeacher' => false,
                    'showSection' => true,
                    'canManage' => false,
                ])
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Quick Operations" description="Frequently used teaching workflows.">
                <div class="grid grid-cols-1 gap-2.5">
                    <a href="{{ route('teacher.attendance.create') }}" class="p-3 rounded-lg border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all group">
                        <span class="block text-xs font-semibold text-slate-900 group-hover:text-indigo-700">Record Attendance</span>
                        <span class="block text-[10px] text-slate-500 mt-0.5">Mark present, absent, or late</span>
                    </a>
                    <a href="{{ route('teacher.exams.index') }}" class="p-3 rounded-lg border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all group">
                        <span class="block text-xs font-semibold text-slate-900 group-hover:text-indigo-700">Enter Exam Marks</span>
                        <span class="block text-[10px] text-slate-500 mt-0.5">Submit marks for allocated papers</span>
                    </a>
                    <a href="{{ route('teacher.announcements.index') }}" class="p-3 rounded-lg border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all group">
                        <span class="block text-xs font-semibold text-slate-900 group-hover:text-indigo-700">Faculty Notices</span>
                        <span class="block text-[10px] text-slate-500 mt-0.5">Read announcements for teachers</span>
                    </a>
                </div>
            </x-card>

            <x-card title="Latest Notices" description="Published school bulletins.">
                @if($announcements->isEmpty())
                    <x-empty-state title="No Notices" description="There are no published notices for faculty yet." />
                @else
                    <div class="space-y-3">
                        @foreach($announcements as $announcement)
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <x-badge variant="sky" size="sm">{{ $announcement->target_role === 'all' ? 'All School' : ucfirst($announcement->target_role) }}</x-badge>
                                    <span class="text-[10px] text-slate-400">{{ $announcement->published_at?->format('M d, Y') }}</span>
                                </div>
                                <h5 class="text-xs font-semibold text-slate-900">{{ $announcement->title }}</h5>
                                <p class="text-[11px] text-slate-600 line-clamp-2">{{ $announcement->content }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>
    </div>
</x-app-layout>
