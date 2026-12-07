<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\FeeInvoice;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Record a full or partial payment against an invoice.
     */
    public function store(Request $request, FeeInvoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'payment_method' => ['required', 'in:cash,bank_transfer,cheque,online'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $payment = DB::transaction(function () use ($invoice, $validated) {
            /** @var FeeInvoice $locked */
            $locked = FeeInvoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'cancelled') {
                return null;
            }

            $balance = round((float) $locked->total_amount - (float) $locked->activePayments()->sum('amount'), 2);
            $amount = round((float) $validated['amount'], 2);

            if ($amount > $balance) {
                return null;
            }

            $payment = $locked->payments()->create([
                'payment_number' => $this->nextPaymentNumber(),
                'amount' => $amount,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'received_by_user_id' => auth()->id(),
                'notes' => $validated['notes'] ?? null,
            ]);

            $locked->recalculate();

            AuditLog::record('payment_recorded', $payment, null, $payment->only([
                'payment_number', 'fee_invoice_id', 'amount', 'payment_date', 'payment_method',
            ]));

            return $payment;
        });

        if (! $payment) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['amount' => 'The payment amount exceeds the outstanding balance or the invoice is cancelled.']);
        }

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', "Payment {$payment->payment_number} of NPR " . number_format((float) $payment->amount, 2) . ' recorded.');
    }

    /**
     * Reverse a payment instead of deleting the financial record.
     */
    public function reverse(Payment $payment): RedirectResponse
    {
        if ($payment->isReversed()) {
            return redirect()->back()->with('error', 'This payment has already been reversed.');
        }

        DB::transaction(function () use ($payment) {
            $payment->update([
                'reversed_at' => now(),
                'reversed_by_user_id' => auth()->id(),
            ]);

            $payment->invoice->recalculate();

            AuditLog::record('payment_reversed', $payment, ['reversed_at' => null], [
                'reversed_at' => $payment->reversed_at?->toDateTimeString(),
                'reversed_by_user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('admin.invoices.show', $payment->fee_invoice_id)
            ->with('success', "Payment {$payment->payment_number} reversed. The invoice balance has been restored.");
    }

    /**
     * Display a printable payment receipt.
     */
    public function receipt(Payment $payment): View
    {
        $payment->load(['invoice.student', 'invoice.items.feeType', 'receiver', 'reverser']);

        return view('fees.receipt', [
            'payment' => $payment,
            'invoice' => $payment->invoice,
            'student' => $payment->invoice->student,
            'backUrl' => route('admin.invoices.show', $payment->fee_invoice_id),
        ]);
    }

    /**
     * Generate the next sequential payment number.
     */
    private function nextPaymentNumber(): string
    {
        $year = date('Y');
        $sequence = Payment::whereYear('created_at', $year)->count() + 1;

        do {
            $number = sprintf('PAY-%s-%04d', $year, $sequence);
            $sequence++;
        } while (Payment::where('payment_number', $number)->exists());

        return $number;
    }
}
