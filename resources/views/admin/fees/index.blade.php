@extends('layouts.app')

@section('title', 'Fee Invoices — SchoolSphere')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Fees & Invoices</h1>
                <x-badge variant="indigo">{{ $invoices->total() }} Invoices</x-badge>
            </div>
            <p class="mt-1 text-sm text-slate-500">Issue itemised invoices, record full or partial payments, and track outstanding balances.</p>
        </div>
        <div class="flex items-center gap-2">
            <x-button variant="secondary" size="sm" :href="route('admin.fee-types.index')">Fee Categories ({{ $feeTypesCount }})</x-button>
            <x-button variant="primary" size="sm" :href="route('admin.invoices.create')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                New Invoice
            </x-button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Total Billed" :value="'NPR ' . number_format($summary['billed'], 2)" subtext="Active invoices this period" />
        <x-stat-card title="Collected" :value="'NPR ' . number_format($summary['collected'], 2)" changeType="positive" subtext="Payments received" />
        <x-stat-card title="Outstanding" :value="'NPR ' . number_format($summary['outstanding'], 2)" changeType="negative" subtext="Balance still owed" />
        <x-stat-card title="Overdue Invoices" :value="$summary['overdue_count']" changeType="negative" subtext="Past their due date" />
    </div>

    <!-- Filters -->
    <x-card class="p-4">
        <form method="GET" action="{{ route('admin.invoices.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 items-end">
            <div>
                <label for="search" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Invoice no, student name..."
                    class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="academic_year_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Academic Year</label>
                <select name="academic_year_id" id="academic_year_id" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" {{ (int) request('academic_year_id', $currentYear?->id) === $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Status</label>
                <select name="status" id="status" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="partially_paid" {{ request('status') === 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Overdue</option>
                    <option value="outstanding" {{ request('status') === 'outstanding' ? 'selected' : '' }}>Any Outstanding</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">Filter</button>
                @if(request()->hasAny(['search', 'academic_year_id', 'status']))
                    <a href="{{ route('admin.invoices.index') }}" class="px-3 py-2 text-sm font-medium text-slate-500 hover:text-slate-700">Reset</a>
                @endif
            </div>
        </form>
    </x-card>

    <!-- Invoice Table -->
    <x-card class="overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-600 font-medium text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Student</th>
                        <th class="py-3 px-4">Issued / Due</th>
                        <th class="py-3 px-4 text-right">Total</th>
                        <th class="py-3 px-4 text-right">Paid</th>
                        <th class="py-3 px-4 text-right">Balance</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($invoices as $invoice)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3.5 px-4 font-mono text-xs font-semibold text-slate-900">{{ $invoice->invoice_number }}</td>
                            <td class="py-3.5 px-4">
                                <a href="{{ route('admin.students.show', $invoice->student_id) }}" class="font-semibold text-slate-900 hover:text-indigo-600">
                                    {{ $invoice->student?->full_name ?? '—' }}
                                </a>
                                <div class="text-[11px] text-slate-500 font-mono">{{ $invoice->student?->admission_number }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                {{ $invoice->issue_date?->format('M d, Y') }}
                                <div class="text-slate-400">Due {{ $invoice->due_date?->format('M d, Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono">{{ number_format((float) $invoice->total_amount, 2) }}</td>
                            <td class="py-3.5 px-4 text-right font-mono text-emerald-700">{{ number_format((float) $invoice->paid_amount, 2) }}</td>
                            <td class="py-3.5 px-4 text-right font-mono font-semibold {{ $invoice->balance > 0 ? 'text-rose-700' : 'text-slate-400' }}">{{ number_format($invoice->balance, 2) }}</td>
                            <td class="py-3.5 px-4">
                                @if($invoice->status === 'paid')
                                    <x-badge variant="emerald">Paid</x-badge>
                                @elseif($invoice->status === 'partially_paid')
                                    <x-badge variant="amber">Partial</x-badge>
                                @elseif($invoice->status === 'overdue')
                                    <x-badge variant="rose">Overdue</x-badge>
                                @elseif($invoice->status === 'cancelled')
                                    <x-badge variant="slate">Cancelled</x-badge>
                                @else
                                    <x-badge variant="sky">Unpaid</x-badge>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.invoices.show', $invoice) }}" class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded transition-colors">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center">
                                <x-empty-state title="No Invoices Found" description="No invoices match your filters. Create a new invoice to begin billing students." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
            <div class="p-4 border-t border-slate-200">{{ $invoices->links() }}</div>
        @endif
    </x-card>
</div>
@endsection
