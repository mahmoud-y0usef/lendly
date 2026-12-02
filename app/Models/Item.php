<?php

namespace App\Models;

use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = ['name', 'deposit_cents', 'late_fee_cents'];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function openLoan(): ?Loan
    {
        return $this->loans()->whereNull('returned_on')->latest('id')->first();
    }

    public function isAvailable(): bool
    {
        return $this->openLoan() === null;
    }

    public function lend(string $borrower, ?string $phone, string $lentOn, string $dueOn): Loan
    {
        if (trim($borrower) === '') {
            throw new DomainException('Borrower is required.');
        }
        if ($dueOn < $lentOn) {
            throw new DomainException('Due date cannot be before the lend date.');
        }
        if (! $this->isAvailable()) {
            throw new DomainException("{$this->name} is already out.");
        }

        return $this->loans()->create([
            'borrower' => trim($borrower), 'phone' => $phone, 'lent_on' => $lentOn, 'due_on' => $dueOn,
        ]);
    }

    /** Close the open loan. The fee is whole days late times the item's daily late fee. */
    public function giveBack(string $returnedOn): Loan
    {
        $loan = $this->openLoan() ?? throw new DomainException("{$this->name} is not out.");
        if ($returnedOn < $loan->lent_on->toDateString()) {
            throw new DomainException('Cannot be returned before it was lent.');
        }
        $loan->update([
            'returned_on' => $returnedOn,
            'fee_cents' => $loan->daysLate($returnedOn) * $this->late_fee_cents,
        ]);

        return $loan;
    }
}
