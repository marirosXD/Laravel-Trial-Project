@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Resource Hub - Treatment Rooms</h2>
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">+ Add Room</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr><th>Room Name</th><th>Room Type</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @forelse($rooms as $room)
        <tr>
            <td>{{ $room->room_name }}</td>
            <td>{{ $room->room_type }}</td>
            <td>
                @if($room->is_available)
                    <span class="badge bg-success">Available</span>
                @else
                    <span class="badge bg-danger">Occupied</span>
                @endif
            </td>
            <td>
                <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this room?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4">No rooms found.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $rooms->links() }}
@endsection