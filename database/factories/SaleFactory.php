<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Client;
use App\Models\Sale;
use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Attributes\UseModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sale>
 */
#[UseModel(Sale::class)]
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'seller_id' => Seller::factory(),
            'client_id' => Client::factory(),
            'sold_at' => $this->faker->dateTimeBetween('-8 years', '-1 year'),
            'total_amount' => $this->faker->numberBetween(10000, 50000),
            'status' => $this->faker->randomElement(Status::cases())->value,
        ];
    }
}
