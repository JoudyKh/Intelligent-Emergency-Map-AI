<?php

namespace App\Services\V1\User;

use App\Models\Country;
use App\Models\Interest;
use App\Models\Nationality;
use App\Models\Patient;
use App\Models\User;
use App\Models\Phone;
use App\Services\V1\Auth\OtpService;
use App\Enums\OtpTypeEnum;
use App\Enums\PhoneTypeEnum;
use App\Exceptions\Otp\OtpIsExpiredException;
use App\Exceptions\Otp\OtpIsInValidException;
use Illuminate\Support\Facades\DB;
use Exception;

class ProfileService
{
    public function __construct(private OtpService $otpService)
    {
    }

    public function updateProfile(array $data, User $user = null): array
    {
        try {
            if (is_null($user)) {
                $user = User::where('id', auth('sanctum')->id())->firstOrFail();
            }

            // Validate phone number and code if provided
            if (isset($data['phone_number']) && isset($data['code'])) {
                $otp = $this->otpService->check(
                    $data['phone_number'], 
                    $data['code'], 
                    OtpTypeEnum::PHONE_NUMBER_UPDATE
                );
            }

            return DB::transaction(function () use (&$data, &$user, &$otp) {
                
                // Handle phone number update
                if (isset($data['phone_number']) && isset($otp)) {
                    // Update or create phone record
                    $phone = $user->phones()->where('type', PhoneTypeEnum::AUTH->value)->first();
                    
                    if ($phone) {
                        $phone->delete();
                    }
                    
                    Phone::create([
                        'user_id' => $user->id,
                        'number' => $data['phone_number'],
                        'type' => PhoneTypeEnum::AUTH->value,
                        'verified_at' => now(),
                    ]);
                }

                // Clean up OTP after successful update
                if (isset($otp)) {
                    DB::afterCommit(function () use (&$otp) {
                        dispatch(function () use (&$otp) {
                            $otp->delete();
                        })->afterResponse();
                    });
                }

                // Reload user with updated relations
                $updatedUser = $this->getProfile($user);

                return $updatedUser;
            });

        } catch (OtpIsExpiredException | OtpIsInValidException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new Exception('Profile update failed: ' . $e->getMessage());
        }
    }

    public function getProfile(User|null &$user = null)
    {
        if (is_null($user)) {
            $user = User::where('id', auth('sanctum')->id())->firstOrFail();
        }

        $profile = $this->getProfileFromUser($user);

        return $profile;
    }
    public function getProfileFromUser(User &$user)
    {
        $user->load(['media','authPhone']);

        $user->refresh();

        return ['user' => $user];
    }
}
