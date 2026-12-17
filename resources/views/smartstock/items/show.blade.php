
@extends('layouts.app')

@section('title', $item->name)
@section('breadcrumb', 'Inventory / Item Details')

@section('eyebrow', 'Inventory management')
@section('page-heading', $item->name)
@section('page-description', 'View and manage the details of this inventory item.')

@section('page-actions')
    <a href="{{ route('smartstock.items.index') }}" class="btn btn-secondary">
        ← Back to inventory
    </a>

    <a href="{{ route('smartstock.items.edit', $item) }}" class="btn btn-primary">
        ✎ Edit item
    </a>
@endsection

@section('content')

    <div style="display:grid;grid-template-columns:minmax(0,1.6fr) minmax(260px,.8fr);gap:18px;align-items:start">

        {{-- ITEM INFORMATION --}}
        <div class="card">

            <div class="card-header">
                <div>
                    <h2 class="card-title">Item information</h2>
                    <div class="card-description">
                        General information and classification
                    </div>
                </div>

                @if(strtolower($item->item_type ?? '') === 'asset')
                    <span class="badge badge-blue">Asset</span>
                @elseif(strtolower($item->item_type ?? '') === 'consumable')
                    <span class="badge badge-green">Consumable</span>
                @else
                    <span class="badge badge-gray">
                        {{ $item->item_type ?: 'General' }}
                    </span>
                @endif
            </div>

            <div class="card-body">

                <div style="margin-bottom:25px">
                    <div class="muted" style="font-size:10px;font-weight:700;margin-bottom:7px">
                        ITEM NAME
                    </div>

                    <div style="font-family:Manrope,sans-serif;font-size:23px;font-weight:800">
                        {{ $item->name }}
                    </div>

                    <div style="font-size:11px;color:#8490a4;margin-top:7px">
                        SKU: {{ $item->sku ?: 'Not assigned' }}
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px">

                    <div>
                        <div class="muted" style="font-size:10px;margin-bottom:7px">CATEGORY</div>
                        <strong style="font-size:12px">
                            {{ $item->category?->name ?? 'Uncategorised' }}
                        </strong>
                    </div>

                    <div>
                        <div class="muted" style="font-size:10px;margin-bottom:7px">UNIT OF MEASURE</div>
                        <strong style="font-size:12px">{{ $item->unit }}</strong>
                    </div>

                    <div>
                        <div class="muted" style="font-size:10px;margin-bottom:7px">ITEM TYPE</div>
                        <strong style="font-size:12px">{{ ucfirst($item->item_type ?? 'General') }}</strong>
                    </div>

                    <div>
                        <div class="muted" style="font-size:10px;margin-bottom:7px">REORDER LEVEL</div>
                        <strong style="font-size:12px">
                            {{ number_format($item->reorder_level, 3) }}
                        </strong>
                    </div>

                    <div>
                        <div class="muted" style="font-size:10px;margin-bottom:7px">RECORDED UNIT COST</div>
                        <strong style="font-size:12px">
                            {{ $item->unit_cost !== null ? number_format((float)$item->unit_cost, 2) : '—' }}
                        </strong>
                    </div>

                </div>

                <div style="border-top:1px solid #edf0f4;margin-top:25px;padding-top:20px">
                    <div class="muted" style="font-size:10px;font-weight:700;margin-bottom:9px">
                        DESCRIPTION
                    </div>

                    <p style="font-size:12px;line-height:1.8;color:#536078;margin:0">
                        {{ $item->description ?: 'No description has been provided for this item.' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- STOCK OVERVIEW --}}
        <div style="display:grid;gap:17px">

            <div class="card">
                <div class="card-body">
                    <div class="muted" style="font-size:10px;font-weight:700">
                        TOTAL STOCK ON HAND
                    </div>

                    <div style="font-family:Manrope,sans-serif;font-size:34px;font-weight:800;margin-top:10px;letter-spacing:-1px">
                        {{ number_format($item->on_hand, 3) }}
                    </div>

                    <div style="font-size:11px;color:#8490a4;margin-top:5px">
                        {{ $item->unit }} across all stores
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="muted" style="font-size:10px;font-weight:700">
                        REORDER THRESHOLD
                    </div>

                    <div style="font-family:Manrope,sans-serif;font-size:25px;font-weight:800;margin-top:10px">
                        {{ number_format($item->reorder_level, 3) }}
                    </div>

                    <div style="font-size:10px;color:#8490a4;margin-top:5px">
                        Minimum recommended stock level
                    </div>
                </div>
            </div>

            {{-- ITEM ACTIONS --}}
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Item actions</h2>
                </div>

                <div class="card-body" style="display:grid;gap:10px">

                    <a href="{{ route('smartstock.items.edit', $item) }}"
                       class="btn btn-primary"
                       style="width:100%">
                        ✎ Edit item details
                    </a>

                    <form method="POST"
                          action="{{ route('smartstock.items.destroy', $item) }}"
                          onsubmit="return confirm('Are you sure you want to delete this item? This action cannot be undone.');">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger"
                                style="width:100%">
                            Delete item
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>

    <style>
        @media(max-width:750px) {
            .page-container > div {
                grid-template-columns:1fr !important;
            }
        }
    </style>

@endsection
