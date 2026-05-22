@extends('layouts.app')

@section('content')
<h2>Edit Doctor</h2>

<form action="{{ route('doctors.update', $doctor) }}" method="POST">
    @csrf @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $doctor->name }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Specialization</label>
            <input type="text" name="specialization" class="form-control" value="{{ $doctor->specialization }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Regular Checkup Fee</label>
            <input type="number" step="0.01" name="regular_checkup_fee" class="form-control" value="{{ $doctor->regular_checkup_fee }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Specialized Consultation Fee</label>
            <input type="number" step="0.01" name="specialized_consultation_fee" class="form-control" value="{{ $doctor->specialized_consultation_fee }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Clinic Schedule</label>
            <input type="text" name="clinic_schedule" class="form-control" value="{{ $doctor->clinic_schedule }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Available" {{ $doctor->status == 'Available' ? 'selected' : '' }}>Available</option>
                <option value="On Leave" {{ $doctor->status == 'On Leave' ? 'selected' : '' }}>On Leave</option>
                <option value="Fully Booked" {{ $doctor->status == 'Fully Booked' ? 'selected' : '' }}>Fully Booked</option>
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Update Doctor</button>
    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection