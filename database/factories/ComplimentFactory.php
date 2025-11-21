<?php

namespace Database\Factories;

use App\Models\Compliment;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplimentFactory extends Factory
{
    protected $model = Compliment::class;

    public function definition(): array
    {
        return [
            'sender_id' => 1, // temporary placeholder
            'receiver_id' => 2, // temporary placeholder
            'message' => $this->faker->sentence(),
            'mood_tag' => $this->faker->randomElement(['Happy','Funny','Encouraging']),
        ];
    }
}
