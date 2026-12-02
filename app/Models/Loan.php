<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    protected $fillable = ['item_id', 'borrower', 'phone', 'lent_on', 'due_on', 'returned_on', 'fee_cents'];

    protected $casts = ['lent_on' => 'date', 'due_on' => 'date', 'returned_on' => 'date'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /** Whole days after the due date until [$on] (default today). Never negative. */
    public function daysLate(?string $on = null): int
    {
        $end = $on ?? ($this->returned_on?->toDateString() ?? now()->toDateString());
        $days = (int) $this->due_on->startOfDay()->diffInDays(\Carbon\Carbon::parse($end)->startOfDay(), false);

        return max(0, $days);
    }

    public function isOverdue(): bool
    {
        return $this->returned_on === null && $this->daysLate() > 0;
    }
}
