<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use DB;

class WorldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $filePath = database_path('seeders/data/countries_states_cities.json');

        if (!File::exists($filePath)) {
            $this->command->error("JSON file not found at: {$filePath}");
            $this->command->info("Please download it from: https://github.com/dr5hn/countries-states-cities-database");
            return;
        }

        $this->command->info('Loading world data... This may take a few minutes...');

        $data = json_decode(File::get($filePath), true);

        foreach ($data as $countryData) {

            // ✅ Store phone code in 'code' column
            $phoneCode = !empty($countryData['phonecode'])
                ? '+' . trim($countryData['phonecode'])
                : null;

            $country = Country::updateOrCreate(
                ['name' => $countryData['name']],
                [
                    'name' => $countryData['name'],
                    'code' => $phoneCode, // 👈 storing +91 here
                ]
            );

            if (!empty($countryData['states'])) {
                foreach ($countryData['states'] as $stateData) {

                    $state = State::updateOrCreate(
                        [
                            'country_id' => $country->id,
                            'name'       => $stateData['name'],
                        ],
                        [
                            'country_id' => $country->id,
                            'name'       => $stateData['name'],
                        ]
                    );

                    if (!empty($stateData['cities'])) {

                        $citiesToInsert = [];

                        foreach ($stateData['cities'] as $cityData) {
                            $citiesToInsert[] = [
                                'state_id'   => $state->id,
                                'name'       => $cityData['name'],
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }

                        // Insert in chunks (performance)
                        foreach (array_chunk($citiesToInsert, 500) as $chunk) {
                            City::insert($chunk);
                        }
                    }
                }
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('World seeding completed successfully! 🎉');
        $this->command->info('Countries: ' . Country::count());
        $this->command->info('States: ' . State::count());
        $this->command->info('Cities: ' . City::count());
    }
}
