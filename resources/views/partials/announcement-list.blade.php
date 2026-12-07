@php
    use Illuminate\Support\Str;
@endphp

@if($announcements->isEmpty())
    <x-empty-state title="No Announcements" description="There are no published announcements for your audience right now." />
@else
    <div class="space-y-4">
        @foreach($announcements as $announcement)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <x-badge variant="indigo" size="sm">
                            {{ $announcement->target_role === 'all' ? 'All School' : ucfirst($announcement->target_role) }}
                        </x-badge>
                        @if($announcement->isExpired())
                            <x-badge variant="slate" size="sm">Expired</x-badge>
                        @endif
                    </div>
                    <div class="text-[11px] text-slate-500">
                        {{ $announcement->published_at?->format('M d, Y H:i') }}
                        @if($announcement->publisher)
                            &bull; {{ $announcement->publisher->name }}
                        @endif
                    </div>
                </div>
                <h3 class="mt-2 text-base font-semibold text-slate-900">{{ $announcement->title }}</h3>
                <p class="mt-1 text-sm text-slate-600 whitespace-pre-line">{{ $announcement->content }}</p>
                @if($announcement->expires_at)
                    <p class="mt-3 text-[11px] text-slate-400">Visible until {{ $announcement->expires_at->format('M d, Y H:i') }}</p>
                @endif
            </div>
        @endforeach

        @if($announcements->hasPages())
            <div class="pt-2">{{ $announcements->links() }}</div>
        @endif
    </div>
@endif
