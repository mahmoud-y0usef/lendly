@extends('layout')
@section('title', $item->name.' - Lendly')
@section('content')
@php $cur = config('lendly.currency'); $m = fn ($c) => $cur.' '.number_format($c / 100, 2); @endphp
<div class="cards">
  <div class="card"><span>Item</span><b style="font-size:18px">{{ $item->name }}</b></div>
  <div class="card"><span>Deposit</span><b>{{ $m($item->deposit_cents) }}</b></div>
  <div class="card"><span>Late fee / day</span><b>{{ $m($item->late_fee_cents) }}</b></div>
  <div class="card"><span>Status</span><b class="{{ $open ? ($open->isOverdue() ? 'bad' : '') : 'ok' }}">{{ $open ? ($open->isOverdue() ? $open->daysLate().' days late' : 'Out') : 'Available' }}</b></div>
</div>
@if($open)
<form class="panel" method="post" action="{{ route('items.return', $item) }}">@csrf
  <h2>With {{ $open->borrower }}, due {{ $open->due_on->format('d M Y') }}</h2>
  <div class="grid"><div><label>Returned on</label><input type="date" name="returned_on" value="{{ now()->toDateString() }}"></div><div><button class="btn">Mark returned</button></div></div>
</form>
@else
<form class="panel" method="post" action="{{ route('items.lend', $item) }}">@csrf
  <h2>Lend it out</h2>
  <div class="grid">
    <div><label>Borrower</label><input name="borrower" value="{{ old('borrower') }}"></div>
    <div><label>Phone</label><input name="phone" value="{{ old('phone') }}"></div>
    <div><label>Lent on</label><input type="date" name="lent_on" value="{{ old('lent_on', now()->toDateString()) }}"></div>
    <div><label>Due on</label><input type="date" name="due_on" value="{{ old('due_on', now()->addDays(3)->toDateString()) }}"></div>
  </div>
  <p><button class="btn">Lend</button></p>
</form>
@endif
<div class="panel">
<h2>History</h2>
<table>
<tr><th>Borrower</th><th>Lent</th><th>Due</th><th>Returned</th><th style="text-align:right">Fee</th></tr>
@forelse($loans as $l)
<tr><td>{{ $l->borrower }}</td><td>{{ $l->lent_on->format('d M Y') }}</td><td>{{ $l->due_on->format('d M Y') }}</td><td>{{ $l->returned_on?->format('d M Y') ?? '-' }}</td><td style="text-align:right">{{ $l->returned_on ? $m($l->fee_cents) : '-' }}</td></tr>
@empty
<tr><td colspan="5" class="mute">No loans yet.</td></tr>
@endforelse
</table>
</div>
@endsection
