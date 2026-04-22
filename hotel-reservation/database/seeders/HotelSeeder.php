<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $hotels = [
            [
                'name' => 'Grand Plaza Hotel',
                'address' => '123 Main Street',
                'city' => 'New York',
                'description' => 'Luxury hotel in the heart of Manhattan with stunning views of Central Park.',
                'rating' => 5,
            ],
            [
                'name' => 'Oceanview Resort',
                'address' => '456 Beach Boulevard',
                'city' => 'Miami',
                'description' => 'Beachfront resort with private beach access and world-class spa.',
                'rating' => 4,
            ],
            [
                'name' => 'Mountain View Lodge',
                'address' => '789 Highland Avenue',
                'city' => 'Denver',
                'description' => 'Cozy mountain retreat perfect for skiing enthusiasts.',
                'rating' => 4,
            ],
            [
                'name' => 'City Center Inn',
                'address' => '321 Downtown Street',
                'city' => 'Chicago',
                'description' => 'Modern hotel in downtown Chicago, walking distance to major attractions.',
                'rating' => 3,
            ],
            [
                'name' => 'Desert Oasis Hotel',
                'address' => '555 Casino Boulevard',
                'city' => 'Las Vegas',
                'description' => 'Exciting casino hotel with entertainment and fine dining.',
                'rating' => 4,
            ],
            [
                'name' => 'Tech Hub Hotel',
                'address' => '100 Innovation Drive',
                'city' => 'San Francisco',
                'description' => 'Contemporary hotel near Silicon Valley with business amenities.',
                'rating' => 4,
            ],
        ];

        foreach ($hotels as $hotelData) {
            $hotel = Hotel::create($hotelData);

            $roomTypes = [
                ['type' => 'Standard', 'price' => rand(80, 150), 'capacity' => 2],
                ['type' => 'Deluxe', 'price' => rand(150, 250), 'capacity' => 2],
                ['type' => 'Suite', 'price' => rand(250, 400), 'capacity' => 4],
                ['type' => 'Executive', 'price' => rand(300, 500), 'capacity' => 2],
            ];

            foreach ($roomTypes as $index => $roomType) {
                for ($i = 1; $i <= 5; $i++) {
                    Room::create([
                        'hotel_id' => $hotel->id,
                        'room_number' => ($index + 1) * 100 + $i,
                        'type' => $roomType['type'],
                        'price_per_night' => $roomType['price'] + rand(-10, 50),
                        'capacity' => $roomType['capacity'],
                        'amenities' => 'WiFi, Air Conditioning, Mini Bar, TV, Coffee Maker',
                        'is_available' => true,
                    ]);
                }
            }
        }
    }
}
