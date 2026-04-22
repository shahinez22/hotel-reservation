@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Search Results</h1>

<div class="bg-white p-4 rounded shadow mb-6">
    <p><strong>Check-in:</strong> {{ $checkIn }} | <strong>Check-out:</strong> {{ $checkOut }} | <strong>Guests:</strong> {{ $guests }}</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse($hotels as $hotel)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="h-48 bg-gray-300">
                @if($hotel->image)
                    <img src="{{ $hotel->image }}" alt="{{ $hotel->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-500">No Image</div>
                @endif
            </div>
            <div class="p-4">
                <h3 class="text-xl font-bold">{{ $hotel->name }}</h3>
                <p class="text-gray-600">{{ $hotel->city }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ Str::limit($hotel->description, 80) }}</p>
                
                <div class="mt-4 border-t pt-4">
                    <h4 class="font-semibold mb-2">Available Rooms:</h4>
                    @foreach($hotel->rooms->take(3) as $room)
                        <div class="flex justify-between items-center py-2 border-b last:border-0">
                            <div>
                                <span class="font-medium">{{ $room->type }}</span>
                                <span class="text-sm text-gray-500">({{ $room->capacity }} guests)</span>
                            </div>
                            <div class="text-right">
                                <span class="text-blue-600 font-bold">${{ $room->price_per_night }}</span>
                                @auth
                                    <a href="{{ route('hotels.show', $hotel) }}" class="ml-2 text-sm bg-blue-600 text-white px-2 py-1 rounded">Book</a>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-3 text-center py-10">
            <p class="text-gray-600 text-xl">No hotels available for your search criteria.</p>
            <a href="{{ route('hotels.index') }}" class="text-blue-600 hover:underline mt-4 inline-block">Browse all hotels</a>
        </div>
    @endforelse
</div>
@endsection
