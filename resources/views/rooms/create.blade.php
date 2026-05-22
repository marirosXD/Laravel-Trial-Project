@extends('layouts.app')

@section('content')
<h2>Add New Room</h2>

<form action="{{ route('rooms.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Room Name</label>
        <input type="text" name="room_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Room Type</label>
        <input type="text" name="room_type" class="form-control" placeholder="e.g., Consultation Room, Dental Room, Laboratory" required>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="is_available" class="form-check-input" value="1" checked>
        <label class="form-check-label">Available</label>
    </div>
    <button type="submit" class="btn btn-success">Save Room</button>
    <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection