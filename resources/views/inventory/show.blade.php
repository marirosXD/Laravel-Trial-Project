@extends('layouts.app')

@section('content')
<h2>Inventory Item Details</h2>

<div class="card mb-4">
    <div class="card-body">
        <h5>{{ $inventory->item_name }}</h5>
        <p><strong>Current Stock:</strong> {{ $inventory->stock_quantity }} {{ $inventory->unit }}</p>
        <p><strong>Reorder Level:</strong> {{ $inventory->reorder_level }} {{ $inventory->unit }}</p>
        <p><strong>Status:</strong> 
            @if($inventory->isLowStock())
                <span class="badge bg-warning">Low Stock - Needs Restocking</span>
            @else
                <span class="badge bg-success">Adequate</span>
            @endif
        </p>
    </div>
</div>

<h4>Usage History</h4>
<table class="table table-bordered">
    <thead>
        <tr><th>Appointment Date</th><th>Patient</th><th>Quantity Used</th></tr>
    </thead>
    <tbody>
        @forelse($inventory->appointments as $appointment)
        <tr>
            <td>{{ $appointment->appointment_date }}</td>
            <td>{{ $appointment->patient->full_name }}</td>
            <td>{{ $appointment->pivot->quantity_used }} {{ $inventory->unit }}</td>
        </tr>
        @empty
        <tr><td colspan="3">No usage records found.</td></tr>
        @endforelse
    </tbody>
82table

<a href="{{ route('inventory.index') }}" class="btn btn-secondary">Back to Inventory</a>
@endsection