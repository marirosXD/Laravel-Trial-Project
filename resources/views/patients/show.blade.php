@extends('layouts.app')

@section('content')
<h2>Patient Details</h2>

<div class="card mb-4">
    <div class="card-body">
        <h5>{{ $patient->full_name }}</h5>
        <p><strong>Email:</strong> {{ $patient->email }}</p>
        <p><strong>Phone:</strong> {{ $patient->phone }}</p>
        <p><strong>Category:</strong> {{ $patient->category }}</p>
        <p><strong>Allergies:</strong> {{ $patient->allergies ?: 'None' }}</p>
        <p><strong>Medical Notes:</strong> {{ $patient->medical_notes ?: 'None' }}</p>
        <p><strong>Total Appointments:</strong> {{ $patient->total_appointments }}</p>
    </div>
</div>

<h4>Appointment History</h4>
<table class="table table-bordered">
    <thead>
        <tr><th>Date</th><th>Doctor</th><th>Room</th><th>Status</th><th>Fee</th></tr>
    </thead>
    <tbody>
        @forelse($patient->appointments as $appointment)
            <tr>
                <td>{{ $appointment->appointment_date }}</td>
                <td>{{ $appointment->doctor->name }}</td>
                <td>{{ $appointment->room->room_name ?? 'N/A' }}</td>
                <td>{{ $appointment->status }}</td>
                <td>${{ number_format($appointment->total_fee, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No appointments found.</td></tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('patients.index') }}" class="btn btn-secondary">Back</a>
@endsection