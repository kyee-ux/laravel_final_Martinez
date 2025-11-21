<?php

namespace Database\Factories;

use App\Models\MoodScore;
use Illuminate\Database\Eloquent\Factories\Factory;

class MoodScoreFactory extends Factory
{
    protected $model = MoodScore::class;

    public function definition(): array
    {
        return [
            'user_id' => 1, // temporary, will override in seeder
            'date' => $this->faker->date(),
            'mood_level' => $this->faker->numberBetween(1,10),
            'notes' => $this->faker->sentence(),
        ];
    }
}
