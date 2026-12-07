<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\FeeInvoice;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeController extends Controller
{
    /**
     * Display invoices for all children linked to the guardian account.
     */
    public function index(Request $request): View
    {
        $guardian = auth()->user()->guardianProfile;
        abort_if(! $guardian, 404, 'No guardian profile is linked to your account.');

        $children = $guardian->students()->with('currentEnrollment.classSection.schoolClass')->get();
        $selectedStudentId = $request->filled('student_id') ? (int) $request->input('student_id') : null;

        $invoices = FeeInvoice::with(['student', 'academicYear'])
            ->whereIn('student_id', $children->pluck('id'))
            ->when($selectedStudentId, fn ($query) => $query->where('student_id', $selectedStudentId))
            ->orderByDesc('issue_date')
            ->get();

        $summary = [
            'billed' => (float) $invoices->where('status', '!=', 'cancelled')->sum('total_amount'),
            'paid' => (float) $invoices->where('status', '!=', 'cancelled')->sum('paid_amount'),
            'outstanding' => (float) $invoices->where('status', '!=', 'cancelled')->sum(fn ($invoice) => $invoice->balance),
        ];

        return view('parent.fees.index', compact('guardian', 'children', 'invoices', 'summary', 'selectedStudentId'));
    }

    /**
     * Display a child's invoice after verifying the guardian relationship.
     */
    public function show(Student $student, FeeInvoice $invoice): View
    {
        $this->authorizeChild($student);

        abort_unless((int) $invoice->student_id === (int) $student->id, 403, 'This invoice does not belong to the selected child.');

        $invoice->load(['items.feeType', 'payments.receiver', 'payments.reverser', 'academicYear']);

        return view('parent.fees.show', compact('student', 'invoice'));
    }

    /**
     * Display a printable receipt for a child's payment.
     */
    public function receipt(Student $student, Payment $payment): View
    {
        $this->authorizeChild($student);

        abort_unless((int) $payment->invoice->student_id === (int) $student->id, 403, 'This receipt does not belong to the selected child.');

        $payment->load(['invoice.student', 'invoice.items.feeType', 'receiver', 'reverser']);

        return view('fees.receipt', [
            'payment' => $payment,
            'invoice' => $payment->invoice,
            'student' => $payment->invoice->student,
            'backUrl' => route('parent.fees.show', [$student, $payment->fee_invoice_id]),
        ]);
    }

    /**
     * Ensure the authenticated guardian is linked to the requested student.
     */
    private function authorizeChild(Student $student): void
    {
        $guardian = auth()->user()->guardianProfile;
        abort_if(! $guardian, 404, 'No guardian profile is linked to your account.');

        $isLinked = $guardian->students()->whereKey($student->id)->exists();
        abort_unless($isLinked, 403, 'You can only view records for children linked to your account.');
    }
}
