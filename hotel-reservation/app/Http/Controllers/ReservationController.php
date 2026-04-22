<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);

        $room = Room::with('hotel')->findOrFail($request->room_id);

        if ($request->guests > $room->capacity) {
            return back()->with('error', 'Number of guests exceeds room capacity.');
        }

        if (!$room->isAvailableForDates($request->check_in_date, $request->check_out_date)) {
            return back()->with('error', 'Room is not available for selected dates.');
        }

        $checkIn = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $room->price_per_night * $nights;

        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'guests' => $request->guests,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
            'special_requests' => $request->special_requests,
        ]);

        return redirect()->route('reservations.show', $reservation)
            ->with('success', 'Reservation confirmed successfully!');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['room.hotel', 'user']);
        return view('reservations.show', compact('reservation'));
    }

    public function myReservations()
    {
        $reservations = Reservation::where('user_id', Auth::id())
            ->with(['room.hotel'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function cancel(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status === 'cancelled') {
            return back()->with('error', 'Reservation is already cancelled.');
        }

        if ($reservation->check_in_date <= Carbon::today()) {
            return back()->with('error', 'Cannot cancel past or ongoing reservations.');
        }

        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('reservations.my')
            ->with('success', 'Reservation cancelled successfully.');
    }
}
