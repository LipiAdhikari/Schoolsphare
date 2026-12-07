<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt {{ $payment->payment_number }} — SchoolSphere</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 min-h-screen py-10 px-4 font-sans text-slate-800 antialiased">
    <div class="max-w-2xl mx-auto">
        <div class="mb-4 flex items-center justify-between print:hidden">
            <a href="{{ $backUrl }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600">&larr; Back to invoice</a>
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Print Receipt</button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-start justify-between">
                <div>
                    <div class="text-lg font-bold text-slate-900">SchoolSphere</div>
                    <div class="text-xs text-slate-500">Smart School Management System</div>
                </div>
                <div class="text-right">
                    <div class="text-xs uppercase tracking-wider text-slate-500">Payment Receipt</div>
                    <div class="font-mono text-sm font-semibold text-slate-900">{{ $payment->payment_number }}</div>
                    @if($payment->isReversed())
                        <div class="mt-1 inline-flex px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold">REVERSED</div>
                    @endif
                </div>
            </div>

            <div class="p-6 grid grid-cols-2 gap-4 text-sm border-b border-slate-100">
                <div>
                    <div class="text-[11px] uppercase tracking-wider text-slate-500">Student</div>
                    <div class="font-semibold text-slate-900">{{ $student?->full_name ?? '—' }}</div>
                    <div class="text-xs text-slate-500 font-mono">{{ $student?->admission_number }}</div>
                </div>
                <div class="text-right">
                    <div class="text-[11px] uppercase tracking-wider text-slate-500">Invoice</div>
                    <div class="font-mono text-slate-800">{{ $invoice->invoice_number }}</div>
                    <div class="text-xs text-slate-500">Paid {{ $payment->payment_date?->format('M d, Y') }}</div>
                </div>
                <div>
                    <div class="text-[11px] uppercase tracking-wider text-slate-500">Payment Method</div>
                    <div class="capitalize text-slate-800">{{ str_replace('_', ' ', $payment->payment_method) }}</div>
                    @if($payment->reference_number)
                        <div class="text-xs text-slate-500">Ref: {{ $payment->reference_number }}</div>
                    @endif
                </div>
                <div class="text-right">
                    <div class="text-[11px] uppercase tracking-wider text-slate-500">Recorded By</div>
                    <div class="text-slate-800">{{ $payment->receiver?->name ?? 'System' }}</div>
                </div>
            </div>

            <div class="p-6">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                            <th class="py-2 text-left">Fee</th>
                            <th class="py-2 text-right">Amount (NPR)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($invoice->items as $item)
                            <tr>
                                <td class="py-2">
                                    {{ $item->feeType?->name ?? 'Adjustment' }}
                                    @if($item->description)
                                        <span class="text-xs text-slate-500">— {{ $item->description }}</span>
                                    @endif
                                </td>
                                <td class="py-2 text-right font-mono">{{ number_format((float) $item->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-5 ml-auto w-full sm:w-64 space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Invoice Total</span><span class="font-mono">{{ number_format((float) $invoice->total_amount, 2) }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Total Paid</span><span class="font-mono text-emerald-700">{{ number_format((float) $invoice->paid_amount, 2) }}</span></div>
                    <div class="flex justify-between border-t border-slate-200 pt-2 font-semibold"><span>Balance</span><span class="font-mono">{{ number_format($invoice->balance, 2) }}</span></div>
                    <div class="flex justify-between rounded-lg bg-indigo-50 px-3 py-2 font-bold text-indigo-800"><span>Amount Received</span><span class="font-mono">NPR {{ number_format((float) $payment->amount, 2) }}</span></div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                <span>This is a system-generated receipt.</span>
                <span>{{ now()->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </div>
</body>
</html>
