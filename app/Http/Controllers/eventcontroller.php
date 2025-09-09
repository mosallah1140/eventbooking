<?php

namespace App\Http\Controllers;
use Carbon\Carbon;

use Illuminate\Http\Request;
use App\Models\event;

class eventcontroller extends Controller
{
     
    
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'event_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'price' => 'required|integer',
            'discription' => 'required|string',
            'guest_count' => 'required|integer',
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s|after:start_time',
            'event_date' => 'required|date|after_or_equal:today',
        ]);

        // Create the event using the validated data
        $event = \App\Models\event::create($validatedData);

    return response()->json(['message' => 'Event created successfully', 'event' => $event], 201);
}

public function index()
{
    $today = carbon::today();
    $events = event::where('event_date', '>=', $today)->get();

    $formattedEvents = $events->map(function ($event) {
        return [
            'id' => $event->id,
            'event_name' => $event->event_name,
            'location' => $event->location,
            'price' => $event->price,
            'discription' => $event->discription,
            'guest_count' => $event->guest_count,
            'guest_registered' => $event->guest_registered,
            'start_time' => $event->start_time,
            'end_time' => $event->end_time,
            'event_date' => $event->event_date,
        ];
    });
    return response()->json($formattedEvents);
}

    public function show($id)
    {
        $event = event::find($id);

        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        return response()->json(['id' => $event->id,
            'event_name' => $event->event_name,
            'location' => $event->location,
            'price' => $event->price,
            'discription' => $event->discription,
            'guest_count' => $event->guest_count,
            'guest_registered' => $event->guest_registered,
            'start_time' => $event->start_time,
            'end_time' => $event->end_time,
            'event_date' => $event->event_date,]);  
    }
    public function checkavailability(Request $request, )
    {
    $eventid = $request->query('event_id');
    $guestcount = $request->query('guest_count');

    $event = event::find($eventid);

    if (!$event) {
        return response()->json(['message' => 'Event not found'], 404);
    }
       $remainingSeats = $event->guest_count - $event->guest_registered;
       $availability = $remainingSeats >= $guestcount;

       return response()->json([
            'event_id' => $event->id,
            'requested_guest_count' => $guestcount,
            'available' => $availability,
            'remaining_seats' => $remainingSeats,
       ]);
    
}





}