<?php

namespace App\Http\Controllers\SmartStock;

use App\Http\Controllers\Controller;
use App\Models\SmartStock\Item;
use App\Models\SmartStock\StockMovement;
use App\Models\SmartStock\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    public function receive(Request $request, Item $item): RedirectResponse
    {
        return $this->record($request, $item, 'in', 'receipt');
    }

    public function issue(Request $request, Item $item): RedirectResponse
    {
        return $this->record($request, $item, 'out', 'issue');
    }

    private function record(Request $request, Item $item, string $direction, string $type): RedirectResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'exists:smartstock_stores,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'reference' => ['nullable', 'string', 'max:100'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($data, $item, $direction, $type, $request) {
            // TODO: verify item and store belong to the active tenant/school.
            $store = Store::query()->lockForUpdate()->findOrFail($data['store_id']);

            if ($direction === 'out' && !config('smartstock.allow_negative_stock')) {
                $in = StockMovement::where('item_id', $item->id)
                    ->where('store_id', $store->id)->where('direction', 'in')->sum('quantity');
                $out = StockMovement::where('item_id', $item->id)
                    ->where('store_id', $store->id)->where('direction', 'out')->sum('quantity');

                if (((float) $in - (float) $out) < (float) $data['quantity']) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Insufficient stock in the selected store.',
                    ]);
                }
            }

            StockMovement::create([
                'item_id' => $item->id,
                'store_id' => $store->id,
                'movement_type' => $type,
                'direction' => $direction,
                'quantity' => $data['quantity'],
                'unit_cost' => $data['unit_cost'] ?? $item->unit_cost,
                'reference' => $data['reference'] ?? null,
                'reason' => $data['reason'] ?? null,
                'occurred_at' => now(),
                'created_by' => $request->user()?->id,
                // TODO: derive tenant IDs from authenticated context.
            ]);
        });

        return back()->with('success', 'Stock movement recorded.');
    }
}
