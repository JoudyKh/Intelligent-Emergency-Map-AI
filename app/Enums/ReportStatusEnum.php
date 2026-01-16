<?php

namespace App\Enums;

enum ReportStatusEnum: string
{
    case SUBMITTED = 'submitted';
    case WAITING_FOR_RESPONSE = 'waiting_for_response';
    case IN_RESOLVE = 'in_resolve';
    case RESOLVED = 'resolved';
    case CLOSED = 'closed';
    case DELETED = 'deleted';

    /**
     * Get allowed statuses for each role
     */
    public static function getAllowedStatusesForRole(RoleEnum $role): array
    {
        return match ($role) {
            RoleEnum::CITIZEN => [
                    // self::SUBMITTED,
                    // self::WAITING_FOR_RESPONSE,
                self::IN_RESOLVE,

                self::RESOLVED,
                self::CLOSED,
                self::DELETED
            ],
            RoleEnum::ADMIN => [

            ],
            RoleEnum::RESPONDER => [
                    // self::SUBMITTED,
                    // self::WAITING_FOR_RESPONSE,
                self::IN_RESOLVE,
                self::RESOLVED,
                self::CLOSED,
                self::DELETED,
            ],
            RoleEnum::COORDINATOR => [
                    // self::SUBMITTED,
                    // self::WAITING_FOR_RESPONSE,
                self::IN_RESOLVE,
                self::RESOLVED,
                self::CLOSED,
                self::DELETED
            ],
            default => [],
        };
    }

    /**
     * Get allowed status transitions for each role
     */
    public static function getAllowedTransitionsForRole(RoleEnum $role): array
    {
        return match ($role) {
            RoleEnum::CITIZEN => [
                self::SUBMITTED->value => [self::WAITING_FOR_RESPONSE->value, self::IN_RESOLVE->value, self::DELETED->value, self::CLOSED->value],
                self::WAITING_FOR_RESPONSE->value => [self::RESOLVED->value, self::CLOSED->value, self::DELETED->value, self::IN_RESOLVE->value],
                self::RESOLVED->value => [self::CLOSED->value, self::DELETED->value],
                self::IN_RESOLVE->value => [self::RESOLVED->value, self::CLOSED->value, self::DELETED->value],
                self::CLOSED->value => [self::DELETED->value],
                self::DELETED->value => [],
            ],
            RoleEnum::ADMIN => [

            ],
            RoleEnum::RESPONDER => [
                self::SUBMITTED->value => [self::WAITING_FOR_RESPONSE->value, self::IN_RESOLVE->value, self::DELETED->value, self::CLOSED->value],
                self::WAITING_FOR_RESPONSE->value => [self::RESOLVED->value, self::CLOSED->value, self::IN_RESOLVE->value, self::DELETED->value],
                self::IN_RESOLVE->value => [self::RESOLVED->value, self::CLOSED->value, self::DELETED->value],
                self::RESOLVED->value => [self::CLOSED->value],
                self::CLOSED->value => [self::DELETED->value],
                self::DELETED->value => [],
            ],
            RoleEnum::COORDINATOR => [
                self::SUBMITTED->value => [self::WAITING_FOR_RESPONSE->value, self::IN_RESOLVE->value, self::DELETED->value, self::CLOSED->value],
                self::WAITING_FOR_RESPONSE->value => [self::RESOLVED->value, self::CLOSED->value, self::IN_RESOLVE->value, self::DELETED->value],
                self::IN_RESOLVE->value => [self::RESOLVED->value, self::CLOSED->value, self::DELETED->value],
                self::RESOLVED->value => [self::CLOSED->value, self::DELETED->value],
                self::CLOSED->value => [self::DELETED->value],
                self::DELETED->value => [],
            ],
            default => [],
        };
    }

    /**
     * Check if a status transition is allowed for a role
     */
    public static function isTransitionAllowed(RoleEnum $role, string $fromStatus, string $toStatus): bool
    {
        $allowedTransitions = self::getAllowedTransitionsForRole($role);

        if (!isset($allowedTransitions[$fromStatus])) {
            return false;
        }

        return in_array($toStatus, $allowedTransitions[$fromStatus]);
    }

    /**
     * Get display name for status
     */
    public function getDisplayName(): string
    {
        return match ($this) {
            self::SUBMITTED => 'Submitted',
            self::WAITING_FOR_RESPONSE => 'Waiting for Response',
            self::IN_RESOLVE => 'In Resolve',
            self::RESOLVED => 'Resolved',
            self::CLOSED => 'Closed',
            self::DELETED => 'Deleted',
        };
    }

    /**
     * Get color for status (useful for UI)
     */
    public function getColor(): string
    {
        return match ($this) {
            self::SUBMITTED => 'blue',
            self::WAITING_FOR_RESPONSE => 'yellow',
            self::IN_RESOLVE => 'orange',
            self::RESOLVED => 'green',
            self::CLOSED => 'gray',
            self::DELETED => 'red',
        };
    }
}
