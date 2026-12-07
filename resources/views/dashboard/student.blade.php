<x-app-layout>
    <x-slot:header>
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Student Portal</h1>
            <p class="text-xs text-slate-500 mt-0.5">Welcome back, {{ $user->name }}. {{ $section?->full_name ?? 'No class placement' }} &bull; {{ $currentYear?->name ?? 'No active academic year' }}.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <x-button variant="secondary" size="sm" :href="route('student.timetable.index')">My Timetable</x-button>
            <x-button variant="primary" size="sm" :href="route('student.fees.index')">Fees & Receipts</x-button>
        </div>
    </x-slot:header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card title="Attendance Rate" :value="$attendanceRate !== null ? $attendanceRate . '%' : '—'" :subtext="$totalMarked > 0 ? $totalMarked . ' total records' : 'No attendance recorded'">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
        <x-stat-card title="Outstanding Fees" :value="'NPR ' . number_format($feeStats['outstanding'], 2)" changeType="negative" subtext="Balance across your invoices">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
        <x-stat-card title="Today's Lessons" :value="number_format($todayEntries->count())" subtext="Scheduled for {{ now()->format('l') }}">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Today's Classes" description="Your lessons for {{ now()->format('l, M d') }}." :padding="false">
                <x-slot:actions>
                    <x-button variant="outline" size="xs" :href="route('student.timetable.index')">Full Week</x-button>
                </x-slot:actions>

                @if($todayEntries->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="No Classes Today" description="There are no lessons scheduled for your section today." />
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
                                            {{ $entry->teacher?->name ?? 'Teacher' }}
                                            @if($entry->room_number) &bull; Room {{ $entry->room_number }} @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

            <x-card title="My Weekly Timetable" description="Lessons for your current class section." :padding="false">
                @include('partials.timetable-grid', [
                    'entries' => $entries,
                    'showTeacher' => true,
                    'showSection' => false,
                    'canManage' => false,
                ])
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Fee Summary" description="Your billing overview.">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500">Total Billed</span>
                        <span class="text-sm font-semibold text-slate-900">NPR {{ number_format($feeStats['billed'], 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500">Paid</span>
                        <span class="text-sm font-semibold text-emerald-700">NPR {{ number_format($feeStats['paid'], 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                        <span class="text-xs font-medium text-slate-600">Outstanding</span>
                        <span class="text-sm font-bold text-rose-600">NPR {{ number_format($feeStats['outstanding'], 2) }}</span>
                    </div>
                </div>
                <x-slot:footer>
                    <x-button variant="outline" size="xs" :href="route('student.fees.index')">View Invoices</x-button>
                </x-slot:footer>
            </x-card>

            <x-card title="School Notices" description="Published student bulletins.">
                @if($announcements->isEmpty())
                    <x-empty-state title="No Notices" description="There are no published notices for students yet." />
                @else
                    <div class="space-y-3">
                        @foreach($announcements as $announcement)
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <x-badge variant="indigo" size="sm">{{ $announcement->target_role === 'all' ? 'All School' : ucfirst($announcement->target_role) }}</x-badge>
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
