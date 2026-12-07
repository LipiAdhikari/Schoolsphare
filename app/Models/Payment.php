<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_number',
        'fee_invoice_id',
        'amount',
        'payment_date',
        'payment_method',
        'reference_number',
        'received_by_user_id',
        'notes',
        'reversed_at',
        'reversed_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'reversed_at' => 'datetime',
        ];
    }

    /**
     * Invoice this payment settles.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(FeeInvoice::class, 'fee_invoice_id');
    }

    /**
     * User who recorded the payment.
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by_user_id');
    }

    /**
     * User who reversed the payment.
     */
    public function reverser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reversed_by_user_id');
    }

    /**
     * Scope to payments that have not been reversed.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('reversed_at');
    }

    /**
     * Whether the payment has been reversed.
     */
    public function isReversed(): bool
    {
        return $this->reversed_at !== null;
    }
}
