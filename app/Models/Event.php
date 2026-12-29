<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;

    protected $fillable = [
        'club_id',
        'user_id',
        'title',
        'description',
        'venue',
        'starts_at',
        'capacity',
        'poster_path',
    ];

    protected function casts(): array{
        return [
            'starts_at' => 'datetime'
        ];
    }

    // 1 to Many : BelongsTo, HasMany 
    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    // Many to Many : BelongsToMany
    public function attendees(): BelongsToMany // User
    {
        return $this->belongsToMany(User::class)->withTimestamps(); 
        // Event Belongs to many user
        // withTimeStamps-> created_at, updated_at data feed.
        // one event has many registered users.
    }

    public function isFull(): bool
    {
        return $this->capacity !== null && $this->attendees()->count() >= $this->capacity; //30 less then 30
                    // true && true -> true
                    // false && true -> false
    }
}
