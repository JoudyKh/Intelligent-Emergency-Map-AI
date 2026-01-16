<?php

namespace Database\Seeders;

use App\Models\EmergencyType;
use Illuminate\Database\Seeder;

class EmergencyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define all emergency types with their sub-types in a single array
        $emergencyTypes = [
            'POLICE' => [
                'description' => 'Police and law enforcement related emergencies',
                'color' => '#1E40AF', // Dark Blue
                'children' => [
                    'stolen_car' => ['description' => 'Stolen car reports', 'color' => '#3B82F6'],
                    'theft' => ['description' => 'Theft and robbery reports', 'color' => '#60A5FA'],
                    'armed_robbery' => ['description' => 'Armed robbery incidents', 'color' => '#1E40AF'],
                    'missing_person' => ['description' => 'Missing person reports', 'color' => '#1D4ED8'],
                    'violent_crime' => ['description' => 'Violent crime incidents', 'color' => '#1E3A8A'],
                    'verbal_abuse' => ['description' => 'Verbal abuse reports', 'color' => '#2563EB'],
                    'fight' => ['description' => 'Physical altercations', 'color' => '#1D4ED8'],
                    'gun_fight' => ['description' => 'Gun fight incidents', 'color' => '#1E3A8A'],
                    'missing_person_found' => ['description' => 'Missing person found reports', 'color' => '#3B82F6'],
                    'explosion' => ['description' => 'Explosion incidents', 'color' => '#DC2626'],
                    'kidnapping' => ['description' => 'Kidnapping cases', 'color' => '#1E3A8A'],
                    'murder' => ['description' => 'Murder cases', 'color' => '#991B1B'],
                    'vandalism' => ['description' => 'Vandalism reports', 'color' => '#7C3AED'],
                    'rouge_faction' => ['description' => 'Rouge faction activities', 'color' => '#1E40AF'],
                ],
                'responders' => [
                    'police_officer' => 'Police officer',
                    'detective' => 'Detective',
                    'swat_team' => 'SWAT team member',
                    'traffic_officer' => 'Traffic officer',
                    'investigator' => 'Criminal investigator',
                ],
            ],
            'MEDICAL' => [
                'description' => 'Medical and health related emergencies',
                'color' => '#DC2626', // Red
                'children' => [
                    'body' => ['description' => 'Body related medical issues', 'color' => '#EF4444'],
                    'cardiac_arrest' => ['description' => 'Cardiac arrest emergencies', 'color' => '#DC2626'],
                    'gunwound' => ['description' => 'Gunshot wound cases', 'color' => '#991B1B'],
                    'unconscious' => ['description' => 'Unconscious person cases', 'color' => '#B91C1C'],
                    'fallen' => ['description' => 'Fallen person cases', 'color' => '#EF4444'],
                ],
                'responders' => [
                    'doctor' => 'Medical doctor',
                    'nurse' => 'Nurse',
                    'paramedic' => 'Paramedic',
                    'emergency_technician' => 'Emergency medical technician',
                    'surgeon' => 'Surgeon',
                ],
            ],
            'TRAFFIC' => [
                'description' => 'Traffic and road related emergencies',
                'color' => '#F59E0B', // Amber
                'children' => [
                    'road_obstruction' => ['description' => 'Road obstruction reports', 'color' => '#F59E0B'],
                    'major_accident' => ['description' => 'Major traffic accidents', 'color' => '#D97706'],
                ],
                'responders' => [
                    'traffic_officer' => 'Traffic officer',
                    'tow_truck_driver' => 'Tow truck driver',
                    'road_worker' => 'Road maintenance worker',
                    'accident_investigator' => 'Accident investigator',
                ],
            ],
            'FIRE' => [
                'description' => 'Fire related emergencies',
                'color' => '#EF4444', // Red
                'children' => [
                    'structure_fire' => ['description' => 'Structure fire incidents', 'color' => '#DC2626'],
                    'wildfire' => ['description' => 'Wildfire incidents', 'color' => '#B91C1C'],
                    'unknown_fire' => ['description' => 'Unknown fire type incidents', 'color' => '#991B1B'],
                ],
                'responders' => [
                    'firefighter' => 'Firefighter',
                    'fire_chief' => 'Fire chief',
                    'fire_inspector' => 'Fire inspector',
                    'rescue_specialist' => 'Rescue specialist',
                ],
            ],
        ];

        // Create main emergency types and their sub-types
        foreach ($emergencyTypes as $typeName => $typeData) {
            // Check if main type already exists, if not create it
            $mainType = EmergencyType::firstOrCreate(
                ['name' => $typeName, 'parent_id' => null],
                [
                    'description' => $typeData['description'],
                    'color' => $typeData['color'],
                ]
            );

            // Create sub-types for this main type
            if (isset($typeData['children'])) {
                foreach ($typeData['children'] as $subTypeName => $subTypeData) {
                    EmergencyType::firstOrCreate(
                        ['name' => $subTypeName, 'parent_id' => $mainType->id],
                        [
                            'description' => $subTypeData['description'],
                            'color' => $subTypeData['color'],
                        ]
                    );
                }
            }

            // Create responder types for this main type
            if (isset($typeData['responders'])) {
                foreach ($typeData['responders'] as $responderName => $description) {
                    \App\Models\ResponderType::firstOrCreate(
                        ['name' => $responderName, 'emergency_type_id' => $mainType->id],
                        [
                            'description' => $description,
                        ]
                    );
                }
            }
        }
    }
}
