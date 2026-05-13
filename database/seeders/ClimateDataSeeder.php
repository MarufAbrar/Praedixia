<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClimateData;

class ClimateDataSeeder extends Seeder
{
    public function run(): void
    {
        $climateData = [
            // Amhara Region - High rainfall, flooding risk
            [
                'region' => 'Amhara',
                'rainfall' => 65.5,
                'temperature' => 32.0,
                'flooding' => true,
                'recorded_at' => now()->subDays(0),
            ],
            [
                'region' => 'Amhara',
                'rainfall' => 58.2,
                'temperature' => 31.5,
                'flooding' => true,
                'recorded_at' => now()->subDays(3),
            ],
            [
                'region' => 'Amhara',
                'rainfall' => 42.0,
                'temperature' => 30.2,
                'flooding' => false,
                'recorded_at' => now()->subDays(7),
            ],

            // Oromia Region - Moderate rainfall, no flooding
            [
                'region' => 'Oromia',
                'rainfall' => 25.3,
                'temperature' => 35.0,
                'flooding' => false,
                'recorded_at' => now()->subDays(0),
            ],
            [
                'region' => 'Oromia',
                'rainfall' => 22.1,
                'temperature' => 34.2,
                'flooding' => false,
                'recorded_at' => now()->subDays(3),
            ],
            [
                'region' => 'Oromia',
                'rainfall' => 18.5,
                'temperature' => 33.8,
                'flooding' => false,
                'recorded_at' => now()->subDays(7),
            ],

            // SNNPR Region - High rainfall, flooding risk
            [
                'region' => 'SNNPR',
                'rainfall' => 48.7,
                'temperature' => 30.5,
                'flooding' => true,
                'recorded_at' => now()->subDays(0),
            ],
            [
                'region' => 'SNNPR',
                'rainfall' => 45.2,
                'temperature' => 29.8,
                'flooding' => true,
                'recorded_at' => now()->subDays(3),
            ],
            [
                'region' => 'SNNPR',
                'rainfall' => 35.0,
                'temperature' => 28.5,
                'flooding' => false,
                'recorded_at' => now()->subDays(7),
            ],

            // Tigray Region - Low rainfall, no flooding
            [
                'region' => 'Tigray',
                'rainfall' => 15.2,
                'temperature' => 28.0,
                'flooding' => false,
                'recorded_at' => now()->subDays(0),
            ],
            [
                'region' => 'Tigray',
                'rainfall' => 12.5,
                'temperature' => 27.5,
                'flooding' => false,
                'recorded_at' => now()->subDays(3),
            ],
            [
                'region' => 'Tigray',
                'rainfall' => 10.0,
                'temperature' => 26.8,
                'flooding' => false,
                'recorded_at' => now()->subDays(7),
            ],
        ];

        foreach ($climateData as $data) {
            ClimateData::create($data);
        }

        $this->command->info('Climate data seeded successfully!');
        $this->command->info('Total records: ' . count($climateData));
    }
}
