<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Add Inventory Item</title>
<style>body{font-family:Inter,system-ui,sans-serif;background:#f4f6fa;color:#172033}.wrap{max-width:760px;margin:35px auto;padding:0 16px}.card{background:white;padding:24px;border-radius:16px;border:1px solid #e5eaf1}label{display:block;font-weight:650;margin:13px 0 5px}input,select,textarea{width:100%;padding:11px;border:1px solid #d7deea;border-radius:8px;box-sizing:border-box}button{margin-top:18px;background:#1769d2;color:white;border:0;padding:12px 18px;border-radius:9px;font-weight:700}</style></head>
<body><div class="wrap"><div class="card"><h1>Add inventory item</h1><form method="POST" action="{{ route('smartstock.items.store') }}">@csrf
<label>SKU</label><input name="sku" value="{{ old('sku') }}" required>
<label>Item name</label><input name="name" value="{{ old('name') }}" required>
<label>Category</label><select name="category_id"><option value="">Select category</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>
<label>Item type</label><select name="item_type"><option value="consumable">Consumable</option><option value="asset">Asset</option></select>
<label>Unit</label><input name="unit" value="{{ old('unit','piece') }}" required>
<label>Reorder level</label><input type="number" step="0.001" min="0" name="reorder_level" value="{{ old('reorder_level',0) }}" required>
<label>Unit cost</label><input type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost') }}">
<label>Description</label><textarea name="description">{{ old('description') }}</textarea>
@foreach($errors->all() as $error)<p style="color:#b42318">{{ $error }}</p>@endforeach
<button type="submit">Save item</button></form></div></div></body></html>
