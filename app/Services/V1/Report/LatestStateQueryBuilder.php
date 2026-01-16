<?php

namespace App\Services\V1\Report;

use App\Models\MessageState;
use App\Models\Report;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class LatestStateQueryBuilder
{
    /**
     * Add latest state data selection to query
     */
    public static function addLatestStateSelect(Builder $query): Builder
    {
        return $query->addSelect([
            'latest_state_data' => self::getLatestStateSubquery()
        ]);
    }

    /**
     * Get the base query for latest state without select
     */
    public static function getLatestStateBaseQuery()
    {
        return MessageState::query()
            ->join('messages', 'messages.id', '=', 'message_states.message_id')
            ->join('conversations', 'conversations.id', '=', 'messages.conversation_id')
            ->whereColumn('conversations.topic_id', 'reports.id')
            ->where('conversations.topic_type', Report::class)
            ->orderBy('message_states.created_at', 'desc')
            ->limit(1);
    }

    /**
     * Get the latest state subquery with JSON_OBJECT select
     */
    private static function getLatestStateSubquery()
    {
        return self::getLatestStateBaseQuery()
            ->select(DB::raw("JSON_OBJECT(
                'message_id', message_id,
                'json', json,
                'emergency_type', emergency_type,
                'emergency_sub_type', emergency_sub_type,
                'missing_info', missing_info,
                'report', report,
                'severity', severity,
                'status', status,
                'priority', priority,
                'assigned', assigned,
                'message_states_created_at', message_states.created_at
            )"));
    }

    /**
     * Get latest state data for a specific report
     */
    public static function getLatestStateForReport(int $reportId): ?array
    {
        $result = self::getLatestStateBaseQuery()
            ->where('conversations.topic_id', $reportId)
            ->select(DB::raw("JSON_OBJECT(
                'message_id', message_id,
                'json', json,
                'emergency_type', emergency_type,
                'emergency_sub_type', emergency_sub_type,
                'missing_info', missing_info,
                'report', report,
                'severity', severity,
                'status', status,
                'priority', priority,
                'assigned', assigned,
                'message_states_created_at', message_states.created_at
            ) as state_data"))
            ->first();

        return $result ? json_decode($result->state_data, true) : null;
    }

    /**
     * Check if a report has any state data
     */
    public static function hasStateData(int $reportId): bool
    {
        return self::getLatestStateBaseQuery()
            ->where('conversations.topic_id', $reportId)
            ->exists();
    }
}
