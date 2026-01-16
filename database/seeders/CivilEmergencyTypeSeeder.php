<?php

namespace Database\Seeders;

use App\Models\CivilEmergencyType;
use Illuminate\Database\Seeder;

class CivilEmergencyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'blood_donation',
                'description' => 'طلب تبرع بالدم',
            ],
            [
                'name' => 'charity',
                'description' => 'طلب مساعدة خيرية',
            ],
            [
                'name' => 'missing_item',
                'description' => 'شيء مفقود',
            ],
            [
                'name' => 'found_item',
                'description' => 'شيء تم العثور عليه',
            ],
            [
                'name' => 'warning',
                'description' => 'تحذير أو تنبيه',
            ],
            [
                'name' => 'complaint',
                'description' => 'شكوى',
            ],
            [
                'name' => 'request_help',
                'description' => 'طلب مساعدة عامة',
            ],
            [
                'name' => 'announcement',
                'description' => 'إعلان',
            ],
        ];

        foreach ($types as $type) {
            CivilEmergencyType::firstOrCreate(
                ['name' => $type['name']],
                ['description' => $type['description']]
            );
        }
    }
}
