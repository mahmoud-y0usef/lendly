<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = now();
        $drill = Item::create(['name' => 'Power drill', 'deposit_cents' => 50000, 'late_fee_cents' => 2500]);
        $ladder = Item::create(['name' => 'Ladder 3m', 'deposit_cents' => 30000, 'late_fee_cents' => 2000]);
        $cam = Item::create(['name' => 'Tripod', 'deposit_cents' => 20000, 'late_fee_cents' => 1500]);
        Item::create(['name' => 'Pressure washer', 'deposit_cents' => 80000, 'late_fee_cents' => 4000]);
        Item::create(['name' => 'Wet vacuum', 'deposit_cents' => 40000, 'late_fee_cents' => 3000]);

        $drill->lend('Hajj Mostafa', '0100 123 4567', $today->copy()->subDays(8)->toDateString(), $today->copy()->subDays(5)->toDateString());
        $ladder->lend('Um Karim', '0122 777 6655', $today->copy()->subDays(1)->toDateString(), $today->copy()->addDays(2)->toDateString());
        $old = $cam->lend('Sameh Ali', null, $today->copy()->subDays(20)->toDateString(), $today->copy()->subDays(17)->toDateString());
        $cam->giveBack($today->copy()->subDays(15)->toDateString());
    }
}
