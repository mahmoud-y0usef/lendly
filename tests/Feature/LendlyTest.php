<?php

namespace Tests\Feature;

use App\Models\Item;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LendlyTest extends TestCase
{
    use RefreshDatabase;

    private function item(int $fee = 2500): Item
    {
        return Item::create(['name' => 'Drill', 'deposit_cents' => 50000, 'late_fee_cents' => $fee]);
    }

    public function test_pages_load(): void
    {
        $this->get('/')->assertOk()->assertSee('Nothing here');
        $i = $this->item();
        $this->get("/items/{$i->id}")->assertOk()->assertSee('No loans yet');
    }

    public function test_lending_makes_the_item_unavailable(): void
    {
        $i = $this->item();
        $this->assertTrue($i->isAvailable());
        $i->lend('Mona', null, '2026-12-01', '2026-12-04');
        $this->assertFalse($i->isAvailable());
    }

    public function test_cannot_lend_an_item_that_is_out(): void
    {
        $i = $this->item();
        $i->lend('Mona', null, '2026-12-01', '2026-12-04');
        $this->expectException(DomainException::class);
        $i->lend('Karim', null, '2026-12-02', '2026-12-05');
    }

    public function test_due_date_cannot_be_before_lend_date(): void
    {
        $this->expectException(DomainException::class);
        $this->item()->lend('Mona', null, '2026-12-05', '2026-12-04');
    }

    public function test_borrower_is_required(): void
    {
        $this->expectException(DomainException::class);
        $this->item()->lend('  ', null, '2026-12-01', '2026-12-04');
    }

    public function test_on_time_return_has_no_fee_and_frees_the_item(): void
    {
        $i = $this->item();
        $i->lend('Mona', null, '2026-12-01', '2026-12-04');
        $loan = $i->giveBack('2026-12-04');
        $this->assertSame(0, $loan->fee_cents);
        $this->assertTrue($i->isAvailable());
    }

    public function test_late_fee_is_days_late_times_daily_fee(): void
    {
        $i = $this->item(2500);
        $i->lend('Mona', null, '2026-12-01', '2026-12-04');
        $loan = $i->giveBack('2026-12-09');
        $this->assertSame(5 * 2500, $loan->fee_cents);
    }

    public function test_returning_something_that_is_not_out_fails(): void
    {
        $this->expectException(DomainException::class);
        $this->item()->giveBack('2026-12-01');
    }

    public function test_cannot_return_before_it_was_lent(): void
    {
        $i = $this->item();
        $i->lend('Mona', null, '2026-12-05', '2026-12-08');
        $this->expectException(DomainException::class);
        $i->giveBack('2026-12-01');
    }

    public function test_overdue_detection_uses_today(): void
    {
        $this->travelTo('2026-12-10');
        $i = $this->item();
        $loan = $i->lend('Mona', null, '2026-12-01', '2026-12-07');
        $this->assertTrue($loan->isOverdue());
        $this->assertSame(3, $loan->daysLate());
        $ok = Item::create(['name' => 'Ladder'])->lend('Karim', null, '2026-12-09', '2026-12-12');
        $this->assertFalse($ok->isOverdue());
    }

    public function test_lending_through_the_form(): void
    {
        $i = $this->item();
        $this->post("/items/{$i->id}/lend", ['borrower' => 'Mona', 'lent_on' => '2026-12-01', 'due_on' => '2026-12-04'])->assertRedirect("/items/{$i->id}");
        $this->assertFalse($i->fresh()->isAvailable());
        $this->post("/items/{$i->id}/lend", ['borrower' => 'Karim', 'lent_on' => '2026-12-01', 'due_on' => '2026-12-04'])->assertSessionHasErrors('lend');
    }

    public function test_returning_through_the_form_reports_the_fee(): void
    {
        $i = $this->item(1000);
        $i->lend('Mona', null, '2026-12-01', '2026-12-04');
        $this->post("/items/{$i->id}/return", ['returned_on' => '2026-12-06'])->assertSessionHas('ok', 'Returned. Late fee: 20.00 EGP.');
    }

    public function test_adding_an_item(): void
    {
        $this->post('/items', ['name' => 'Ladder', 'deposit' => '300', 'late_fee' => '20'])->assertRedirect();
        $this->assertDatabaseHas('items', ['name' => 'Ladder', 'deposit_cents' => 30000, 'late_fee_cents' => 2000]);
        $this->post('/items', ['name' => ''])->assertSessionHasErrors('name');
    }

    public function test_dashboard_stats_and_filters(): void
    {
        $this->travelTo('2026-12-10');
        $late = $this->item();
        $late->lend('Mona', null, '2026-12-01', '2026-12-07');
        $fine = Item::create(['name' => 'Ladder']);
        $fine->lend('Karim', null, '2026-12-09', '2026-12-12');
        Item::create(['name' => 'Tripod']);

        $this->get('/?show=overdue')->assertSee('Drill')->assertDontSee('Ladder');
        $this->get('/?show=available')->assertSee('Tripod')->assertDontSee('Drill');
        $this->get('/?show=out')->assertSee('Drill')->assertSee('Ladder')->assertDontSee('Tripod');
    }

    public function test_seed_data(): void
    {
        $this->seed();
        $this->assertSame(5, Item::count());
        $this->get('/')->assertOk()->assertSee('Power drill');
    }
}
