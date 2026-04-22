@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">My Reservations</h1>

<div class="space-y-4">
    @forelse($reservations as $reservation)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-bold">{{ $reservation->room->hotel->name }}</h3>
                    <p class="text-gray-600">Room {{ $reservation->room->room_number }} - {{ $reservation->room->type }}</p>
                    <p class="text-gray-600 mt-2">
                        <strong>Check-in:</strong> {{ $reservation->check_in_date->format('M d, Y') }} |
                        <strong>Check-out:</strong> {{ $reservation->check_out_date->format('M d, Y') }}
                    </p>
                    <p class="text-gray-600"><strong>Guests:</strong> {{ $reservation->guests }}</p>
                </div>
                <div class="text-right">
                    <span class="inline-block px-3 py-1 rounded text-sm font-semibold 
                        @if($reservation->status === 'confirmed') bg-green-100 text-green-800
                        @elseif($reservation->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($reservation->status === 'cancelled') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($reservation->status) }}
                    </span>
                    <p class="text-2xl font-bold text-blue-600 mt-2">${{ $reservation->total_price }}</p>
                </div>
            </div>
            
            @if($reservation->special_requests)
                <p class="text-sm text-gray-500 mt-4"><strong>Special Requests:</strong> {{ $reservation->special_requests }}</p>
            @endif
            
            <div class="mt-4 pt-4 border-t flex justify-between items-center">
                <a href="{{ route('reservations.show', $reservation) }}" class="text-blue-600 hover:underline">View Details</a>
                @if($reservation->status !== 'cancelled' && $reservation->check_in_date->isFuture())
                    <form action="{{ route('reservations.cancel', $reservation) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Are you sure you want to cancel this reservation?')">Cancel Reservation</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="text-center py-10 bg-white rounded-lg shadow">
            <p class="text-gray-600 text-xl">You don't have any reservations yet.</p>
            <a href="{{ route('hotels.index') }}" class="text-blue-600 hover:underline mt-4 inline-block">Browse Hotels</a>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $reservations->links() }}
</div>
@endsection
