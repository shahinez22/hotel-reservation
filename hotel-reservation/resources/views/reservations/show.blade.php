@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-6">
    <div class="flex justify-between items-start mb-6">
        <h1 class="text-3xl font-bold">Reservation Confirmation</h1>
        <span class="inline-block px-4 py-2 rounded text-lg font-semibold 
            @if($reservation->status === 'confirmed') bg-green-100 text-green-800
            @elseif($reservation->status === 'pending') bg-yellow-100 text-yellow-800
            @elseif($reservation->status === 'cancelled') bg-red-100 text-red-800
            @else bg-gray-100 text-gray-800 @endif">
            {{ ucfirst($reservation->status) }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <h2 class="text-xl font-bold mb-4 text-gray-800">Hotel Details</h2>
            <div class="bg-gray-50 p-4 rounded">
                <p class="text-lg font-semibold">{{ $reservation->room->hotel->name }}</p>
                <p class="text-gray-600">{{ $reservation->room->hotel->address }}</p>
                <p class="text-gray-600">{{ $reservation->room->hotel->city }}</p>
            </div>
        </div>

        <div>
            <h2 class="text-xl font-bold mb-4 text-gray-800">Room Details</h2>
            <div class="bg-gray-50 p-4 rounded">
                <p class="font-semibold">{{ $reservation->room->type }} - Room {{ $reservation->room->room_number }}</p>
                <p class="text-gray-600">Capacity: {{ $reservation->room->capacity }} guests</p>
                <p class="text-gray-600">Price: ${{ $reservation->room->price_per_night }}/night</p>
            </div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <h2 class="text-xl font-bold mb-4 text-gray-800">Booking Details</h2>
            <div class="bg-gray-50 p-4 rounded">
                <p><strong>Check-in Date:</strong> {{ $reservation->check_in_date->format('F d, Y') }}</p>
                <p><strong>Check-out Date:</strong> {{ $reservation->check_out_date->format('F d, Y') }}</p>
                <p><strong>Number of Nights:</strong> {{ $reservation->nights }}</p>
                <p><strong>Number of Guests:</strong> {{ $reservation->guests }}</p>
            </div>
        </div>

        <div>
            <h2 class="text-xl font-bold mb-4 text-gray-800">Guest Information</h2>
            <div class="bg-gray-50 p-4 rounded">
                <p><strong>Name:</strong> {{ $reservation->user->name }}</p>
                <p><strong>Email:</strong> {{ $reservation->user->email }}</p>
                @if($reservation->special_requests)
                    <p class="mt-2"><strong>Special Requests:</strong></p>
                    <p class="text-gray-600">{{ $reservation->special_requests }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-8 bg-blue-50 p-6 rounded">
        <div class="flex justify-between items-center">
            <span class="text-xl font-semibold">Total Price:</span>
            <span class="text-3xl font-bold text-blue-600">${{ $reservation->total_price }}</span>
        </div>
    </div>

    <div class="mt-6 flex justify-between">
        <a href="{{ route('reservations.my') }}" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">Back to My Reservations</a>
        <a href="{{ route('hotels.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Book Another Room</a>
    </div>
</div>
@endsection
