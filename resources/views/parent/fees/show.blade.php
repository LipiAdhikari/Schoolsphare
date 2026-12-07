@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number . ' — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $student->full_name }} — {{ $invoice->invoice_number }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $invoice->academicYear?->name }} &bull; Due {{ $invoice->due_date?->format('M d, Y') }}</p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('parent.fees.index')">Back</x-button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Fee Breakdown" :padding="false">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                            <th class="py-3 px-4">Fee</th>
                            <th class="py-3 px-4">Description</th>
                            <th class="py-3 px-4 text-right">Amount (NPR)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($invoice->items as $item)
                            <tr>
                                <td class="py-3 px-4 font-medium text-slate-900">{{ $item->feeType?->name ?? 'Adjustment' }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $item->description ?: '—' }}</td>
                                <td class="py-3 px-4 text-right font-mono">{{ number_format((float) $item->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50 border-t border-slate-200 font-semibold">
                            <td colspan="2" class="py-3 px-4 text-right text-slate-600">Total</td>
                            <td class="py-3 px-4 text-right font-mono">{{ number_format((float) $invoice->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </x-card>

            <x-card title="Payment History" :padding="false">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                                <th class="py-3 px-4">Receipt</th>
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">Method</th>
                                <th class="py-3 px-4 text-right">Amount</th>
                                <th class="py-3 px-4 text-right">Receipt</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($invoice->payments as $payment)
                                <tr class="{{ $payment->isReversed() ? 'text-slate-400' : '' }}">
                                    <td class="py-3 px-4 font-mono text-xs">{{ $payment->payment_number }}</td>
                                    <td class="py-3 px-4 text-xs">{{ $payment->payment_date?->format('M d, Y') }}</td>
                                    <td class="py-3 px-4 text-xs capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                                    <td class="py-3 px-4 text-right font-mono {{ $payment->isReversed() ? 'line-through' : 'text-emerald-700' }}">{{ number_format((float) $payment->amount, 2) }}</td>
                                    <td class="py-3 px-4 text-right">
                                        <a href="{{ route('parent.fees.receipt', [$student, $payment]) }}" class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded">Print</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-6 text-center text-xs text-slate-500">No payments have been recorded for this invoice.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <x-card title="Balance Summary">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Total</dt><dd class="font-mono font-semibold">{{ number_format((float) $invoice->total_amount, 2) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Paid</dt><dd class="font-mono font-semibold text-emerald-700">{{ number_format((float) $invoice->paid_amount, 2) }}</dd></div>
                <div class="flex justify-between border-t border-slate-100 pt-3"><dt class="font-semibold text-slate-700">Outstanding</dt><dd class="font-mono text-lg font-bold {{ $invoice->balance > 0 ? 'text-rose-700' : 'text-emerald-700' }}">{{ number_format($invoice->balance, 2) }}</dd></div>
            </dl>
            <div class="mt-4">
                <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-emerald-500" style="width: {{ $invoice->paid_percentage }}%"></div></div>
                <div class="mt-1 text-right text-[11px] text-slate-500">{{ $invoice->paid_percentage }}% paid</div>
            </div>
        </x-card>
    </div>
</div>
@endsection
