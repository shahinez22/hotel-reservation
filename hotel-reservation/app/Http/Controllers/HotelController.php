<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        $query = Hotel::where('is_active', true);

        if ($request->has('city') && $request->city) {
            $query->where('city', 'like', '%'.$request->city.'%');
        }

        if ($request->has('min_price')) {
            $query->whereHas('rooms', function ($q) use ($request) {
                $q->where('price_per_night', '>=', $request->min_price);
            });
        }

        if ($request->has('max_price')) {
            $query->whereHas('rooms', function ($q) use ($request) {
                $q->where('price_per_night', '<=', $request->max_price);
            });
        }

        $hotels = $query->with('availableRooms')->paginate(12);

        return view('hotels.index', compact('hotels'));
    }

    public function show(Hotel $hotel)
    {
        $hotel->load('rooms');

        return view('hotels.show', compact('hotel'));
    }

    public function search(Request $request)
    {
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;
        $guests = $request->guests ?? 1;

        if (! $checkIn || ! $checkOut) {
            $hotels = collect();

            return view('hotels.search', compact('hotels', 'checkIn', 'checkOut', 'guests'));
        }

        $hotels = Hotel::where('is_active', true)
            ->whereHas('rooms', function ($query) use ($checkIn, $checkOut, $guests) {
                $query->where('is_available', true)
                    ->where('capacity', '>=', $guests)
                    ->whereDoesntHave('reservations', function ($q) use ($checkIn, $checkOut) {
                        $q->where(function ($q2) use ($checkIn, $checkOut) {
                            $q2->where('check_in_date', '<', $checkOut)
                                ->where('check_out_date', '>', $checkIn);
                        })->whereIn('status', ['pending', 'confirmed']);
                    });
            })
            ->with(['rooms' => function ($query) use ($guests) {
                $query->where('is_available', true)
                    ->where('capacity', '>=', $guests);
            }])
            ->get();

        return view('hotels.search', compact('hotels', 'checkIn', 'checkOut', 'guests'));
    }
}
