@extends('layouts.app')

@section('title', 'Edit Inventory Item')

@section('breadcrumb')
    Inventory / Edit Item
@endsection

@section('eyebrow', 'Inventory Management')

@section('page-heading', 'Edit inventory item')

@section('page-description', 'Update item details, classification and stock control settings.')

@section('page-actions')
    <a href="{{ route('smartstock.items.show', $item) }}" class="btn btn-secondary">
        Cancel
    </a>
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Item information</h3>
            <p class="text-sm text-gray-500">
                Update the information for {{ $item->name }}.
            </p>
        </div>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('smartstock.items.update', $item) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div>
                    <label class="form-label">SKU / Item Code</label>
                    <input
                        type="text"
                        name="sku"
                        class="form-control"
                        value="{{ old('sku', $item->sku) }}"
                        placeholder="e.g. INV-001"
                        required
                    >
                    @error('sku')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Item Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $item->name) }}"
                        placeholder="Enter item name"
                        required
                    >
                    @error('name')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(old('category_id', $item->category_id) == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Item Type</label>
                    <select name="item_type" class="form-control" required>
                        <option value="consumable"
                            @selected(old('item_type', $item->item_type) === 'consumable')>
                            Consumable
                        </option>
                        <option value="asset"
                            @selected(old('item_type', $item->item_type) === 'asset')>
                            Fixed Asset
                        </option>
                    </select>
                    @error('item_type')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Unit of Measurement</label>
                    <input
                        type="text"
                        name="unit"
                        class="form-control"
                        value="{{ old('unit', $item->unit) }}"
                        placeholder="e.g. piece, box, kg, litre"
                        required
                    >
                    @error('unit')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Reorder Level</label>
                    <input
                        type="number"
                        name="reorder_level"
                        class="form-control"
                        step="0.001"
                        min="0"
                        value="{{ old('reorder_level', $item->reorder_level) }}"
                        required
                    >
                    <p class="text-xs text-gray-500 mt-1">
                        Minimum stock quantity before a low-stock alert.
                    </p>
                    @error('reorder_level')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Recorded Unit Cost (TZS)</label>
                    <input
                        type="number"
                        name="unit_cost"
                        class="form-control"
                        step="0.01"
                        min="0"
                        value="{{ old('unit_cost', $item->unit_cost) }}"
                        placeholder="0.00"
                    >
                    @error('unit_cost')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">Description</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Additional item information..."
                    >{{ old('description', $item->description) }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex flex-wrap justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('smartstock.items.show', $item) }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </div>

        </form>

    </div>
</div>

@endsection