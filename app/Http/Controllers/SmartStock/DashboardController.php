<?php

namespace App\Http\Controllers\SmartStock;

use App\Http\Controllers\Controller;
use App\Models\SmartStock\Item;
use App\Models\SmartStock\StockMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        // TODO: Apply the authenticated user's organization and school scope here.
        $items = Item::query()->with('category')->latest()->limit(8)->get();

        $lowStockCount = $items->filter(fn (Item $item) => $item->on_hand <= (float) $item->reorder_level)->count();

        return view('smartstock.dashboard', [
            'itemCount' => Item::count(),
            'movementCount' => StockMovement::count(),
            'lowStockCount' => $lowStockCount,
            'recentItems' => $items,
        ]);
    }
}
