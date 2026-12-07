<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\FeeInvoice;
use App\Models\FeeType;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FeeInvoiceController extends Controller
{
    /**
     * Display the invoice register with filters and collection totals.
     */
    public function index(Request $request): View
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $currentYear = AcademicYear::current()->first() ?? $academicYears->first();

        $query = FeeInvoice::with(['student', 'academicYear']);

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->input('academic_year_id'));
        } elseif ($currentYear) {
            $query->where('academic_year_id', $currentYear->id);
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'outstanding') {
                $query->outstanding();
            } elseif ($request->input('status') === 'overdue') {
                $query->overdue();
            } else {
                $query->where('status', $request->input('status'));
            }
        }

        if ($request->filled('search')) {
            $term = $request->input('search');
            $query->where(function ($q) use ($term) {
                $q->where('invoice_number', 'like', "%{$term}%")
                    ->orWhereHas('student', function ($studentQuery) use ($term) {
                        $studentQuery->where('first_name', 'like', "%{$term}%")
                            ->orWhere('last_name', 'like', "%{$term}%")
                            ->orWhere('admission_number', 'like', "%{$term}%");
                    });
            });
        }

        $invoices = $query->orderByDesc('issue_date')->orderByDesc('id')->paginate(15)->withQueryString();

        // Summary totals are calculated on the server from stored records only.
        $summaryQuery = FeeInvoice::where('status', '!=', 'cancelled');

        if ($request->filled('academic_year_id')) {
            $summaryQuery->where('academic_year_id', $request->input('academic_year_id'));
        } elseif ($currentYear) {
            $summaryQuery->where('academic_year_id', $currentYear->id);
        }

        $summary = [
            'billed' => (float) (clone $summaryQuery)->sum('total_amount'),
            'collected' => (float) (clone $summaryQuery)->sum('paid_amount'),
            'outstanding' => (float) (clone $summaryQuery)
                ->get(['total_amount', 'paid_amount'])
                ->sum(fn ($invoice) => max(0, (float) $invoice->total_amount - (float) $invoice->paid_amount)),
            'overdue_count' => (clone $summaryQuery)->overdue()->count(),
        ];

        $feeTypesCount = FeeType::count();

        return view('admin.fees.index', compact('invoices', 'academicYears', 'currentYear', 'summary', 'feeTypesCount'));
    }

    /**
     * Show the invoice creation form.
     */
    public function create(): View
    {
        $students = Student::active()->with('currentEnrollment.classSection.schoolClass')->orderBy('first_name')->get();
        $feeTypes = FeeType::active()->orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $currentYear = AcademicYear::current()->first() ?? $academicYears->first();

        return view('admin.fees.create', compact('students', 'feeTypes', 'academicYears', 'currentYear'));
    }

    /**
     * Store a new invoice and its itemised lines.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.fee_type_id' => ['required', 'exists:fee_types,id'],
            'items.*.description' => ['nullable', 'string', 'max:200'],
            'items.*.amount' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
        ]);

        $invoice = DB::transaction(function () use ($validated) {
            $invoice = FeeInvoice::create([
                'invoice_number' => $this->nextInvoiceNumber(),
                'student_id' => $validated['student_id'],
                'academic_year_id' => $validated['academic_year_id'],
                'issue_date' => $validated['issue_date'],
                'due_date' => $validated['due_date'],
                'total_amount' => 0,
                'paid_amount' => 0,
                'status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $invoice->items()->create([
                    'fee_type_id' => $item['fee_type_id'],
                    'description' => $item['description'] ?? null,
                    'amount' => $item['amount'],
                ]);
            }

            $invoice->recalculate();

            AuditLog::record('created', $invoice, null, $invoice->only([
                'invoice_number', 'student_id', 'academic_year_id', 'issue_date',
                'due_date', 'total_amount', 'status',
            ]));

            return $invoice;
        });

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} created with a total of NPR " . number_format((float) $invoice->total_amount, 2) . '.');
    }

    /**
     * Display an invoice with its line items and payment history.
     */
    public function show(FeeInvoice $invoice): View
    {
        $invoice->load([
            'student.currentEnrollment.classSection.schoolClass',
            'student.guardians',
            'academicYear',
            'items.feeType',
            'payments.receiver',
            'payments.reverser',
        ]);

        $feeTypes = FeeType::active()->orderBy('name')->get();

        return view('admin.fees.show', compact('invoice', 'feeTypes'));
    }

    /**
     * Add an adjustment line to an open invoice.
     */
    public function addItem(Request $request, FeeInvoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'cancelled') {
            return redirect()->back()->with('error', 'Cancelled invoices cannot be adjusted.');
        }

        $validated = $request->validate([
            'fee_type_id' => ['required', 'exists:fee_types,id'],
            'description' => ['nullable', 'string', 'max:200'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
        ]);

        DB::transaction(function () use ($invoice, $validated) {
            $old = $invoice->only(['total_amount', 'paid_amount', 'status']);

            $invoice->items()->create($validated);
            $invoice->recalculate();

            AuditLog::record('updated', $invoice, $old, $invoice->only(['total_amount', 'paid_amount', 'status']));
        });

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice adjustment added and totals recalculated.');
    }

    /**
     * Cancel an invoice without deleting its financial history.
     */
    public function cancel(FeeInvoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'paid') {
            return redirect()->back()->with('error', 'A fully paid invoice cannot be cancelled.');
        }

        $old = $invoice->only(['status']);

        $invoice->update(['status' => 'cancelled']);

        AuditLog::record('status_changed', $invoice, $old, $invoice->only(['status']));

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} cancelled. Records are retained for audit.");
    }

    /**
     * Generate the next sequential invoice number.
     */
    private function nextInvoiceNumber(): string
    {
        $year = date('Y');
        $sequence = FeeInvoice::whereYear('created_at', $year)->count() + 1;

        do {
            $number = sprintf('INV-%s-%04d', $year, $sequence);
            $sequence++;
        } while (FeeInvoice::where('invoice_number', $number)->exists());

        return $number;
    }
}
