<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Factory;

trait InitializesFirebase
{
    /**
     * Initialize Firebase Messaging service.
     *
     * @throws \RuntimeException When Firebase initialization fails
     */
    protected function initializeFirebaseMessaging(): Messaging
    {
        $factory = new Factory;

        // Get credentials path from config
        $credentialsPath = config('firebase.projects.'.config('firebase.default').'.credentials');

        $credentialsPath = str_replace('\\', '/', $credentialsPath);

        // Apply service account if credentials exist
        if ($credentialsPath && file_exists(base_path($credentialsPath))) {
            $factory = $factory->withServiceAccount(base_path($credentialsPath));
        } else {
            // Log error if credentials file doesn't exist
            $errorMessage = 'Firebase credentials file not found: '.$credentialsPath;
            Log::error($errorMessage);
            throw new \RuntimeException($errorMessage);
        }

        return $factory->createMessaging();
    }
}
