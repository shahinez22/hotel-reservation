@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-6 mb-6">
    <h1 class="text-3xl font-bold">{{ $hotel->name }}</h1>
    <p class="text-gray-600">{{ $hotel->city }} - {{ $hotel->address }}</p>
    <div class="mt-2">
        @for($i = 1; $i <= 5; $i++)
            <span class="{{ $i <= $hotel->rating ? 'text-yellow-500' : 'text-gray-300' }}">★</span>
        @endfor
    </div>
    <p class="mt-4 text-gray-700">{{ $hotel->description }}</p>
</div>

<h2 class="text-2xl font-bold mb-4">Available Rooms</h2>

<form action="{{ route('hotels.search') }}" method="GET" class="bg-white p-4 rounded shadow mb-6">
    <div class="flex gap-4 items-end">
        <div>
            <label class="block text-sm text-gray-600">Check-in</label>
            <input type="date" name="check_in" class="border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm text-gray-600">Check-out</label>
            <input type="date" name="check_out" class="border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm text-gray-600">Guests</label>
            <input type="number" name="guests" value="1" min="1" class="border rounded px-3 py-2">
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Check Availability</button>
    </div>
</form>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse($hotel->rooms->where('is_available', true) as $room)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold">{{ $room->type }} - Room {{ $room->room_number }}</h3>
            <p class="text-gray-600">Capacity: {{ $room->capacity }} guests</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">${{ $room->price_per_night }} <span class="text-sm font-normal text-gray-500">/night</span></p>
            <p class="text-sm text-gray-500 mt-2">Amenities: {{ $room->amenities ?? 'Standard amenities' }}</p>
            
            @auth
                <form action="{{ route('reservations.store') }}" method="POST" class="mt-4 pt-4 border-t">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm">Check-in</label>
                            <input type="date" name="check_in_date" class="w-full border rounded px-2 py-1" required>
                        </div>
                        <div>
                            <label class="block text-sm">Check-out</label>
                            <input type="date" name="check_out_date" class="w-full border rounded px-2 py-1" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm">Guests</label>
                        <input type="number" name="guests" value="1" min="1" max="{{ $room->capacity }}" class="w-full border rounded px-2 py-1" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm">Special Requests</label>
                        <textarea name="special_requests" class="w-full border rounded px-2 py-1" rows="2"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Book Now</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-center mt-4 bg-gray-600 text-white py-2 rounded hover:bg-gray-700">Login to Book</a>
            @endauth
        </div>
    @empty
        <p class="text-gray-600">No rooms available.</p>
    @endforelse
</div>
@endsection
