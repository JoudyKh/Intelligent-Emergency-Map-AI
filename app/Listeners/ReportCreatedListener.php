<?php

namespace App\Listeners;

use App\Events\ReportCreatedEvent;
use App\Jobs\ReportCreatedNotificatoinJob;
use App\Models\User;
use App\Notifications\ReportCreated\ReportCreatedDatabaseNotification;
use App\Notifications\ReportCreated\ReportCreatedFirebaseNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ReportCreatedListener implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(ReportCreatedEvent $event): void
    {
        $report = $event->report;
        $report->load('initiator');

        // Log the report creation first
        Log::info('Report created - starting notification process', [
            'report_id' => $report->id,
            'initiator_id' => $report->initiator_id,
            'timestamp' => now()->toISOString(),
        ]);

        // Send notifications to users sorted by distance
        $this->sendNotificationsToUsers($report);
    }

    /**
     * Send notifications to users sorted by distance to report
     */
    private function sendNotificationsToUsers($report): void
    {
        // Get report location
        $reportLocation = $report->location;
        
        if (!$reportLocation) {
            Log::warning('Report has no location, cannot sort by distance', [
                'report_id' => $report->id
            ]);
            
            // Fallback: send to all coordinators and responders without distance sorting
            $this->sendToAllPersonnel($report);
            return;
        }

        // Get coordinators and responders with their locations
        $coordinators = User::coordinators()
            ->withLocationFilter([
                'lat' => $reportLocation->lat,
                'lon' => $reportLocation->lon,
                'radius_in_m' => 50000 // 50km radius
            ])
            ->get();

        $responders = User::responders()
            ->withLocationFilter([
                'lat' => $reportLocation->lat,
                'lon' => $reportLocation->lon,
                'radius_in_m' => 50000 // 50km radius
            ])
            ->get();

        // Log the users found
        Log::info('Users found for notifications', [
            'report_id' => $report->id,
            'report_location' => [
                'lat' => $reportLocation->lat,
                'lon' => $reportLocation->lon
            ],
            'coordinators_count' => $coordinators->count(),
            'responders_count' => $responders->count(),
            'total_users' => $coordinators->count() + $responders->count(),
        ]);

        // Send to coordinators first (sorted by distance)
        foreach ($coordinators as $coordinator) {
            $this->sendNotificationToUser($coordinator, $report, 'coordinator');
        }

        // Send to responders (sorted by distance)
        foreach ($responders as $responder) {
            $this->sendNotificationToUser($responder, $report, 'responder');
        }
    }

    /**
     * Send notification to a single user
     */
    private function sendNotificationToUser(User $user, $report, string $role): void
    {
        try {
            // Get user's distance to report
            $userLocation = $user->location;
            $reportLocation = $report->location;
            
            $distance = null;
            if ($userLocation && $reportLocation) {
                $distance = $this->calculateDistance(
                    $userLocation->lat, $userLocation->lon,
                    $reportLocation->lat, $reportLocation->lon
                );
            }

            // Log before sending notification
            Log::info('Sending notification to user', [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'role' => $role,
                'report_id' => $report->id,
                'distance_km' => $distance,
                'user_location' => $userLocation ? [
                    'lat' => $userLocation->lat,
                    'lon' => $userLocation->lon
                ] : null,
                'report_location' => [
                    'lat' => $reportLocation->lat,
                    'lon' => $reportLocation->lon
                ],
                'timestamp' => now()->toISOString(),
            ]);

            // Send Firebase notification first
            $user->notify(new ReportCreatedFirebaseNotification($report));

            // Send database notification
            $user->notify(new ReportCreatedDatabaseNotification($report));

            // Log successful notification
            Log::info('Notification sent successfully', [
                'user_id' => $user->id,
                'role' => $role,
                'report_id' => $report->id,
                'notification_type' => 'firebase_and_database',
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send notification to user', [
                'user_id' => $user->id,
                'role' => $role,
                'report_id' => $report->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    /**
     * Fallback method: send to all personnel without distance sorting
     */
    private function sendToAllPersonnel($report): void
    {
        Log::info('Using fallback: sending to all personnel without distance sorting', [
            'report_id' => $report->id,
        ]);

        $coordinators = User::coordinators()->get();
        $responders = User::responders()->get();

        foreach ($coordinators as $coordinator) {
            $this->sendNotificationToUser($coordinator, $report, 'coordinator');
        }

        foreach ($responders as $responder) {
            $this->sendNotificationToUser($responder, $report, 'responder');
        }
    }

    /**
     * Calculate distance between two points using Haversine formula
     */
    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
