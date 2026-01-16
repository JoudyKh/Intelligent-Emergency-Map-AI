<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class AiUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aiUser = User::whereHas('roles', function($query) {
            $query->where('name', RoleEnum::AI_AGENT->value);
        })->first();

        if (!$aiUser) {
            $aiUser = User::create([
                'name' => 'AI Assistant ',
            ]);

            $aiUser->update(['name' => $aiUser->name . ' ' . $aiUser->id]);
        }

        // Assign AI_AGENT role to the AI user
        $aiUser->assignRole(RoleEnum::AI_AGENT->value);
    }
}
