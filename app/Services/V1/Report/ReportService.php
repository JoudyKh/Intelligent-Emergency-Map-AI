<?php

namespace App\Services\V1\Report;

use App\Models\Report;
use App\Models\User;
use App\Services\V1\Report\LatestLocationQueryBuilder;
use App\Services\V1\Report\LatestStateQueryBuilder;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\V1\Report\ReportResource;
use App\Enums\ReportStatusEnum;

class ReportService
{
    public function create(User $user)
    {
        return DB::transaction(function () use ($user) {
            // $report =
            return Report::create([
                'initiator_id' => $user->id,
            ]);

            // return ReportResource::make($report);
        });
    }

    public function getAll(array $options = [])
    {
        $query = Report::active()->filters($options['filters'] ?? [])->withLatestState()->withLatestLocation()->withLatestStatus();

        // Ensure we always load the latest status relationship
        $query->with('latestStatus', 'conversation', 'initiator');
        $query->whereHas('latestStatus', function ($q) {
            $q->where('status', '!=', ReportStatusEnum::DELETED->value);
        });
        // Add distance calculation if user location is provided
        if (isset($options['location']['lat']) && isset($options['location']['lon'])) {
            $locationFilters = $options['location'];

            $userLat = (float) $locationFilters['lat'];
            $userLon = (float) $locationFilters['lon'];

            $query = LatestLocationQueryBuilder::addDistanceCalculation($query, $userLat, $userLon);

            $query->orderByRaw('distance IS NULL, distance ASC');

            if (isset($locationFilters['radius_in_m'])) {
                $query = $query->whereRaw('distance <= ?', [$locationFilters['radius_in_m'] / 1000]);
            }

        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Check if user wants non-paginated results
        if (isset($options['get']) && ($options['get'] == 1 || $options['get'] === true)) {
            return $query->get();
        }

        // Default to pagination
        return $query->paginate(15);
    }
}
