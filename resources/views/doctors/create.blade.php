@extends('layouts.app')

@section('content')
<h2>Add New Doctor</h2>

<form action="{{ route('doctors.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Specialization</label>
            <input type="text" name="specialization" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Regular Checkup Fee</label>
            <input type="number" step="0.01" name="regular_checkup_fee" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Specialized Consultation Fee</label>
            <input type="number" step="0.01" name="specialized_consultation_fee" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Clinic Schedule</label>
            <input type="text" name="clinic_schedule" class="form-control" placeholder="e.g., Mon-Fri 9AM-5PM" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Available">Available</option>
                <option value="On Leave">On Leave</option>
                <option value="Fully Booked">Fully Booked</option>
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-success">Save Doctor</button>
    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection