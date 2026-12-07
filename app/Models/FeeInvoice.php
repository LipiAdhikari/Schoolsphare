<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'student_id',
        'academic_year_id',
        'issue_date',
        'due_date',
        'total_amount',
        'paid_amount',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    /**
     * Student billed by this invoice.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Academic year the invoice belongs to.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Itemised fee lines making up the invoice total.
     */
    public function items(): HasMany
    {
        return $this->hasMany(FeeInvoiceItem::class);
    }

    /**
     * All payments recorded against this invoice (including reversed ones).
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Payments that still count towards the balance (not reversed).
     */
    public function activePayments(): HasMany
    {
        return $this->hasMany(Payment::class)->whereNull('reversed_at');
    }

    /**
     * Outstanding balance still owed on the invoice.
     */
    public function getBalanceAttribute(): float
    {
        return max(0, round((float) $this->total_amount - (float) $this->paid_amount, 2));
    }

    /**
     * Percentage of the invoice that has been paid.
     */
    public function getPaidPercentageAttribute(): float
    {
        $total = (float) $this->total_amount;

        if ($total <= 0) {
            return 0.0;
        }

        return min(100, round(((float) $this->paid_amount / $total) * 100, 1));
    }

    /**
     * Scope to invoices that still carry an outstanding balance.
     */
    public function scopeOutstanding(Builder $query): Builder
    {
        return $query->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->whereColumn('paid_amount', '<', 'total_amount');
    }

    /**
     * Scope to overdue invoices.
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->whereDate('due_date', '<', now()->toDateString())
            ->whereColumn('paid_amount', '<', 'total_amount');
    }

    /**
     * Recalculate the invoice totals and status from its items and payments.
     *
     * All monetary values are always derived on the server. Client-submitted
     * totals are never trusted.
     */
    public function recalculate(): void
    {
        if ($this->status === 'cancelled') {
            return;
        }

        $total = (float) $this->items()->sum('amount');
        $paid = (float) $this->activePayments()->sum('amount');

        $status = 'unpaid';

        if ($total > 0 && $paid >= $total) {
            $status = 'paid';
        } elseif ($paid > 0) {
            $status = 'partially_paid';
        } elseif ($this->due_date instanceof \DateTimeInterface && $this->due_date < today()) {
            $status = 'overdue';
        }

        $this->update([
            'total_amount' => $total,
            'paid_amount' => $paid,
            'status' => $status,
        ]);
    }
}
