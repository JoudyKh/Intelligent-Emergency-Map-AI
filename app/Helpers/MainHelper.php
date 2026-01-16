<?php

use Carbon\Carbon;
use App\Models\User;
use App\Constants\Constants;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Database\Eloquent\Model;
use App\Jobs\SendFirebaseNotificationJob;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\NumberParseException;

if (!function_exists('getCountryFlagFromPhone')) {
    function getCountryFlagFromPhone(string $phone, string $defaultRegion = 'US'): ?string
    {
        try {
            $phoneUtil = PhoneNumberUtil::getInstance();
            $numberProto = $phoneUtil->parse($phone, $defaultRegion);

            return $phoneUtil->getRegionCodeForNumber($numberProto); // e.g., "US", "SY"
        } catch (NumberParseException $e) {
            return null;
        }
    }
}

if (!function_exists('parsePhoneNumber')) {
    function parsePhoneNumber(string $phone, string $defaultRegion = 'US'): array
    {
        try {
            $phoneUtil = PhoneNumberUtil::getInstance();
            $numberProto = $phoneUtil->parse($phone, $defaultRegion);
            
            return [
                'raw_number' => $numberProto->getNationalNumber(), // e.g., "963963963"
                'code_number' => '+' . $numberProto->getCountryCode(), // e.g., "+963"
                'country_code' => $phoneUtil->getRegionCodeForNumber($numberProto), // e.g., "SY"
                'is_valid' => $phoneUtil->isValidNumber($numberProto),
                'formatted_number' => $phoneUtil->format($numberProto, \libphonenumber\PhoneNumberFormat::INTERNATIONAL)
            ];
        } catch (NumberParseException $e) {
            return [
                'raw_number' => null,
                'code_number' => null,
                'country_code' => null,
                'is_valid' => false,
                'formatted_number' => $phone
            ];
        }
    }
}


if (!function_exists('human_readable')) {
    /**
     * Convert a date‐time string into a localized "time ago" string,
     * or return null if the input is null/empty.
     *
     * @param  string|\DateTimeInterface|null  $dateTime
     * @return string|null
     */
    function human_readable($dateTime): ?string
    {
        if (empty($dateTime)) {
            return null;
        }

        // Parse into Carbon
        $dt = $dateTime instanceof \DateTimeInterface
            ? Carbon::instance($dateTime)
            : Carbon::parse($dateTime);

        // Use the app locale (config/app.php → 'locale')
        $locale = app()->getLocale();

        // Make sure Carbon has its locale set
        $dt->locale($locale);

        // diffForHumans will automatically give you, e.g.:
        // • English:    "5 minutes ago", "2 hours ago", "yesterday", "1 week ago"
        // • Arabic:     "قبل 5 دقائق", "قبل ساعتين", "أمس", "قبل أسبوع"
        return $dt->diffForHumans();
    }
}

if (!function_exists('mediaHelper')) {
    /**
     * Summary of mediaHelper
     * @return App\Helpers\MediaHelper
     */
    function mediaHelper(): mixed
    {
        //if instance not found , check the app service provider , register function , and add it as a singleton
        $instance = app(\App\Helpers\MediaHelper::class);

        return $instance;
    }
}
