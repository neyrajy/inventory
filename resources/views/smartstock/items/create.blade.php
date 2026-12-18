@extends('layouts.app')

@section('title', 'Add Inventory Item')

@section('breadcrumb')
    Inventory / Add New Item
@endsection

@section('eyebrow', 'Inventory Management')

@section('page-heading', 'Add inventory item')

@section('page-description', 'Register a new inventory item, asset or consumable in your school inventory.')

@section('page-actions')
    <a href="{{ route('smartstock.items.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Inventory
    </a>
@endsection

@section('content')

<div class="card">

    <div class="card-header">
        <div>
            <h3 class="card-title">Item information</h3>
            <p class="text-sm text-gray-500">
                Enter the basic information and stock control settings.
            </p>
        </div>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('smartstock.items.store') }}">
            @csrf

            <div class="form-grid">

                {{-- SKU --}}
                <div>
                    <label class="form-label">SKU / Item Code <span class="text-red-500">*</span></label>

                    <input
                        type="text"
                        name="sku"
                        class="form-control"
                        value="{{ old('sku') }}"
                        placeholder="e.g. INV-001"
                        required
                    >

                    @error('sku')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Item Name --}}
                <div>
                    <label class="form-label">Item Name <span class="text-red-500">*</span></label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="e.g. Student Desk"
                        required
                    >

                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div>
                    <label class="form-label">Category</label>

                    <select name="category_id" class="form-control">
                        <option value="">Select category</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Item Type --}}
                <div>
                    <label class="form-label">Item Type <span class="text-red-500">*</span></label>

                    <select name="item_type" class="form-control" required>
                        <option value="consumable" @selected(old('item_type', 'consumable') === 'consumable')>
                            Consumable
                        </option>

                        <option value="asset" @selected(old('item_type') === 'asset')>
                            Fixed Asset
                        </option>
                    </select>

                    @error('item_type')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Unit --}}
                <div>
                    <label class="form-label">Unit of Measurement <span class="text-red-500">*</span></label>

                    <input
                        type="text"
                        name="unit"
                        class="form-control"
                        value="{{ old('unit', 'piece') }}"
                        placeholder="e.g. piece, box, kg, litre"
                        required
                    >

                    @error('unit')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Reorder Level --}}
                <div>
                    <label class="form-label">Reorder Level <span class="text-red-500">*</span></label>

                    <input
                        type="number"
                        name="reorder_level"
                        class="form-control"
                        step="0.001"
                        min="0"
                        value="{{ old('reorder_level', 0) }}"
                        required
                    >

                    <p class="text-xs text-blue-700 mt-1" style="font-size: 14px !important;">
                        Minimum stock quantity before a low-stock alert.
                    </p>

                    @error('reorder_level')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Unit Cost --}}
                <div>
                    <label class="form-label">Recorded Unit Cost (TZS)</label>

                    <input
                        type="number"
                        name="unit_cost"
                        class="form-control"
                        step="0.01"
                        min="0"
                        value="{{ old('unit_cost') }}"
                        placeholder="0.00"
                    >

                    @error('unit_cost')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label class="form-label">Description</label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Enter additional information about this item..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Actions --}}
            <div class="flex flex-wrap justify-end gap-3 mt-8 pt-6 border-t border-gray-100">

                <a href="{{ route('smartstock.items.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Save Inventory Item
                </button>

            </div>

        </form>

    </div>
</div>

@endsection
