<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservation_creation_requires_authentication(): void
    {
        $hotel = Hotel::factory()->create();
        $room = Room::factory()->create(['hotel_id' => $hotel->id]);

        $response = $this->post(route('reservations.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDay()->format('Y-m-d'),
            'check_out_date' => now()->addDays(3)->format('Y-m-d'),
            'guests' => 1,
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_reservation(): void
    {
        $user = User::factory()->create();
        $hotel = Hotel::factory()->create();
        $room = Room::factory()->create([
            'hotel_id' => $hotel->id,
            'price_per_night' => 100,
            'capacity' => 2,
        ]);

        $checkIn = now()->addDay()->format('Y-m-d');
        $checkOut = now()->addDays(3)->format('Y-m-d');

        $response = $this->actingAs($user)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'guests' => 2,
            'special_requests' => 'Late check-in please',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'user_id' => $user->id,
            'room_id' => $room->id,
            'guests' => 2,
            'status' => 'confirmed',
            'special_requests' => 'Late check-in please',
        ]);
    }

    public function test_reservation_calculates_total_price(): void
    {
        $user = User::factory()->create();
        $hotel = Hotel::factory()->create();
        $room = Room::factory()->create([
            'hotel_id' => $hotel->id,
            'price_per_night' => 100,
            'capacity' => 2,
        ]);

        $checkIn = now()->addDay()->format('Y-m-d');
        $checkOut = now()->addDays(4)->format('Y-m-d');

        $this->actingAs($user)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'guests' => 2,
        ]);

        $reservation = Reservation::first();
        $this->assertEquals(300, $reservation->total_price);
    }

    public function test_reservation_fails_when_guests_exceed_capacity(): void
    {
        $user = User::factory()->create();
        $hotel = Hotel::factory()->create();
        $room = Room::factory()->create([
            'hotel_id' => $hotel->id,
            'capacity' => 2,
        ]);

        $response = $this->actingAs($user)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDay()->format('Y-m-d'),
            'check_out_date' => now()->addDays(3)->format('Y-m-d'),
            'guests' => 5,
        ]);

        $response->assertSessionHas('error', 'Number of guests exceeds room capacity.');
    }

    public function test_reservation_fails_when_room_is_booked(): void
    {
        $user = User::factory()->create();
        $hotel = Hotel::factory()->create();
        $room = Room::factory()->create(['hotel_id' => $hotel->id]);

        $checkIn = now()->addDays(5)->format('Y-m-d');
        $checkOut = now()->addDays(7)->format('Y-m-d');

        Reservation::factory()->create([
            'room_id' => $room->id,
            'user_id' => User::factory()->create()->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'guests' => 1,
        ]);

        $response->assertSessionHas('error', 'Room is not available for selected dates.');
    }

    public function test_user_can_view_their_reservations(): void
    {
        $user = User::factory()->create();
        $hotel = Hotel::factory()->create();
        $room = Room::factory()->create(['hotel_id' => $hotel->id]);

        Reservation::factory()->create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->get(route('reservations.my'));

        $response->assertStatus(200);
        $response->assertSee($hotel->name);
    }

    public function test_user_cannot_see_other_users_reservations(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $hotel = Hotel::factory()->create();
        $room = Room::factory()->create(['hotel_id' => $hotel->id]);

        Reservation::factory()->create([
            'user_id' => $otherUser->id,
            'room_id' => $room->id,
        ]);

        $response = $this->actingAs($user)->get(route('reservations.my'));

        $response->assertStatus(200);
        $response->assertDontSee($hotel->name);
    }

    public function test_user_can_view_reservation_details(): void
    {
        $user = User::factory()->create();
        $hotel = Hotel::factory()->create(['name' => 'Test Hotel']);
        $room = Room::factory()->create([
            'hotel_id' => $hotel->id,
            'type' => 'Deluxe',
            'room_number' => '101',
        ]);

        $reservation = Reservation::factory()->create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(1),
            'check_out_date' => now()->addDays(3),
            'guests' => 2,
            'total_price' => 300,
        ]);

        $response = $this->actingAs($user)->get(route('reservations.show', $reservation));

        $response->assertStatus(200);
        $response->assertSee('Test Hotel');
        $response->assertSee('101');
        $response->assertSee('Deluxe');
        $response->assertSee('300');
    }

    public function test_user_can_cancel_future_reservation(): void
    {
        $user = User::factory()->create();
        $room = Room::factory()->create();

        $reservation = Reservation::factory()->create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(5),
            'check_out_date' => now()->addDays(7),
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->post(route('reservations.cancel', $reservation));

        $response->assertRedirect(route('reservations.my'));
        $response->assertSessionHas('success');

        $reservation->refresh();
        $this->assertEquals('cancelled', $reservation->status);
    }

    public function test_user_cannot_cancel_already_cancelled_reservation(): void
    {
        $user = User::factory()->create();
        $room = Room::factory()->create();

        $reservation = Reservation::factory()->cancelled()->create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(5),
        ]);

        $response = $this->actingAs($user)->post(route('reservations.cancel', $reservation));

        $response->assertSessionHas('error', 'Reservation is already cancelled.');
    }

    public function test_user_cannot_cancel_past_reservation(): void
    {
        $user = User::factory()->create();
        $room = Room::factory()->create();

        $reservation = Reservation::factory()->create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'check_in_date' => now()->subDay(),
            'check_out_date' => now()->addDays(1),
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->post(route('reservations.cancel', $reservation));

        $response->assertSessionHas('error', 'Cannot cancel past or ongoing reservations.');
    }

    public function test_user_cannot_cancel_other_users_reservation(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $room = Room::factory()->create();

        $reservation = Reservation::factory()->create([
            'user_id' => $otherUser->id,
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(5),
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->post(route('reservations.cancel', $reservation));

        $response->assertStatus(403);
    }

    public function test_reservation_requires_valid_dates(): void
    {
        $user = User::factory()->create();
        $room = Room::factory()->create(['capacity' => 4]);

        $response = $this->actingAs($user)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->subDay()->format('Y-m-d'),
            'check_out_date' => now()->addDays(3)->format('Y-m-d'),
            'guests' => 1,
        ]);

        $response->assertSessionHasErrors('check_in_date');
    }

    public function test_reservation_requires_checkout_after_checkin(): void
    {
        $user = User::factory()->create();
        $room = Room::factory()->create(['capacity' => 4]);

        $response = $this->actingAs($user)->post(route('reservations.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(3)->format('Y-m-d'),
            'check_out_date' => now()->addDays(1)->format('Y-m-d'),
            'guests' => 1,
        ]);

        $response->assertSessionHasErrors('check_out_date');
    }
}
