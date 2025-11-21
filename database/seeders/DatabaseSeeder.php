<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Compliment;
use App\Models\MoodScore;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create 5 users using the built-in UserFactory
        $users = User::factory()->count(5)->create();

        // 2. Create 10 compliments using the users created above
        Compliment::factory()->count(10)->make()->each(function ($compliment) use ($users) {
            $compliment->sender_id = $users->random()->id;
            $compliment->receiver_id = $users->random()->id;
            $compliment->save();
        });

        // 3. Create 10 mood scores for the created users
        MoodScore::factory()->count(10)->make()->each(function ($mood) use ($users) {
            $mood->user_id = $users->random()->id;
            $mood->save();
        });
    }
}
