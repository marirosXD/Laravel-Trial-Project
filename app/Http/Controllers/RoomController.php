<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('room_name')->paginate(10);
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_name' => 'required|string|max:255|unique:rooms,room_name',
            'room_type' => 'required|string|max:255',
            'is_available' => 'boolean',
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Room added successfully.');
    }

    public function show(Room $room)
    {
        $room->load(['appointments' => function($query) {
            $query->with(['patient', 'doctor'])->orderBy('appointment_date', 'desc')->limit(10);
        }]);
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_name' => 'required|string|max:255|unique:rooms,room_name,' . $room->id,
            'room_type' => 'required|string|max:255',
            'is_available' => 'boolean',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->appointments()->count() > 0) {
            return redirect()->route('rooms.index')
                ->with('error', 'Cannot delete room with existing appointments.');
        }
        
        $room->delete();
        return redirect()->route('rooms.index')
            ->with('success', 'Room deleted successfully.');
    }
}