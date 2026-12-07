@extends('layouts.app')

@section('title', 'Audit Trail — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Audit Trail</h1>
            <p class="mt-1 text-sm text-slate-500">Immutable records of important financial, scheduling, and publishing actions.</p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('admin.reports.index')">Back to Reports</x-button>
    </div>

    <x-card class="p-4">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Action</label>
                <select name="action" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                    <option value="">All actions</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $action)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">User</label>
                <select name="user_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                    <option value="">All users</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ (int) request('user_id') === $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">To</label>
                <input type="date" name="to" value="{{ request('to') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg">Filter</button>
                @if(request()->hasAny(['action', 'user_id', 'from', 'to']))
                    <a href="{{ route('admin.audit-logs.index') }}" class="px-3 py-2 text-sm font-medium text-slate-500 hover:text-slate-700">Reset</a>
                @endif
            </div>
        </form>
    </x-card>

    <x-card :padding="false">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">When</th>
                        <th class="py-3 px-4">User</th>
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Record</th>
                        <th class="py-3 px-4">Changes</th>
                        <th class="py-3 px-4">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/70 align-top">
                            <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">{{ $log->created_at?->format('M d, Y H:i:s') }}</td>
                            <td class="py-3 px-4 text-xs">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="py-3 px-4">
                                <x-badge :variant="match($log->action) {
                                    'created' => 'emerald',
                                    'deleted' => 'rose',
                                    'payment_recorded' => 'indigo',
                                    'payment_reversed' => 'amber',
                                    default => 'sky',
                                }" size="sm">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</x-badge>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                <div class="font-mono">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</div>
                            </td>
                            <td class="py-3 px-4 text-[11px] text-slate-500 max-w-xs">
                                @if($log->new_values)
                                    <div class="space-y-0.5">
                                        @foreach($log->new_values as $key => $value)
                                            <div><span class="font-medium text-slate-700">{{ $key }}</span>: {{ is_scalar($value) || $value === null ? ($value ?? '—') : json_encode($value) }}</div>
                                        @endforeach
                                    </div>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="py-3 px-4 text-[11px] font-mono text-slate-400">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8">
                                <x-empty-state title="No Audit Entries" description="Important actions will appear here as they are performed." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-200">{{ $logs->links() }}</div>
        @endif
    </x-card>
</div>
@endsection
