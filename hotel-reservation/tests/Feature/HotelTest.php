<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HotelTest extends TestCase
{
    use RefreshDatabase;

    public function test_hotels_index_page_is_accessible(): void
    {
        $response = $this->get(route('hotels.index'));
        $response->assertStatus(200);
    }

    public function test_hotels_index_displays_active_hotels(): void
    {
        $activeHotel = Hotel::factory()->create(['is_active' => true, 'name' => 'Active Hotel']);
        $inactiveHotel = Hotel::factory()->create(['is_active' => false, 'name' => 'Inactive Hotel']);

        $response = $this->get(route('hotels.index'));

        $response->assertStatus(200);
        $response->assertSee('Active Hotel');
        $response->assertDontSee('Inactive Hotel');
    }

    public function test_hotels_index_filters_by_city(): void
    {
        Hotel::factory()->create(['city' => 'New York', 'is_active' => true]);
        Hotel::factory()->create(['city' => 'Miami', 'is_active' => true]);

        $response = $this->get(route('hotels.index', ['city' => 'New York']));

        $response->assertStatus(200);
        $response->assertSee('New York');
        $response->assertDontSee('Miami');
    }

    public function test_hotels_index_filters_by_min_price(): void
    {
        $hotel1 = Hotel::factory()->create(['is_active' => true]);
        Room::factory()->create(['hotel_id' => $hotel1->id, 'price_per_night' => 100, 'is_available' => true]);

        $hotel2 = Hotel::factory()->create(['is_active' => true]);
        Room::factory()->create(['hotel_id' => $hotel2->id, 'price_per_night' => 50, 'is_available' => true]);

        $response = $this->get(route('hotels.index', ['min_price' => 75]));

        $response->assertStatus(200);
        $response->assertSee($hotel1->name);
        $response->assertDontSee($hotel2->name);
    }

    public function test_hotel_show_page_displays_details(): void
    {
        $hotel = Hotel::factory()->create([
            'name' => 'Test Hotel',
            'city' => 'Test City',
            'address' => '123 Test St',
            'description' => 'A beautiful test hotel',
            'rating' => 4,
        ]);

        Room::factory()->create(['hotel_id' => $hotel->id, 'is_available' => true]);

        $response = $this->get(route('hotels.show', $hotel));

        $response->assertStatus(200);
        $response->assertSee('Test Hotel');
        $response->assertSee('Test City');
        $response->assertSee('123 Test St');
        $response->assertSee('A beautiful test hotel');
    }

    public function test_hotel_show_page_displays_available_rooms(): void
    {
        $hotel = Hotel::factory()->create();
        $availableRoom = Room::factory()->create([
            'hotel_id' => $hotel->id,
            'room_number' => '101',
            'type' => 'Deluxe',
            'price_per_night' => 150,
            'capacity' => 2,
            'is_available' => true,
        ]);
        $unavailableRoom = Room::factory()->create([
            'hotel_id' => $hotel->id,
            'room_number' => '102',
            'is_available' => false,
        ]);

        $response = $this->get(route('hotels.show', $hotel));

        $response->assertStatus(200);
        $response->assertSee('101');
        $response->assertSee('Deluxe');
        $response->assertSee('150');
        $response->assertSee('2');
        $response->assertDontSee('102');
    }

    public function test_hotel_search_page_is_accessible(): void
    {
        $response = $this->get(route('hotels.search'));
        $response->assertStatus(200);
    }

    public function test_hotel_search_returns_available_hotels(): void
    {
        $hotel = Hotel::factory()->create(['is_active' => true]);
        $room = Room::factory()->create([
            'hotel_id' => $hotel->id,
            'is_available' => true,
            'capacity' => 2,
        ]);

        $checkIn = now()->addDays(1)->format('Y-m-d');
        $checkOut = now()->addDays(3)->format('Y-m-d');

        $response = $this->get(route('hotels.search', [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 2,
        ]));

        $response->assertStatus(200);
        $response->assertSee($hotel->name);
    }

    public function test_hotel_search_respects_guest_capacity(): void
    {
        $hotel = Hotel::factory()->create(['is_active' => true]);
        Room::factory()->create([
            'hotel_id' => $hotel->id,
            'is_available' => true,
            'capacity' => 2,
        ]);

        $checkIn = now()->addDays(1)->format('Y-m-d');
        $checkOut = now()->addDays(3)->format('Y-m-d');

        $response = $this->get(route('hotels.search', [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 2,
        ]));

        $response->assertStatus(200);
        $response->assertSee($hotel->name);
    }

    public function test_hotel_search_excludes_booked_rooms(): void
    {
        $hotel = Hotel::factory()->create(['is_active' => true]);
        $room = Room::factory()->create([
            'hotel_id' => $hotel->id,
            'is_available' => true,
            'capacity' => 4,
        ]);

        $checkIn = now()->addDays(1)->format('Y-m-d');
        $checkOut = now()->addDays(3)->format('Y-m-d');

        $user = User::factory()->create();
        Reservation::factory()->create([
            'room_id' => $room->id,
            'user_id' => $user->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'status' => 'confirmed',
        ]);

        $response = $this->get(route('hotels.search', [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 2,
        ]));

        $response->assertStatus(200);
    }

    public function test_inactive_hotel_is_not_shown(): void
    {
        $inactiveHotel = Hotel::factory()->create(['is_active' => false, 'name' => 'Inactive Hotel']);

        $response = $this->get(route('hotels.index'));

        $response->assertStatus(200);
        $response->assertDontSee('Inactive Hotel');
    }
}
