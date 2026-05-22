@extends('layouts.app')

@section('content')
<h2>Record Payment for Appointment #{{ $appointment->id }}</h2>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>Patient:</strong> {{ $appointment->patient->full_name }}</p>
        <p><strong>Doctor:</strong> {{ $appointment->doctor->name }}</p>
        <p><strong>Date:</strong> {{ $appointment->appointment_date }}</p>
        <p><strong>Total Fee:</strong> ${{ number_format($appointment->total_fee, 2) }}</p>
    </div>
</div>

<form action="{{ route('transactions.store') }}" method="POST">
    @csrf
    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Amount Paid <span class="text-danger">*</span></label>
            <input type="number" step="0.01" name="amount_paid" class="form-control @error('amount_paid') is-invalid @enderror" max="{{ $appointment->total_fee }}" required>
            <small>Max: ${{ number_format($appointment->total_fee, 2) }}</small>
            @error('amount_paid') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        
        <div class="col-md-6 mb-3">
            <label>Payment Method <span class="text-danger">*</span></label>
            <select name="payment_method" class="form-control @error('payment_method') is-invalid @enderror" required>
                <option value="Cash">Cash</option>
                <option value="GCash">GCash</option>
                <option value="Credit Card">Credit Card</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Health Insurance">Health Insurance</option>
            </select>
            @error('payment_method') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>
    
    <button type="submit" class="btn btn-success">Record Payment</button>
    <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection