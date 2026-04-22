@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Available Hotels</h1>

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
                <p class="text-sm text-gray-500 mt-2">{{ Str::limit($hotel->description, 100) }}</p>
                <div class="mt-4 flex justify-between items-center">
                    <span class="text-blue-600 font-bold">From ${{ $hotel->availableRooms->min('price_per_night') ?? 'N/A' }}/night</span>
                    <a href="{{ route('hotels.show', $hotel) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-gray-600">No hotels found.</p>
    @endforelse
</div>

<div class="mt-6">
    {{ $hotels->links() }}
</div>
@endsection
