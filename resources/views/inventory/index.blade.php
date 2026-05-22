@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Medical Supply Inventory</h2>
    <a href="{{ route('inventory.create') }}" class="btn btn-primary">+ Add Item</a>
</div>

@if($lowStockItems->count() > 0)
<div class="alert alert-warning">
    <strong>Low Stock Alert!</strong> The following items need restocking:
    <ul>
        @foreach($lowStockItems as $item)
            <li>{{ $item->item_name }}: {{ $item->stock_quantity }} {{ $item->unit }} left (Reorder at {{ $item->reorder_level }})</li>
        @endforeach
    </ul>
</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Item Name</th>
            <th>Stock Quantity</th>
            <th>Unit</th>
            <th>Reorder Level</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($inventory as $item)
        <tr class="{{ $item->isLowStock() ? 'table-warning' : '' }}">
            <td>{{ $item->item_name }}</td>
            <td>{{ $item->stock_quantity }}</td>
            <td>{{ $item->unit }}</td>
            <td>{{ $item->reorder_level }}</td>
            <td>
                @if($item->isLowStock())
                    <span class="badge bg-warning">Low Stock</span>
                @else
                    <span class="badge bg-success">Adequate</span>
                @endif
            </td>
            <td>
                <a href="{{ route('inventory.show', $item) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('inventory.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#restockModal{{ $item->id }}">Restock</button>
                <form action="{{ route('inventory.destroy', $item) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')">Delete</button>
                </form>
            </td>
        </tr>

        <!-- Restock Modal -->
        <div class="modal fade" id="restockModal{{ $item->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('inventory.restock', $item) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Restock: {{ $item->item_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label>Quantity to Add</label>
                            <input type="number" name="quantity" class="form-control" min="1" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Add Stock</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <tr><td colspan="6">No inventory items found.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $inventory->links() }}
@endsection