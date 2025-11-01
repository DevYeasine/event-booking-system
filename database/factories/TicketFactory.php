<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['VIP', 'Standard', 'Premium', 'Early Bird']),
            'price' => $this->faker->numberBetween(500, 5000),
            'quantity' => $this->faker->numberBetween(10, 100),
            'event_id' => Event::factory(),
        ];
    }
}
