@extends('layouts.app')

@section('title', 'My Fees — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">My Fees</h1>
        <p class="mt-1 text-sm text-slate-500">View your fee invoices, payment history, and outstanding balance.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card title="Total Billed" :value="'NPR ' . number_format($summary['billed'], 2)" subtext="Across all invoices" />
        <x-stat-card title="Total Paid" :value="'NPR ' . number_format($summary['paid'], 2)" changeType="positive" subtext="Payments received" />
        <x-stat-card title="Outstanding" :value="'NPR ' . number_format($summary['outstanding'], 2)" changeType="negative" subtext="Balance still owed" />
    </div>

    <x-card class="overflow-hidden p-0" title="Invoices" description="Your billing history." :padding="false">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Year</th>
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
                            <td class="py-3 px-4 text-xs">{{ $invoice->academicYear?->name }}</td>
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
                                <a href="{{ route('student.fees.show', $invoice) }}" class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-8"><x-empty-state title="No Invoices" description="You do not have any fee invoices yet." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
@endsection
