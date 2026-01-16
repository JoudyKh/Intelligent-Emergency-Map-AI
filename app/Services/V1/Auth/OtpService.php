<?php

namespace App\Services\V1\Auth;

use App\Enums\OtpTypeEnum;
use App\Events\OtpCreatedEvent;
use App\Exceptions\Otp\OtpIsExpiredException;
use App\Exceptions\Otp\OtpIsInValidException;
use App\Models\Otp;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

class OtpService
{
    public function send(string $phoneNumber,OtpTypeEnum|null $otpType)
    {
        DB::transaction(function () use ($phoneNumber,&$otpType) {

            $code = "0000";

            $otp = Otp::create([
                'type' => $otpType,
                'phone_number' => $phoneNumber,
                'expires_at' => now()->addMinutes(15),
                'code' => $code,
            ]);

            DB::afterCommit(function () use (&$otp) {
                Event::dispatch(new OtpCreatedEvent($otp));
            });
        });
    }

    public function check(string $phoneNumber, string $code, OtpTypeEnum|null $otpType, bool $deleteOnSuccess = false, bool $updateOnSuccess = true): Otp
    {
        return DB::transaction(function () use ($phoneNumber, $code, $otpType, $deleteOnSuccess, $updateOnSuccess) {

            $otp = Otp::where('phone_number', $phoneNumber)
                ->where('type', $otpType?->value)
                ->where('code', $code)
                ->latest()
                ->first();

            if (!$otp) {
                throw new OtpIsInValidException();
            }

            if ($otp->expires_at <= now()) {
                throw new OtpIsExpiredException($otp->expires_at);
            }

            if ($updateOnSuccess) {
                $otp->update(['expires_at' => now()->addMinutes(15)]);
            }

            if ($deleteOnSuccess) {
                $otp->delete();
            }

            return $otp;
        });
    }

    public function delete(Otp &$otp)
    {
        return DB::transaction(function () use (&$otp) {
            return $otp->deleteOrFail();
        });
    }
}
