<?php

namespace App\Services\V1\CivilEmergency;

use App\Models\CivilEmergency;
use App\Models\User;
use App\Http\Requests\V1\CivilEmergency\DeleteCivilEmergencyRequest;
use Illuminate\Support\Facades\DB;

class CivilEmergencyService
{
    public function getAll(array $options = [], User|null $user = null)
    {
        $query = CivilEmergency::with(['city', 'civilEmergencyType', 'media', 'user'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc');


        if (isset($options['filters'])) {
            $query->filters($options['filters']);
        }
        if ($user && isset($options['auth']) && $options['auth']) {
            $query->where('user_id', $user->id);
        }

        return $query->paginate();
    }

    public function show(CivilEmergency $civilEmergency): CivilEmergency
    {
        return $civilEmergency->load(['city', 'civilEmergencyType', 'media', 'user']);
    }

    public function store($data, User $user)
    {

        $data['user_id'] = $user->id;

        return DB::transaction(function () use (&$data, &$user) {

            $civilEmergency = CivilEmergency::create($data);

            if (isset($data['images'])) {
                foreach ($data['images'] as $image) {
                    $civilEmergency->addMedia($image)->toMediaCollection('images');
                }
            }

            $civilEmergency->load('media');

            return $civilEmergency;

        });
    }

    public function update(CivilEmergency $civilEmergency, $data)
    {
        return DB::transaction(function () use ($civilEmergency, $data) {
            $civilEmergency->update($data);

            if (isset($data['trash_images'])) {
                $civilEmergency->media()
                    ->whereIn('id', $data['trash_images'])
                    ->delete();
            }

            if (isset($data['images'])) {
                foreach ($data['images'] as $image) {
                    $civilEmergency->addMedia($image)->toMediaCollection('images');
                }
            }

            $civilEmergency->load('media');

            return $civilEmergency;
        });
    }

    public function destroy(CivilEmergency $civilEmergency)
    {
        return DB::transaction(function () use ($civilEmergency) {
            return $civilEmergency->delete();
        });
    }
}
