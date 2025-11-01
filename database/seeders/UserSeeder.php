<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User 1',
            'email' => 'admin1@example.com',
            'role' => 'admin'
        ]);
        
        User::factory()->create([
            'name' => 'Admin User 2', 
            'email' => 'admin2@example.com',
            'role' => 'admin'
        ]);

        
        User::factory()->count(3)->create(['role' => 'organizer']);

        User::factory()->count(10)->create(['role' => 'customer']);
    }
}
