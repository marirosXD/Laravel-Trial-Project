@extends('layouts.app')

@section('content')
<h2>Add New Inventory Item</h2>

<form action="{{ route('inventory.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Item Name <span class="text-danger">*</span></label>
            <input type="text" name="item_name" class="form-control @error('item_name') is-invalid @enderror" value="{{ old('item_name') }}" required>
            @error('item_name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label>Stock Quantity <span class="text-danger">*</span></label>
            <input type="number" name="stock_quantity" class="form-control @error('stock_quantity') is-invalid @enderror" value="{{ old('stock_quantity', 0) }}" min="0" required>
            @error('stock_quantity') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label>Unit <span class="text-danger">*</span></label>
            <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit') }}" placeholder="e.g., pieces, boxes, ml, mg" required>
            @error('unit') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label>Reorder Level <span class="text-danger">*</span></label>
            <input type="number" name="reorder_level" class="form-control @error('reorder_level') is-invalid @enderror" value="{{ old('reorder_level', 10) }}" min="0" required>
            <small class="text-muted">Alert when stock falls below this number</small>
            @error('reorder_level') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>
    <button type="submit" class="btn btn-success">Save Item</button>
    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection