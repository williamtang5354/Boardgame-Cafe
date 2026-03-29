<?php

namespace App\Http\Controllers;

use App\Models\Space;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Show the reservation form with available spaces
    public function show(Request $request)
    {
        // Redirect to login if not authenticated
        if (!session('member_id')) {
            return redirect('/login');
        }

        $availableSpaces = collect();
        $date     = $request->query('date');
        $timeSlot = $request->query('time_slot');

        // If date and time slot selected, find spaces not already booked
        if ($date && $timeSlot) {
            $bookedIds = Reservation::where('reservation_date', $date)
                ->where('time_slot', $timeSlot)
                ->pluck('space_id');

            $availableSpaces = Space::whereNotIn('id', $bookedIds)->get();
        }

        return view('reserve', compact('availableSpaces', 'date', 'timeSlot'));
    }

    // Handle reservation form submission
    public function store(Request $request)
    {
        // Redirect to login if not authenticated
        if (!session('member_id')) {
            return redirect('/login');
        }

        $request->validate([
            'reservation_date' => 'required|date|after_or_equal:today',
            'time_slot'        => 'required|in:10:00-12:00,14:00-16:00,18:00-21:00',
            'space_id'         => 'required|exists:spaces,id',
        ]);

        // Prevent double booking — check if space is still available
        $alreadyBooked = Reservation::where('space_id', $request->space_id)
            ->where('reservation_date', $request->reservation_date)
            ->where('time_slot', $request->time_slot)
            ->exists();

        if ($alreadyBooked) {
            return back()->withErrors(['space_id' => 'Sorry, that space was just taken. Please choose another.'])->withInput();
        }

        // Save the reservation
        Reservation::create([
            'member_id'        => session('member_id'),
            'space_id'         => $request->space_id,
            'reservation_date' => $request->reservation_date,
            'time_slot'        => $request->time_slot,
        ]);

        // Store booking details in session for thank-you page
        $space = Space::find($request->space_id);
        session([
            'booking_date'      => $request->reservation_date,
            'booking_time_slot' => $request->time_slot,
            'booking_space'     => $space->name,
        ]);

        return redirect('/thank-you');
    }

    // Show the booking confirmation page
    public function thankYou()
    {
        // Redirect if accessed without a completed booking
        if (!session('member_id') || !session('booking_date')) {
            return redirect('/');
        }

        return view('thank-you');
    }
}
