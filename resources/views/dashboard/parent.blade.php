<x-app-layout>
    <x-slot:header>
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Guardian Portal</h1>
            <p class="text-xs text-slate-500 mt-0.5">Welcome back, {{ $user->name }}. {{ $children->count() }} child(ren) linked to your account.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <x-button variant="secondary" size="sm" :href="route('parent.timetable.index')">Children's Timetable</x-button>
            <x-button variant="primary" size="sm" :href="route('parent.fees.index')">Fee Statements</x-button>
        </div>
    </x-slot:header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card title="Children" :value="number_format($children->count())" subtext="Students linked to your account">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
        <x-stat-card title="Outstanding" :value="'NPR ' . number_format($feeStats['outstanding'], 2)" changeType="negative" subtext="Across all children">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
        <x-stat-card title="Notices" :value="number_format($announcements->count())" subtext="Latest notices for families">
            <x-slot:icon>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Children" description="Student profiles linked to your guardian account." :padding="false">
                @if($children->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="No Children Linked" description="Contact the school office to link a student to your guardian account." />
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($children as $child)
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-semibold text-slate-900">{{ $child->full_name }}</h3>
                                        <x-badge :variant="$child->status === 'active' ? 'emerald' : 'slate'" size="sm">{{ ucfirst($child->status) }}</x-badge>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-slate-500">
                                        {{ $child->admission_number }} &bull;
                                        {{ $child->currentEnrollment?->classSection?->full_name ?? 'No class placement' }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <x-button variant="outline" size="xs" :href="route('parent.timetable.index', ['student_id' => $child->id])">Timetable</x-button>
                                    <x-button variant="secondary" size="xs" :href="route('parent.fees.index', ['student_id' => $child->id])">Fees</x-button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

            <x-card title="Fee Summary" description="Billing overview for all linked children.">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-4">
                        <div class="text-[11px] font-medium uppercase tracking-wider text-slate-500">Billed</div>
                        <div class="mt-1 text-lg font-bold text-slate-900">NPR {{ number_format($feeStats['billed'], 2) }}</div>
                    </div>
                    <div class="rounded-lg border border-emerald-100 bg-emerald-50/60 p-4">
                        <div class="text-[11px] font-medium uppercase tracking-wider text-emerald-600">Paid</div>
                        <div class="mt-1 text-lg font-bold text-emerald-700">NPR {{ number_format($feeStats['paid'], 2) }}</div>
                    </div>
                    <div class="rounded-lg border border-rose-100 bg-rose-50/60 p-4">
                        <div class="text-[11px] font-medium uppercase tracking-wider text-rose-600">Outstanding</div>
                        <div class="mt-1 text-lg font-bold text-rose-700">NPR {{ number_format($feeStats['outstanding'], 2) }}</div>
                    </div>
                </div>
                <x-slot:footer>
                    <x-button variant="outline" size="xs" :href="route('parent.fees.index')">Open Fee Statements</x-button>
                </x-slot:footer>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Quick Operations" description="Family portal shortcuts.">
                <div class="grid grid-cols-1 gap-2.5">
                    <a href="{{ route('parent.fees.index') }}" class="p-3 rounded-lg border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all group">
                        <span class="block text-xs font-semibold text-slate-900 group-hover:text-indigo-700">Fee Statements</span>
                        <span class="block text-[10px] text-slate-500 mt-0.5">Invoices and payment receipts</span>
                    </a>
                    <a href="{{ route('parent.results.index') }}" class="p-3 rounded-lg border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all group">
                        <span class="block text-xs font-semibold text-slate-900 group-hover:text-indigo-700">Report Cards</span>
                        <span class="block text-[10px] text-slate-500 mt-0.5">Published examination results</span>
                    </a>
                    <a href="{{ route('parent.timetable.index') }}" class="p-3 rounded-lg border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all group">
                        <span class="block text-xs font-semibold text-slate-900 group-hover:text-indigo-700">Children's Timetable</span>
                        <span class="block text-[10px] text-slate-500 mt-0.5">Weekly lesson schedule</span>
                    </a>
                </div>
            </x-card>

            <x-card title="Latest Notices" description="Published notices for families.">
                @if($announcements->isEmpty())
                    <x-empty-state title="No Notices" description="There are no published notices for parents yet." />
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
