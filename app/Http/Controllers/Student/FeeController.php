<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\FeeInvoice;
use App\Models\Payment;
use Illuminate\View\View;

class FeeController extends Controller
{
    /**
     * Display the authenticated student's invoices and balance summary.
     */
    public function index(): View
    {
        $student = auth()->user()->studentProfile;
        abort_if(! $student, 404, 'No student profile is linked to your account.');

        $invoices = $student->feeInvoices()
            ->with(['academicYear', 'items'])
            ->orderByDesc('issue_date')
            ->get();

        $summary = [
            'billed' => (float) $invoices->where('status', '!=', 'cancelled')->sum('total_amount'),
            'paid' => (float) $invoices->where('status', '!=', 'cancelled')->sum('paid_amount'),
            'outstanding' => (float) $invoices->where('status', '!=', 'cancelled')->sum(fn ($invoice) => $invoice->balance),
        ];

        return view('student.fees.index', compact('student', 'invoices', 'summary'));
    }

    /**
     * Display a single invoice belonging to the authenticated student.
     */
    public function show(FeeInvoice $invoice): View
    {
        $student = auth()->user()->studentProfile;
        abort_if(! $student, 404, 'No student profile is linked to your account.');
        abort_unless((int) $invoice->student_id === (int) $student->id, 403, 'You are not allowed to view this invoice.');

        $invoice->load(['items.feeType', 'payments.receiver', 'payments.reverser', 'academicYear']);

        return view('student.fees.show', compact('student', 'invoice'));
    }

    /**
     * Display a printable receipt for one of the student's payments.
     */
    public function receipt(Payment $payment): View
    {
        $student = auth()->user()->studentProfile;
        abort_if(! $student, 404, 'No student profile is linked to your account.');
        abort_unless((int) $payment->invoice->student_id === (int) $student->id, 403, 'You are not allowed to view this receipt.');

        $payment->load(['invoice.student', 'invoice.items.feeType', 'receiver', 'reverser']);

        return view('fees.receipt', [
            'payment' => $payment,
            'invoice' => $payment->invoice,
            'student' => $payment->invoice->student,
            'backUrl' => route('student.fees.show', $payment->fee_invoice_id),
        ]);
    }
}
