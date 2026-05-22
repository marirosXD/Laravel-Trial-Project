@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Doctor Manager</h2>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary">+ Add Doctor</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr><th>Name</th><th>Specialization</th><th>Regular Fee</th><th>Specialized Fee</th><th>Schedule</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @forelse($doctors as $doctor)
            <tr>
                <td>{{ $doctor->name }}</td>
                <td>{{ $doctor->specialization }}</td>
                <td>${{ number_format($doctor->regular_checkup_fee, 2) }}</td>
                <td>${{ number_format($doctor->specialized_consultation_fee, 2) }}</td>
                <td>{{ $doctor->clinic_schedule }}</td>
                <td><span class="badge bg-{{ $doctor->status == 'Available' ? 'success' : ($doctor->status == 'On Leave' ? 'danger' : 'warning') }}">{{ $doctor->status }}</span></td>
                <td>
                    <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('doctors.destroy', $doctor) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this doctor?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No doctors found.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $doctors->links() }}
@endsection