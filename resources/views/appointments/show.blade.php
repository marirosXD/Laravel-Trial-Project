@extends('layouts.app')

@section('content')
<h2>Appointment Details</h2>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Appointment Information</div>
            <div class="card-body">
                <p><strong>Status:</strong> <span class="badge bg-{{ 
                    $appointment->status == 'Completed' ? 'success' : 
                    ($appointment->status == 'Pending' ? 'warning' : 
                    ($appointment->status == 'Cancelled' ? 'danger' : 'primary')) 
                }}">{{ $appointment->status }}</span></p>
                <p><strong>Date:</strong> {{ $appointment->appointment_date }}</p>
                <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($appointment->end_time)->format('g:i A') }}</p>
                <p><strong>Total Fee:</strong> ${{ number_format($appointment->total_fee, 2) }}</p>
                <p><strong>Notes:</strong> {{ $appointment->notes ?: 'None' }}</p>
            </div>
           <!-- Status Management Buttons -->
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-tasks me-2"></i>Manage Appointment Status
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if($appointment->status == 'Pending')
                        <form action="{{ route('appointments.confirm', $appointment) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check-circle me-1"></i> Confirm Appointment
                            </button>
                        </form>
                    @endif
                    
                    @if($appointment->status == 'Confirmed')
                        <form action="{{ route('appointments.start', $appointment) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-play me-1"></i> Start Appointment
                            </button>
                        </form>
                    @endif
                    
                    @if($appointment->status == 'Ongoing')
                        <form action="{{ route('appointments.complete', $appointment) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-flag-checkered me-1"></i> Complete Appointment
                            </button>
                        </form>
                    @endif
                    
                    @if(!in_array($appointment->status, ['Completed', 'Cancelled']))
                        <form action="{{ route('appointments.cancel', $appointment) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                <i class="fas fa-times-circle me-1"></i> Cancel Appointment
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-info mb-0">
                    <strong>Current Status:</strong> 
                    <span class="badge bg-{{ 
                        $appointment->status == 'Completed' ? 'success' : 
                        ($appointment->status == 'Pending' ? 'warning' : 
                        ($appointment->status == 'Cancelled' ? 'danger' : 
                        ($appointment->status == 'Confirmed' ? 'info' : 'primary'))) 
                    }} fs-6 p-2 ms-2">
                        {{ $appointment->status }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Patient Information</div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $appointment->patient->full_name }}</p>
                <p><strong>Email:</strong> {{ $appointment->patient->email }}</p>
                <p><strong>Phone:</strong> {{ $appointment->patient->phone }}</p>
                <p><strong>Category:</strong> {{ $appointment->patient->category }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Doctor Information</div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $appointment->doctor->name }}</p>
                <p><strong>Specialization:</strong> {{ $appointment->doctor->specialization }}</p>
                <p><strong>Schedule:</strong> {{ $appointment->doctor->clinic_schedule }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Room Assignment</div>
            <div class="card-body">
                @if($appointment->room)
                    <p><strong>Room:</strong> {{ $appointment->room->room_name }}</p>
                    <p><strong>Type:</strong> {{ $appointment->room->room_type }}</p>
                @else
                    <p>No room assigned.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Payment Information</div>
    <div class="card-body">
        @if($appointment->transaction)
            <p><strong>Amount Paid:</strong> ${{ number_format($appointment->transaction->amount_paid, 2) }}</p>
            <p><strong>Payment Method:</strong> {{ $appointment->transaction->payment_method }}</p>
            <p><strong>Payment Status:</strong> {{ $appointment->transaction->payment_status }}</p>
            <a href="{{ route('transactions.receipt', $appointment->transaction) }}" class="btn btn-sm btn-info" target="_blank">View Receipt</a>
        @else
            <p>No payment recorded yet.</p>
            <a href="{{ route('transactions.create', $appointment->id) }}" class="btn btn-sm btn-success">Record Payment</a>
        @endif
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Resource Consumption (Inventory Used)</div>
    <div class="card-body">
        @if($appointment->inventoryItems->count() > 0)
            <table class="table table-sm">
                <thead>
                    <tr><th>Item</th><th>Quantity Used</th><th>Unit</th></tr>
                </thead>
                <tbody>
                    @foreach($appointment->inventoryItems as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->pivot->quantity_used }}</td>
                        <td>{{ $item->unit }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No inventory items used.</p>
        @endif
        
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addInventoryModal">
            Add Inventory Item
        </button>
    </div>
</div>

<a href="{{ route('appointments.index') }}" class="btn btn-secondary">Back to Appointments</a>

<!-- Add Inventory Modal -->
<div class="modal fade" id="addInventoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('appointments.add-inventory', $appointment) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Inventory Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Inventory Item</label>
                        <select name="inventory_id" class="form-control" required>
                            <option value="">Select Item</option>
                            @foreach(\App\Models\Inventory::all() as $item)
                                <option value="{{ $item->id }}">{{ $item->item_name }} (Stock: {{ $item->stock_quantity }} {{ $item->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Quantity Used</label>
                        <input type="number" name="quantity_used" class="form-control" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection