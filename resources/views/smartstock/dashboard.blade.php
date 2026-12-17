<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartStock AI | Dashboard</title>
    <style>
        body{font-family:Inter,system-ui,sans-serif;background:#f4f6fa;color:#172033;margin:0}
        .wrap{max-width:1180px;margin:auto;padding:32px 20px}
        .top{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
        h1{margin:0;font-size:28px}.muted{color:#68758a}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px;margin:24px 0}
        .card{background:white;border:1px solid #e5eaf1;border-radius:16px;padding:20px}
        .num{font-size:30px;font-weight:800;margin-top:8px}
        a.btn{display:inline-block;background:#1769d2;color:white;padding:11px 16px;border-radius:10px;text-decoration:none;font-weight:700}
        table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:13px;border-bottom:1px solid #edf0f4}
        th{font-size:12px;text-transform:uppercase;color:#738096}
        @media(max-width:600px){.wrap{padding:20px 12px}h1{font-size:23px}}
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <div>
            <div class="muted">Toto Track · School Operations</div>
            <h1>SmartStock AI</h1>
            <p class="muted">Inventory, assets and procurement overview</p>
        </div>
        <a class="btn" href="{{ route('smartstock.items.index') }}">View inventory</a>
    </div>
    <div class="grid">
        <div class="card"><div class="muted">Catalogue items</div><div class="num">{{ number_format($itemCount) }}</div></div>
        <div class="card"><div class="muted">Stock movements</div><div class="num">{{ number_format($movementCount) }}</div></div>
        <div class="card"><div class="muted">Low stock (sample)</div><div class="num">{{ number_format($lowStockCount) }}</div></div>
    </div>
    <div class="card">
        <h2>Recently added items</h2>
        <table>
            <thead><tr><th>SKU</th><th>Item</th><th>Category</th><th>Unit</th><th>Reorder level</th></tr></thead>
            <tbody>
            @forelse($recentItems as $item)
                <tr>
                    <td>{{ $item->sku }}</td>
                    <td><a href="{{ route('smartstock.items.show', $item) }}">{{ $item->name }}</a></td>
                    <td>{{ $item->category?->name ?? '—' }}</td>
                    <td>{{ $item->unit }}</td>
                    <td>{{ $item->reorder_level }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No inventory items have been added yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
