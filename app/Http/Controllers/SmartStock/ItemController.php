<?php

namespace App\Http\Controllers\SmartStock;

use App\Http\Controllers\Controller;
use App\Models\SmartStock\Category;
use App\Models\SmartStock\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        // TODO: tenant-scope this query before production.
        $items = Item::query()->with('category')->orderBy('name')->paginate(20);

        return view('smartstock.items.index', compact('items'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('smartstock.items.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'exists:smartstock_categories,id'],
            'sku' => ['required', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'item_type' => ['required', 'in:consumable,asset'],
            'unit' => ['required', 'string', 'max:30'],
            'reorder_level' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        // TODO: derive organization_id and school_id from authenticated tenant context.
        Item::create($data);

        return redirect()->route('smartstock.items.index')->with('success', 'Inventory item created.');
    }

    public function show(Item $item): View
    {
        // TODO: authorize and tenant-scope route model binding.
        $item->load('category');

        return view('smartstock.items.show', compact('item'));
    }
}
