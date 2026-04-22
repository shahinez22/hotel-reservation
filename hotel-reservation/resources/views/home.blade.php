@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-bold mb-4">Welcome to Hotel Reservation!</h2>
                <p class="mb-4">You are logged in!</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                    <a href="{{ route('hotels.index') }}" class="block p-6 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                        <h3 class="font-semibold text-lg text-blue-800">Browse Hotels</h3>
                        <p class="text-sm text-blue-600 mt-1">Find your perfect stay</p>
                    </a>
                    <a href="{{ route('reservations.my') }}" class="block p-6 bg-green-50 rounded-lg hover:bg-green-100 transition">
                        <h3 class="font-semibold text-lg text-green-800">My Reservations</h3>
                        <p class="text-sm text-green-600 mt-1">View your bookings</p>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="block p-6 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                        <h3 class="font-semibold text-lg text-purple-800">Profile</h3>
                        <p class="text-sm text-purple-600 mt-1">Manage your account</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
