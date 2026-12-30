<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Club;
use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Every seeded user's password is "password" (see UserFactory).
        // role is not in $fillable, but factories may still set it: they are our code, not a form.
        User::factory()->create([
            'name' => 'Ada Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $organizer = User::factory()->create([
            'name' => 'Olivia Organizer',
            'email' => 'organizer@example.com',
            'role' => 'organizer',
        ]);

        // A second organizer, to check that organizers edit only their own events.
        $otherOrganizer = User::factory()->create([
            'name' => 'Omar Organizer',
            'email' => 'organizer2@example.com',
            'role' => 'organizer',
        ]);

        // No role given, so the column's default makes Sam a student.
        User::factory()->create([
            'name' => 'Sam Student',
            'email' => 'student@example.com',
        ]);

        $clubs = collect([
            Club::create(['name' => 'Robotics Club', 'slug' => 'robotics-club', 'description' => 'Build and program robots.']),
            Club::create(['name' => 'Music Club', 'slug' => 'music-club', 'description' => 'Jam sessions, concerts and open mics.']),
            Club::create(['name' => 'Debate Society', 'slug' => 'debate-society', 'description' => 'Weekly debates on current topics.']),
        ]);

        // 15 events by Olivia and 5 by Omar. The fn () runs once per event, so each one gets a random club.
        Event::factory()->count(15)->create([
            'user_id' => $organizer->id,
            'club_id' => fn () => $clubs->random()->id,
        ]);

        Event::factory()->count(5)->create([
            'user_id' => $otherOrganizer->id,
            'club_id' => fn () => $clubs->random()->id,
        ]);
    }
}
