<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Add these relationship methods for ComplimentBot

    // Compliments this user sent
    public function sentCompliments()
    {
        return $this->hasMany(Compliment::class, 'sender_id');
    }

    // Compliments this user received
    public function receivedCompliments()
    {
        return $this->hasMany(Compliment::class, 'receiver_id');
    }

    // Mood scores for this user
    public function moodScores()
    {
        return $this->hasMany(MoodScore::class);
    }
}
