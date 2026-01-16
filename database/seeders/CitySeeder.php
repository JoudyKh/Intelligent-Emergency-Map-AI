<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            'دمشق', // Damascus
            'حلب', // Aleppo
            'حمص', // Homs
            'حماة', // Hama
            'اللاذقية', // Latakia
            'طرطوس', // Tartus
            'إدلب', // Idlib
            'دير الزور', // Deir ez-Zor
            'الرقة', // Raqqa
            'الحسكة', // Hasakah
            'السويداء', // As-Suwayda
            'درعا', // Daraa
            'القنيطرة', // Quneitra
            'ريف دمشق', // Rural Damascus
        ];

        foreach ($cities as $cityName) {
            City::firstOrCreate(['name' => $cityName]);
        }
    }
}
