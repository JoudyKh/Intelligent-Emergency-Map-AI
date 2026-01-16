<?php

namespace App\Services\V1\User;

use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function getAll($options)
    {
        $filters = $options['filters'] ?? [];
        $location = $options['location'] ?? [];

        $query = User::with(['media','roles','location','responderType.emergencyType'])
            ->withLocationFilter($location)
            ->responders();

        // Apply additional filters if needed
        if (isset($filters['role'])) {
            $query->whereHas('roles', function($q) use ($filters) {
                $q->where('name', $filters['role']);
            });
        }

        return $query->get();
    }

    public function updateLocation(User $user , $data)
    {
        return DB::transaction(function()use($user,$data){

            Location::updateOrCreate(
                [
                    'model_id' => $user->id,
                    'model_type' => get_class($user)
                ],
                [
                    'lat' => $data['lat'],
                    'lon' => $data['lon'],
                    'address' => $data['address'] ?? null,
                ]
            );

            $user->refresh();
            $user->load('location');

            return $user->location;
        });
    }
}
