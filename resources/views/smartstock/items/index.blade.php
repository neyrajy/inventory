
@extends('layouts.app')

@section('title', 'Inventory Catalogue')
@section('breadcrumb', 'Inventory Catalogue')

@section('eyebrow', 'Inventory management')
@section('page-heading', 'Inventory catalogue')
@section('page-description', 'Manage, monitor and organise your school supplies and inventory.')

@section('page-actions')
    <a href="{{ route('smartstock.dashboard') }}" class="btn btn-secondary">
        ← Dashboard
    </a>

    <a href="{{ route('smartstock.items.create') }}" class="btn btn-primary">
        ＋ Add new item
    </a>
@endsection

@section('content')

    <div class="card">

        <div class="card-header">
            <div>
                <h2 class="card-title">All inventory items</h2>
                <div class="card-description">
                    Your registered inventory catalogue and item classifications.
                </div>
            </div>

            <span class="badge badge-blue">
                {{ number_format($items->total()) }} items
            </span>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item details</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Item type</th>
                        <th>Unit</th>
                        <th>Reorder level</th>
                        <th style="text-align:right">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>
                                <a href="{{ route('smartstock.items.show', $item) }}">
                                    {{ $item->name }}
                                </a>
                            </td>

                            <td>
                                <span style="font-size:10px;font-weight:700;color:#8995a8">
                                    {{ $item->sku ?: '—' }}
                                </span>
                            </td>

                            <td>
                                {{ $item->category?->name ?? 'Uncategorised' }}
                            </td>

                            <td>
                                @php
                                    $type = strtolower($item->item_type ?? '');
                                @endphp

                                @if($type === 'asset')
                                    <span class="badge badge-blue">
                                        Asset
                                    </span>
                                @elseif($type === 'consumable')
                                    <span class="badge badge-green">
                                        Consumable
                                    </span>
                                @else
                                    <span class="badge badge-gray">
                                        {{ $item->item_type ?: 'General' }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="badge badge-gray">
                                    {{ $item->unit }}
                                </span>
                            </td>

                            <td>
                                <strong style="color:#536078">
                                    {{ number_format($item->reorder_level) }}
                                </strong>
                            </td>

                            <td style="text-align:right">
                                <a href="{{ route('smartstock.items.show', $item) }}"
                                   class="btn btn-secondary"
                                   style="padding:7px 11px">
                                    View details →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:0">
                                <div style="text-align:center;padding:55px 20px;white-space:normal">
                                    <div style="font-size:35px;margin-bottom:12px;color:#9baac0">
                                        ▤
                                    </div>

                                    <h3 style="font-size:14px;margin:0 0 7px">
                                        No inventory items found
                                    </h3>

                                    <p style="font-size:11px;color:#8490a4;margin:0 0 18px">
                                        Your inventory catalogue is empty. Start by registering your first item.
                                    </p>

                                    <a href="{{ route('smartstock.items.create') }}"
                                       class="btn btn-primary">
                                        ＋ Add your first item
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div style="border-top:1px solid #e9edf4">
                {{ $items->links() }}
            </div>
        @endif

    </div>

@endsection
