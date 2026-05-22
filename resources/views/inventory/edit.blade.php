@extends('layouts.app')

@section('content')
<h2>Edit Inventory Item</h2>

<form action="{{ route('inventory.update', $inventory) }}" method="POST">
    @csrf @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Item Name</label>
            <input type="text" name="item_name" class="form-control" value="{{ old('item_name', $inventory->item_name) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Stock Quantity</label>
            <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', $inventory->stock_quantity) }}" min="0" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Unit</label>
            <input type="text" name="unit" class="form-control" value="{{ old('unit', $inventory->unit) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Reorder Level</label>
            <input type="number" name="reorder_level" class="form-control" value="{{ old('reorder_level', $inventory->reorder_level) }}" min="0" required>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Update Item</button>
    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection