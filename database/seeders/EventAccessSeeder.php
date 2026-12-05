<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Event;
use App\Models\EventAccess;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventAccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $event_count = Event::count();
        $cust_count = Customer::count();

        for ($i=1; $i < 11; $i++) { 
            EventAccess::create([
                'event_id' => fake()->numberBetween(1, $event_count),
                'cust_id' => fake()->numberBetween(1, $cust_count),
                'access_code' => fake()->postcode(),
                'is_active' => fake()->boolean(),
            ]);
        }
    }
}
