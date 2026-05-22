@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Patient Directory</h2>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">+ Register New Patient</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr><th>ID</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Category</th><th>Total Appointments</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @forelse($patients as $patient)
            <tr>
                <td>{{ $patient->id }}</td>
                <td>{{ $patient->full_name }}</td>
                <td>{{ $patient->email }}</td>
                <td>{{ $patient->phone }}</td>
                <td>{{ $patient->category }}</td>
                <td>{{ $patient->total_appointments }}</td>
                <td>
                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this patient?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No patients found.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $patients->links() }}
@endsection