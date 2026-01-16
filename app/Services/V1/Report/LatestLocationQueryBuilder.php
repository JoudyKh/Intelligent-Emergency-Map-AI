<?php

namespace App\Services\V1\Report;

use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class LatestLocationQueryBuilder
{
    /**
     * Add latest location data selection to query
     */
    public static function addLatestLocationSelect(Builder $query): Builder
    {
        return $query->addSelect([
            'latest_location_data' => self::getLatestLocationSubquery()
        ]);
    }

    /**
     * Get the base query for latest location without select
     */
    public static function getLatestLocationBaseQuery()
    {
        return Location::query()
            ->join('messages', 'messages.id', '=', 'locations.model_id')
            ->join('conversations', 'conversations.id', '=', 'messages.conversation_id')
            ->where('locations.model_type', 'App\Models\Message')
            ->whereColumn('conversations.topic_id', 'reports.id')
            ->where('conversations.topic_type', Report::class)
            ->join('participants', 'participants.id', '=', 'messages.sender_id')
            ->where('participants.sender_type', User::class)
            ->whereColumn('participants.sender_id', 'reports.initiator_id')
            ->orderBy('locations.created_at', 'desc')
            ->limit(1);
    }

    /**
     * Get the latest location subquery with JSON_OBJECT select
     */
    private static function getLatestLocationSubquery()
    {
        return self::getLatestLocationBaseQuery()
            ->select(DB::raw("JSON_OBJECT(
                'id', locations.id,
                'lat', locations.lat,
                'lon', locations.lon,
                'address', locations.address,
                'message_id', locations.model_id,
                'created_at', locations.created_at,
                'updated_at', locations.updated_at
            )"));
    }

    /**
     * Get latest location data for a specific report
     */
    public static function getLatestLocationForReport(int $reportId): ?array
    {
        $result = self::getLatestLocationBaseQuery()
            ->where('conversations.topic_id', $reportId)
            ->select(DB::raw("JSON_OBJECT(
                'id', locations.id,
                'lat', locations.lat,
                'lon', locations.lon,
                'address', locations.address,
                'message_id', locations.model_id,
                'created_at', locations.created_at,
                'updated_at', locations.updated_at
            ) as location_data"))
            ->first();

        return $result ? json_decode($result->location_data, true) : null;
    }

    /**
     * Check if a report has any location data
     */
    public static function hasLocationData(int $reportId): bool
    {
        return self::getLatestLocationBaseQuery()
            ->where('conversations.topic_id', $reportId)
            ->exists();
    }

    /**
     * Get all locations for a report ordered by latest first
     */
    public static function getAllLocationsForReport(int $reportId): array
    {
        $results = Location::query()
            ->join('messages', 'messages.id', '=', 'locations.model_id')
            ->join('conversations', 'conversations.id', '=', 'messages.conversation_id')
            ->where('locations.model_type', 'App\Models\Message')
            ->where('conversations.topic_id', $reportId)
            ->where('conversations.topic_type', Report::class)
            ->select('locations.*')
            ->orderBy('locations.created_at', 'desc')
            ->get()
            ->toArray();

        return $results;
    }

    /**
     * Add distance calculation to query based on user coordinates
     * 
     * @param Builder $query The query builder instance
     * @param float $userLat User's latitude
     * @param float $userLon User's longitude
     * @return Builder Query with distance calculation added
     * 
     * @note The distance is calculated in kilometers using the Haversine formula.
     * To convert to meters, multiply the result by 1000.
     */
    public static function addDistanceCalculation(Builder $query, float $userLat, float $userLon): Builder
    {
        return $query->addSelect(DB::raw("(
            CASE 
                WHEN (SELECT lat FROM locations 
                      JOIN messages ON messages.id = locations.model_id 
                      JOIN conversations ON conversations.id = messages.conversation_id 
                      WHERE locations.model_type = 'App\\\\Models\\\\Message' 
                        AND conversations.topic_id = reports.id 
                        AND conversations.topic_type = '" . addslashes(Report::class) . "' 
                      ORDER BY locations.created_at DESC 
                      LIMIT 1) IS NULL 
                THEN NULL
                ELSE (
                    6371 * acos(
                        LEAST(1.0, 
                            cos(radians({$userLat})) * 
                            cos(radians(
                                (SELECT lat FROM locations 
                                 JOIN messages ON messages.id = locations.model_id 
                                 JOIN conversations ON conversations.id = messages.conversation_id 
                                 WHERE locations.model_type = 'App\\\\Models\\\\Message' 
                                   AND conversations.topic_id = reports.id 
                                   AND conversations.topic_type = '" . addslashes(Report::class) . "' 
                                 ORDER BY locations.created_at DESC 
                                 LIMIT 1)
                            )) * 
                            cos(radians(
                                (SELECT lon FROM locations 
                                 JOIN messages ON messages.id = locations.model_id 
                                 JOIN conversations ON conversations.id = messages.conversation_id 
                                 WHERE locations.model_type = 'App\\\\Models\\\\Message' 
                                   AND conversations.topic_id = reports.id 
                                   AND conversations.topic_type = '" . addslashes(Report::class) . "' 
                                 ORDER BY locations.created_at DESC 
                                 LIMIT 1)
                            ) - radians({$userLon})) + 
                            sin(radians({$userLat})) * 
                            sin(radians(
                                (SELECT lat FROM locations 
                                 JOIN messages ON messages.id = locations.model_id 
                                 JOIN conversations ON conversations.id = messages.conversation_id 
                                 WHERE locations.model_type = 'App\\\\Models\\\\Message' 
                                   AND conversations.topic_id = reports.id 
                                   AND conversations.topic_type = '" . addslashes(Report::class) . "' 
                                 ORDER BY locations.created_at DESC 
                                 LIMIT 1)
                            ))
                        )
                    )
                )
            END
        ) AS distance"));
    }
}
