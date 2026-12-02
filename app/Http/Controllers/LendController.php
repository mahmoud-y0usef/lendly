<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use DomainException;
use Illuminate\Http\Request;

class LendController extends Controller
{
    private function cents(string $v): int
    {
        return (int) round(((float) $v) * 100);
    }

    public function index(Request $r)
    {
        $items = Item::with('loans')->orderBy('name')->get();
        $show = $r->query('show', 'all');
        $rows = $items->filter(fn ($i) => match ($show) {
            'out' => ! $i->isAvailable(),
            'overdue' => $i->openLoan()?->isOverdue() ?? false,
            'available' => $i->isAvailable(),
            default => true,
        });
        $out = $items->filter(fn ($i) => ! $i->isAvailable());
        $stats = [
            'items' => $items->count(),
            'out' => $out->count(),
            'overdue' => $out->filter(fn ($i) => $i->openLoan()->isOverdue())->count(),
            'fees' => (int) Loan::sum('fee_cents'),
        ];

        return view('items.index', compact('rows', 'stats', 'show'));
    }

    public function storeItem(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|min:2|max:80', 'deposit' => 'nullable|numeric|min:0', 'late_fee' => 'nullable|numeric|min:0']);
        Item::create(['name' => $d['name'], 'deposit_cents' => $this->cents($d['deposit'] ?? '0'), 'late_fee_cents' => $this->cents($d['late_fee'] ?? '0')]);

        return back()->with('ok', 'Item added.');
    }

    public function show(Item $item)
    {
        $loans = $item->loans()->orderByDesc('lent_on')->orderByDesc('id')->get();

        return view('items.show', ['item' => $item, 'loans' => $loans, 'open' => $item->openLoan()]);
    }

    public function lend(Request $r, Item $item)
    {
        $d = $r->validate(['borrower' => 'required|string|max:80', 'phone' => 'nullable|string|max:30', 'lent_on' => 'required|date', 'due_on' => 'required|date']);
        try {
            $item->lend($d['borrower'], $d['phone'] ?? null, $d['lent_on'], $d['due_on']);
        } catch (DomainException $e) {
            return back()->withErrors(['lend' => $e->getMessage()])->withInput();
        }

        return redirect()->route('items.show', $item)->with('ok', 'Lent out.');
    }

    public function giveBack(Request $r, Item $item)
    {
        $d = $r->validate(['returned_on' => 'required|date']);
        try {
            $loan = $item->giveBack($d['returned_on']);
        } catch (DomainException $e) {
            return back()->withErrors(['return' => $e->getMessage()]);
        }
        $msg = $loan->fee_cents > 0 ? 'Returned. Late fee: '.number_format($loan->fee_cents / 100, 2).' '.config('lendly.currency').'.' : 'Returned on time.';

        return redirect()->route('items.show', $item)->with('ok', $msg);
    }
}
