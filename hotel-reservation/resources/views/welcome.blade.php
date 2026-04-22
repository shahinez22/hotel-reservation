@extends('layouts.guest')

@section('content')
<div class="text-center py-20">
    <h1 class="text-5xl font-bold text-gray-800 mb-6">Find Your Perfect Stay</h1>
    <p class="text-xl text-gray-600 mb-8">Book hotels worldwide at the best prices</p>
    
    <form action="{{ route('hotels.search') }}" method="GET" class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-gray-700 mb-2">City</label>
                <input type="text" name="city" class="w-full border rounded px-3 py-2" placeholder="Where to?">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Check-in</label>
                <input type="date" name="check_in" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Check-out</label>
                <input type="date" name="check_out" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Guests</label>
                <input type="number" name="guests" class="w-full border rounded px-3 py-2" value="1" min="1">
            </div>
        </div>
        <button type="submit" class="mt-4 bg-blue-600 text-white px-8 py-3 rounded hover:bg-blue-700 w-full">
            Search Hotels
        </button>
    </form>
</div>
@endsection
