<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HostelController extends Controller
{
    //
    // Display dashboard/available rooms
    public function index()
    {
        $rooms = Room::where('available_beds', '>', 0)->get();
        $myAllocations = Allocation::with('room')
            ->where('user_id', Auth::id())
            ->get();

        return view('hostel.dashboard', compact('rooms', 'myAllocations'));
    }

    // Process a room booking request
    public function allocateRoom(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date|after_or_equal:today',
        ]);

        // Prevent multiple active bookings for a single student
        $existing = Allocation::where('user_id', Auth::id())
            ->where('status', 'Active')
            ->exists();

        if ($existing) {
            return redirect()->back()->with('error', 'You already have an active hostel allocation.');
        }

        // Database transaction to securely isolate inventory updates
        DB::transaction(function () use ($request) {
            $room = Room::where('id', $request->room_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($room->available_beds <= 0) {
                throw new \Exception('No beds available in this room.');
            }

            // Create allocation entry
            Allocation::create([
                'user_id' => Auth::id(),
                'room_id' => $room->id,
                'start_date' => $request->start_date,
                'status' => 'Active',
            ]);

            // Decrement structural vacancy counter
            $room->decrement('available_beds');
        });

        return redirect()->route('hostel.index')->with('success', 'Room allocated successfully!');
    }
    
}
