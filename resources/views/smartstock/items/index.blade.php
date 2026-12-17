<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Inventory Items</title>
<style>body{font-family:Inter,system-ui,sans-serif;background:#f4f6fa;color:#172033;margin:0}.wrap{max-width:1100px;margin:auto;padding:30px 18px}.card{background:#fff;border:1px solid #e5eaf1;border-radius:15px;padding:20px}a.btn{background:#1769d2;color:#fff;padding:10px 14px;border-radius:9px;text-decoration:none}table{width:100%;border-collapse:collapse;margin-top:20px}td,th{text-align:left;padding:12px;border-bottom:1px solid #edf0f4}th{font-size:12px;color:#738096;text-transform:uppercase}</style></head>
<body><div class="wrap"><p><a href="{{ route('smartstock.dashboard') }}">← Dashboard</a></p><div class="card">
<h1>Inventory catalogue</h1><p><a class="btn" href="{{ route('smartstock.items.create') }}">Add item</a></p>
@if(session('success'))<p>{{ session('success') }}</p>@endif
<table><thead><tr><th>SKU</th><th>Name</th><th>Category</th><th>Type</th><th>Unit</th><th>Reorder level</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->sku }}</td><td><a href="{{ route('smartstock.items.show',$item) }}">{{ $item->name }}</a></td><td>{{ $item->category?->name ?? '—' }}</td><td>{{ $item->item_type }}</td><td>{{ $item->unit }}</td><td>{{ $item->reorder_level }}</td></tr>
@empty<tr><td colspan="6">No items found.</td></tr>@endforelse
</tbody></table>{{ $items->links() }}</div></div></body></html>
