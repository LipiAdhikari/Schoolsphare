@extends('layouts.app')

@section('title', 'Children Fees — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Children's Fees</h1>
            <p class="mt-1 text-sm text-slate-500">Invoices and payment history for the children linked to your account.</p>
        </div>
        <form method="GET" action="{{ route('parent.fees.index') }}" class="flex items-center gap-2">
            <select name="student_id" class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" onchange="this.form.submit()">
                <option value="">All children</option>
                @foreach($children as $child)
                    <option value="{{ $child->id }}" {{ $selectedStudentId === $child->id ? 'selected' : '' }}>{{ $child->full_name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card title="Total Billed" :value="'NPR ' . number_format($summary['billed'], 2)" subtext="Across selected children" />
        <x-stat-card title="Total Paid" :value="'NPR ' . number_format($summary['paid'], 2)" changeType="positive" subtext="Payments received" />
        <x-stat-card title="Outstanding" :value="'NPR ' . number_format($summary['outstanding'], 2)" changeType="negative" subtext="Balance still owed" />
    </div>

    <x-card title="Invoices" :padding="false">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Child</th>
                        <th class="py-3 px-4">Due Date</th>
                        <th class="py-3 px-4 text-right">Total</th>
                        <th class="py-3 px-4 text-right">Balance</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">View</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $invoice)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-4 font-mono text-xs font-semibold text-slate-900">{{ $invoice->invoice_number }}</td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-900">{{ $invoice->student?->full_name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $invoice->academicYear?->name }}</div>
                            </td>
                            <td class="py-3 px-4 text-xs">{{ $invoice->due_date?->format('M d, Y') }}</td>
                            <td class="py-3 px-4 text-right font-mono">{{ number_format((float) $invoice->total_amount, 2) }}</td>
                            <td class="py-3 px-4 text-right font-mono {{ $invoice->balance > 0 ? 'text-rose-700 font-semibold' : 'text-slate-400' }}">{{ number_format($invoice->balance, 2) }}</td>
                            <td class="py-3 px-4">
                                @if($invoice->status === 'paid')
                                    <x-badge variant="emerald" size="sm">Paid</x-badge>
                                @elseif($invoice->status === 'partially_paid')
                                    <x-badge variant="amber" size="sm">Partial</x-badge>
                                @elseif($invoice->status === 'overdue')
                                    <x-badge variant="rose" size="sm">Overdue</x-badge>
                                @elseif($invoice->status === 'cancelled')
                                    <x-badge variant="slate" size="sm">Cancelled</x-badge>
                                @else
                                    <x-badge variant="sky" size="sm">Unpaid</x-badge>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('parent.fees.show', [$invoice->student_id, $invoice]) }}" class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-8"><x-empty-state title="No Invoices" description="No fee invoices are available for the selected children." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
@endsection
