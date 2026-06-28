<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::withCount([
            'allocations as active_allocations_count' => fn ($query) => $query->where('status', 'Active'),
        ])->latest()->paginate(10);

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_number' => 'required|string|max:50|unique:rooms,room_number',
            'type' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'available_beds' => 'required|integer|min:0|lte:capacity',
            'price_per_semester' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        Room::create($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'room_number' => ['required', 'string', 'max:50', Rule::unique('rooms', 'room_number')->ignore($room)],
            'type' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'available_beds' => 'required|integer|min:0|lte:capacity',
            'price_per_semester' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $room->update($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->allocations()->where('status', 'Active')->exists()) {
            return back()->with('error', 'This room has active allocations.');
        }

        $room->delete();

        return back()->with('success', 'Room deleted successfully.');
    }
}