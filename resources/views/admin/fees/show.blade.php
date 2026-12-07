@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number . ' — SchoolSphere')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Invoice {{ $invoice->invoice_number }}</h1>
                @if($invoice->status === 'paid')
                    <x-badge variant="emerald">Paid</x-badge>
                @elseif($invoice->status === 'partially_paid')
                    <x-badge variant="amber">Partially Paid</x-badge>
                @elseif($invoice->status === 'overdue')
                    <x-badge variant="rose">Overdue</x-badge>
                @elseif($invoice->status === 'cancelled')
                    <x-badge variant="slate">Cancelled</x-badge>
                @else
                    <x-badge variant="sky">Unpaid</x-badge>
                @endif
            </div>
            <p class="mt-1 text-sm text-slate-500">{{ $invoice->academicYear?->name }} &bull; Issued {{ $invoice->issue_date?->format('M d, Y') }} &bull; Due {{ $invoice->due_date?->format('M d, Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <x-button variant="secondary" size="sm" :href="route('admin.invoices.index')">Back</x-button>
            @if($invoice->status !== 'cancelled' && $invoice->status !== 'paid')
                <form method="POST" action="{{ route('admin.invoices.cancel', $invoice) }}" onsubmit="return confirm('Cancel this invoice? The record is retained for audit.');">
                    @csrf
                    @method('PATCH')
                    <x-button type="submit" variant="danger" size="sm">Cancel Invoice</x-button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Student card -->
            <x-card title="Billed Student">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $invoice->student?->full_name }}</div>
                        <div class="text-xs text-slate-500 font-mono">{{ $invoice->student?->admission_number }}</div>
                        @if($invoice->student?->currentEnrollment?->classSection)
                            <div class="mt-1 text-xs text-slate-500">{{ $invoice->student->currentEnrollment->classSection->full_name }}</div>
                        @endif
                    </div>
                    <div class="text-right">
                        <div class="text-xs uppercase tracking-wider text-slate-500">Guardian</div>
                        <div class="text-sm font-medium text-slate-800">{{ $invoice->student?->guardians?->first()?->full_name ?? '—' }}</div>
                        <div class="text-xs text-slate-500">{{ $invoice->student?->guardians?->first()?->phone }}</div>
                    </div>
                </div>
            </x-card>

            <!-- Items -->
            <x-card title="Invoice Items" :padding="false">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                                <th class="py-3 px-4">Fee Category</th>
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
                                <td colspan="2" class="py-3 px-4 text-right text-slate-600">Invoice Total</td>
                                <td class="py-3 px-4 text-right font-mono text-slate-900">{{ number_format((float) $invoice->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </x-card>

            <!-- Payments -->
            <x-card title="Payment History" description="Payment records are never deleted — corrections are made by reversing." :padding="false">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                                <th class="py-3 px-4">Receipt</th>
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">Method</th>
                                <th class="py-3 px-4 text-right">Amount</th>
                                <th class="py-3 px-4">Recorded By</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($invoice->payments as $payment)
                                <tr class="{{ $payment->isReversed() ? 'bg-rose-50/40 text-slate-400' : '' }}">
                                    <td class="py-3 px-4 font-mono text-xs">{{ $payment->payment_number }}</td>
                                    <td class="py-3 px-4 text-xs">{{ $payment->payment_date?->format('M d, Y') }}</td>
                                    <td class="py-3 px-4 text-xs capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                                    <td class="py-3 px-4 text-right font-mono {{ $payment->isReversed() ? 'line-through' : 'text-emerald-700' }}">{{ number_format((float) $payment->amount, 2) }}</td>
                                    <td class="py-3 px-4 text-xs">{{ $payment->receiver?->name ?? 'System' }}</td>
                                    <td class="py-3 px-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.payments.receipt', $payment) }}" class="px-2 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded">Receipt</a>
                                            @if($payment->isReversed())
                                                <x-badge variant="rose" size="sm">Reversed</x-badge>
                                            @else
                                                <form method="POST" action="{{ route('admin.payments.reverse', $payment) }}" onsubmit="return confirm('Reverse this payment? The balance will be restored.');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-2 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50 rounded">Reverse</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-xs text-slate-500">No payments recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Right column -->
        <div class="space-y-6">
            <!-- Balance summary -->
            <x-card title="Balance">
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500">Total Billed</dt>
                        <dd class="font-mono font-semibold text-slate-900">{{ number_format((float) $invoice->total_amount, 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500">Amount Paid</dt>
                        <dd class="font-mono font-semibold text-emerald-700">{{ number_format((float) $invoice->paid_amount, 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                        <dt class="font-semibold text-slate-700">Outstanding</dt>
                        <dd class="font-mono text-lg font-bold {{ $invoice->balance > 0 ? 'text-rose-700' : 'text-emerald-700' }}">{{ number_format($invoice->balance, 2) }}</dd>
                    </div>
                </dl>
                <div class="mt-4">
                    <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-emerald-500" style="width: {{ $invoice->paid_percentage }}%"></div>
                    </div>
                    <div class="mt-1 text-right text-[11px] text-slate-500">{{ $invoice->paid_percentage }}% paid</div>
                </div>
            </x-card>

            <!-- Record payment -->
            @if($invoice->status !== 'cancelled' && $invoice->balance > 0)
                <x-card title="Record Payment" description="Full or partial payment.">
                    <form method="POST" action="{{ route('admin.invoices.payments.store', $invoice) }}" class="space-y-3">
                        @csrf
                        <div>
                            <x-input-label for="amount" value="Amount (NPR)" />
                            <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01" :max="$invoice->balance" class="mt-1 block w-full" :value="old('amount', number_format($invoice->balance, 2, '.', ''))" required />
                            <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <x-input-label for="payment_date" value="Payment Date" />
                                <x-text-input id="payment_date" name="payment_date" type="date" class="mt-1 block w-full" :value="old('payment_date', now()->toDateString())" required />
                                <x-input-error :messages="$errors->get('payment_date')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label for="payment_method" value="Method" />
                                <select id="payment_method" name="payment_method" class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="cash">Cash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="cheque">Cheque</option>
                                    <option value="online">Online</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <x-input-label for="reference_number" value="Reference (optional)" />
                            <x-text-input id="reference_number" name="reference_number" type="text" class="mt-1 block w-full" :value="old('reference_number')" placeholder="Transaction / cheque no." />
                        </div>
                        <div>
                            <x-input-label for="notes" value="Notes (optional)" />
                            <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes') }}</textarea>
                        </div>
                        <x-button type="submit" variant="primary" class="w-full">Record Payment</x-button>
                    </form>
                </x-card>
            @endif

            <!-- Add adjustment -->
            @if($invoice->status !== 'cancelled')
                <x-card title="Add Adjustment" description="Add an authorized invoice line.">
                    <form method="POST" action="{{ route('admin.invoices.items.store', $invoice) }}" class="space-y-3">
                        @csrf
                        <div>
                            <x-input-label for="fee_type_id" value="Fee Category" />
                            <select id="fee_type_id" name="fee_type_id" required class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                                @foreach($feeTypes as $feeType)
                                    <option value="{{ $feeType->id }}">{{ $feeType->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('fee_type_id')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="item_description" value="Description" />
                            <x-text-input id="item_description" name="description" type="text" class="mt-1 block w-full" :value="old('description')" placeholder="Adjustment reason" />
                        </div>
                        <div>
                            <x-input-label for="item_amount" value="Amount (NPR)" />
                            <x-text-input id="item_amount" name="amount" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('amount')" required />
                            <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                        </div>
                        <x-button type="submit" variant="outline" class="w-full">Add Line</x-button>
                    </form>
                </x-card>
            @endif
        </div>
    </div>
</div>
@endsection
