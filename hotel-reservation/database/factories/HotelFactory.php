<?php

namespace Database\Factories;

use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

class HotelFactory extends Factory
{
    protected $model = Hotel::class;

    public function definition(): array
    {
        $cities = ['New York', 'Los Angeles', 'Chicago', 'Miami', 'Las Vegas', 'San Francisco', 'Boston', 'Seattle'];
        
        return [
            'name' => fake()->company() . ' Hotel',
            'address' => fake()->address(),
            'city' => fake()->randomElement($cities),
            'description' => fake()->paragraph(3),
            'rating' => fake()->numberBetween(1, 5),
            'image' => fake()->imageUrl(800, 600, 'hotels'),
            'is_active' => true,
        ];
    }
}
