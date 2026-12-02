@extends('layout')
@section('content')
@php $cur = config('lendly.currency'); $m = fn ($c) => $cur.' '.number_format($c / 100, 2); @endphp
<div class="cards">
  <div class="card"><span>Items</span><b>{{ $stats['items'] }}</b></div>
  <div class="card"><span>Out now</span><b>{{ $stats['out'] }}</b></div>
  <div class="card"><span>Overdue</span><b class="{{ $stats['overdue'] ? 'bad' : '' }}">{{ $stats['overdue'] }}</b></div>
  <div class="card"><span>Late fees charged</span><b>{{ $m($stats['fees']) }}</b></div>
</div>
<div class="tabs">
  @foreach(['all' => 'All', 'available' => 'Available', 'out' => 'Out', 'overdue' => 'Overdue'] as $k => $label)
    <a class="{{ $show === $k ? 'on' : '' }}" href="{{ route('items.index', ['show' => $k]) }}">{{ $label }}</a>
  @endforeach
</div>
<div class="panel">
<table>
<tr><th>Item</th><th>Status</th><th>With</th><th>Due</th><th style="text-align:right">Deposit</th></tr>
@forelse($rows as $i)
  @php $o = $i->openLoan(); @endphp
  <tr>
    <td><a href="{{ route('items.show', $i) }}">{{ $i->name }}</a></td>
    <td>@if(! $o)<span class="pill in">Available</span>@elseif($o->isOverdue())<span class="pill late">{{ $o->daysLate() }} days late</span>@else<span class="pill out">Out</span>@endif</td>
    <td>{{ $o?->borrower ?? '-' }}</td>
    <td>{{ $o?->due_on->format('d M Y') ?? '-' }}</td>
    <td style="text-align:right">{{ $m($i->deposit_cents) }}</td>
  </tr>
@empty
  <tr><td colspan="5" class="mute">Nothing here.</td></tr>
@endforelse
</table>
</div>
<form class="panel" method="post" action="{{ route('items.store') }}">@csrf
  <h2>Add an item</h2>
  <div class="grid">
    <div><label>Name</label><input name="name" value="{{ old('name') }}"></div>
    <div><label>Deposit</label><input name="deposit" value="{{ old('deposit', 0) }}"></div>
    <div><label>Late fee per day</label><input name="late_fee" value="{{ old('late_fee', 0) }}"></div>
    <div><button class="btn">Add</button></div>
  </div>
</form>
@endsection
