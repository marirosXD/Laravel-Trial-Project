@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Appointment Desk</h2>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Book New Appointment</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Room</th>
                <th>Date</th>
                <th>Time</th>
                <th>Total Fee</th>
                <th>Status</th>
                <th style="min-width: 200px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appointment)
            <tr>
                <td>{{ $appointment->id }}</td>
                <td>{{ $appointment->patient->full_name }}</td>
                <td>{{ $appointment->doctor->name }}</td>
                <td>{{ $appointment->room->room_name ?? 'Not Assigned' }}</td>
                <td>{{ $appointment->appointment_date }}</td>
                <td>{{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($appointment->end_time)->format('g:i A') }}</td>
                <td>${{ number_format($appointment->total_fee, 2) }}</td>
                <td>
                    <span class="badge bg-{{ 
                        $appointment->status == 'Completed' ? 'success' : 
                        ($appointment->status == 'Pending' ? 'warning' : 
                        ($appointment->status == 'Cancelled' ? 'danger' : 
                        ($appointment->status == 'Confirmed' ? 'info' : 'primary'))) 
                    }}">
                        {{ $appointment->status }}
                    </span>
                </td>
                <td>
                    <div class="d-flex flex-wrap gap-1">
                        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-info">View</a>
                        
                        @if($appointment->status == 'Pending')
                            <form action="{{ route('appointments.confirm', $appointment) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                            </form>
                        @endif
                        
                        @if($appointment->status == 'Confirmed')
                            <form action="{{ route('appointments.start', $appointment) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-primary">Start</button>
                            </form>
                        @endif
                        
                        @if($appointment->status == 'Ongoing')
                            <form action="{{ route('appointments.complete', $appointment) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">Complete</button>
                            </form>
                        @endif
                        
                        @if(!in_array($appointment->status, ['Completed', 'Cancelled']))
                            <form action="{{ route('appointments.cancel', $appointment) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?')">Cancel</button>
                            </form>
                        @endif
                        
                        <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-warning">Edit</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">No appointments found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>


{{ $appointments->links() }}
@endsection