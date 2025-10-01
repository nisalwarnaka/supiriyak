<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AddNewPost>
 */
class AddNewPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehicle_category' => $this->faker->word(),
            'vehicle_type' => $this->faker->word(),
            'vehicle_brand' => $this->faker->word(),
            'vehicle_model' => $this->faker->word(),
            'manufacture_year' => $this->faker->date(),
            'register_year' => $this->faker->date(),
            'register_number' => $this->faker->word(),
            'mileage' => $this->faker->randomNumber(),
            'previous_owners_count' => $this->faker->randomNumber(),
            'document_type' => $this->faker->word(),
        ];
    }
}
