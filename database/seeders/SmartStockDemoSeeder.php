<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SmartStock\Category;
use App\Models\SmartStock\Store;
use App\Models\SmartStock\Item;
use App\Models\SmartStock\StockMovement;

class SmartStockDemoSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['school_id' => null, 'name' => 'Stationery'],
            ['description' => 'Books and classroom stationery']
        );

        $store = Store::firstOrCreate(
            ['school_id' => null, 'code' => 'MAIN'],
            ['name' => 'Main Store', 'store_type' => 'general']
        );

        $item = Item::firstOrCreate(
            ['school_id' => null, 'sku' => 'STN-001'],
            [
                'category_id' => $category->id,
                'name' => 'Exercise Books',
                'description' => '200-page exercise books',
                'item_type' => 'consumable',
                'unit' => 'piece',
                'reorder_level' => 100,
                'unit_cost' => 1800,
            ]
        );

        if (! StockMovement::where('item_id', $item->id)->exists()) {
            StockMovement::create([
                'item_id' => $item->id,
                'store_id' => $store->id,
                'movement_type' => 'opening',
                'direction' => 'in',
                'quantity' => 500,
                'unit_cost' => 1800,
                'reference' => 'DEMO-OPENING',
                'reason' => 'Demonstration opening balance',
                'occurred_at' => now(),
            ]);
        }
    }
}
