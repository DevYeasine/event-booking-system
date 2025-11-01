<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $organizers = User::where('role', 'organizer')->get();

        Event::factory()->count(5)->create([
            'created_by' => $organizers->random()->id
        ]);

    }
}
