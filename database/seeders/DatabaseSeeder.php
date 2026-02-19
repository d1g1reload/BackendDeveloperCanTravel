<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'Penumpang Test',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'),
        ]);

        $bus = Bus::create([
            'name' => 'CAN Executive 01',
            'license_plate' => 'B 1234 XYZ',
            'capacity' => 30,
        ]);

        $route = Route::create([
        'origin' => 'Jakarta',
        'destination' => 'Bandung',
        'distance_km' => 150,
        ]);

        Schedule::create([
        'bus_id' => $bus->id,
        'route_id' => $route->id,
        'departure_time' => now()->addDays(1)->setHour(07)->setMinute(00), // Besok jam 7 pagi
        'price' => 150000,
        ]);
    }
}
