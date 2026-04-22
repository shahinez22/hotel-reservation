<?php

namespace Database\Factories;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        $types = ['Standard', 'Deluxe', 'Suite', 'Executive', 'Presidential'];
        
        return [
            'hotel_id' => Hotel::factory(),
            'room_number' => fake()->unique()->numberBetween(100, 999),
            'type' => fake()->randomElement($types),
            'price_per_night' => fake()->randomFloat(2, 50, 500),
            'capacity' => fake()->numberBetween(1, 6),
            'amenities' => 'WiFi, Air Conditioning, Mini Bar, TV, Room Service',
            'is_available' => true,
        ];
    }
}
