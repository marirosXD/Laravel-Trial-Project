@extends('layouts.app')

@section('content')
<h2>Doctor Details</h2>

<div class="card mb-4">
    <div class="card-body">
        <h5>{{ $doctor->name }}</h5>
        <p><strong>Specialization:</strong> {{ $doctor->specialization }}</p>
        <p><strong>Regular Checkup Fee:</strong> ${{ number_format($doctor->regular_checkup_fee, 2) }}</p>
        <p><strong>Specialized Consultation Fee:</strong> ${{ number_format($doctor->specialized_consultation_fee, 2) }}</p>
        <p><strong>Schedule:</strong> {{ $doctor->clinic_schedule }}</p>
        <p><strong>Status:</strong> {{ $doctor->status }}</p>
    </div>
</div>

<h4>Recent Appointments</h4>
<table class="table table-bordered">
    <thead>
        <tr><th>Date</th><th>Patient</th><th>Status</th><th>Fee</th></tr>
    </thead>
    <tbody>
        @forelse($doctor->appointments as $appointment)
            <tr>
                <td>{{ $appointment->appointment_date }}</td>
                <td>{{ $appointment->patient->full_name }}</td>
                <td>{{ $appointment->status }}</td>
                <td>${{ number_format($appointment->total_fee, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="4">No appointments found.</td></tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('doctors.index') }}" class="btn btn-secondary">Back</a>
@endsection